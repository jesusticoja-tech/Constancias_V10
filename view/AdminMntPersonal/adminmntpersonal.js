var usu_id = $('#usu_idx').val();

// ==========================================
// VARIABLES GLOBALES (Motor Nativo)
// ==========================================
let personalDataLocal = [];     
let personalDataFiltered = [];  
let currentPage = 1;
let currentLimit = 10;
let currentSortColumn = -1; 
let isAscending = true;

// Variables Globales para Chart.js
let chartInstanceRegimen = null;
let chartInstanceGrupo = null;

// ==========================================
// INICIALIZACIÓN SEGURA AL CARGAR EL DOM
// ==========================================
$(document).ready(function() {
    console.log("Inicializando script y DOM cargado...");

    // Inicializar Select2 dentro del modal (todos con la misma UI)
    $('#pers_sex, #pers_regimen, #pers_condicion, #pers_grupo').select2({
        dropdownParent: $('#modalmantenimiento'),
        width: '100%'
    });
    $('#pers_dep_select').select2({
        dropdownParent: $('#modalmantenimiento'),
        width: '100%',
        tags: true,
        placeholder: 'SELECCIONE DEPARTAMENTO / UNIDAD'
    });
    $('#pers_serv_select').select2({
        dropdownParent: $('#modalmantenimiento'),
        width: '100%',
        tags: true,
        placeholder: 'SELECCIONE SERVICIO (OPCIONAL)'
    });
    cargarDepartamentosPersonal();

    $('#pers_dep_select').on('change', function() {
        let $opt = $(this).find('option:selected');
        let orgId = $opt.attr('data-id') || '';
        let depVal = ($(this).val() || '').toUpperCase().trim();
        cargarServiciosPorDepartamentoPersonal(orgId, '');
        $('#pers_unidad_organica').val(depVal);
    });

    $('#pers_serv_select').on('change', function() {
        sincronizarUnidadPersonal();
    });

    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        if ($(e.target).attr('href') === '#resumen') {
            if (chartInstanceRegimen) chartInstanceRegimen.resize();
            if (chartInstanceGrupo) chartInstanceGrupo.resize();
        }
    });

    // Interceptar el submit del formulario principal
    $("#personal_form").on("submit", function(e) {
        guardaryeditar(e);
    });

    // Carga inicial de la tabla nativa
    cargarTablaPersonal();
    configurarCabecerasOrdenables();

// ==========================================
    // VALIDACIÓN DE DNI EN TIEMPO REAL
    // ==========================================
    $('#pers_dni').on('keyup input', function() {
        let dni = $(this).val().trim();
        let pers_id = $('#pers_id').val(); 
        let btnGuardar = $('#btnGuardarRegistro'); 
        let messageBox = $('#dni-message');

        this.value = this.value.replace(/[^0-9]/g, '');
        dni = this.value.trim();

        if (pers_id === '') {
            if (dni.length === 8) {
                messageBox.html('<span class="text-primary"><i class="fa fa-spinner fa-spin mr-1"></i> Verificando DNI...</span>');
                $(this).css('border-color', '#005c97');
                
                $.post("../../controller/personal.php?op=consulta_dni", { pers_dni: dni }, function(data) {
                    if (data && !data.error && data.length > 0) { 
                        messageBox.html('<span class="text-danger"><i class="fa fa-exclamation-triangle mr-1"></i> Este DNI ya se encuentra registrado.</span>');
                        $('#pers_dni').css({'border-color': '#ef4444', 'box-shadow': '0 0 0 3px rgba(239, 68, 68, 0.1)'});
                        btnGuardar.prop('disabled', true); 
                    } else {
                        messageBox.html('<span class="text-success"><i class="fa fa-check-circle mr-1"></i> DNI disponible para registro.</span>');
                        $('#pers_dni').css({'border-color': '#10b981', 'box-shadow': '0 0 0 3px rgba(16, 185, 129, 0.1)'});
                        btnGuardar.prop('disabled', false); 
                    }
                }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                    console.error("⛔ Error de AJAX:", textStatus, errorThrown);
                    console.error("📄 Respuesta cruda del PHP:", jqXHR.responseText);
                    
                    messageBox.html('<span class="text-warning"><i class="fa fa-wifi mr-1"></i> Error de servidor. Revisa la consola (F12).</span>');
                });
            } else {
                messageBox.html('');
                $(this).css({'border-color': '#cbd5e1', 'box-shadow': 'none'});
                btnGuardar.prop('disabled', false);
            }
        }
    });

    // ==========================================
    // EVENTOS DE FILTRADO AVANZADO Y UX
    // ==========================================
    $('#custom_search').on('keyup', function() { aplicarFiltrosLocales(); });
    $('#filtro_unidad_organica, #filtro_regimen, #filtro_condicion, #filtro_grupo').on('change', function() { 
        aplicarFiltrosLocales(); 
    });
    
    $('#btnExportarExcel').click(function() { exportarTablaAExcel(); });

    $('#custom_limit').change(function() {
        currentLimit = parseInt($(this).val());
        currentPage = 1;
        renderizarTabla();
    });

    $('#btnPagePrev').click(function() {
        if (currentPage > 1) { currentPage--; renderizarTabla(); }
    });

    $('#btnPageNext').click(function() {
        let totalPages = Math.ceil(personalDataFiltered.length / currentLimit) || 1;
        if (currentPage < totalPages) { currentPage++; renderizarTabla(); }
    });

    $('#upload').on('change', handleFileSelect);

    // Asegurar que los gráficos se ajusten bien si la pestaña estaba oculta
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        if (e.target.id === 'resumen-tab') {
            renderizarDashboard();
        }
    });
});

