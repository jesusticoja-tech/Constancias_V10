var usu_id = $('#usu_idx').val();

// ==========================================
// VARIABLES GLOBALES (PDP)
// ==========================================
let pdpDataLocal = [];     
let pdpDataFiltered = [];  
let currentPage = 1;
let currentLimit = 10;
let currentSortColumn = -1; 
let isAscending = true;

// ==========================================
// VARIABLES GLOBALES (PARTICIPANTES)
// ==========================================
let partDataLocal = [];
let partDataFiltered = [];
let partCurrentPage = 1;
let partCurrentLimit = 10;
let partSortColumn = -1;
let partIsAscending = true;

// Diccionario de Meses
const nombresMesesArray = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

// ==========================================
// VARIABLES GLOBALES PARA CHART.JS
// ==========================================
let cInstCondicion = null;
let cInstGrupo = null;
let cInstCargo = null;
let cInstGrupoOcupacional = null;

// ==========================================
// INICIALIZACIÓN
// ==========================================
$(document).ready(function() {
    $('#tipo_capacitacion, #tipo_accion_formacion, #prioridad, #nivel_evaluacion, #modalidad, #anio').select2({
        dropdownParent: $('#modalmantenimiento'), width: '100%'
    });
    $('#pdp_dep_select').select2({
        dropdownParent: $('#modalmantenimiento'), width: '100%', tags: true,
        placeholder: 'SELECCIONE DEPARTAMENTO / UNIDAD'
    });
    $('#pdp_serv_select').select2({
        dropdownParent: $('#modalmantenimiento'), width: '100%', tags: true,
        placeholder: 'SELECCIONE SERVICIO (OPCIONAL)'
    });
    cargarDepartamentosPDP();

    $('#pdp_dep_select').on('change', function() {
        let orgId = $(this).find('option:selected').attr('data-id') || '';
        let depVal = ($(this).val() || '').toUpperCase().trim();
        cargarServiciosPorDepartamentoPDP(orgId, '');
        $('#organo_unidad').val(depVal);
    });

    $('#pdp_serv_select').on('change', function() {
        sincronizarUnidadPDP();
    });

    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        let tgt = $(e.target).attr('href');
        if (tgt === '#dashboard' || tgt === '#resumen') {
            setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 80);
        }
    });

    $("#pdp_form").on("submit", function(e) { guardaryeditar(e); });
    
    // 1. CARGAMOS LAS BASES DE DATOS AL INICIAR
    cargarTablaPdp();
    cargarTablaParticipantesGlobal();
    
    configurarCabecerasOrdenables();
    configurarCabecerasParticipantes();

    // Eventos de los filtros avanzados (GOBIERNAN PDP, BALANCE Y AHORA MESES)
    $('#custom_search').on('input', function() { aplicarFiltrosLocales(); });
    $('#filtro_anio, #filtro_departamento, #filtro_mes, #filtro_tipo_accion, #filtro_modalidad, #filtro_estado').on('change', function() { 
        aplicarFiltrosLocales(); 
        cargarBalanceEjecucion(); 
    });

    // Eventos del filtro de Tema (GOBIERNAN PARTICIPANTES Y DASHBOARD)
    $('#filtro_tema_part').on('change', function() { aplicarFiltrosParticipantes(); });
    $('#custom_search_part').on('input', function() { aplicarFiltrosParticipantes(); });
    
    $('#custom_limit_part').change(function() { partCurrentLimit = parseInt($(this).val()); partCurrentPage = 1; renderizarTablaParticipantes(); });
    $('#btnPagePrevPart').click(function() { if (partCurrentPage > 1) { partCurrentPage--; renderizarTablaParticipantes(); } });
    $('#btnPageNextPart').click(function() { let tp = Math.ceil(partDataFiltered.length / partCurrentLimit) || 1; if (partCurrentPage < tp) { partCurrentPage++; renderizarTablaParticipantes(); } });
    $('#btnExportarParticipantes').click(function() { exportarParticipantesAExcel(); });

    $('#btnExportarExcel').click(function() { exportarTablaAExcel(); });
    $('#custom_limit').change(function() { currentLimit = parseInt($(this).val()); currentPage = 1; renderizarTabla(); });
    $('#btnPagePrev').click(function() { if (currentPage > 1) { currentPage--; renderizarTabla(); } });
    $('#btnPageNext').click(function() { let tp = Math.ceil(pdpDataFiltered.length / currentLimit) || 1; if (currentPage < tp) { currentPage++; renderizarTabla(); } });
    $('#btnImportar').on('click', function() { $('#modalcarga').modal('show'); });

    // Actualizar Gráficos y Balance cuando se cambia de pestaña
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        if (e.target.id === 'resumen-tab') {
            cargarBalanceEjecucion();
        } else if (e.target.id === 'dashboard-tab') {
            renderizarDashboardResultados();
        }
    });
});

