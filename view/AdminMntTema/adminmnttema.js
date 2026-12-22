var usu_id = $('#usu_idx').val();

// ==========================================
// VARIABLES GLOBALES (Motor Nativo)
// ==========================================
let tableDataLocal = [];     
let tableDataFiltered = [];  
let tableDataServir = []; 

let isUpdatingFromProgram = false;

// Paginación Tabla Principal
let currentPage = 1;
let currentLimit = 10;
let currentSortColumn = -1; 
let isAscending = true;

// Paginación Tabla SERVIR
let currentPageServir = 1;
let currentLimitServir = 10;

let tem_id_global = null; 
let detDataLocal = []; 

function init() {
    $("#tema_form").on("submit", function(e) { guardaryeditar(e); });
    $("#form_servir").on("submit", function(e) { guardarFichaServir(e); });
}

// ==========================================
// INICIALIZACIÓN Y EVENTOS
// ==========================================
$(document).ready(function() {
    $('#filtro_year, #filtro_unidad, #filtro_tipo_capa, #filtro_tipo_accion, #filtro_modalidad, #filtro_fase').select2({ width: '100%' });
    $('#tipo_capacitacion, #tipo_accion, #modalidad, #prioridad, #fase_estado').select2({ dropdownParent: $('#modalmantenimiento .modal-body'), width: '100%' });

    $('#tabVistasContent .tab-pane').not('#grilla').removeClass('show active').css('display', 'none');
    $('#grilla').addClass('show active').css('display', 'block');

    $('#tabVistas a[data-toggle="tab"]').on('click', function (e) {
        e.preventDefault();
        let target = $(this).attr('href');

        $('#tabVistas .nav-link').removeClass('active').attr('aria-selected', 'false');
        $(this).addClass('active').attr('aria-selected', 'true');

        $('#tabVistasContent .tab-pane').removeClass('show active').css('display', 'none');
        $(target).addClass('show active').css('display', 'block');

        if (target === '#gantt' && typeof gantt !== 'undefined') {
            setTimeout(function() {
                renderizarGantt();
                gantt.setSizes();
                gantt.render();
            }, 120);
        }
    });

    $('#asistentes_reales, #resultados_esperados, #conclusiones').on('input', function() {
        if ($(this).val().trim() !== '') {
            if ($('#fase_estado').val() === 'PLANIFICADO') {
                $('#fase_estado').val('CONCLUIDO').trigger('change');
            }
        }
    });

    cargarTablaPersonalizada();
    configurarCabecerasOrdenables();

    $('#custom_search').on('keyup', function() { aplicarFiltrosLocales(); });
    $('#filtro_year, #filtro_unidad, #filtro_tipo_capa, #filtro_tipo_accion, #filtro_modalidad, #filtro_fase').on('change', function() { aplicarFiltrosLocales(); });

    $('#custom_limit').change(function() { currentLimit = parseInt($(this).val()); currentPage = 1; renderizarTabla(); });
    $('#btnPagePrev').click(function() { if (currentPage > 1) { currentPage--; renderizarTabla(); } });
    $('#btnPageNext').click(function() { 
        let totalPages = Math.ceil(tableDataFiltered.length / currentLimit) || 1;
        if (currentPage < totalPages) { currentPage++; renderizarTabla(); } 
    });
    $('#btnExportarExcel').click(function() { exportarTablaAExcel(); });

    $('#servir_limit').change(function() { currentLimitServir = parseInt($(this).val()); currentPageServir = 1; renderizarTablaServir(); });
    $('#btnServirPagePrev').click(function() { if (currentPageServir > 1) { currentPageServir--; renderizarTablaServir(); } });
    $('#btnServirPageNext').click(function() { 
        let totalPages = Math.ceil(tableDataServir.length / currentLimitServir) || 1;
        if (currentPageServir < totalPages) { currentPageServir++; renderizarTablaServir(); } 
    });
    $('#btnExportarServir').click(function() {
        let anio = $('#filtro_year').val() || new Date().getFullYear();
        window.open(`../../controller/tema.php?op=exportar_matriz_servir&anio=${anio}`, '_blank');
    });

    $('.btn-gantt-zoom').click(function() {
        $('.btn-gantt-zoom').removeClass('active');
        $(this).addClass('active');
        let viewMode = $(this).data('mode');
        if (typeof gantt !== 'undefined') {
            gantt.ext.zoom.setLevel(viewMode);
        }
    });

    $('#btn_fullscreen_gantt').on('click', function() {
        $('#gantt_wrapper').addClass('gantt-fullscreen-mode');
        $('#btn_close_fullscreen').fadeIn(); 
        if(typeof gantt !== 'undefined') gantt.render();
    });

    $('#btn_close_fullscreen').on('click', function() {
        $('#gantt_wrapper').removeClass('gantt-fullscreen-mode');
        $(this).fadeOut(); 
        if(typeof gantt !== 'undefined') gantt.render();
    });
});