// Helper para limpiar texto HTML y normalizarlo
function limpiarTextoHTML(htmlContent) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = htmlContent || "";
    let texto = (tmp.textContent || tmp.innerText || "").toLowerCase().trim();
    
    return texto
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/º/g, "°");
}

function limpiarTextoHTMLOriginal(htmlContent) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = htmlContent || "";
    // Reemplazamos º por ° aquí para que los gráficos se agrupen correctamente
    return (tmp.textContent || tmp.innerText || "").trim().replace(/º/g, "°"); 
}

// ==========================================
// CONFIGURACIÓN DE ORDENAMIENTO (SORTING)
// ==========================================
function configurarCabecerasOrdenables() {
    let theadRow = $('#personal_data_custom thead tr');
    let totalCols = theadRow.find('th').length;
    
    theadRow.find('th').each(function(index) {
        if (index < totalCols - 1) {
            let th = $(this);
            th.css({ 'cursor': 'pointer', 'user-select': 'none' }).attr('title', 'Clic para ordenar');
            th.append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');

            th.on('click', function() {
                if (currentSortColumn === index) {
                    isAscending = !isAscending; 
                } else {
                    currentSortColumn = index;
                    isAscending = true; 
                }
                
                theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
                th.siblings().each(function(i) {
                    if ($(this).index() < totalCols - 1) {
                        $(this).append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');
                    }
                });

                let icon = isAscending ? 
                    ' <i class="fa fa-sort-asc text-primary ml-1" style="font-size: 1em;"></i>' : 
                    ' <i class="fa fa-sort-desc text-primary ml-1" style="font-size: 1em;"></i>';
                th.append(icon);

                aplicarFiltrosLocales();
            });
        }
    });
}

// ==========================================
// MOTOR DE FILTRADO LOCAL AVANZADO
// ==========================================
function cargarTablaPersonal() {
    let colCount = $('#personal_data_custom thead th').length;
    $('#tbody_personal_data').html(`<tr><td colspan="${colCount}" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando directorio de personal...</td></tr>`);
    
    $.ajax({
        url: "../../controller/personal.php?op=listar",
        type: "post",
        dataType: "json",
        success: function(response) {
            personalDataLocal = response.aaData || [];
            aplicarFiltrosLocales(); 
        },
        error: function(xhr, error, thrown) {
            $('#tbody_personal_data').html(`<tr><td colspan="${colCount}" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i> Error al cargar el directorio.</td></tr>`);
        }
    });
}