// ==========================================
// UTILIDADES (BLINDADO CONTRA TILDES)
// ==========================================
function limpiarTextoHTML(htmlContent) {
    let tmp = document.createElement("DIV"); tmp.innerHTML = htmlContent || "";
    return (tmp.textContent || tmp.innerText || "").toLowerCase().trim().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

function limpiarTextoHTMLOriginal(htmlContent) {
    let tmp = document.createElement("DIV"); tmp.innerHTML = htmlContent || "";
    return (tmp.textContent || tmp.innerText || "").trim();
}

// ==========================================
// CARGA DINÁMICA DE COMBOS (Departamentos y Meses)
// ==========================================
function poblarComboDepartamentos() {
    let selectDep = $('#filtro_departamento');
    selectDep.empty();
    selectDep.append('<option value="">Todos los departamentos</option>');
    
    let listaDepartamentos = pdpDataLocal.map(row => limpiarTextoHTMLOriginal(row[2]));
    let departamentosUnicos = [...new Set(listaDepartamentos)].filter(dep => dep.trim() !== '').sort();
    
    departamentosUnicos.forEach(dep => { selectDep.append(`<option value="${dep}">${dep}</option>`); });
}

function poblarComboMeses() {
    let selectMes = $('#filtro_mes');
    if(!selectMes.length) return; 

    let valorActual = selectMes.val();
    selectMes.empty().append('<option value="">Todos los meses</option>');

    let mesesEncontrados = new Set();

    partDataLocal.forEach(row => {
        let textoFechas = (row[8] || "") + " " + (row[7] || ""); 
        let regex = /\d{2}\/(\d{2})\/\d{4}/g;
        let match;
        while ((match = regex.exec(textoFechas)) !== null) {
            let numMes = parseInt(match[1], 10);
            if (numMes >= 1 && numMes <= 12) {
                mesesEncontrados.add(numMes);
            }
        }
    });

    let mesesOrdenados = Array.from(mesesEncontrados).sort((a, b) => a - b);

    mesesOrdenados.forEach(num => {
        let nombreMes = nombresMesesArray[num - 1];
        let numStr = num.toString().padStart(2, '0'); 
        let selected = (numStr === valorActual) ? 'selected' : '';
        selectMes.append(`<option value="${numStr}" ${selected}>${nombreMes}</option>`);
    });
}

// ==========================================
// OBTENCIÓN Y RENDERIZADO DE DATOS (PDP)
// ==========================================
function cargarTablaPdp() {
    let colCount = $('#pdp_data thead th').length;
    $('#tbody_pdp_data').html(`<tr><td colspan="${colCount}" class="text-center py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando base de datos PDP...</td></tr>`);
    
    $.ajax({
        url: "../../controller/pdp.php?op=listar", type: "post", dataType: "json",
        success: function(response) { 
            pdpDataLocal = response.aaData || []; 
            poblarComboDepartamentos();
            aplicarFiltrosLocales(); 
            cargarBalanceEjecucion(); 
        },
        error: function() { $('#tbody_pdp_data').html(`<tr><td colspan="${colCount}" class="text-center text-danger py-4">Error de conexión</td></tr>`); }
    });
}

function aplicarFiltrosLocales() {
    let fSearch = $('#custom_search').val().trim().toLowerCase();
    let fAnio = $('#filtro_anio').val();
    let fDep = $('#filtro_departamento').val().trim().toLowerCase();
    let fMes = $('#filtro_mes').val() || ""; 
    let fTipoAcc = $('#filtro_tipo_accion').val().trim().toLowerCase();
    let fModalidad = $('#filtro_modalidad').val().trim().toLowerCase();
    let fEstado = $('#filtro_estado').val().trim().toLowerCase(); 

    let temasDelMes = [];
    if (fMes !== "") {
        let regexMes = new RegExp(`\\d{2}\\/${fMes}\\/\\d{4}`);
        partDataLocal.forEach(p => {
            let fechas = (p[8] || "") + " " + (p[7] || "");
            if (regexMes.test(fechas)) {
                temasDelMes.push(limpiarTextoHTML(p[0]));
            }
        });
    }

    pdpDataFiltered = pdpDataLocal.filter(row => {
        let rowAnio = limpiarTextoHTML(row[1]); 
        let rowDep = limpiarTextoHTML(row[2]);
        let rowTemaAccion = limpiarTextoHTML(row[7]);
        let rowTipoAcc = limpiarTextoHTML(row[9]);
        let rowModalidad = limpiarTextoHTML(row[12]);
        let rowEstado = limpiarTextoHTML(row[16]); 

        let mAnio = (fAnio === "" || rowAnio === fAnio);
        let mDep = (fDep === "" || rowDep === fDep);
        let mTipoAcc = (fTipoAcc === "" || rowTipoAcc === fTipoAcc);
        let mModalidad = (fModalidad === "" || rowModalidad === fModalidad);
        let mEstado = (fEstado === "" || rowEstado === fEstado); 
        let mMes = (fMes === "" || temasDelMes.includes(rowTemaAccion));

        let rowFullText = row.map(cell => limpiarTextoHTML(cell)).join(" ");
        let mSearch = (fSearch === "" || rowFullText.includes(fSearch));

        return mAnio && mDep && mTipoAcc && mModalidad && mEstado && mMes && mSearch;
    });

    if (currentSortColumn !== -1) {
        pdpDataFiltered.sort((a, b) => {
            let valA = limpiarTextoHTML(a[currentSortColumn]), valB = limpiarTextoHTML(b[currentSortColumn]);
            let numA = parseFloat(valA), numB = parseFloat(valB);
            if (!isNaN(numA) && !isNaN(numB)) return isAscending ? numA - numB : numB - numA;
            return isAscending ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });
    }

    currentPage = 1; 
    renderizarTabla();
    renderizarDashboardResultados(); 

    poblarComboTemasParticipantes();
    aplicarFiltrosParticipantes();
}

function renderizarTabla() {
    let tbody = $('#tbody_pdp_data');
    let colCount = $('#pdp_data thead th').length;
    tbody.empty();

    let totalDir = 0, totalInd = 0;
    pdpDataFiltered.forEach(row => {
        totalDir += parseFloat(row[14]) || 0; 
        totalInd += parseFloat(row[15]) || 0; 
    });
    
    $('#lbl_total_dir').text('S/ ' + totalDir.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#lbl_total_ind').text('S/ ' + totalInd.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#lbl_total_gen').text('S/ ' + (totalDir + totalInd).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

    if (pdpDataFiltered.length === 0) {
        tbody.append(`<tr><td colspan="${colCount}" class="text-center text-muted py-4"><i class="fa fa-folder-open-o fa-2x d-block mb-2"></i> No se encontraron registros con esos filtros.</td></tr>`);
        actualizarControlesPaginacion(); return;
    }

    let start = (currentPage - 1) * currentLimit, end = start + currentLimit;
    let paginatedData = pdpDataFiltered.slice(start, end);

    paginatedData.forEach(row => {
        let tr = $('<tr>');
        row.forEach((cell, index) => {
            if (index === 17) { 
                tr.append(`<td class="text-center">${cell}</td>`); 
            } else if (index === 16) { 
                tr.append(`<td class="text-center">${cell}</td>`); 
            } else if (index === 14 || index === 15) { 
                let num = parseFloat(cell) || 0;
                tr.append(`<td>S/ ${num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>`);
            } else if (index === 0) { 
                tr.append(`<td class="font-weight-bold text-center">${cell}</td>`); 
            } else { 
                tr.append(`<td>${cell}</td>`); 
            }
        });
        tbody.append(tr);
    });
    actualizarControlesPaginacion();
}

function actualizarControlesPaginacion() {
    let tRecords = pdpDataFiltered.length;
    let tPages = Math.ceil(tRecords / currentLimit) || 1;
    $('#custom_page_indicator').text(`Página ${currentPage} de ${tPages}`);
    let startRec = tRecords === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    $('#custom_pagination_info').text(`Mostrando ${startRec} al ${Math.min(currentPage * currentLimit, tRecords)} de ${tRecords} registros`);
    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage === tPages || tRecords === 0);
}

function configurarCabecerasOrdenables() {
    let theadRow = $('#pdp_data thead tr');
    let totalCols = theadRow.find('th').length;
    
    theadRow.find('th').each(function(index) {
        if (index < totalCols - 1) { 
            let th = $(this); th.css({ 'cursor': 'pointer', 'user-select': 'none' });
            th.append(' <i class="fa fa-sort text-muted" style="font-size: 0.8em; opacity: 0.5;"></i>');
            th.on('click', function() {
                isAscending = (currentSortColumn === index) ? !isAscending : true; 
                currentSortColumn = index;
                theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
                theadRow.find('th').each(function(i) { if (i < totalCols - 1 && i !== index) $(this).append(' <i class="fa fa-sort text-muted"></i>'); });
                th.append(isAscending ? ' <i class="fa fa-sort-asc text-primary"></i>' : ' <i class="fa fa-sort-desc text-primary"></i>');
                aplicarFiltrosLocales();
            });
        }
    });
}

// =========================================================================
// MÓDULO: TABLA EDITABLE DE BALANCE PRESUPUESTAL (MOTOR EN TIEMPO REAL)
// =========================================================================

function cargarBalanceEjecucion() {
    let anioFiltro = $('#filtro_anio').val() || "TODOS";
    $('#tbody_balance').html('<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Procesando costos...</td></tr>');

    // Consultamos los ajustes guardados en la base de datos
    $.post("../../controller/pdp.php?op=listar_balance", { anio: anioFiltro }, function(data) {
        let ajustesMap = {};
        try {
            let datosBackend = JSON.parse(data);
            datosBackend.forEach(d => { 
                ajustesMap[d.unidad_organica] = parseFloat(d.ajuste) || 0; 
            });
        } catch(e) { }

        let tbody = $('#tbody_balance');
        tbody.empty();

        let agrupar = {};
        let totalPlanificadoGlobal = 0;

        // Construimos el balance BASADO EN LOS FILTROS ACTUALES de la tabla principal
        pdpDataFiltered.forEach(row => {
            let dep = limpiarTextoHTMLOriginal(row[2]) || 'NO ASIGNADO';
            let cDir = parseFloat(row[14]) || 0;
            let cInd = parseFloat(row[15]) || 0;
            let estado = limpiarTextoHTMLOriginal(row[16]) || '';

            // El Planificado suma TODO (Pendientes y Finalizados) que están visibles
            totalPlanificadoGlobal += (cDir + cInd);

            if (!agrupar[dep]) {
                agrupar[dep] = { finalizados: 0, costo_dir: 0, costo_ind: 0 };
            }

            // El Ejecutado suma SOLO lo Finalizado
            if (estado.toUpperCase().includes('FINALIZADO') || estado.toUpperCase().includes('CONCLUIDO')) {
                agrupar[dep].finalizados++;
                agrupar[dep].costo_dir += cDir;
                agrupar[dep].costo_ind += cInd;
            }
        });

        // Guardamos el total planificado en memoria para uso global
        $('#kpi_balance_planificado').data('planificado', totalPlanificadoGlobal);

        if (Object.keys(agrupar).length === 0) {
            tbody.append('<tr><td colspan="6" class="text-center text-muted py-4">No hay datos financieros para los filtros seleccionados.</td></tr>');
            actualizarKpisBalance(0, 0);
            return;
        }

        // Renderizamos la tabla
        for (let dep in agrupar) {
            let d = agrupar[dep];
            let ajusteBD = ajustesMap[dep] || 0;
            
            let colorAjuste = '#475569';
            if(ajusteBD > 0) colorAjuste = '#10b981';
            if(ajusteBD < 0) colorAjuste = '#ef4444';

            let tr = $('<tr>');
            tr.append(`<td class="font-weight-bold" style="font-size: 11px;">${dep}</td>`);
            tr.append(`<td class="text-center"><span class="badge badge-info">${d.finalizados}</span></td>`);
            tr.append(`<td class="text-right text-muted td-dir" data-val="${d.costo_dir}">S/ ${d.costo_dir.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>`);
            tr.append(`<td class="text-right text-muted td-ind" data-val="${d.costo_ind}">S/ ${d.costo_ind.toLocaleString('en-US', {minimumFractionDigits: 2})}</td>`);
            
            tr.append(`
                <td class="text-center" style="vertical-align: middle;">
                    <input type="number" step="0.01" class="form-control form-control-sm text-center font-weight-bold input-ajuste shadow-sm" 
                        value="${ajusteBD.toFixed(2)}" 
                        data-unidad="${dep}" 
                        style="color: ${colorAjuste}; border: 1px dashed #cbd5e1; background-color: #fdfae6; font-size: 11px; height: 28px; max-width: 90px; margin: 0 auto;">
                </td>
            `);

            tr.append(`<td class="text-right font-weight-bold text-success td-total-ejecutado" style="font-size: 12px; vertical-align: middle;">S/ 0.00</td>`);
            tbody.append(tr);
        }

        // EVENTOS EN TIEMPO REAL
        // 1. Al escribir: Recalcula todo instantáneamente
        $('.input-ajuste').on('input', recalcularBalanceGlobal);

        // 2. Al salir (perder el foco): Guarda silenciosamente en la BD
        $('.input-ajuste').on('blur', function() {
            let input = $(this);
            let unidad = input.data('unidad');
            let nuevoAjuste = parseFloat(input.val()) || 0;
            
            input.val(nuevoAjuste.toFixed(2)); 
            input.css('color', nuevoAjuste < 0 ? '#ef4444' : (nuevoAjuste > 0 ? '#10b981' : '#475569'));

            let anioGuardar = anioFiltro === "TODOS" ? new Date().getFullYear() : anioFiltro;

            $.post("../../controller/pdp.php?op=guardar_ajuste", {
                anio: anioGuardar,
                unidad_organica: unidad,
                ajuste: nuevoAjuste
            }, function() {
                const Toast = Swal.mixin({ toast: true, position: 'bottom-end', showConfirmButton: false, timer: 1500 });
                Toast.fire({ icon: 'success', title: 'Presupuesto ajustado' });
            });
        });

        $('.input-ajuste').on('keypress', function(e) {
            if(e.which === 13) { $(this).blur(); }
        });

        // Calculamos los totales la primera vez que se carga la tabla
        recalcularBalanceGlobal();
    });
}

// LÓGICA MATEMÁTICA EN TIEMPO REAL PARA EL BALANCE
function recalcularBalanceGlobal() {
    let totalPlanificado = parseFloat($('#kpi_balance_planificado').data('planificado')) || 0;
    let totalEjecutadoGlobal = 0;

    $('#tbody_balance tr').each(function() {
        let cDir = parseFloat($(this).find('.td-dir').data('val')) || 0;
        let cInd = parseFloat($(this).find('.td-ind').data('val')) || 0;
        let ajusteVal = parseFloat($(this).find('.input-ajuste').val()) || 0;
        
        // Sumamos Costo Directo + Costo Indirecto (Finalizados) + Ajuste
        let totalFila = cDir + cInd + ajusteVal;
        if(totalFila < 0) totalFila = 0; // Evita mostrar ejecución en negativo
        
        $(this).find('.td-total-ejecutado').text(`S/ ${totalFila.toLocaleString('en-US', {minimumFractionDigits: 2})}`);
        
        totalEjecutadoGlobal += totalFila;
    });

    actualizarKpisBalance(totalPlanificado, totalEjecutadoGlobal);
}

function actualizarKpisBalance(planificado, ejecutado) {
    let saldo = planificado - ejecutado;
    let avance = planificado > 0 ? ((ejecutado / planificado) * 100).toFixed(1) : 0;

    $('#kpi_balance_planificado').text(`S/ ${planificado.toLocaleString('en-US', {minimumFractionDigits: 2})}`);
    $('#kpi_balance_ejecutado').text(`S/ ${ejecutado.toLocaleString('en-US', {minimumFractionDigits: 2})}`);
    $('#kpi_balance_saldo').text(`S/ ${saldo.toLocaleString('en-US', {minimumFractionDigits: 2})}`);
    
    // Alertas de Color para Presupuesto sobregirado
    if (saldo < 0) {
        $('#kpi_balance_saldo').removeClass('text-warning text-success').addClass('text-danger');
    } else {
        $('#kpi_balance_saldo').removeClass('text-danger text-success').addClass('text-warning');
    }

    // Barra de progreso
    $('#kpi_barra_avance').css('width', Math.min(avance, 100) + '%');
    $('#kpi_texto_avance').text(avance + '%');

    if (avance > 100) {
        $('#kpi_barra_avance').removeClass('bg-success').addClass('bg-danger');
        $('#kpi_texto_avance').removeClass('text-success').addClass('text-danger');
    } else {
        $('#kpi_barra_avance').removeClass('bg-danger').addClass('bg-success');
        $('#kpi_texto_avance').removeClass('text-danger').addClass('text-success');
    }
}

// =========================================================================
// MÓDULO: BASE DE PARTICIPANTES
// =========================================================================

function cargarTablaParticipantesGlobal() {
    let colCount = $('#participantes_data thead th').length;
    $('#tbody_participantes_data').html(`<tr><td colspan="${colCount}" class="text-center py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Obteniendo listado global de participantes...</td></tr>`);
    
    $.ajax({
        url: "../../controller/personal.php?op=listar_todos_participantes", 
        type: "post", 
        dataType: "json",
        success: function(response) { 
            partDataLocal = response.aaData || []; 
            poblarComboMeses(); 
            aplicarFiltrosLocales(); 
            aplicarFiltrosParticipantes(); 
        },
        error: function(xhr) { 
            $('#tbody_participantes_data').html(`<tr><td colspan="${colCount}" class="text-center text-danger py-4">Error de conexión con el servidor.</td></tr>`); 
        }
    });
}

function poblarComboTemasParticipantes() {
    let selectTema = $('#filtro_tema_part');
    let temaActual = selectTema.val(); 
    
    selectTema.empty();
    selectTema.append('<option value="">Todos los Temas del Filtro Actual</option>');
    
    let listaTemas = pdpDataFiltered.map(row => limpiarTextoHTMLOriginal(row[7]));
    let temasUnicos = [...new Set(listaTemas)].filter(t => t.trim() !== '').sort();
    
    temasUnicos.forEach(tema => { 
        let selected = (tema === temaActual) ? 'selected' : '';
        selectTema.append(`<option value="${tema}" ${selected}>${tema}</option>`); 
    });
}

function aplicarFiltrosParticipantes() {
    let fSearch = $('#custom_search_part').val().trim().toLowerCase();
    let temasValidosVisibles = pdpDataFiltered.map(row => limpiarTextoHTML(row[7]));
    let fTemaCombo = $('#filtro_tema_part').val().trim().toLowerCase();

    partDataFiltered = partDataLocal.filter(row => {
        let rowTema = limpiarTextoHTML(row[0]);
        
        if (!temasValidosVisibles.includes(rowTema)) { return false; }

        let mTema = (fTemaCombo === "" || rowTema === fTemaCombo);
        let rowFullText = row.map(cell => limpiarTextoHTML(cell)).join(" ");
        let mSearch = (fSearch === "" || rowFullText.includes(fSearch));
        
        return mTema && mSearch;
    });

    if (partSortColumn !== -1) {
        partDataFiltered.sort((a, b) => {
            let valA = limpiarTextoHTML(a[partSortColumn]), valB = limpiarTextoHTML(b[partSortColumn]);
            return partIsAscending ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });
    }

    partCurrentPage = 1; 
    renderizarTablaParticipantes();
    renderizarDashboardResultados(); 
}

function renderizarTablaParticipantes() {
    let tbody = $('#tbody_participantes_data');
    let colCount = $('#participantes_data thead th').length;
    tbody.empty();

    if (partDataFiltered.length === 0) {
        tbody.append(`<tr><td colspan="${colCount}" class="text-center text-muted py-5"><i class="fa fa-users fa-3x d-block mb-3 opacity-50"></i> <span class="d-block" style="font-size:1.1rem;">No se encontraron participantes.</span><small>Ajuste los filtros de la parte superior.</small></td></tr>`);
        actualizarPaginacionParticipantes(); return;
    }

    let start = (partCurrentPage - 1) * partCurrentLimit, end = start + partCurrentLimit;
    let paginatedData = partDataFiltered.slice(start, end);

    paginatedData.forEach((row, index) => {
        let tr = $('<tr>');
        let globalIndex = start + index + 1;
        
        tr.append(`<td class="font-weight-bold text-center">${globalIndex}</td>`);
        tr.append(`<td class="align-middle">${row[0] || "---"}</td>`); // Tema
        tr.append(`<td class="align-middle text-center"><span class="badge badge-warning text-dark px-2 py-1" style="font-size: 0.75rem;">${row[8] || "Pendiente"}</span></td>`);
        tr.append(`<td><span style="background:#f1f5f9; padding:2px 8px; border-radius:4px; font-size:0.8rem; font-weight:600; color:#475569;">${row[1] || "---"}</span></td>`); // Nombres
        tr.append(`<td><span style="background:#f1f5f9; padding:2px 8px; border-radius:4px; font-size:0.8rem; font-weight:600; color:#475569;">${row[2] || "---"}</span></td>`); // Unidad
        tr.append(`<td class="align-middle">${row[3] || "---"}</td>`); // Condicion
        tr.append(`<td class="align-middle">${row[4] || "---"}</td>`); // Grupo
        tr.append(`<td class="align-middle">${row[5] || "---"}</td>`); // Cargo
        tr.append(`<td class="text-center align-middle">${row[6] || "---"}</td>`); // Rol
        
        let fraccion = row[9] || "0/0";
        let asis = parseInt(fraccion.split('/')[0]);
        let tot = parseInt(fraccion.split('/')[1]);
        let badgeColor = (asis === tot && tot > 0) ? 'badge-success' : 'badge-danger';
        tr.append(`<td class="text-center align-middle" style="position: sticky; right: 220px; background-color: #fff; z-index: 1; box-shadow: -3px 0 5px rgba(0,0,0,0.04);"><span class="badge ${badgeColor} px-2 py-1" style="font-size:0.85rem; letter-spacing: 1px;">${fraccion}</span></td>`);

        let textoFechas = limpiarTextoHTMLOriginal(row[7] || "");
        let tdFechas = `<td class="text-center align-middle" style="position: sticky; right: 0; background-color: #fff; z-index: 1; white-space: normal; width: 220px; min-width: 220px;">`;
        if (textoFechas === "Todas las sesiones" || textoFechas === "---" || textoFechas === "") {
            tdFechas += `<span class="badge px-3 py-2" style="font-size:0.8rem; background-color: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">Todas las sesiones</span></td>`;
        } else {
            let fechasArr = textoFechas.split(',').map(f => f.trim()).filter(f => f !== "");
            let badges = fechasArr.map(f => `<span class="badge px-2 py-1 m-1 d-inline-block" style="font-size:0.8rem; background-color: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; box-shadow: 0 1px 2px rgba(0,0,0,0.05); letter-spacing: 0.5px;">${f}</span>`).join('');
            tdFechas += `${badges}</td>`;
        }
        tr.append(tdFechas);
        tbody.append(tr);
    });
    actualizarPaginacionParticipantes();
}

function actualizarPaginacionParticipantes() {
    let tRecords = partDataFiltered.length;
    let tPages = Math.ceil(tRecords / partCurrentLimit) || 1;
    $('#custom_page_indicator_part').text(`Página ${partCurrentPage} de ${tPages}`);
    let startRec = tRecords === 0 ? 0 : ((partCurrentPage - 1) * partCurrentLimit) + 1;
    $('#custom_pagination_info_part').text(`Mostrando ${startRec} al ${Math.min(partCurrentPage * partCurrentLimit, tRecords)} de ${tRecords} registros`);
    $('#btnPagePrevPart').prop('disabled', partCurrentPage === 1);
    $('#btnPageNextPart').prop('disabled', partCurrentPage === tPages || tRecords === 0);
}

function configurarCabecerasParticipantes() {
    let theadRow = $('#participantes_data thead tr');
    let columnMap = { 1: 0, 2: 8, 3: 1, 4: 2, 5: 3, 6: 4, 7: 5, 8: 6, 9: 9, 10: 7 };

    theadRow.find('th').each(function(index) {
        if(index === 0) return; 
        let th = $(this); th.css({ 'cursor': 'pointer', 'user-select': 'none' });
        th.append(' <i class="fa fa-sort text-muted" style="font-size: 0.8em; opacity: 0.5;"></i>');
        
        th.on('click', function() {
            let realIndex = columnMap[index]; 
            partIsAscending = (partSortColumn === realIndex) ? !partIsAscending : true; 
            partSortColumn = realIndex;
            theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
            theadRow.find('th').each(function(i) { if (i !== index && i !== 0) $(this).append(' <i class="fa fa-sort text-muted"></i>'); });
            th.append(partIsAscending ? ' <i class="fa fa-sort-asc text-primary"></i>' : ' <i class="fa fa-sort-desc text-primary"></i>');
            aplicarFiltrosParticipantes();
        });
    });
}

function exportarParticipantesAExcel() {
    if (partDataFiltered.length === 0) return Swal.fire('Atención', 'No hay datos para exportar.', 'warning');
    let csvContent = "data:text/csv;charset=utf-8,\uFEFF"; 
    
    let headers = ["N°", "Tema", "Fecha de Programación", "Nombres y Apellidos", "Unidad y Departamento", "Condición Laboral", "Grupo Ocupacional", "Cargo Funcional", "Rol", "Sesiones Asistidas", "Fechas de Asistencia"];
    csvContent += headers.join(";") + "\r\n";
    
    partDataFiltered.forEach((r, index) => {
        let num = index + 1; 
        let orderedRow = [num, r[0], r[8], r[1], r[2], r[3], r[4], r[5], r[6], r[9], r[7]];
        let rowStr = orderedRow.map((c) => { return `"${limpiarTextoHTMLOriginal(c || '---').replace(/"/g, '""')}"`; }).join(";");
        csvContent += rowStr + "\r\n";
    });
    let a = document.createElement("a"); a.href = encodeURI(csvContent); a.download = "Base_Participantes.csv"; a.click();
}

// ==========================================
// DASHBOARD GERENCIAL (RESULTADOS)
// ==========================================
function renderizarDashboardResultados() {
    let totalCapacitaciones = pdpDataFiltered.length;
    let capacitacionesPendientes = 0;
    let capacitacionesFinalizadas = 0;
    let totalBeneficiarios = 0;
    let totalPresupuesto = 0;
    let cntVirtual = 0;
    let cntPresencial = 0;
    let unidadesUnicasPDP = new Set();

    pdpDataFiltered.forEach(row => {
        let estado = limpiarTextoHTMLOriginal(row[16] || "").toUpperCase();
        if (estado.includes('PENDIENTE') || estado.includes('PLANIFICADO')) {
            capacitacionesPendientes++;
        } else if (estado.includes('FINALIZADO') || estado.includes('CONCLUIDO')) {
            capacitacionesFinalizadas++;
        }

        totalBeneficiarios += parseInt(limpiarTextoHTMLOriginal(row[4] || "0"), 10) || 0;
        totalPresupuesto += (parseFloat(row[14]) || 0) + (parseFloat(row[15]) || 0);

        let mod = limpiarTextoHTMLOriginal(row[12] || "").toUpperCase();
        if (mod.includes('VIRTUAL')) cntVirtual++;
        else if (mod.includes('PRESENCIAL')) cntPresencial++;

        let uni = limpiarTextoHTMLOriginal(row[2] || "").trim();
        if (uni !== "" && uni !== "---") unidadesUnicasPDP.add(uni.toUpperCase());
    });

    let tasaAvance = totalCapacitaciones > 0 ? Math.round((capacitacionesFinalizadas / totalCapacitaciones) * 100) : 0;

    $('#dash_kpi_total_cap').text(totalCapacitaciones.toLocaleString('en-US'));
    $('#dash_kpi_pendientes').text(capacitacionesPendientes.toLocaleString('en-US'));
    $('#dash_kpi_finalizadas').text(capacitacionesFinalizadas.toLocaleString('en-US'));
    $('#dash_kpi_tasa_cump').text(`${tasaAvance}% de avance`);
    $('#dash_kpi_beneficiarios').text(totalBeneficiarios.toLocaleString('en-US'));
    $('#dash_kpi_presupuesto').text('S/ ' + totalPresupuesto.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    $('#dash_kpi_modalidad').text(`${cntVirtual} / ${cntPresencial}`);
    $('#dash_kpi_unidades_pdp').text(unidadesUnicasPDP.size.toLocaleString('en-US'));

    let totalCapacitados = partDataFiltered.length;
    $('#dash_kpi_capacitados').text(totalCapacitados.toLocaleString('en-US'));

    let countCondicion = {};
    let countGrupo = {};
    let countCargo = {};
    let countUnidad = {};

    partDataFiltered.forEach(row => {
        let unidad = limpiarTextoHTMLOriginal(row[2]) || "No Especificado";
        let condicion = limpiarTextoHTMLOriginal(row[3]) || "No Especificado";
        let grupo = limpiarTextoHTMLOriginal(row[4]) || "No Especificado";
        let cargo = limpiarTextoHTMLOriginal(row[5]) || "No Especificado";

        countCondicion[condicion] = (countCondicion[condicion] || 0) + 1;
        countGrupo[grupo] = (countGrupo[grupo] || 0) + 1;
        countCargo[cargo] = (countCargo[cargo] || 0) + 1;
        countUnidad[unidad] = (countUnidad[unidad] || 0) + 1;
    });

    dibujarChartCondicion(countCondicion);
    dibujarChartGrupoOcupacional(countGrupo); 
    dibujarProgressUnidades(countUnidad, totalCapacitados);
    dibujarListaCargos(countCargo);
}

// ==========================================
// GRÁFICOS (CHART.JS) Y HTML DINÁMICO
// ==========================================
function dibujarChartCondicion(datos) {
    let ctx = document.getElementById('chartCondicion');
    if (!ctx) return;
    
    let $container = $(ctx).parent();
    if (window.cInstCondicion) window.cInstCondicion.destroy();
    $container.find('.no-data-msg').remove();

    if (Object.keys(datos).length === 0) {
        $(ctx).hide();
        $container.append('<div class="no-data-msg d-flex flex-column align-items-center justify-content-center h-100 w-100 text-muted" style="position:absolute; top:0; left:0; z-index: 10;"><i class="fa fa-pie-chart fa-3x mb-3 opacity-50"></i><span class="font-weight-bold">No hay datos disponibles</span></div>');
        return;
    }
    
    $(ctx).show();

    window.cInstCondicion = new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(datos),
            datasets: [{
                data: Object.values(datos),
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#cbd5e1'],
                borderWidth: 2, borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
            cutout: '65%'
        }
    });
}

function dibujarChartGrupoOcupacional(datos) {
    let ctx = document.getElementById('chartGrupoOcupacional');
    if (!ctx) return;
    
    let $container = $(ctx).parent();
    if (window.cInstGrupoOcupacional) window.cInstGrupoOcupacional.destroy();
    $container.find('.no-data-msg').remove();

    if (Object.keys(datos).length === 0) {
        $(ctx).hide();
        $container.append('<div class="no-data-msg d-flex flex-column align-items-center justify-content-center h-100 w-100 text-muted" style="position:absolute; top:0; left:0; z-index: 10;"><i class="fa fa-bar-chart fa-3x mb-3 opacity-50"></i><span class="font-weight-bold">No hay datos disponibles</span></div>');
        return;
    }

    $(ctx).show();

    let datosOrdenados = Object.entries(datos).sort((a, b) => b[1] - a[1]).slice(0, 5); 

    window.cInstGrupoOcupacional = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: datosOrdenados.map(item => item[0].length > 25 ? item[0].substring(0, 25) + '...' : item[0]),
            datasets: [{
                label: 'Participantes por Grupo',
                data: datosOrdenados.map(item => item[1]),
                backgroundColor: '#10b981', 
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y', 
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 } },
                y: { ticks: { font: { size: 10 } } }
            }
        }
    });
}