// ==========================================
// MOTOR DE LA TABLA Y FILTROS
// ==========================================
function cargarTablaPersonalizada() {
    let theadCols = $('#tema_data_custom thead th').length;
    $('#tbody_tema_data').html(`<tr><td colspan="${theadCols}" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando portafolio del PDP...</td></tr>`);
    
    $.ajax({
        url: "../../controller/tema.php?op=listar", 
        type: "post", 
        dataType: "json",
        success: function(response) {
            tableDataLocal = response.aaData || [];
            let selectDep = $('#filtro_unidad');
            let valorActual = selectDep.val(); 
            selectDep.empty().append('<option value="">Todos los departamentos</option>');
            
            let listaDepartamentos = tableDataLocal.map(row => {
                let textoOriginal = limpiarTextoHTML(row[2], true);
                return textoOriginal.normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim().toUpperCase();
            });

            let depsUnicos = [...new Set(listaDepartamentos)].filter(d => d !== '' && d !== 'NO ASIGNADA').sort();
            
            depsUnicos.forEach(d => { 
                let selected = (d === valorActual) ? 'selected' : '';
                selectDep.append(`<option value="${d}" ${selected}>${d}</option>`); 
            });

            aplicarFiltrosLocales(); 
        },
        error: function(xhr) {
            // DETECTOR DE ERRORES: Si la BD colapsa, te avisará aquí.
            console.error("Error del Servidor:", xhr.responseText);
            $('#tbody_tema_data').html(`<tr><td colspan="${theadCols}" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2 d-block fa-2x mb-2"></i> Error Interno: Verifique que la columna 'tem_ds' exista en su Base de Datos.</td></tr>`);
        }
    });
}

function limpiarTextoHTML(htmlContent, raw = false) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = htmlContent || "";
    let texto = (tmp.textContent || tmp.innerText || "");
    if (raw) return texto.trim();
    return texto.toLowerCase().trim().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

function aplicarFiltrosLocales() {
    let fSearch    = $('#custom_search').val() ? limpiarTextoHTML($('#custom_search').val()) : "";
    let fFase      = $('#filtro_fase').val() ? $('#filtro_fase').val().toLowerCase() : "";
    let fModalidad = $('#filtro_modalidad').val() ? $('#filtro_modalidad').val().toLowerCase() : "";
    let fYear      = $('#filtro_year').val() ? $('#filtro_year').val() : "";
    let fDep       = $('#filtro_unidad').val() ? $('#filtro_unidad').val().toLowerCase() : "";

    tableDataFiltered = tableDataLocal.filter(row => {
        let cellUnidad    = limpiarTextoHTML(row[2]);
        let cellModalidad = limpiarTextoHTML(row[3]);
        let cellEstado    = limpiarTextoHTML(row[6]); // ÍNDICE CORREGIDO: Fase está en 6
        let cellAnioReal  = row[8] ? limpiarTextoHTML(row[8]) : "";

        let matchFase      = fFase === "" || cellEstado.includes(fFase);
        let matchModalidad = fModalidad === "" || cellModalidad.includes(fModalidad);
        let matchDep       = fDep === "" || cellUnidad.includes(fDep);
        let matchYear      = fYear === "" || cellAnioReal === fYear;
        let rowFullText = row.map(cell => limpiarTextoHTML(cell)).join(" "); 
        let matchSearch = fSearch === "" || rowFullText.includes(fSearch);

        return matchFase && matchModalidad && matchYear && matchDep && matchSearch;
    });

    if (currentSortColumn !== -1) {
        tableDataFiltered.sort((a, b) => {
            let valA = limpiarTextoHTML(a[currentSortColumn]), valB = limpiarTextoHTML(b[currentSortColumn]);
            let numA = parseFloat(valA), numB = parseFloat(valB);
            if (!isNaN(numA) && !isNaN(numB)) return isAscending ? numA - numB : numB - numA;
            return isAscending ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });
    }

    tableDataServir = tableDataFiltered.filter(row => {
        let filaCompleta = row.join(" ").toUpperCase();
        return filaCompleta.includes('CONCLUIDO');
    });

    currentPage = 1; 
    currentPageServir = 1;
    renderizarTabla();
    renderizarTablaServir();
    if ($('#gantt').hasClass('active') || $('#gantt').hasClass('show')) {
        renderizarGantt();
    }
}