function aplicarFiltrosLocales() {
    let fSearch = $('#custom_search').val().trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/º/g, "°");
    let fUnidad = $('#filtro_unidad_organica').val().trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/º/g, "°");
    let fRegimen = $('#filtro_regimen').val().trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/º/g, "°");
    let fCondicion = $('#filtro_condicion').val().trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/º/g, "°");
    let fGrupo = $('#filtro_grupo').val().trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/º/g, "°");

    personalDataFiltered = personalDataLocal.filter(row => {
        let cellUnidad  = limpiarTextoHTML(row[6] || ""); 
        let cellRegimen = limpiarTextoHTML(row[7] || ""); 
        let cellCond    = limpiarTextoHTML(row[8] || ""); 
        let cellGrupo   = limpiarTextoHTML(row[9] || ""); 

        let matchUnidad  = (fUnidad === "" || cellUnidad.includes(fUnidad) || cellUnidad === fUnidad);
        let matchRegimen = (fRegimen === "" || cellRegimen.includes(fRegimen));

        let matchCond = false;
        if (fCondicion === "") {
            matchCond = true;
        } else if (fCondicion === "locador_tercero") {
            matchCond = cellCond.includes("locador") || cellCond.includes("tercero");
        } else {
            matchCond = cellCond.includes(fCondicion);
        }

        let matchGrupo = (fGrupo === "" || cellGrupo.includes(fGrupo));

        let rowFullText = row.map(cell => limpiarTextoHTML(cell)).join(" ");
        let matchSearch = (fSearch === "" || rowFullText.includes(fSearch));

        return matchUnidad && matchRegimen && matchCond && matchGrupo && matchSearch;
    });

    if (currentSortColumn !== -1) {
        personalDataFiltered.sort((a, b) => {
            let valA = limpiarTextoHTML(a[currentSortColumn]);
            let valB = limpiarTextoHTML(b[currentSortColumn]);
            let numA = parseFloat(valA);
            let numB = parseFloat(valB);

            if (!isNaN(numA) && !isNaN(numB)) {
                return isAscending ? numA - numB : numB - numA;
            }
            if (valA < valB) return isAscending ? -1 : 1;
            if (valA > valB) return isAscending ? 1 : -1;
            return 0;
        });
    }

    currentPage = 1; 
    renderizarTabla();
}

function renderizarTabla() {
    let tbody = $('#tbody_personal_data');
    let colCount = $('#personal_data_custom thead th').length;
    tbody.empty();

    // ¡DISPARAMOS LA ACTUALIZACIÓN DEL DASHBOARD!
    renderizarDashboard();

    if (personalDataFiltered.length === 0) {
        tbody.append(`<tr><td colspan="${colCount}" class="text-center text-muted py-4"><i class="fa fa-folder-open-o fa-2x mb-2 d-block"></i> No se encontraron servidores públicos que coincidan con los criterios</td></tr>`);
        actualizarControlesPaginacion();
        return;
    }

    let startIndex = (currentPage - 1) * currentLimit;
    let endIndex = startIndex + currentLimit;
    let paginatedData = personalDataFiltered.slice(startIndex, endIndex);

    paginatedData.forEach(row => {
        let tr = $('<tr>');
        row.forEach((cell, index) => {
            if (index === row.length - 1 || index === row.length - 2) {
                tr.append(`<td class="text-center">${cell || ''}</td>`);
            } else {
                tr.append(`<td>${cell || ''}</td>`);
            }
        });
        tbody.append(tr);
    });

    actualizarControlesPaginacion();
}

function actualizarControlesPaginacion() {
    let totalRecords = personalDataFiltered.length;
    let totalPages = Math.ceil(totalRecords / currentLimit) || 1;

    $('#custom_page_indicator').text(`Página ${currentPage} de ${totalPages}`);
    let startRec = totalRecords === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    let endRec = Math.min(currentPage * currentLimit, totalRecords);
    
    $('#custom_pagination_info').text(`Mostrando ${startRec} al ${endRec} de ${totalRecords} registros`);
    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage === totalPages || totalRecords === 0);
}