function dibujarProgressUnidades(datos, total) {
    let contenedor = $('#contenedor_unidades_progreso');
    contenedor.empty();

    let datosOrdenados = Object.entries(datos).sort((a, b) => b[1] - a[1]).slice(0, 6); 

    if(datosOrdenados.length === 0) {
        contenedor.html('<div class="d-flex flex-column align-items-center justify-content-center h-100 w-100 text-muted" style="min-height: 200px;"><i class="fa fa-trophy fa-3x mb-3 opacity-50"></i><span class="font-weight-bold mt-2">No hay datos disponibles</span></div>');
        return;
    }

    datosOrdenados.forEach((item, index) => {
        let nombre = item[0];
        let cantidad = item[1];
        let porcentaje = total > 0 ? Math.round((cantidad / total) * 100) : 0;
        
        let colores = ['bg-primary', 'bg-info', 'bg-success', 'bg-warning', 'bg-danger', 'bg-secondary'];
        let colorClase = colores[index % colores.length];

        let html = `
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-end mb-1">
                    <span class="small font-weight-bold text-dark text-truncate pr-2" style="max-width: 85%;" title="${nombre}">${nombre}</span>
                    <span class="small font-weight-bold text-muted">${cantidad} <span style="font-size:0.7rem; font-weight:normal;">(${porcentaje}%)</span></span>
                </div>
                <div class="progress" style="height: 8px; border-radius: 4px;">
                    <div class="progress-bar ${colorClase}" role="progressbar" style="width: ${porcentaje}%;" aria-valuenow="${porcentaje}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        `;
        contenedor.append(html);
    });
}