function renderizarTabla() {
    let tbody = $('#tbody_tema_data');
    let theadCols = $('#tema_data_custom thead th').length;
    tbody.empty();

    if (tableDataFiltered.length === 0) {
        tbody.append(`<tr><td colspan="${theadCols}" class="text-center text-muted py-4"><i class="fa fa-folder-open-o fa-2x mb-2 d-block"></i> No se encontraron temas con esos criterios.</td></tr>`);
        actualizarControlesPaginacion();
        return;
    }

    let startIndex = (currentPage - 1) * currentLimit, endIndex = startIndex + currentLimit;
    let paginatedData = tableDataFiltered.slice(startIndex, endIndex);

    paginatedData.forEach(row => {
        let tr = $('<tr>');
        for (let index = 0; index < theadCols; index++) {
            let cell = row[index];
            if (index === 0) tr.append(`<td class="font-weight-bold text-center">${cell}</td>`);
            else if (index === 1) tr.append(`<td><span class="text-truncate-custom" title="${limpiarTextoHTML(cell, true)}">${cell}</span></td>`);
            else if (index === theadCols - 1) tr.append(`<td class="text-center">${cell}</td>`);
            else tr.append(`<td class="align-middle text-center">${cell}</td>`); 
        }
        tbody.append(tr);
    });
    actualizarControlesPaginacion();
}

function renderizarTablaServir() {
    let tbody = $('#tbody_tema_servir');
    tbody.empty();

    if (tableDataServir.length === 0) {
        tbody.append(`<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-info-circle fa-2x mb-2 d-block"></i> No hay capacitaciones concluidas con los filtros actuales.</td></tr>`);
        actualizarPaginacionServir();
        return;
    }

    let startIndex = (currentPageServir - 1) * currentLimitServir;
    let endIndex = startIndex + currentLimitServir;
    let paginatedData = tableDataServir.slice(startIndex, endIndex);

    paginatedData.forEach(row => {
        // ÍNDICE CORREGIDO: El botón de editar está en la posición 7
        let accionHtml = row[7] || "";
        let tem_id_match = accionHtml.match(/editar\((\d+)\)/);
        let tem_id = tem_id_match ? tem_id_match[1] : '';

        let tr = $('<tr>');
        tr.append(`<td class="font-weight-bold text-center">${row[0]}</td>`);
        tr.append(`<td><span class="text-truncate-custom" title="${limpiarTextoHTML(row[1], true)}">${row[1]}</span></td>`);
        tr.append(`<td>${row[2]}</td>`);
        tr.append(`<td class="text-center">${row[4] ? limpiarTextoHTML(row[4], true) : 'Sin fecha'}</td>`);
        tr.append(`<td class="text-center"><span class="badge badge-success px-2 py-1">CONCLUIDO</span></td>`);
        tr.append(`<td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-info font-weight-bold shadow-sm rounded-pill" onclick="abrirModalServir(${tem_id})">
                <i class="fa fa-pencil-square-o"></i> Llenar Ficha
            </button>
        </td>`);
        tbody.append(tr);
    });
    actualizarPaginacionServir();
}