// ==========================================
// RENDERIZADO DEL DASHBOARD INSTITUCIONAL (KPIs Y GRÁFICOS)
// ==========================================
function renderizarDashboard() {
    let tbodyResumen = $('#tbody_resumen_unidades');
    tbodyResumen.empty();

    // 1. Inicializar variables para KPIs
    let totalTrabajadores = personalDataFiltered.length;
    let totalProfSalud = 0;
    let totalCas = 0;
    let totalMujeres = 0;
    let totalHombres = 0;
    let totalNombrados = 0;
    let totalIndetFijo = 0;
    let cargosUnicos = new Set();

    // Variables para Gráficos
    let conteoRegimen = {};
    let conteoGrupo = {};
    
    // Variables para Tabla Resumen
    let resumenUnidades = {};

    // 2. Procesar los datos filtrados
    personalDataFiltered.forEach(row => {
        let sexo = limpiarTextoHTMLOriginal(row[3] || "").toUpperCase().trim();
        let unidad = limpiarTextoHTMLOriginal(row[6] || "").trim();
        let regimen = limpiarTextoHTMLOriginal(row[7] || "").trim();
        let condicion = limpiarTextoHTMLOriginal(row[8] || "").trim();
        let grupo = limpiarTextoHTMLOriginal(row[9] || "").trim();
        let cargo = limpiarTextoHTMLOriginal(row[10] || "").trim();

        // Calcular KPIs Básicos y Extendidos
        if (grupo.toLowerCase().includes("profesional") && grupo.toLowerCase().includes("salud")) totalProfSalud++;
        if (regimen.includes("1057") || regimen.toLowerCase().includes("cas")) totalCas++;
        if (sexo === "F" || sexo === "FEMENINO" || sexo === "MUJER") totalMujeres++;
        if (sexo === "M" || sexo === "MASCULINO" || sexo === "HOMBRE") totalHombres++;
        if (cargo !== "" && cargo !== "---") cargosUnicos.add(cargo.toUpperCase());

        // Agrupación para Gráfico Régimen
        let keyRegimen = regimen !== "" ? regimen : "No Especificado";
        conteoRegimen[keyRegimen] = (conteoRegimen[keyRegimen] || 0) + 1;

        // Agrupación para Gráfico Grupo Ocupacional
        let keyGrupo = grupo !== "" ? grupo : "No Especificado";
        conteoGrupo[keyGrupo] = (conteoGrupo[keyGrupo] || 0) + 1;

        // Agrupación para Tabla Resumen (Actualizado para las nuevas condiciones)
        if (unidad === "") unidad = "Sin Unidad Asignada";
        if (!resumenUnidades[unidad]) {
            resumenUnidades[unidad] = { total: 0, nombrado: 0, indeterminado: 0, determinado: 0, fijo: 0 };
        }
        resumenUnidades[unidad].total++;
        
        let condLower = condicion.toLowerCase();
        
        if (condLower.includes("nombrado")) {
            resumenUnidades[unidad].nombrado++;
            totalNombrados++;
        } else if (condLower.includes("indeterminado")) {
            resumenUnidades[unidad].indeterminado++;
            totalIndetFijo++;
        } else if (condLower.includes("determinado")) {
            // Nota: "determinado" se evalúa DESPUÉS de "indeterminado" para que no haya cruces
            resumenUnidades[unidad].determinado++;
        } else if (condLower.includes("fijo")) {
            resumenUnidades[unidad].fijo++;
            totalIndetFijo++;
        }
    });

    // 3. Pintar KPIs en la UI
    let pctProf = totalTrabajadores > 0 ? Math.round((totalProfSalud / totalTrabajadores) * 100) : 0;
    let pctCas = totalTrabajadores > 0 ? Math.round((totalCas / totalTrabajadores) * 100) : 0;
    $('#kpi_total_personal').text(totalTrabajadores.toLocaleString('en-US'));
    $('#kpi_prof_salud').text(totalProfSalud.toLocaleString('en-US'));
    $('#kpi_prof_salud_pct').text(`${pctProf}% del total`);
    $('#kpi_personal_cas').text(totalCas.toLocaleString('en-US'));
    $('#kpi_personal_cas_pct').text(`${pctCas}% del total`);
    $('#kpi_personal_nombrado').text(totalNombrados.toLocaleString('en-US'));
    $('#kpi_personal_indet_fijo').text(totalIndetFijo.toLocaleString('en-US'));
    $('#kpi_unidades_activas').text(Object.keys(resumenUnidades).length.toLocaleString('en-US'));
    $('#kpi_cargos_unicos').text(cargosUnicos.size.toLocaleString('en-US'));
    $('#kpi_cnt_mujeres').text(`${totalMujeres.toLocaleString('en-US')} M`);
    $('#kpi_cnt_hombres').text(`${totalHombres.toLocaleString('en-US')} H`);

    let totalValidGender = totalMujeres + totalHombres;
    let porcMujeres = totalValidGender > 0 ? Math.round((totalMujeres / totalValidGender) * 100) : 0;
    let porcHombres = totalValidGender > 0 ? Math.round((totalHombres / totalValidGender) * 100) : 0;

    $('#kpi_barra_mujeres').css('width', porcMujeres + '%').text(porcMujeres > 0 ? porcMujeres + '%' : '');
    $('#kpi_barra_hombres').css('width', porcHombres + '%').text(porcHombres > 0 ? porcHombres + '%' : '');

    // 4. Dibujar Gráfico de Régimen (Dona)
    dibujarChartRegimen(conteoRegimen);

    // 5. Dibujar Gráfico de Grupo Ocupacional (Barras)
    dibujarChartGrupo(conteoGrupo);

    // 6. Llenar Tabla Resumen Ordenada Alfabéticamente (Con nuevas columnas)
    let keysUnidades = Object.keys(resumenUnidades).sort();
    
    if (keysUnidades.length === 0) {
        tbodyResumen.append(`<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-info-circle fa-2x d-block mb-2"></i> No hay datos para mostrar el resumen.</td></tr>`);
        return;
    }

    keysUnidades.forEach(unidad => {
        let datos = resumenUnidades[unidad];
        let tr = $('<tr>');
        tr.append(`<td class="font-weight-bold text-dark">${unidad}</td>`);
        tr.append(`<td class="text-center font-weight-bold text-primary">${datos.total}</td>`);
        tr.append(`<td class="text-center text-muted">${datos.nombrado}</td>`);
        tr.append(`<td class="text-center text-muted">${datos.indeterminado}</td>`);
        tr.append(`<td class="text-center text-muted">${datos.determinado}</td>`);
        tr.append(`<td class="text-center text-muted">${datos.fijo}</td>`);
        tbodyResumen.append(tr);
    });
}