function dibujarListaCargos(datos) {
    let contenedor = $('#contenedor_cargos_lista');
    contenedor.empty();

    let datosOrdenados = Object.entries(datos).sort((a, b) => b[1] - a[1]).slice(0, 6); 

    if(datosOrdenados.length === 0) {
        contenedor.html('<div class="d-flex flex-column align-items-center justify-content-center h-100 w-100 text-muted" style="min-height: 200px;"><i class="fa fa-id-badge fa-3x mb-3 opacity-50"></i><span class="font-weight-bold mt-2">No hay datos disponibles</span></div>');
        return;
    }

    let ul = $('<ul class="list-group list-group-flush border-0"></ul>');
    
    datosOrdenados.forEach((item, index) => {
        let nombre = item[0];
        let cantidad = item[1];
        
        let html = `
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom-0">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center font-weight-bold mr-3" style="width: 30px; height: 30px; font-size: 0.9rem;">
                        ${index + 1}
                    </div>
                    <span class="font-weight-bold text-dark text-truncate" style="max-width: 200px; font-size: 0.9rem;" title="${nombre}">${nombre}</span>
                </div>
                <span class="badge badge-warning badge-pill px-3 py-2 shadow-sm">${cantidad}</span>
            </li>
        `;
        ul.append(html);
    });

    contenedor.append(ul);
}