function configurarCabecerasOrdenables() {
    let theadRow = $('#tema_data_custom thead tr');
    let totalCols = theadRow.find('th').length;
    
    theadRow.find('th').each(function(index) {
        if (index < totalCols - 1) { 
            let th = $(this);
            th.css({ 'cursor': 'pointer', 'user-select': 'none' });
            th.append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');
            th.on('click', function() {
                isAscending = (currentSortColumn === index) ? !isAscending : true;
                currentSortColumn = index;
                theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
                theadRow.find('th').each(function(i) { if (i < totalCols - 1 && i !== index) $(this).append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>'); });
                th.append(isAscending ? ' <i class="fa fa-sort-asc text-primary ml-1" style="font-size: 1em;"></i>' : ' <i class="fa fa-sort-desc text-primary ml-1" style="font-size: 1em;"></i>');
                aplicarFiltrosLocales();
            });
        }
    });
}

function actualizarControlesPaginacion() {
    let totalRecords = tableDataFiltered.length;
    let totalPages = Math.ceil(totalRecords / currentLimit) || 1;
    $('#custom_page_indicator').text(`Página ${currentPage} de ${totalPages}`);
    let startRec = totalRecords === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    let endRec = Math.min(currentPage * currentLimit, totalRecords);
    $('#custom_pagination_info').text(`Mostrando ${startRec} al ${endRec} de ${totalRecords} registros`);
    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage === totalPages || totalRecords === 0);
}

function actualizarPaginacionServir() {
    let totalRecords = tableDataServir.length;
    let totalPages = Math.ceil(totalRecords / currentLimitServir) || 1;
    $('#servir_page_indicator').text(`Página ${currentPageServir} de ${totalPages}`);
    let startRec = totalRecords === 0 ? 0 : ((currentPageServir - 1) * currentLimitServir) + 1;
    let endRec = Math.min(currentPageServir * currentLimitServir, totalRecords);
    $('#servir_pagination_info').text(`Mostrando ${startRec} al ${endRec} de ${totalRecords} concluidos`);
    $('#btnServirPagePrev').prop('disabled', currentPageServir === 1);
    $('#btnServirPageNext').prop('disabled', currentPageServir === totalPages || totalRecords === 0);
}

// ==========================================
// FUNCIONES DE GUARDADO Y EDICIÓN
// ==========================================
function editar(tem_id) {
    $('#tema_form')[0].reset();
    $('.nav-tabs-custom a[href="#f1"]').tab('show'); 
    
    $.post("../../controller/tema.php?op=mostrar", { tem_id: tem_id }, function (data) {
        data = JSON.parse(data);
        $('#tem_id').val(data.tem_id);
        tem_id_global = data.tem_id; 
        
        isUpdatingFromProgram = true;

        $('#tem_nom').val(data.tem_nom);
        $('#unidad_organica').val(data.unidad_organica);
        $('#materia_servir').val(data.materia_servir);
        $('#publico_objetivo').val(data.publico_objetivo);
        $('#puesto_dirigido').val(data.puesto_dirigido);
        $('#tipo_capacitacion').val(data.tipo_capacitacion).trigger('change');
        $('#tipo_accion').val(data.tipo_accion).trigger('change');
        $('#modalidad').val(data.modalidad).trigger('change');
        $('#prioridad').val(data.prioridad).trigger('change');
        
        $('#fecha_inicio').val(data.fecha_inicio);
        $('#fecha_fin').val(data.fecha_fin);
        $('#hora_inicio').val(data.hora_inicio);
        $('#hora_fin').val(data.hora_fin);
        $('#tem_ds').val(data.tem_ds || '');
        
        $('#duracion_horas').val(data.duracion_horas);
        $('#asistentes_planificados').val(data.asistentes_planificados);
        $('#presupuesto_total').val(data.presupuesto_total);
        $('#lugar_ejecucion').val(data.lugar_ejecucion);
        $('#ente_ejecutor').val(data.ente_ejecutor);
        $('#req_logistica').val(data.req_logistica);

        $('#eval_reaccion').prop('checked', data.eval_reaccion == 1);
        $('#eval_aprendizaje').prop('checked', data.eval_aprendizaje == 1);
        $('#eval_aplicacion').prop('checked', data.eval_aplicacion == 1);
        $('#eval_impacto').prop('checked', data.eval_impacto == 1);

        $('#fase_estado').val(data.fase_estado ? data.fase_estado : 'PLANIFICADO').trigger('change');
        $('#ponente_nombre').val(data.ponente_nombre);
        $('#ponente_doc').val(data.ponente_doc);
        $('#asistentes_reales').val(data.asistentes_reales);
        $('#resultados_esperados').val(data.resultados_esperados);
        $('#conclusiones').val(data.conclusiones);
        $('#recomendaciones').val(data.recomendaciones);

        // TRADUCTOR INTELIGENTE DE FECHAS
        $('#tbody_sesiones').empty();
        let ds = data.tem_ds || '';
        let fechasGeneradas = [];

        if(ds.trim() !== '') {
            let cleanDs = ds.replace(/ y /g, ',').split(',');
            cleanDs.forEach(f => {
                let fTrim = f.trim(); 
                if(fTrim.length === 10 && fTrim.includes('/')) {
                    let parts = fTrim.split('/');
                    if(parts.length === 3) {
                        fechasGeneradas.push(`${parts[2]}-${parts[1]}-${parts[0]}`); 
                    }
                }
            });
        }

        let hInit = data.hora_inicio || '';
        let hFin = data.hora_fin || '';

        if (fechasGeneradas.length > 0) {
            fechasGeneradas.forEach(f => agregarFilaSesion(f, hInit, hFin));
        } else {
            let fInit = (data.fecha_inicio && data.fecha_inicio !== '0000-00-00') ? data.fecha_inicio : '';
            agregarFilaSesion(fInit, hInit, hFin);
        }

        $('#modalmantenimiento').modal('show');
        setTimeout(() => { isUpdatingFromProgram = false; }, 500);
    });
}

function guardaryeditar(e) {
    e.preventDefault();
    calcularResumenSesiones(); 
    
    var formData = new FormData($("#tema_form")[0]);
    if(!$('#eval_reaccion').is(':checked')) formData.append('eval_reaccion', 0);
    if(!$('#eval_aprendizaje').is(':checked')) formData.append('eval_aprendizaje', 0);
    if(!$('#eval_aplicacion').is(':checked')) formData.append('eval_aplicacion', 0);
    if(!$('#eval_impacto').is(':checked')) formData.append('eval_impacto', 0);

    $.ajax({
        url: "../../controller/tema.php?op=guardaryeditar",
        type: "POST", data: formData, contentType: false, processData: false,
        success: function(data) {
            cargarTablaPersonalizada();
            $('#modalmantenimiento').modal('hide');
            Swal.fire({ title: '¡Guardado!', text: 'La información se actualizó correctamente.', icon: 'success', confirmButtonColor: '#10b981' });
        }
    });
}

function abrirModalServir(tem_id) {
    $('#form_servir')[0].reset();
    $('#servir_tem_id').val(tem_id);

    $.post("../../controller/tema.php?op=mostrar_servir", { tem_id: tem_id }, function (data) {
        try {
            if (data && data.trim() !== "" && data.trim() !== "[]") {
                let d = JSON.parse(data);
                $('#servir_horas_fuera').val(d.horas_fuera_jornada || 0);
                $('#servir_modificacion').val(d.modificacion_pdp || 'NO');
                $('#servir_nro_acta').val(d.nro_informe_acta || '');
                $('#servir_prov_sector').val(d.prov_sector || '');
                $('#servir_prov_ruc').val(d.prov_ruc || '');
                $('#servir_prov_nombre').val(d.prov_nombre || '');
                $('#servir_fin_exclusivo').val(d.financiamiento_exclusivo || 'SÍ');
                $('#servir_monto_cofinanciado').val(d.monto_cofinanciado || '0.00');
                $('#servir_entidad_cofinancia').val(d.cofinanciamiento_entidad || '');
            }
        } catch (e) { console.warn("No se pudieron parsear los datos previos."); }
        $('#modalServir').modal('show');
    });
}

function guardarFichaServir(e) {
    e.preventDefault();
    var formData = new FormData($("#form_servir")[0]);
    $.ajax({
        url: "../../controller/tema.php?op=guardar_servir",
        type: "POST", data: formData, contentType: false, processData: false,
        success: function(data) {
            $('#modalServir').modal('hide');
            Swal.fire({ title: '¡Ficha Guardada!', text: 'Los datos para la matriz de SERVIR se actualizaron.', icon: 'success', confirmButtonColor: '#0dcaf0' });
        }
    });
}

// ==========================================
// DIAGRAMA DE GANTT (DHTMLX)
// ==========================================
function renderizarGantt() {
    if (typeof gantt === 'undefined') return;
    let tasksData = [];
    tableDataFiltered.forEach((row, idx) => {
        let codigoPDP = limpiarTextoHTML(row[0], true) || ('TEMA-' + (idx + 1));
        let temaNombre = limpiarTextoHTML(row[1], true);
        let estadoStr = limpiarTextoHTML(row[6], true).toUpperCase();
        let modalidadStr = limpiarTextoHTML(row[3], true);
        
        // ÍNDICES CORREGIDOS PARA LEER FECHA INICIO Y FIN (Ocultas en la posición 9 y 10)
        let f_inicio = row[9] ? limpiarTextoHTML(row[9], true).trim() : ""; 
        let f_fin    = row[10] ? limpiarTextoHTML(row[10], true).trim() : "";
        if (f_inicio && f_inicio !== "0000-00-00" && (!f_fin || f_fin === "0000-00-00")) {
            f_fin = f_inicio;
        }

        if (f_inicio && f_inicio !== "0000-00-00" && f_fin && f_fin !== "0000-00-00") {
            let date1 = new Date(f_inicio + "T00:00:00");
            let date2 = new Date(f_fin + "T00:00:00");
            let durationDays = Math.max(1, Math.round((date2 - date1) / (1000 * 60 * 60 * 24)) + 1);
            if (isNaN(durationDays)) durationDays = 1;

            let colorHex = '#f59e0b'; let progressVal = 0.2; 
            if (estadoStr.includes('CONCLUIDO')) { colorHex = '#10b981'; progressVal = 1; } 
            else if (estadoStr.includes('CANCELADO')) { colorHex = '#ef4444'; progressVal = 0; }
            
            tasksData.push({
                id: 'G-' + idx + '-' + codigoPDP,
                codigo_pdp: codigoPDP,
                text: temaNombre,
                start_date: f_inicio,
                duration: durationDays,
                progress: progressVal,
                color: colorHex,
                estado_txt: estadoStr,
                mod_txt: modalidadStr
            });
        }
    });

    if (tasksData.length === 0) {
        $('.gantt-container-custom').hide(); $('#gantt_empty').show(); return;
    } else {
        $('#gantt_empty').hide(); $('.gantt-container-custom').show();
    }

    tasksData.sort((a, b) => new Date(a.start_date) - new Date(b.start_date));

    if (gantt.i18n && typeof gantt.i18n.setLocale === 'function') {
        gantt.i18n.setLocale("es");
    }

    gantt.config.readonly = true; 
    gantt.config.date_format = "%Y-%m-%d"; 
    gantt.config.row_height = 42; 
    gantt.config.bar_height = 24; 
    gantt.config.min_column_width = 40;
    gantt.config.autofit = false; 
    gantt.config.grid_width = 540; 
    gantt.config.grid_resize = true; 
    gantt.config.font_family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif';

    gantt.config.columns = [
        { name: "codigo_pdp", label: "CÓDIGO", width: 95, align: "center", template: function(task) { return `<span style="color: #64748b; font-weight: 700; font-size: 11px;">${task.codigo_pdp || ''}</span>`; } },
        { name: "text", label: "TEMA DE CAPACITACIÓN", width: "*", tree: true }, 
        { name: "start_date", label: "INICIO", align: "center", width: 85, template: function(task) {
            let formatFunc = gantt.date.date_to_str("%d/%m/%Y");
            return `<span style="font-size: 11px; color:#475569;">${formatFunc(task.start_date)}</span>`;
        } },
        { name: "duration", label: "DÍAS", align: "center", width: 50, template: function(task) { return `<span style="font-size: 11px; font-weight:bold;">${task.duration}</span>`; } },
        { name: "estado_txt", label: "ESTADO", width: 95, align: "center", template: function(task) {
                let badgeClass = 'gantt-badge-plan';
                if(task.estado_txt.includes('CONCLUIDO')) badgeClass = 'gantt-badge-conc';
                if(task.estado_txt.includes('CANCELADO')) badgeClass = 'gantt-badge-canc';
                return `<span class='gantt-badge ${badgeClass}' style="font-size: 10px; padding: 2px 6px;">${task.estado_txt}</span>`;
            }
        }
    ];

    gantt.templates.rightside_text = function(start, end, task){ return `<span style="font-size: 11px; color: #475569; font-weight: 600; margin-left: 8px;"><i class="fa fa-desktop"></i> ${task.mod_txt}</span>`; };
    gantt.templates.task_text = function(start, end, task){ return `<span style="font-size: 11px; font-weight: 700; padding: 0 8px;">${task.text}</span>`; };

    gantt.plugins({ tooltip: true });
    gantt.templates.tooltip_text = function(start, end, task){
        let formatFunc = gantt.date.date_to_str("%d de %M, %Y");
        return `<div style="padding: 12px; min-width: 250px; background-color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15); border-radius: 8px;">
                    <h6 style="color:#005c97; font-weight:900; margin-bottom:10px; border-bottom:1px solid #e2e8f0; padding-bottom:5px;">${task.codigo_pdp}</h6>
                    <p style="margin-bottom: 6px; font-size:12px;"><strong>Capacitación:</strong> <span style="color:#334155;">${task.text}</span></p>
                    <p style="margin-bottom: 6px; font-size:12px;"><strong>Modalidad:</strong> <span style="color:#334155;">${task.mod_txt}</span></p>
                    <p style="margin-bottom: 6px; font-size:12px;"><strong>Ejecución:</strong> <span style="color:#334155;">Del ${formatFunc(start)} al ${formatFunc(end)}</span> <span style="color:#64748b;">(${task.duration} días)</span></p>
                    <p style="margin-bottom: 0px; font-size:12px;"><strong>Estado Actual:</strong> <span style="color:${task.color}; font-weight:bold;">${task.estado_txt}</span></p>
                </div>`;
    };

    var zoomConfig = {
        levels: [
            { name: "Day", scale_height: 50, min_column_width: 70, scales: [{ unit: "month", step: 1, format: "%F %Y" }, { unit: "day", step: 1, format: "%d %M" }] },
            { name: "Week", scale_height: 50, min_column_width: 50, scales: [{ unit: "month", step: 1, format: "%F %Y" }, { unit: "week", step: 1, format: "Sem. %W" }] },
            { name: "Month", scale_height: 50, min_column_width: 120, scales: [{ unit: "year", step: 1, format: "%Y" }, { unit: "month", step: 1, format: "%M" }] }
        ]
    };
    gantt.ext.zoom.init(zoomConfig);
    let currentMode = $('.btn-gantt-zoom.active').data('mode') || 'Month'; 
    gantt.ext.zoom.setLevel(currentMode);
    
    $('#gantt_here').css({ width: '100%', height: '540px', minHeight: '540px' });
    gantt.init("gantt_here");
    gantt.clearAll(); 
    gantt.parse({ data: tasksData });
    gantt.setSizes();
    gantt.render();
}

function exportarTablaAExcel() {
    if (tableDataFiltered.length === 0) return Swal.fire('Atención', 'No hay datos en pantalla para exportar.', 'warning');
    let csvContent = "data:text/csv;charset=utf-8,\uFEFF"; 
    let headers = ["Código PDP", "Tema de Capacitación", "Unidad Orgánica", "Modalidad", "Fechas Específicas", "Horario", "Fase / Estado"];
    csvContent += headers.join(";") + "\r\n";
    tableDataFiltered.forEach(rowArray => {
        let rowStr = rowArray.map((cell, index) => {
            if (index > 6) return null; // Ignoramos los datos ocultos del final (IDs, fechas ISO, etc)
            let cleanText = limpiarTextoHTML(cell, true);
            return `"${cleanText.replace(/"/g, '""')}"`;
        }).filter(val => val !== null).join(";");
        csvContent += rowStr + "\r\n";
    });
    let link = document.createElement("a");
    link.href = encodeURI(csvContent);
    link.download = "Portafolio_PDP_Capacitaciones.csv";
    link.click();
}

// ========================================================
// MOTOR DE CRONOGRAMA DINÁMICO (SESIONES MULTIPLES)
// ========================================================
function agregarFilaSesion(fecha = '', hInicio = '', hFin = '') {
    let filaHtml = `
        <tr class="border-bottom fila-sesion">
            <td class="p-2"><input type="date" class="form-control form-control-sm sesion-fecha border-secondary" value="${fecha}" onchange="calcularResumenSesiones()" required></td>
            <td class="p-2"><input type="time" class="form-control form-control-sm sesion-inicio border-secondary" value="${hInicio}" onchange="calcularResumenSesiones()" required></td>
            <td class="p-2"><input type="time" class="form-control form-control-sm sesion-fin border-secondary" value="${hFin}" onchange="calcularResumenSesiones()" required></td>
            <td class="p-2 text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-circle" onclick="eliminarFilaSesion(this)"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
    `;
    $('#tbody_sesiones').append(filaHtml);
    calcularResumenSesiones();
}

function eliminarFilaSesion(btn) {
    $(btn).closest('tr').remove();
    calcularResumenSesiones();
}

function calcularResumenSesiones() {
    // Bloqueamos el recálculo inicial al abrir el modal para no sobreescribir
    if (isUpdatingFromProgram) return; 

    let fechasObj = [];
    let arrayFechasStr = [];
    let totalMinutos = 0;
    let primeraHora = "";
    let ultimaHora = "";

    $('#tbody_sesiones tr').each(function() {
        let f = $(this).find('.sesion-fecha').val();
        let hi = $(this).find('.sesion-inicio').val();
        let hf = $(this).find('.sesion-fin').val();

        // 1. MAPEO DE FECHAS SEGURO
        if (f && f.trim() !== "") {
            let isoDate = f;
            if (f.includes('/')) {
                let p = f.split('/');
                isoDate = `${p[2]}-${p[1]}-${p[0]}`; 
            }
            
            let d = new Date(isoDate + 'T00:00:00');
            if (!isNaN(d.getTime())) {
                fechasObj.push(d.getTime());
            }

            let strF = f;
            if (f.includes('-')) {
                let p = f.split('-');
                strF = `${p[2]}/${p[1]}/${p[0]}`;
            }
            if (!arrayFechasStr.includes(strF)) {
                arrayFechasStr.push(strF);
            }
        }

        // 2. EXTRACCIÓN MATEMÁTICA DE HORAS (Soporte Universal)
        if (hi && hf && hi.trim() !== "" && hf.trim() !== "") {
            
            let parseTime = function(t) {
                let m = t.match(/\d+/g);
                if (!m || m.length < 2) return 0; 
                
                let h = parseInt(m[0], 10);
                let min = parseInt(m[1], 10);
                
                let textoHora = t.toLowerCase();
                // Usamos indexOf por máxima compatibilidad en vez de includes
                if (textoHora.indexOf('p') !== -1 && h < 12) h += 12;
                if (textoHora.indexOf('a') !== -1 && h === 12) h = 0;
                
                return (h * 60) + min; 
            };

            let minInicio = parseTime(hi);
            let minFin = parseTime(hf);
            
            let diff = minFin - minInicio;
            
            if (diff < 0 && minFin > 0) {
                diff += 1440; 
            } else if (diff < 0) {
                diff = 0; 
            }
            
            totalMinutos += diff;

            if (primeraHora === "") primeraHora = hi;
            ultimaHora = hf;
        }
    });

    // 3. EMPAQUETADO FINAL HACIA LA BASE DE DATOS
    if (fechasObj.length > 0) {
        // USANDO APPLY PARA COMPATIBILIDAD MÁXIMA (Previene el colapso al haber 2 o más fechas)
        let minTimestamp = Math.min.apply(null, fechasObj);
        let maxTimestamp = Math.max.apply(null, fechasObj);
        
        let minDate = new Date(minTimestamp);
        let maxDate = new Date(maxTimestamp);
        
        let formatISO = function(date) {
            let y = date.getFullYear();
            let m = String(date.getMonth() + 1).padStart(2, '0');
            let d = String(date.getDate()).padStart(2, '0');
            return y + '-' + m + '-' + d;
        };
        
        $('#fecha_inicio').val(formatISO(minDate));
        $('#fecha_fin').val(formatISO(maxDate));
        $('#hora_inicio').val(primeraHora);
        $('#hora_fin').val(ultimaHora);
        
        let textoConstancia = arrayFechasStr.length > 1 
            ? arrayFechasStr.slice(0, -1).join(', ') + ' y ' + arrayFechasStr[arrayFechasStr.length - 1] 
            : arrayFechasStr[0] || "";
            
        $('#tem_ds').val(textoConstancia);
    } else {
        $('#fecha_inicio').val('');
        $('#fecha_fin').val('');
        $('#hora_inicio').val('');
        $('#hora_fin').val('');
        $('#tem_ds').val('');
    }

    // 4. IMPRESIÓN DEL TOTAL EN PANTALLA
    let totalHoras = totalMinutos / 60;
    $('#duracion_horas').val(totalHoras > 0 ? totalHoras.toFixed(2) : '0.00');
}

init();