// ----------------------------------------------------
// FUNCIONES DE CHART.JS
// ----------------------------------------------------
function dibujarChartRegimen(datosObjeto) {
    let ctx = document.getElementById('chartRegimen');
    if (!ctx) return;
    
    // Destruimos el gráfico anterior para que no se "monten" al filtrar
    if (chartInstanceRegimen) { chartInstanceRegimen.destroy(); }

    let etiquetas = Object.keys(datosObjeto);
    let valores = Object.values(datosObjeto);

    chartInstanceRegimen = new Chart(ctx.getContext('2d'), {
        type: 'doughnut', // Gráfico circular tipo dona
        data: {
            labels: etiquetas, // Array de etiquetas
            datasets: [{
                data: valores, // Array de valores numéricos
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#64748b', '#cbd5e1'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true, // Hacerlo adaptable al contenedor
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } }
            },
            cutout: '65%'
        }
    });
}

function dibujarChartGrupo(datosObjeto) {
    let ctx = document.getElementById('chartGrupo');
    if (!ctx) return;
    
    if (chartInstanceGrupo) { chartInstanceGrupo.destroy(); }

    // Ordenamos de mayor a menor para que el gráfico de barras se vea mejor
    let datosOrdenados = Object.entries(datosObjeto).sort((a, b) => b[1] - a[1]);
    let etiquetas = datosOrdenados.map(item => item[0]);
    let valores = datosOrdenados.map(item => item[1]);

    chartInstanceGrupo = new Chart(ctx.getContext('2d'), {
        type: 'bar', // Definimos tipo barra
        data: {
            labels: etiquetas, // Asignamos etiquetas (Grupos ocupacionales)
            datasets: [{
                label: 'Trabajadores', // Label del tooltip
                data: valores, // Cantidad contada
                backgroundColor: '#10b981',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true, // Opción para respuesta visual en resize
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }, // Ocultar leyenda redundante
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { ticks: { font: { size: 10 } } }
            }
        }
    });
}