// ==========================================
// CRUD Y OTRAS FUNCIONES MANTENIMIENTO
// ==========================================
function exportarTablaAExcel() {
    if (pdpDataFiltered.length === 0) return Swal.fire('Atención', 'No hay datos.', 'warning');
    let csvContent = "data:text/csv;charset=utf-8,\uFEFF"; 
    let headers = ["N°", "Año", "1. Órgano/Unidad", "2. Puesto", "3. Nombres", "4. Cantidad", "5. Materia", "6. Nombre Acción", "7. Tipo Cap", "8. Tipo Acción", "9. Prioridad", "10. Eval", "11. Modalidad", "12. Oportunidad", "Costos Dir", "Costos Ind", "Estado"];
    csvContent += headers.join(";") + "\r\n";
    pdpDataFiltered.forEach(r => {
        let rowStr = r.map((c, i) => { if (i === 17) return null; return `"${limpiarTextoHTMLOriginal(c).replace(/"/g, '""')}"`; }).filter(v => v !== null).join(";");
        csvContent += rowStr + "\r\n";
    });
    let a = document.createElement("a"); a.href = encodeURI(csvContent); a.download = "Reporte_PDP_Filtrado.csv"; a.click();
}

async function handleFileSelect(evt) {
    let file = evt.target.files[0]; if (!file) return;
    Swal.fire({ title: 'Procesando', text: 'Inyectando datos...', allowOutsideClick: false, onBeforeOpen: () => { Swal.showLoading() } });
    let reader = new FileReader();
    reader.onload = function(e) {
        let wb = XLSX.read(e.target.result, { type: 'binary' });
        let rows = XLSX.utils.sheet_to_row_object_array(wb.Sheets[wb.SheetNames[0]]).filter(r => Object.values(r).length >= 2);
        if (rows.length === 0) return Swal.fire('Advertencia', 'Excel vacío.', 'warning');
        
        let successCount = 0, promises = [];
        rows.forEach(r => {
            let c = Object.values(r);
            promises.push($.post("../../controller/pdp.php?op=guardaryeditar", {
                anio: c[0] || "2026", organo_unidad: c[1] || "", puesto: c[2] || "", nombres_beneficiario: c[3] || "",
                cantidad_beneficiarios: c[4] || 1, materia_formacion: c[5] || "", nombre_formacion: c[6] || "",
                tipo_capacitacion: c[7] || "", tipo_accion_formacion: c[8] || "", prioridad: c[9] || "",
                nivel_evaluacion: c[10] || "", modalidad: c[11] || "", oportunidad: c[12] || "",
                costos_directos: c[13] || 0, costos_indirectos: c[14] || 0
            }).done(() => successCount++));
        });
        $.when.apply($, promises).always(() => {
            $('#upload_pdp_excel').val(''); cargarTablaPdp();
            Swal.fire('Completado', `Se importaron ${successCount} registros.`, 'success');
        });
    };
    reader.readAsBinaryString(file);
}
var uploadPdpExcel = document.getElementById('upload_pdp_excel');
if(uploadPdpExcel) uploadPdpExcel.addEventListener('change', handleFileSelect, false);

function nuevo() { 
    $('#pdp_form').trigger('reset'); 
    $('#pdp_id').val(''); 
    $('#pdp_dep_select').val('').trigger('change');
    $('#pdp_serv_select').html('<option value="">SELECCIONE PRIMERO UN DEPARTAMENTO</option>').val('').trigger('change');
    $('#organo_unidad').val('');
    $('#lbltitulo').html('<i class="fa fa-plus-circle mr-2"></i> Nuevo Registro PDP'); 
    $('#modalmantenimiento').modal('show'); 
}

function editar(id) {
    $.post("../../controller/pdp.php?op=mostrar", { pdp_id: id }, function(data) {
        data = JSON.parse(data);
        seleccionarAreaOrganigramaPDP(data.organo_unidad || '');
        $('#pdp_id').val(data.pdp_id); $('#anio').val(data.anio).trigger('change');
        $('#puesto').val(data.puesto); $('#cantidad_beneficiarios').val(data.cantidad_beneficiarios); $('#nombres_beneficiario').val(data.nombres_beneficiario);
        $('#materia_formacion').val(data.materia_formacion); $('#nombre_formacion').val(data.nombre_formacion);
        $('#tipo_capacitacion').val(data.tipo_capacitacion).trigger('change'); $('#tipo_accion_formacion').val(data.tipo_accion_formacion).trigger('change');
        $('#prioridad').val(data.prioridad).trigger('change'); $('#nivel_evaluacion').val(data.nivel_evaluacion).trigger('change');
        $('#modalidad').val(data.modalidad).trigger('change'); $('#oportunidad').val(data.oportunidad);
        $('#costos_directos').val(data.costos_directos); $('#costos_indirectos').val(data.costos_indirectos);
        $('#lbltitulo').html('<i class="fa fa-edit mr-2"></i> Editar Registro PDP'); $('#modalmantenimiento').modal('show');
    });
}