// ==========================================
// EXPORTACIÓN E IMPORTACIÓN MASIVA
// ==========================================
function exportarTablaAExcel() {
    if (personalDataFiltered.length === 0) {
        Swal.fire('Atención', 'No hay datos para exportar en el listado actual.', 'warning');
        return;
    }

    let csvContent = "data:text/csv;charset=utf-8,\uFEFF"; 
    let headers = [
        "Id", "Dni", "Nombres y Apellidos", "Sexo", "Fecha de Nacimiento", 
        "Correo", "Unidad Orgánica", "Régimen Laboral", "Condición Laboral", 
        "Grupo Ocupacional", "Cargo Funcional"
    ];
    csvContent += headers.join(";") + "\r\n";

    personalDataFiltered.forEach(rowArray => {
        let rowStr = rowArray.map((cell, index) => {
            // Ignoramos la columna 11 (Rol Directivo) y 12 (Acciones)
            if (index >= 11) return null; 
            
            let cleanText = limpiarTextoHTMLOriginal(cell);
            return `"${cleanText.replace(/"/g, '""')}"`;
        }).filter(val => val !== null).join(";");
        csvContent += rowStr + "\r\n";
    });

    let link = document.createElement("a");
    link.setAttribute("href", encodeURI(csvContent));
    link.setAttribute("download", "Directorio_Personal_HSJL.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ==========================================
// MODALES Y ACCIONES CRUD
// ==========================================
function nuevo() {
    $('#pers_id').val('');
    $('#lbltitulo').html('<i class="fa fa-user-plus mr-2"></i> Ingresar Nuevo Personal');
    $('#personal_form').trigger('reset');
    $('#pers_sex, #pers_regimen, #pers_condicion, #pers_grupo').val('').trigger('change');
    $('#pers_dep_select').val('').trigger('change');
    $('#pers_serv_select').html('<option value="">SELECCIONE PRIMERO UN DEPARTAMENTO</option>').val('').trigger('change');
    $('#pers_unidad_organica').val('');
    $('#dni-message').html('');
    $('#pers_dni').css({'border-color': '#cbd5e1', 'box-shadow': 'none'});
    $('#btnGuardarRegistro').prop('disabled', false); 
    $('#modalmantenimiento').modal('show');
}

function editar(pers_id) {
    $('#dni-message').html('');
    $('#pers_dni').css({'border-color': '#cbd5e1', 'box-shadow': 'none'});
    $('#btnGuardarRegistro').prop('disabled', false);

    $.post("../../controller/personal.php?op=mostrar", { pers_id: pers_id }, function(data) {
        try {
            data = JSON.parse(data); 
            $('#pers_id').val(data.pers_id);
            $('#pers_dni').val(data.pers_dni);
            $('#pers_nom').val(data.pers_nom);
            $('#pers_sex').val(data.pers_sex).trigger('change');
            $('#pers_nac').val(data.pers_nac);
            seleccionarAreaOrganigramaPersonal(data.pers_unidad_organica || '');
            $('#pers_regimen').val(data.pers_regimen).trigger('change');
            $('#pers_condicion').val(data.pers_condicion).trigger('change');
            $('#pers_grupo').val(data.pers_grupo).trigger('change');
            $('#pers_cargo').val(data.pers_cargo);
            $('#pers_correo').val(data.pers_correo);

            $('#lbltitulo').html('<i class="fa fa-edit mr-2"></i> Editar Registro');
            $('#modalmantenimiento').modal('show');
        } catch (error) {
            Swal.fire('Error', 'Hubo un problema al cargar los datos del servidor.', 'error');
        }
    });
}

function guardaryeditar(e) {
    if (e) e.preventDefault(); 
    sincronizarUnidadPersonal();
    var formData = new FormData($("#personal_form")[0]);
    
    $.ajax({
        url: "../../controller/personal.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            $('#modalmantenimiento').modal('hide');
            cargarTablaPersonal(); 
            Swal.fire('Correcto!', 'La operación se realizó con éxito.', 'success');
        },
        error: function() {
            Swal.fire('Error', 'No se pudo procesar la solicitud.', 'error');
        }
    });
}

function eliminar(pers_id) {
    Swal.fire({
        title: "Eliminar!",
        text: "¿Desea dar de baja a este servidor?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, dar de baja",
        cancelButtonText: "No",
        confirmButtonColor: '#d33'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/personal.php?op=eliminar", { pers_id: pers_id }, function(data) {
                cargarTablaPersonal();
                Swal.fire('Eliminado!', 'Se eliminó el registro correctamente.', 'success');
            });
        }
    });
}

// ==========================================
// ASIGNACIÓN Y REVOCACIÓN DE ROLES DIRECTIVOS
// ==========================================
function asignarJefatura(pers_id) {
    Swal.fire({
        title: '¿Asignar Jefatura?',
        text: "Este trabajador será promovido y aparecerá en el módulo de Control de Firmas para registrar su rúbrica digital.",
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Sí, asignar rol',
        cancelButtonText: 'Cancelar',
        customClass: { popup: 'modal-custom-radius' }
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/personal.php?op=asignar_jefe", { pers_id: pers_id }, function(data) {
                cargarTablaPersonal(); 
                Swal.fire('¡Promovido!', 'El trabajador ahora figura como directivo.', 'success');
            });
        }
    });
}