function guardaryeditar(e) {
    if (e) e.preventDefault();
    sincronizarUnidadPDP();
    $.ajax({
        url: "../../controller/pdp.php?op=guardaryeditar", type: "POST", data: new FormData($("#pdp_form")[0]), contentType: false, processData: false,
        success: function() { $('#modalmantenimiento').modal('hide'); cargarTablaPdp(); Swal.fire('¡Éxito!', 'Guardado correcto.', 'success'); }
    });
}

function eliminar(id) {
    Swal.fire({ title: "¿Eliminar Registro?", text: "Esta acción no se puede deshacer.", icon: "warning", showCancelButton: true, confirmButtonText: "Sí, eliminar", confirmButtonColor: '#d33' })
    .then(r => { if (r.value) $.post("../../controller/pdp.php?op=eliminar", { pdp_id: id }, function() { cargarTablaPdp(); Swal.fire('Eliminado!', '', 'success'); }); });
}

function finalizar(id) {
    Swal.fire({
        title: '¿Aprobar Capacitación?', text: "Esto marcará el registro como Finalizado.", icon: 'info',
        showCancelButton: true, confirmButtonColor: '#10b981', cancelButtonColor: '#ef4444', confirmButtonText: '<i class="fa fa-check"></i> Sí, Aprobar', cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/pdp.php?op=finalizar", { pdp_id: id }, function () {
                cargarTablaPdp();
                Swal.fire({ title: '¡Aprobado!', text: 'La capacitación ya está finalizada.', icon: 'success', confirmButtonColor: '#10b981' });
            });
        }
    });
}