function revocarJefatura(pers_id) {
    Swal.fire({
        title: '¿Revocar Jefatura?',
        text: "El trabajador perderá los privilegios de firma y desaparecerá del panel de autoridades.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Sí, revocar rol',
        cancelButtonText: 'Cancelar',
        customClass: { popup: 'modal-custom-radius' }
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/personal.php?op=revocar_jefe", { pers_id: pers_id }, function(data) {
                cargarTablaPersonal(); 
                Swal.fire('¡Revocado!', 'El trabajador ha regresado a sus funciones regulares.', 'success');
            });
        }
    });
}

// ==========================================
// IMPORTACIÓN LÓGICA DE EXCEL CON BARRA DE PROGRESO
// ==========================================
$(document).on("click", "#btncarga", function() {
    $('#modalcarga').modal('show');
});

async function handleFileSelect(evt) {
    let file = evt.target.files[0];
    if (!file) return;

    let reader = new FileReader();
    reader.onload = async function(e) {
        try {
            let data = new Uint8Array(e.target.result);
            let workbook = XLSX.read(data, { type: 'array' });
            let firstSheetName = workbook.SheetNames[0];
            let rawData = XLSX.utils.sheet_to_json(workbook.Sheets[firstSheetName], { header: 1, defval: "" });
            
            let validRows = rawData.slice(1).filter(row => row[1] !== "" && row[2] !== "");
            let totalRows = validRows.length;

            if (totalRows === 0) {
                Swal.fire('Advertencia', 'El archivo Excel parece estar vacío o no tiene el formato correcto.', 'warning');
                $('#upload').val(''); 
                return;
            }

            $('#progress-container').show();
            $('#progress-bar').css('width', '0%').attr('aria-valuenow', 0);
            $('#progress-text').text('0%');
            $('#progress-status').text(`Procesando 0 de ${totalRows} registros...`);
            $('#btnCancelarCarga, #btnCloseCargaX').prop('disabled', true);
            
            let successCount = 0;
            let errorCount = 0;

            for (let i = 0; i < totalRows; i++) {
                let row = validRows[i];
                try {
                    await $.post("../../controller/personal.php?op=guardar_desde_excel", {
                        pers_unidad_organica: row[0] !== undefined ? String(row[0]).trim() : "",
                        pers_dni:             row[1] !== undefined ? String(row[1]).trim() : "",
                        pers_nom:             row[2] !== undefined ? String(row[2]).trim() : "",
                        pers_sex:             row[3] !== undefined ? String(row[3]).trim() : "",
                        pers_nac:             row[4] !== undefined ? String(row[4]).trim() : "",
                        pers_regimen:         row[5] !== undefined ? String(row[5]).trim() : "",
                        pers_condicion:       row[6] !== undefined ? String(row[6]).trim() : "",
                        pers_grupo:           row[7] !== undefined ? String(row[7]).trim() : "",
                        pers_cargo:           row[8] !== undefined ? String(row[8]).trim() : "",
                        pers_correo:          row[9] !== undefined ? String(row[9]).trim() : ""
                    });
                    successCount++;
                } catch (err) {
                    errorCount++;
                }

                let percent = Math.round(((i + 1) / totalRows) * 100);
                $('#progress-bar').css('width', percent + '%').attr('aria-valuenow', percent);
                $('#progress-text').text(percent + '%');
                $('#progress-status').text(`Procesando ${i + 1} de ${totalRows} registros...`);
            }

            setTimeout(() => {
                $('#upload').val(''); 
                $('#modalcarga').modal('hide');
                $('#btnCancelarCarga, #btnCloseCargaX').prop('disabled', false);
                cargarTablaPersonal();
                Swal.fire('Importación Finalizada', `Proceso completado. Éxitos: ${successCount}. Errores: ${errorCount}.`, 'success');
            }, 800);

        } catch (err) {
            Swal.fire('Error', 'El archivo es inválido.', 'error');
        }
    };
    reader.readAsArrayBuffer(file);
}

let organigramaCachePersonal = [];

function cargarDepartamentosPersonal() {
    $.post("../../controller/organigrama.php?op=listar_padres", function(data) {
        try {
            let rows = typeof data === 'string' ? JSON.parse(data) : data;
            let html = '<option value="">SELECCIONE DEPARTAMENTO / UNIDAD</option>';
            if (Array.isArray(rows)) {
                rows.forEach(r => {
                    let nom = String(r.org_nom || '').toUpperCase().trim();
                    html += `<option value="${nom}" data-id="${r.org_id}">${nom}</option>`;
                });
            }
            $('#pers_dep_select').html(html);
        } catch (e) {}
    });
    $.post("../../controller/organigrama.php?op=listar_todas", function(data) {
        try {
            let rows = typeof data === 'string' ? JSON.parse(data) : data;
            if (Array.isArray(rows)) organigramaCachePersonal = rows;
        } catch (e) {}
    });
}

function cargarServiciosPorDepartamentoPersonal(padreId, selectedServUpper) {
    let $serv = $('#pers_serv_select');
    if (!padreId) {
        $serv.html('<option value="">-- GENERAL / TODA LA UNIDAD --</option>').val('').trigger('change.select2');
        return;
    }
    $.post("../../controller/organigrama.php?op=listar_hijos", { padre_id: padreId }, function(data) {
        try {
            let rows = typeof data === 'string' ? JSON.parse(data) : data;
            let html = '<option value="">-- GENERAL / TODA LA UNIDAD --</option>';
            if (Array.isArray(rows)) {
                rows.forEach(r => {
                    let nom = String(r.org_nom || '').toUpperCase().trim();
                    html += `<option value="${nom}">${nom}</option>`;
                });
            }
            $serv.html(html);
            if (selectedServUpper) {
                if ($serv.find('option').filter(function() { return $(this).val() === selectedServUpper; }).length === 0) {
                    $serv.append(new Option(selectedServUpper, selectedServUpper, true, true));
                }
                $serv.val(selectedServUpper).trigger('change.select2');
            } else {
                $serv.val('').trigger('change.select2');
            }
            sincronizarUnidadPersonal();
        } catch (e) {}
    });
}

function sincronizarUnidadPersonal() {
    let servVal = ($('#pers_serv_select').val() || '').toUpperCase().trim();
    let depVal = ($('#pers_dep_select').val() || '').toUpperCase().trim();
    $('#pers_unidad_organica').val(servVal !== '' ? servVal : depVal);
}

function seleccionarAreaOrganigramaPersonal(rawVal) {
    let targetUpper = String(rawVal || '').toUpperCase().trim();
    if (!targetUpper) {
        $('#pers_dep_select').val('').trigger('change');
        return;
    }
    let match = organigramaCachePersonal.find(r => String(r.org_nom || '').toUpperCase().trim() === targetUpper);
    if (match && parseInt(match.nivel) === 2 && match.padre_nom) {
        let padreUpper = String(match.padre_nom).toUpperCase().trim();
        let $dep = $('#pers_dep_select');
        if ($dep.find('option').filter(function() { return $(this).val() === padreUpper; }).length === 0) {
            $dep.append(`<option value="${padreUpper}" data-id="${match.padre_id}">${padreUpper}</option>`);
        }
        $dep.val(padreUpper).trigger('change.select2');
        cargarServiciosPorDepartamentoPersonal(match.padre_id, targetUpper);
        $('#pers_unidad_organica').val(targetUpper);
    } else {
        let $dep = $('#pers_dep_select');
        if ($dep.find('option').filter(function() { return $(this).val() === targetUpper; }).length === 0) {
            $dep.append(new Option(targetUpper, targetUpper, true, true));
        }
        $dep.val(targetUpper).trigger('change.select2');
        let orgId = $dep.find('option:selected').attr('data-id') || (match ? match.org_id : '');
        cargarServiciosPorDepartamentoPersonal(orgId, '');
        $('#pers_unidad_organica').val(targetUpper);
    }
}

function exportarResumenOrganicoCSV() {
    let rows = [];
    $('#tabla_resumen_organico tr').each(function() {
        let cols = [];
        $(this).find('th, td').each(function() {
            cols.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
        });
        if (cols.length) rows.push(cols.join(','));
    });
    if (rows.length <= 1) {
        Swal.fire('Atención', 'No hay datos en el resumen orgánico para exportar.', 'info');
        return;
    }
    let blob = new Blob(["\uFEFF" + rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
    let link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Resumen_Organico_Personal_HSJL.csv';
    link.click();
}