function revertir(id) {
    Swal.fire({
        title: '¿Revertir a Pendiente?', text: "Esto regresará el PDP a estado pendiente.", icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#f59e0b', cancelButtonColor: '#64748b', confirmButtonText: '<i class="fa fa-undo"></i> Sí, Revertir', cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/pdp.php?op=revertir", { pdp_id: id }, function () {
                cargarTablaPdp();
                Swal.fire({ title: '¡Revertido!', text: 'El registro ha regresado a estado Pendiente.', icon: 'success', confirmButtonColor: '#f59e0b' });
            });
        }
    });
}

let organigramaCachePDP = [];

function cargarDepartamentosPDP() {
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
            $('#pdp_dep_select').html(html);
        } catch (e) {}
    });
    $.post("../../controller/organigrama.php?op=listar_todas", function(data) {
        try {
            let rows = typeof data === 'string' ? JSON.parse(data) : data;
            if (Array.isArray(rows)) organigramaCachePDP = rows;
        } catch (e) {}
    });
}

function cargarServiciosPorDepartamentoPDP(padreId, selectedServUpper) {
    let $serv = $('#pdp_serv_select');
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
            sincronizarUnidadPDP();
        } catch (e) {}
    });
}

function sincronizarUnidadPDP() {
    let servVal = ($('#pdp_serv_select').val() || '').toUpperCase().trim();
    let depVal = ($('#pdp_dep_select').val() || '').toUpperCase().trim();
    $('#organo_unidad').val(servVal !== '' ? servVal : depVal);
}

function seleccionarAreaOrganigramaPDP(rawVal) {
    let targetUpper = String(rawVal || '').toUpperCase().trim();
    if (!targetUpper) {
        $('#pdp_dep_select').val('').trigger('change');
        return;
    }
    let match = organigramaCachePDP.find(r => String(r.org_nom || '').toUpperCase().trim() === targetUpper);
    if (match && parseInt(match.nivel) === 2 && match.padre_nom) {
        let padreUpper = String(match.padre_nom).toUpperCase().trim();
        let $dep = $('#pdp_dep_select');
        if ($dep.find('option').filter(function() { return $(this).val() === padreUpper; }).length === 0) {
            $dep.append(`<option value="${padreUpper}" data-id="${match.padre_id}">${padreUpper}</option>`);
        }
        $dep.val(padreUpper).trigger('change.select2');
        cargarServiciosPorDepartamentoPDP(match.padre_id, targetUpper);
        $('#organo_unidad').val(targetUpper);
    } else {
        let $dep = $('#pdp_dep_select');
        if ($dep.find('option').filter(function() { return $(this).val() === targetUpper; }).length === 0) {
            $dep.append(new Option(targetUpper, targetUpper, true, true));
        }
        $dep.val(targetUpper).trigger('change.select2');
        let orgId = $dep.find('option:selected').attr('data-id') || (match ? match.org_id : '');
        cargarServiciosPorDepartamentoPDP(orgId, '');
        $('#organo_unidad').val(targetUpper);
    }
}

function exportarBalancePDPCSV() {
    let rows = [];
    $('#tabla_balance_pdp tr, #resumen table tr').each(function() {
        let cols = [];
        $(this).find('th, td').each(function() {
            cols.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
        });
        if (cols.length) rows.push(cols.join(','));
    });
    if (rows.length <= 1) {
        Swal.fire('Atención', 'No hay datos en el balance para exportar.', 'info');
        return;
    }
    let blob = new Blob(["\uFEFF" + rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
    let link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Balance_Ejecucion_PDP_HSJL.csv';
    link.click();
}