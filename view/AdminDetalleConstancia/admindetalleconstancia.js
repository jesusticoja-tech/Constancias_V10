// ==========================================
// VARIABLES GLOBALES (Doble Motor Nativo + Fabric.js)
// ==========================================
var usu_id = $('#usu_idx').val();
var tem_id_global = null; 
var isUpdatingFromProgram = false; 

// Variables para el Motor de Plantillas Dinámicas
var plantillaDataActual = null;
var temaDataActual = null;
var fabricCanvasD = null;
var fabricCanvasP = null;

// CONFIGURACIÓN TABLAS: Variable Maestra para Extracción Segura
let allDataGlobal = []; 

// VARIABLES GLOBALES PARA PONENTES Y COMITÉ
let ponentesDataLocal = [];
let comiteDataLocal = [];

// CONFIGURACIÓN TABLA ÚNICA: Participantes (Asistentes)
let detDataLocal = [];     
let detDataFiltered = [];  
let detCurrentPage = 1;
let detCurrentLimit = 10;
let detSortColumn = -1; 
let detIsAscending = true;

// CONFIGURACIÓN TABLA MODAL: Personal a añadir
let persDataLocal = [];
let persDataFiltered = [];
let persSortColumn = -1; 
let persIsAscending = true; 

function init(){}

$(document).ready(function(){
    // ==========================================
    // 0. INICIALIZACIÓN DE FABRIC.JS (CANVASES OCULTOS)
    // ==========================================
    if (typeof fabric !== 'undefined') {
        fabric.Text.prototype.textBaseline = 'alphabetic';
        fabric.Textbox.prototype.textBaseline = 'alphabetic';

        if ($('#canvasD').length) fabricCanvasD = new fabric.Canvas('canvasD', { backgroundColor: '#ffffff' });
        if ($('#canvasP').length) fabricCanvasP = new fabric.Canvas('canvasP', { backgroundColor: '#ffffff' });
    }

    // Toggle Ficha Técnica para simplificar lectura
    $('#bodyFichaTecnica').on('hidden.bs.collapse', function () {
        $('#btnToggleFicha').html('<i class="fa fa-chevron-down mr-1"></i> Mostrar Ficha');
    }).on('shown.bs.collapse', function () {
        $('#btnToggleFicha').html('<i class="fa fa-chevron-up mr-1"></i> Ocultar Ficha');
    });

    // ==========================================
    // 1. INICIALIZACIÓN DE SELECT2 Y FILTROS
    // ==========================================
    $('#year_id').select2({ placeholder: "Seleccione el año", allowClear: true });
    $('#dep_id').select2({ placeholder: "Seleccione departamento", allowClear: true });
    $('#tem_id').select2({ placeholder: "Seleccione una capacitación", allowClear: true });
    $('#tip_part').select2({ dropdownParent: $('#modaltipo') });
    $('#pon_hrs').select2({ dropdownParent: $('#modaltipo') });

    // Inicializar el selector de Fechas Múltiples
    $('#modal_fechas_asistencia').select2({
        dropdownParent: $('#modalmantenimiento'),
        width: '100%',
        tags: true, 
        tokenSeparators: [',', ' '], 
        placeholder: "Ej. 01/12/2026 (Escriba y presione Enter)"
    });

    // Limpiar el campo cuando el modal se cierra
    $('#modalmantenimiento').on('hidden.bs.modal', function () {
        $('#modal_fechas_asistencia').val(null).trigger('change');
        $('#panel_bulk_paste').hide();
        $('#txt_bulk_dnis').val('');
    });

    cargarFiltrosDinamicos();

    // ==========================================
    // EVENTOS DE COMBOS DEPENDIENTES
    // ==========================================
    $('#year_id').on('change', function () {
        if(!isUpdatingFromProgram) {
            $('#dep_id').val('').trigger('change.select2');
            $('#tem_id').val('').trigger('change.select2');
            cargarFiltrosDinamicos('year_id');
        }
    });

    $('#dep_id').on('change', function () {
        if(!isUpdatingFromProgram) {
            $('#tem_id').val('').trigger('change.select2');
            cargarFiltrosDinamicos('dep_id');
        }
    });

    // ==========================================
    // 2. EVENTO MAESTRO: SELECCIÓN DE CAPACITACIÓN
    // ==========================================
    $('#tem_id').on('change', function() {
        var tem_id = $(this).val();
        tem_id_global = tem_id;

        if (tem_id && tem_id !== "") {
            $('#add_button, #btn_enviar_todo, #btnSolicitarFirma').prop('disabled', false);

            $.post("../../controller/tema.php?op=obtener_detalle_capacitacion", { tem_id: tem_id }, function(data) {
                try {
                    var detalles = JSON.parse(data);
                    temaDataActual = detalles;
                    
                    $('#tem_nom').text(detalles.tem_nom || '---');
                    $('#tip_doc').text(detalles.tip_doc || '---');
                    $('#tem_tip').text(detalles.tem_tip || '---');
                    $('#tem_modal').text(detalles.tem_modal || '---');
                    $('#cred_cant').text(detalles.cred_cant || 'Sin creditaje');
                    $('#ausp_acad').text(detalles.ausp_acad || 'Sin auspicio');
                    $('#uni_id').text(detalles.uni_nom || '---');
                    $('#tem_ds').text(detalles.tem_ds || '---');
                    $('#tem_hrs').text(detalles.tem_hrs ? detalles.tem_hrs + ' Horas' : '---');
                    $('#hrs_aca').text(detalles.hrs_aca || 'No corresponde');
                    $('#tem_ems').text(detalles.tem_ems || '---');
                    $('#tem_year').text(detalles.tem_year || '---');

                    isUpdatingFromProgram = true;
                    if (detalles.tem_year) $('#year_id').html('<option value=""></option><option value="' + detalles.tem_year + '">' + detalles.tem_year + '</option>').val(detalles.tem_year).trigger('change.select2');
                    if (detalles.uni_id) $('#dep_id').html('<option value=""></option><option value="' + detalles.uni_id + '">' + detalles.uni_nom + '</option>').val(detalles.uni_id).trigger('change.select2');
                    setTimeout(() => { isUpdatingFromProgram = false; }, 200);
                } catch(e) {
                    console.error("Error leyendo ficha técnica:", e);
                }
            });

            cargarPlantillaTema(tem_id);
            cargarTablasSegmentadas(tem_id);
        } else {
            plantillaDataActual = null;
            temaDataActual = null;
            if(!isUpdatingFromProgram){
                limpiarPanelDeCapacitacion();
                cargarFiltrosDinamicos();
            }
        }
    });

    configurarCabecerasParticipantes();
    configurarCabecerasPersonal();

    $('#custom_search').on('keyup', function() { aplicarFiltrosParticipantes(); });
    $('#custom_limit').change(function() { detCurrentLimit = parseInt($(this).val()); detCurrentPage = 1; renderizarTablaParticipantes(); });
    $('#btnPagePrev').click(function() { if (detCurrentPage > 1) { detCurrentPage--; renderizarTablaParticipantes(); } });
    $('#btnPageNext').click(function() { let totalPages = Math.ceil(detDataFiltered.length / detCurrentLimit) || 1; if (detCurrentPage < totalPages) { detCurrentPage++; renderizarTablaParticipantes(); } });

    // ==========================================
    // EXPORTACIONES Y CONSOLIDADOS (CLICK EVENTS)
    // ==========================================
    $(document).on('click', '#btnExportarExcel', function() { exportarTablaAExcel(detDataFiltered, "Participantes.csv"); });
    $(document).on('click', '#btnExportarExcelPon', function() { exportarTablaAExcel(ponentesDataLocal, "Ponentes.csv"); });
    $(document).on('click', '#btnExportarExcelCom', function() { exportarTablaAExcel(comiteDataLocal, "Comite.csv"); });

    $(document).on('click', '#btnExportarPDFMasivo_Part', function() { emitirConsolidadoPDF(detDataFiltered, "Participantes"); });
    $(document).on('click', '#btnExportarPDFMasivo_Pon', function() { emitirConsolidadoPDF(ponentesDataLocal, "Ponentes"); });
    $(document).on('click', '#btnExportarPDFMasivo_Com', function() { emitirConsolidadoPDF(comiteDataLocal, "Comité"); });


    $('#tip_part').on('change', function() {
        if ($(this).val() === 'Ponente') {
            $('#pon_tem, #pon_ds, #pon_hrs').prop('disabled', false);
        } else {
            $('#pon_tem, #pon_ds, #pon_hrs').prop('disabled', true).val('').trigger('change');
        }
    });

    $('#filter_condicion_modal, #filter_grupo_modal').on('change', function() { aplicarFiltroPersonal(); });

    $('#search_personal').on('input', function() {
        let value = $(this).val().toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();
        let filasEncontradas = 0;

        $('#tr_no_results').remove();

        $('#tbody_personal_data tr').each(function() {
            if ($(this).find('td').length === 1) return; 

            let nombre = $(this).find('td:nth-child(2)').text().toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            let dni = $(this).find('td:nth-child(3)').text().toUpperCase();

            if (nombre.includes(value) || dni.includes(value)) {
                $(this).show();
                $(this).css('background-color', ''); 
                filasEncontradas++;
            } else {
                $(this).hide();
            }
        });

        if (filasEncontradas === 0 && $('#tbody_personal_data tr').length > 0) {
            $('#tbody_personal_data').append(`
                <tr id="tr_no_results">
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="fa fa-users fa-2x mb-3 d-block text-secondary"></i>
                        No se encontraron servidores públicos con los filtros seleccionados.
                    </td>
                </tr>
            `);
        }
    });

    // ==========================================
    // PEGADO INTELIGENTE (SMART PASTE)
    // ==========================================
    $('#btnToggleBulkPaste, #btnCancelBulk').click(function() {
        $('#panel_bulk_paste').slideToggle(200);
        $('#txt_bulk_dnis').val(''); 
        $('#lbl_bulk_count').text('0 DNIs detectados');
    });

    $('#txt_bulk_dnis').on('input', function() {
        let texto = $(this).val();
        let lineasValidas = texto.split(/\r?\n/).filter(linea => linea.trim() !== '');
        $('#lbl_bulk_count').text(`${lineasValidas.length} registros detectados`);
    });

    $('#btnProcessBulk').click(function() {
        let textoBruto = $('#txt_bulk_dnis').val();
        let lineasRaw = textoBruto.split(/\r?\n/);
        let itemsValidos = [];

        lineasRaw.forEach(linea => {
            let limpio = linea.trim();
            if (/^\d{4,7}$/.test(limpio)) limpio = limpio.padStart(8, '0');
            if (limpio !== "") itemsValidos.push(limpio);
        });

        if (itemsValidos.length === 0) {
            Swal.fire('Atención', 'No se detectaron datos en el cuadro de texto.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Procesando registros...',
            html: 'Cruzando datos con el padrón institucional.<br><b>Esto puede tomar unos segundos...</b>',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        setTimeout(() => {
            const normalizarTexto = (texto) => {
                return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toUpperCase().replace(/[,.]/g, "").trim();
            };

            let selectedRoleForm = $('#modal_tip_part').val().trim();
            let selectedRoleNormalizado = normalizarTexto(selectedRoleForm);

            let fechasArray = $('#modal_fechas_asistencia').val() || [];
            let fechas_texto = fechasArray.join(', ');
            let sinFechasEspecificas = (fechas_texto.trim() === "");

            let itemsUnicos = [];
            let itemsDuplicados = [];
            let conteoItems = {};

            itemsValidos.forEach(item => {
                let itemNorm = normalizarTexto(item);
                conteoItems[itemNorm] = (conteoItems[itemNorm] || 0) + 1;
                
                if (conteoItems[itemNorm] === 1) itemsUnicos.push(item); 
                else if (conteoItems[itemNorm] === 2) itemsDuplicados.push(item);
            });
            
            let encontradosList = [];
            let noEncontradosList = [];
            let bloqueadosPorFechaList = []; 
            let bloqueadosSinFechaList = [];

            $('#tbody_personal_data input[type="checkbox"]').prop('checked', false);
            $('#select-all').prop('checked', false);

            itemsUnicos.forEach(function(item_buscado) {
                let esDni = /^\d{8}$/.test(item_buscado.trim());
                let itemNormalizado = normalizarTexto(item_buscado);
                let palabrasBuscadas = itemNormalizado.split(/\s+/);
                
                let bloqueado = false;
                let razonBloqueo = "";

                if (typeof allDataGlobal !== 'undefined') {
                    allDataGlobal.forEach(row => {
                        let regNombre = normalizarTexto(extraerTextoPlano(row[7] || ""));
                        let regDNI = extraerTextoPlano(row[9] || "").trim();
                        let regRol = normalizarTexto(extraerTextoPlano(row[1] || "")); 
                        let regFechasTexto = extraerTextoPlano(row[11] || "Todas las sesiones"); 
                        
                        if (/^\d{4,7}$/.test(regDNI)) regDNI = regDNI.padStart(8, '0');

                        let coincidePersona = false;
                        if (esDni) {
                            if (regDNI === item_buscado.trim()) coincidePersona = true;
                        } else {
                            let coincideTodas = palabrasBuscadas.every(palabra => regNombre.includes(palabra));
                            if (coincideTodas && itemNormalizado.length > 3) coincidePersona = true;
                        }

                        // Evaluar Reglas de Bloqueo
                        if (coincidePersona && regRol.includes(selectedRoleNormalizado)) {
                            if (sinFechasEspecificas) {
                                bloqueado = true;
                                razonBloqueo = "sin_fecha";
                            } else {
                                let regFechasArray = regFechasTexto.split(',').map(f => f.trim().toUpperCase());
                                let todasIncluidas = fechasArray.every(fn => regFechasArray.includes(fn.trim().toUpperCase()));
                                if (todasIncluidas) {
                                    bloqueado = true;
                                    razonBloqueo = "fechas_duplicadas";
                                }
                            }
                        }
                    });
                }

                if (bloqueado) {
                    if (razonBloqueo === "sin_fecha") bloqueadosSinFechaList.push(item_buscado);
                    else bloqueadosPorFechaList.push(item_buscado);
                } else {
                    let coincidenciaTabla = false;
                    $('#tbody_personal_data tr').each(function() {
                        let celdaNombre = normalizarTexto($(this).find('td:nth-child(2)').text());
                        let celdaDNI = $(this).find('td:nth-child(3)').text().trim();
                        if (/^\d{4,7}$/.test(celdaDNI)) celdaDNI = celdaDNI.padStart(8, '0');
                        
                        if (esDni) {
                            if (celdaDNI === item_buscado.trim()) {
                                $(this).find('input[type="checkbox"]').prop('checked', true);
                                coincidenciaTabla = true;
                                return false; 
                            }
                        } else {
                            let coincideTodas = palabrasBuscadas.every(palabra => celdaNombre.includes(palabra));
                            if (coincideTodas && itemNormalizado.length > 3) {
                                $(this).find('input[type="checkbox"]').prop('checked', true);
                                coincidenciaTabla = true;
                                return false; 
                            }
                        }
                    });

                    if (coincidenciaTabla) encontradosList.push(item_buscado);
                    else noEncontradosList.push(item_buscado);
                }
            });

            // GENERAR REPORTE VISUAL DINÁMICO
            let htmlReporte = `<div style="text-align: left; font-size: 14px;">`;
            
            if(encontradosList.length > 0) {
                htmlReporte += `<p class="text-success mb-3" style="font-weight: 700; font-size: 16px;"><i class="fa fa-check-circle"></i> ¡${encontradosList.length} registros listos para añadir o actualizar!</p>`;
            }
            
            if(bloqueadosSinFechaList.length > 0) {
                htmlReporte += `<div style="border-top: 1px dashed #cbd5e1; margin-top: 10px; padding-top: 15px;">`;
                htmlReporte += `<p class="text-danger mb-1" style="font-weight: 600;"><i class="fa fa-exclamation-triangle"></i> ${bloqueadosSinFechaList.length} trabajadores YA TIENEN este Rol. <b>Debe especificar una nueva fecha</b>:</p>`;
                htmlReporte += `<div style="max-height: 90px; overflow-y: auto; background: #fee2e2; border: 1px solid #fca5a5; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; color: #991b1b; line-height: 1.6;">`;
                htmlReporte += bloqueadosSinFechaList.join('<br>');
                htmlReporte += `</div></div>`;
            }

            if(bloqueadosPorFechaList.length > 0) {
                htmlReporte += `<div style="border-top: 1px dashed #cbd5e1; margin-top: 10px; padding-top: 15px;">`;
                htmlReporte += `<p class="text-warning mb-1" style="font-weight: 600;"><i class="fa fa-info-circle"></i> ${bloqueadosPorFechaList.length} trabajadores <b>YA ESTÁN</b> registrados en estas fechas exactas:</p>`;
                htmlReporte += `<div style="max-height: 90px; overflow-y: auto; background: #fffbeb; border: 1px solid #fcd34d; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; color: #b45309; line-height: 1.6;">`;
                htmlReporte += bloqueadosPorFechaList.join('<br>');
                htmlReporte += `</div></div>`;
            }

            if(itemsDuplicados.length > 0) {
                htmlReporte += `<div style="border-top: 1px dashed #cbd5e1; margin-top: 10px; padding-top: 15px;">`;
                htmlReporte += `<p class="text-info mb-1" style="font-weight: 600;"><i class="fa fa-info-circle"></i> Se omitieron ${itemsDuplicados.length} registro(s) por repetirse en su lista:</p>`;
                htmlReporte += `<div style="max-height: 90px; overflow-y: auto; background: #e0f2fe; border: 1px solid #7dd3fc; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; color: #0369a1; line-height: 1.6;">`;
                htmlReporte += itemsDuplicados.join('<br>');
                htmlReporte += `</div></div>`;
            }

            if(noEncontradosList.length > 0) {
                htmlReporte += `<div style="border-top: 1px dashed #cbd5e1; margin-top: 10px; padding-top: 15px;">`;
                htmlReporte += `<p class="text-secondary mb-1" style="font-weight: 600;"><i class="fa fa-question-circle"></i> ${noEncontradosList.length} registros NO existen en el hospital:</p>`;
                htmlReporte += `<div style="max-height: 120px; overflow-y: auto; background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; color: #475569; line-height: 1.6;">`;
                htmlReporte += noEncontradosList.join('<br>');
                htmlReporte += `</div></div>`;
            }
            htmlReporte += `</div>`;

            let tipoIcono = 'success';
            if (bloqueadosSinFechaList.length > 0 || bloqueadosPorFechaList.length > 0) tipoIcono = 'warning';
            if (encontradosList.length === 0 && noEncontradosList.length > 0) tipoIcono = 'error';

            if (encontradosList.length > 0) {
                $('#panel_bulk_paste').slideUp(200);
                $('#txt_bulk_dnis').val('');
            }

            Swal.fire({
                title: 'Reporte de Búsqueda',
                html: htmlReporte,
                icon: tipoIcono,
                confirmButtonColor: '#005c97',
                width: '550px'
            }).then(() => {
                if (encontradosList.length > 0) {
                    $('#tbody_personal_data tr').each(function() {
                        let $checkbox = $(this).find('input[type="checkbox"]');
                        if ($checkbox.length > 0) {
                            if ($checkbox.prop('checked')) {
                                $(this).show().css('background-color', '#f0fdf4');
                            } else {
                                $(this).hide();
                            }
                        }
                    });
                }
            });

        }, 100); 
    });

    $('#btnExportarModalPersonal').click(function() {
        let csvContent = "data:text/csv;charset=utf-8,\uFEFF";
        let headers = ["Nombres y Apellidos", "DNI", "Unidad Orgánica", "Condición Laboral", "Grupo Ocupacional"];
        csvContent += headers.join(";") + "\r\n";
        
        let filasProcesadas = 0;

        $('#tbody_personal_data tr:visible').each(function() {
            if ($(this).find('td').length > 1) {
                let colNombre = $(this).find('td:nth-child(2)').text().trim().replace(/"/g, '""');
                let colDNI = $(this).find('td:nth-child(3)').text().trim().replace(/"/g, '""');
                let colUnidad = $(this).find('td:nth-child(4)').text().trim().replace(/"/g, '""');
                let colCondicion = $(this).find('td:nth-child(5)').text().trim().replace(/"/g, '""');
                let colGrupo = $(this).find('td:nth-child(6)').text().trim().replace(/"/g, '""');
                
                csvContent += `"${colNombre}";"${colDNI}";"${colUnidad}";"${colCondicion}";"${colGrupo}"\r\n`;
                filasProcesadas++;
            }
        });

        if(filasProcesadas === 0) {
            Swal.fire('Atención', 'No hay registros visibles para exportar.', 'info');
            return;
        }

        let link = document.createElement("a");
        link.href = encodeURI(csvContent);
        link.download = "Personal_Filtrado.csv";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
    
    // FORMULARIO ACTUALIZAR PARTICIPACIÓN
    $('#tipo_form').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "../../controller/tema.php?op=actualizar_participacion", type: "POST",
            data: { temd_id: $('#temd_id').val(), tip_part: $('#tip_part').val(), pon_tem: $('#pon_tem').val(), pon_ds: $('#pon_ds').val(), pon_hrs: $('#pon_hrs').val() },
            success: function() { 
                cargarTablasSegmentadas(tem_id_global); 
                $('#modaltipo').modal('hide'); 
                Swal.fire({ title: 'Correcto!', text: 'Datos Actualizados Correctamente', icon: 'success', confirmButtonText: 'Aceptar' }); 
            }
        });
    });
});

// ==========================================
// UTILIDADES
// ==========================================
function limpiarTextoHTML(htmlContent) {
    let tmp = document.createElement("DIV"); tmp.innerHTML = htmlContent || "";
    return (tmp.textContent || tmp.innerText || "").toLowerCase().trim().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}

function limpiarTextoHTMLOriginal(htmlContent) {
    let tmp = document.createElement("DIV"); tmp.innerHTML = htmlContent || "";
    return (tmp.textContent || tmp.innerText || "").trim();
}

function extraerTextoPlano(html) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = String(html || "");
    return (tmp.textContent || tmp.innerText || "").toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();
}

// ==========================================
// CARGA DINÁMICA DE COMBOS
// ==========================================
function cargarFiltrosDinamicos(source = null) {
    let year = $('#year_id').val() || '';
    let dep = $('#dep_id').val() || '';
    let tip_doc_context = $('#context_tip_doc').val() || 'Constancia';

    $.post("../../controller/tema.php?op=combos_dependientes", { year: year, dep_id: dep, tip_doc: tip_doc_context }, function(data) {
        try {
            let res = JSON.parse(data);
            
            const normalizarOpcionesHTML = (htmlString) => {
                if (!htmlString) return "";
                let $temp = $('<select>').html(htmlString);
                let unicos = {};
                $temp.find('option').each(function() {
                    let val = $(this).val();
                    let text = $(this).text();
                    if (val) {
                        let textoNormalizado = text.replace(/\s*-\s*/g, '-').trim().toUpperCase();
                        if (!unicos[textoNormalizado]) {
                            unicos[textoNormalizado] = `<option value="${val}">${textoNormalizado}</option>`;
                        }
                    }
                });
                return Object.values(unicos).join('');
            };

            let cleanDeps = normalizarOpcionesHTML(res.deps);
            isUpdatingFromProgram = true; 
            
            if (source === 'year_id') {
                $('#dep_id').html('<option value=""></option>' + cleanDeps).val('').trigger('change.select2');
                $('#tem_id').html('<option value=""></option>' + (res.temas || '')).val('').trigger('change.select2');
            } 
            else if (source === 'dep_id') {
                $('#tem_id').html('<option value=""></option>' + (res.temas || '')).val('').trigger('change.select2');
            } 
            else {
                if (res.years) $('#year_id').html('<option value=""></option>' + res.years).val(year).trigger('change.select2');
                if (res.deps) $('#dep_id').html('<option value=""></option>' + cleanDeps).val(dep).trigger('change.select2');
                if (res.temas) $('#tem_id').html('<option value=""></option>' + (res.temas || '')).val('').trigger('change.select2');
            }
            
            setTimeout(() => { isUpdatingFromProgram = false; }, 100);
            limpiarPanelDeCapacitacion();
            
        } catch (e) {
            console.error("Error cargando filtros:", e);
            isUpdatingFromProgram = false;
        }
    });
}

function cargarTablasSegmentadas(tem_id) {
    let loadingRow = '<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando información...</td></tr>';
    
    let tbAsistentes = $('#detalle_data tbody').length ? $('#detalle_data tbody') : $('#tbody_detalle_data');
    let tbPonentes = $('#detalle_data_ponentes tbody').length ? $('#detalle_data_ponentes tbody') : $('#tbody_detalle_data_ponentes');
    let tbComite = $('#detalle_data_comite tbody').length ? $('#detalle_data_comite tbody') : $('#tbody_detalle_data_comite');

    tbAsistentes.html(loadingRow); 
    tbPonentes.html(loadingRow); 
    tbComite.html(loadingRow); 
    
    $.ajax({
        url: "../../controller/personal.php?op=listar_temas_personal", 
        type: "post", 
        data: { tem_id: tem_id }, 
        dataType: "json",
        success: function(response) {
            let totalData = (response && response.aaData) ? response.aaData : []; 
            allDataGlobal = totalData; 
            
            detDataLocal = []; 
            ponentesDataLocal = [];
            comiteDataLocal = [];
            
            totalData.forEach(row => {
                let rolTexto = extraerTextoPlano(row[1] || ""); 
                
                if (rolTexto.includes("PONENTE") || rolTexto.includes("EXPOSITOR")) { 
                    ponentesDataLocal.push(row); 
                } 
                else if (rolTexto.includes("COMITE") || rolTexto.includes("ORGANIZADOR")) {
                    comiteDataLocal.push(row);
                } 
                else { 
                    detDataLocal.push(row); 
                }
            });
            
            try { aplicarFiltrosParticipantes(); } catch(e) { console.error("Error Asistentes:", e); }
            try { renderizarTablaPonentes(); } catch(e) { console.error("Error Ponentes:", e); }
            try { renderizarTablaComite(); } catch(e) { console.error("Error Comité:", e); }
        },
        error: function(xhr, status, error) {
            let errorRow = '<tr><td colspan="10" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i> Error al sincronizar listados.</td></tr>';
            tbAsistentes.html(errorRow);
            tbPonentes.html(errorRow);
            tbComite.html(errorRow);
        }
    });
}

function aplicarFiltrosParticipantes() {
    let fSearch = ($('#custom_search').val() || "").trim().toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    
    detDataFiltered = detDataLocal.filter(row => { 
        let rowText = row.map(cell => extraerTextoPlano(cell)).join(" "); 
        return fSearch === "" || rowText.includes(fSearch); 
    });

    if (detSortColumn !== -1) {
        let indicesPart = [0, 1, 5, 6, 7, 8, 9, 10, 11, 12]; 
        let actualIndex = indicesPart[detSortColumn];
        detDataFiltered.sort((a, b) => {
            let valA = extraerTextoPlano(a[actualIndex]); 
            let valB = extraerTextoPlano(b[actualIndex]);
            let numA = parseFloat(valA); 
            let numB = parseFloat(valB);
            if (!isNaN(numA) && !isNaN(numB)) { return detIsAscending ? numA - numB : numB - numA; }
            if (valA < valB) return detIsAscending ? -1 : 1;
            if (valA > valB) return detIsAscending ? 1 : -1;
            return 0;
        });
    }
    detCurrentPage = 1; 
    renderizarTablaParticipantes();
}

function renderizarTablaParticipantes() {
    let tbody = $('#detalle_data tbody').length ? $('#detalle_data tbody') : $('#tbody_detalle_data');
    tbody.empty();

    if (detDataFiltered.length === 0) {
        tbody.append('<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-users fa-2x mb-2 d-block"></i> No hay participantes registrados.</td></tr>');
        actualizarPaginacionParticipantes(); 
        return;
    }
    let start = (detCurrentPage - 1) * detCurrentLimit; 
    let end = start + detCurrentLimit;
    let indicesPart = [0, 1, 5, 6, 7, 8, 9, 10, 11, 12];

    detDataFiltered.slice(start, end).forEach(row => {
        let tr = $('<tr>');
        indicesPart.forEach(idx => { 
            let val = (row[idx] === null || row[idx] === undefined) ? '' : row[idx];
            if (idx === 12) {
                let mId = String(val).match(/constancia\((\d+)\)/) || String(val).match(/eliminar\((\d+)\)/);
                let btnMail = mId ? `<button type="button" onclick="enviarCorreoIndividual(${mId[1]})" class="btn btn-outline-info btn-icon btn-sm" title="Enviar por Correo"><i class="fa fa-envelope"></i></button>` : '';
                tr.append(`<td class="text-center"><div class="d-flex justify-content-center align-items-center" style="gap: 5px; white-space: nowrap;">${val}${btnMail}</div></td>`); 
            } else if (idx === 11) {
                let textoFechas = extraerTextoPlano(val);
                if (textoFechas === "TODAS LAS SESIONES" || textoFechas === "" || textoFechas === "NO DEFINIDO") {
                    tr.append(`<td class="text-center align-middle"><span class="badge px-3 py-2" style="font-size:0.8rem; background-color: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">Todas las sesiones</span></td>`);
                } else {
                    let fechasArr = textoFechas.split(',').map(f => f.trim()).filter(f => f !== "");
                    let badges = fechasArr.map(f => `<span class="badge px-2 py-1 m-1 d-inline-block" style="font-size:0.8rem; background-color: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; box-shadow: 0 1px 2px rgba(0,0,0,0.05); letter-spacing: 0.5px;">${f}</span>`).join('');
                    tr.append(`<td class="text-center align-middle" style="white-space: normal; min-width: 220px;">${badges}</td>`);
                }
            } else {
                tr.append(`<td>${val}</td>`); 
            }
        });
        tbody.append(tr);
    });
    actualizarPaginacionParticipantes();
}

function actualizarPaginacionParticipantes() {
    let total = detDataFiltered.length; 
    let pages = Math.ceil(total / detCurrentLimit) || 1;
    $('#custom_page_indicator').text(`Página ${detCurrentPage} de ${pages}`);
    let start = total === 0 ? 0 : ((detCurrentPage - 1) * detCurrentLimit) + 1;
    let end = Math.min(detCurrentPage * detCurrentLimit, total);
    $('#custom_pagination_info').text(`Mostrando ${start} al ${end} de ${total} registros`);
    $('#btnPagePrev').prop('disabled', detCurrentPage === 1); 
    $('#btnPageNext').prop('disabled', detCurrentPage === pages || total === 0);
}

function configurarCabecerasParticipantes() {
    let theadThs = $('#detalle_data th');
    
    theadThs.each(function(index) {
        if (index < 9) { 
            let th = $(this);
            th.css({'cursor': 'pointer', 'user-select': 'none'}).attr('title', 'Clic para ordenar');
            th.append(' <i class="fa fa-sort text-muted ml-1 order-icon" style="font-size: 0.85em; opacity: 0.5;"></i>');
            
            th.on('click', function() {
                if (detSortColumn === index) { 
                    detIsAscending = !detIsAscending; 
                } else { 
                    detSortColumn = index; 
                    detIsAscending = true; 
                }
                
                $('#detalle_data th').find('.order-icon').remove();
                
                $('#detalle_data th').each(function(i) { 
                    if (i < 9 && i !== index) { 
                        $(this).append(' <i class="fa fa-sort text-muted ml-1 order-icon" style="font-size: 0.85em; opacity: 0.5;"></i>'); 
                    } 
                });
                
                let icon = detIsAscending ? ' <i class="fa fa-sort-asc text-primary ml-1 order-icon" style="font-size: 1em;"></i>' : ' <i class="fa fa-sort-desc text-primary ml-1 order-icon" style="font-size: 1em;"></i>';
                th.append(icon); 
                
                aplicarFiltrosParticipantes();
            });
        }
    });
}

function configurarCabecerasPersonal() {
    let theadThs = $('#personal_data_custom th');
    
    theadThs.each(function(index) {
        let th = $(this);
        if (index > 0) {
            th.css({'cursor': 'pointer', 'user-select': 'none'}).attr('title', 'Clic para ordenar');
            th.append(' <i class="fa fa-sort text-muted ml-1 order-icon-p" style="font-size: 0.85em; opacity: 0.5;"></i>');
            
            th.on('click', function() {
                if (persSortColumn === index) { 
                    persIsAscending = !persIsAscending; 
                } else { 
                    persSortColumn = index; 
                    persIsAscending = true; 
                }
                
                $('#personal_data_custom th').find('.order-icon-p').remove();
                
                $('#personal_data_custom th').each(function(i) { 
                    if (i > 0 && i !== index) { 
                        $(this).append(' <i class="fa fa-sort text-muted ml-1 order-icon-p" style="font-size: 0.85em; opacity: 0.5;"></i>'); 
                    } 
                });
                
                let icon = persIsAscending ? ' <i class="fa fa-sort-asc text-primary ml-1 order-icon-p" style="font-size: 1em;"></i>' : ' <i class="fa fa-sort-desc text-primary ml-1 order-icon-p" style="font-size: 1em;"></i>';
                th.append(icon); 
                
                aplicarFiltroPersonal();
            });
        }
    });
}

function exportarTablaAExcel(dataArray, fileName) {
    if (!dataArray || dataArray.length === 0) {
        Swal.fire('Atención', 'No hay datos para exportar.', 'warning');
        return;
    }
    let csvContent = "data:text/csv;charset=utf-8,\uFEFF";
    let headers = ["Tema", "Participación", "Tipo", "Emisión", "Nombres y Apellidos", "Unidad", "DNI", "Condición Laboral", "Fechas Asistencia"];
    csvContent += headers.join(";") + "\r\n";
    
    let indices = [0, 1, 5, 6, 7, 8, 9, 10, 11];
    
    dataArray.forEach(row => { 
        csvContent += indices.map(idx => `"${extraerTextoPlano(row[idx]).replace(/"/g, '""')}"`).join(";") + "\r\n"; 
    });
    triggerDownloadLink(encodeURI(csvContent), fileName);
}

function triggerDownloadLink(uri, filename) {
    let link = document.createElement("a");
    link.href = uri;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function eliminar(temd_id){
    swal.fire({ title: "Eliminar!", text: "Desea Eliminar el Registro?", icon: "error", confirmButtonText: "Si", showCancelButton: true, cancelButtonText: "No",
    }).then((result) => {
        if (result.value) {
            $.post("../../controller/tema.php?op=eliminar_tema_personal",{temd_id : temd_id}, function () {
                cargarTablasSegmentadas(tem_id_global); 
                Swal.fire({ title: 'Correcto!', text: 'Se Elimino Correctamente', icon: 'success', confirmButtonText: 'Aceptar' });
            });
        }
    });
}

function certificado(temd_id){ emitirDocumentoParticipante(temd_id); }
function constancia(temd_id){ emitirDocumentoParticipante(temd_id); }

function nuevo(){
    if ($('#tem_id').val() == '' || !$('#tem_id').val()) { 
        Swal.fire({ title: 'Error!', text: 'Primero seleccione el tema de capacitación', icon: 'error', confirmButtonText: 'Aceptar' }); 
    } else { 
        listar_personal($('#tem_id').val()); 
        $('#modalmantenimiento').modal('show'); 
    }
}

function ComboParticipacion(temd_id) {
    $.post("../../controller/tema.php?op=mostrar_participacion", { temd_id: temd_id }, function (data) {
        data = JSON.parse(data);
        if (data.tem_nom) { $('#nombre_tema').text(data.tem_nom); }
        $('#nombre_participante').text(data.pers_nom); $('#dni_participante').text(data.pers_dni); $('#estado_participacion').text(data.tip_part);
        $('#tip_part').val(data.tip_part).trigger('change'); $('#temd_id').val(temd_id);
        $('#pon_tem').val(data.pon_tem || ''); $('#pon_ds').val(data.pon_ds || ''); $('#pon_hrs').val(data.pon_hrs).trigger('change');
    });
    $('#modaltipo').modal('show');
}

function listar_personal(tem_id){
    $('#tbody_personal_data').html('<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin fa-2x mb-2 d-block text-primary"></i> Cargando base de datos de servidores públicos...</td></tr>');
    $('#select-all').prop('checked', false);
    $('#search_personal').val(''); $('#filter_condicion_modal').val(''); $('#filter_grupo_modal').val('');
    persSortColumn = -1;

    $('#panel_bulk_paste').hide();
    $('#txt_bulk_dnis').val('');

    $.ajax({ 
        url: "../../controller/personal.php?op=listar_detalle_personal", type: "post", data: { tem_id: tem_id }, dataType: "json", 
        success: function(response) { persDataLocal = (response && response.aaData) ? response.aaData : []; aplicarFiltroPersonal(); },
        error: function() { $('#tbody_personal_data').html('<tr><td colspan="6" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle fa-2x mb-2 d-block"></i> No se pudo obtener el listado del personal.</td></tr>'); }
    });
}

function aplicarFiltroPersonal() {
    let fSearch = ($('#search_personal').val() || "").trim().toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    let fCondicion = ($('#filter_condicion_modal').val() || "").trim().toUpperCase();
    let fGrupo = ($('#filter_grupo_modal').val() || "").trim().toUpperCase();
    
    persDataFiltered = persDataLocal.filter(row => { 
        let rowText = row.map(cell => extraerTextoPlano(cell)).join(" "); 
        let valCondicion = extraerTextoPlano(row[4] || "");
        let valGrupo = extraerTextoPlano(row[5] || "");
        
        return (fSearch === "" || rowText.includes(fSearch)) && 
               (fCondicion === "" || valCondicion.includes(fCondicion)) && 
               (fGrupo === "" || valGrupo.includes(fGrupo));
    });
    
    if (persSortColumn !== -1) {
        persDataFiltered.sort((a, b) => {
            let valA = extraerTextoPlano(a[persSortColumn]); let valB = extraerTextoPlano(b[persSortColumn]);
            let numA = parseFloat(valA); let numB = parseFloat(valB);
            if (!isNaN(numA) && !isNaN(numB)) { return persIsAscending ? numA - numB : numB - numA; }
            if (valA < valB) return persIsAscending ? -1 : 1;
            if (valA > valB) return persIsAscending ? 1 : -1;
            return 0;
        });
    }
    renderizarTablaPersonal();
}

function renderizarTablaPersonal() {
    let tbody = $('#tbody_personal_data'); tbody.empty();
    if (!persDataFiltered || persDataFiltered.length === 0) { 
        tbody.append('<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-users fa-2x mb-2 d-block"></i> No se encontraron servidores públicos con los filtros seleccionados.</td></tr>'); return; 
    }
    persDataFiltered.forEach(row => { 
        let tr = $('<tr>'); 
        row.forEach((cell, idx) => { 
            let safeCell = (cell === null || cell === undefined) ? '---' : cell;
            if (idx === 0) { tr.append(`<td class="text-center align-middle">${safeCell}</td>`); } 
            else if (idx === 4) {
                let cellStr = String(safeCell); let cellLower = cellStr.toLowerCase();
                let badgeClass = 'badge-secondary';
                if (cellLower.includes('nombrado')) badgeClass = 'badge-warning text-dark';
                else if (cellLower.includes('indeterminado') || cellLower.includes('contratado')) badgeClass = 'badge-info';
                else if (cellLower.includes('cas')) badgeClass = 'badge-danger';
                tr.append(`<td class="align-middle"><span class="badge ${badgeClass} px-2 py-1">${cellStr}</span></td>`);
            } else { tr.append(`<td class="align-middle">${safeCell}</td>`); }
        }); 
        tbody.append(tr); 
    });
}

function registrardetalle() {
    var pers_ids_seleccionados = []; 
    var nombres_seleccionados = [];

    $('#tbody_personal_data input[type="checkbox"]:checked').each(function () { 
        if($(this).attr('id') !== 'select-all') {
            pers_ids_seleccionados.push($(this).val()); 
            nombres_seleccionados.push($(this).closest('tr').find('td:nth-child(2)').text().trim());
        }
    });

    if (pers_ids_seleccionados.length === 0) { 
        Swal.fire({ title: '¡Atención!', text: 'Debe seleccionar al menos un participante.', icon: 'warning', confirmButtonColor: '#005c97' }); 
        return;
    }

    var selectedRole = $('#modal_tip_part').val().trim();
    let selectedRoleNormalizado = selectedRole.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toUpperCase();

    let fechasArray = $('#modal_fechas_asistencia').val() || [];
    let fechas_texto = fechasArray.join(', ');
    let sinFechasEspecificas = (fechas_texto.trim() === "");
    if (sinFechasEspecificas) fechas_texto = "Todas las sesiones"; 

    let bloqueadosError = [];

    for (let i = 0; i < pers_ids_seleccionados.length; i++) {
        let currentId = pers_ids_seleccionados[i];
        let currentName = nombres_seleccionados[i];

        let registrosPrevios = allDataGlobal.filter(row => String(row[4]) === String(currentId));

        let registroMismoRol = registrosPrevios.find(row => {
            let rolBD = extraerTextoPlano(row[1] || "");
            return rolBD.includes(selectedRoleNormalizado);
        });

        if (registroMismoRol) {
            if (sinFechasEspecificas) {
                bloqueadosError.push(`<b>${currentName}</b> <br><span class="text-danger small">Ya está registrado como <b>${selectedRole}</b>. Especifique nuevas fechas obligatoriamente.</span>`);
            } else {
                let fechasBDTexto = extraerTextoPlano(registroMismoRol[11] || "Todas las sesiones");
                let fechasBDArray = fechasBDTexto.split(',').map(f => f.trim().toUpperCase());
                
                let todasLasFechasYaExisten = fechasArray.every(fechaNueva => fechasBDArray.includes(fechaNueva.trim().toUpperCase()));
                if (todasLasFechasYaExisten) {
                    bloqueadosError.push(`<b>${currentName}</b> <br><span class="text-danger small">Ya está registrado como <b>${selectedRole}</b> en estas mismas fechas.</span>`);
                }
            }
        }
    }

    if (bloqueadosError.length > 0) {
        let errorHtml = `<div style="text-align: left; max-height: 200px; overflow-y: auto; background: #fee2e2; padding: 15px; border-radius: 8px; border: 1px solid #fca5a5; font-size: 13px; line-height: 1.5;">`;
        errorHtml += bloqueadosError.join('<hr style="margin: 8px 0; border-top: 1px dashed #fca5a5;">') + `</div>`;
        Swal.fire({ title: 'Inscripción Bloqueada', html: `<p class="mb-3 text-muted" style="font-size: 14px;">Conflictos encontrados:</p>` + errorHtml, icon: 'error', confirmButtonColor: '#005c97', confirmButtonText: 'Corregir Selección' });
        return; 
    }

    const formData = new FormData();
    formData.append('tem_id', $('#tem_id').val()); 
    formData.append('pers_id', pers_ids_seleccionados.join(',')); 
    formData.append('tip_part', selectedRole); 
    formData.append('pon_tem', 'No definido'); 
    formData.append('pon_ds', fechas_texto); 
    formData.append('pon_hrs', 'No definido'); 

    Swal.fire({ title: 'Guardando registros...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

    $.ajax({
        url: "../../controller/tema.php?op=insert_tema_personal", type: "POST", data: formData, contentType: false, processData: false,
        success: function (data) {
            $('#modalmantenimiento').modal('hide');
            cargarTablasSegmentadas(tem_id_global); 
            Swal.fire({ title: '¡Incorporación Exitosa!', text: `Se registraron o actualizaron ${pers_ids_seleccionados.length} participante(s).`, icon: 'success' });
        }
    });
}

function renderizarTablaPonentes() {
    let tbody = $('#detalle_data_ponentes tbody').length ? $('#detalle_data_ponentes tbody') : $('#tbody_detalle_data_ponentes'); 
    tbody.empty();

    if (ponentesDataLocal.length === 0) {
        tbody.append('<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-microphone fa-2x mb-2 d-block opacity-50"></i> No hay ponentes registrados.</td></tr>');
        return;
    }

    ponentesDataLocal.forEach(row => {
        let tr = $('<tr>');
        let indices = [0, 1, 5, 6, 7, 8, 9, 10, 11, 12]; 
        
        indices.forEach(idx => { 
            let val = (row[idx] === null || row[idx] === undefined) ? '' : row[idx];
            if (idx === 12) {
                let mId = String(val).match(/constancia\((\d+)\)/) || String(val).match(/eliminar\((\d+)\)/);
                let btnMail = mId ? `<button type="button" onclick="enviarCorreoIndividual(${mId[1]})" class="btn btn-outline-info btn-icon btn-sm" title="Enviar por Correo"><i class="fa fa-envelope"></i></button>` : '';
                tr.append(`<td class="text-center"><div class="d-flex justify-content-center align-items-center" style="gap: 5px; white-space: nowrap;">${val}${btnMail}</div></td>`); 
            } else if (idx === 11) {
                let textoFechas = extraerTextoPlano(val);
                if (textoFechas === "TODAS LAS SESIONES" || textoFechas === "" || textoFechas === "NO DEFINIDO") {
                    tr.append(`<td class="text-center align-middle"><span class="badge px-3 py-2" style="font-size:0.8rem; background-color: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">Todas las sesiones</span></td>`);
                } else {
                    let fechasArr = textoFechas.split(',').map(f => f.trim()).filter(f => f !== "");
                    let badges = fechasArr.map(f => `<span class="badge px-2 py-1 m-1 d-inline-block" style="font-size:0.8rem; background-color: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; box-shadow: 0 1px 2px rgba(0,0,0,0.05); letter-spacing: 0.5px;">${f}</span>`).join('');
                    tr.append(`<td class="text-center align-middle" style="white-space: normal; min-width: 220px;">${badges}</td>`);
                }
            } else {
                tr.append(`<td>${val}</td>`); 
            }
        });
        tbody.append(tr);
    });
}

function renderizarTablaComite() {
    let tbody = $('#detalle_data_comite tbody').length ? $('#detalle_data_comite tbody') : $('#tbody_detalle_data_comite'); 
    tbody.empty();

    if (comiteDataLocal.length === 0) {
        tbody.append('<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-sitemap fa-2x mb-2 d-block opacity-50"></i> No hay comité registrado.</td></tr>');
        return;
    }

    comiteDataLocal.forEach(row => {
        let tr = $('<tr>');
        let indices = [0, 1, 5, 6, 7, 8, 9, 10, 11, 12]; 
        
        indices.forEach(idx => { 
            let val = (row[idx] === null || row[idx] === undefined) ? '' : row[idx];
            if (idx === 12) {
                let mId = String(val).match(/constancia\((\d+)\)/) || String(val).match(/eliminar\((\d+)\)/);
                let btnMail = mId ? `<button type="button" onclick="enviarCorreoIndividual(${mId[1]})" class="btn btn-outline-info btn-icon btn-sm" title="Enviar por Correo"><i class="fa fa-envelope"></i></button>` : '';
                tr.append(`<td class="text-center"><div class="d-flex justify-content-center align-items-center" style="gap: 5px; white-space: nowrap;">${val}${btnMail}</div></td>`); 
            } else if (idx === 11) {
                let textoFechas = extraerTextoPlano(val);
                if (textoFechas === "TODAS LAS SESIONES" || textoFechas === "" || textoFechas === "NO DEFINIDO") {
                    tr.append(`<td class="text-center align-middle"><span class="badge px-3 py-2" style="font-size:0.8rem; background-color: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd;">Todas las sesiones</span></td>`);
                } else {
                    let fechasArr = textoFechas.split(',').map(f => f.trim()).filter(f => f !== "");
                    let badges = fechasArr.map(f => `<span class="badge px-2 py-1 m-1 d-inline-block" style="font-size:0.8rem; background-color: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; box-shadow: 0 1px 2px rgba(0,0,0,0.05); letter-spacing: 0.5px;">${f}</span>`).join('');
                    tr.append(`<td class="text-center align-middle" style="white-space: normal; min-width: 220px;">${badges}</td>`);
                }
            } else {
                tr.append(`<td>${val}</td>`); 
            }
        });
        tbody.append(tr);
    });
}

function eliminarTodosLosParticipantes() {
    let tem_id = tem_id_global || $('#tem_id').val();
    if (!tem_id || tem_id === "") { Swal.fire('Atención', 'Primero debes seleccionar una capacitación.', 'warning'); return; }

    let rolActivo = ''; let textoRol = ''; let cantidadRegistros = 0;

    if ($('#participantes').hasClass('active') || $('#participantes').hasClass('show')) {
        rolActivo = 'ASISTENTE'; textoRol = 'los PARTICIPANTES (Asistentes)'; cantidadRegistros = detDataLocal.length;
    } else if ($('#ponentes').hasClass('active') || $('#ponentes').hasClass('show')) {
        rolActivo = 'PONENTE'; textoRol = 'los PONENTES / EXPOSITORES'; cantidadRegistros = ponentesDataLocal.length;
    } else if ($('#comite').hasClass('active') || $('#comite').hasClass('show')) {
        rolActivo = 'COMITE'; textoRol = 'los miembros del COMITÉ ORGANIZADOR'; cantidadRegistros = comiteDataLocal.length;
    }

    if (cantidadRegistros === 0) { Swal.fire('Atención', `No hay registros de ${textoRol} para eliminar.`, 'info'); return; }

    Swal.fire({
        title: `¿Vaciar ${textoRol}?`,
        text: `Estás a punto de eliminar a TODOS ${textoRol} de esta capacitación. ¡Los registros de las otras pestañas NO se verán afectados!`,
        icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: '<i class="fa fa-trash"></i> Sí, vaciar esta pestaña', cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({ title: 'Eliminando...', text: 'Por favor espere.', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            $.post("../../controller/tema.php?op=eliminar_todos_participantes_rol", { tem_id: tem_id, rol: rolActivo }, function () {
                cargarTablasSegmentadas(tem_id); 
                Swal.fire('¡Eliminados!', `Los registros de ${textoRol} han sido retirados exitosamente.`, 'success');
            }).fail(function() { Swal.fire('Error', 'Hubo un problema de conexión con el servidor.', 'error'); });
        }
    });
}

function limpiarPanelDeCapacitacion() {
    $('#add_button, #btn_enviar_todo').prop('disabled', true);
    allDataGlobal = []; detDataLocal = []; aplicarFiltrosParticipantes(); 
    $('#tem_nom, #tip_doc, #tem_tip, #tem_modal, #cred_cant, #ausp_acad, #uni_id, #tem_ds, #tem_hrs, #hrs_aca, #tem_ems, #tem_year').text('---');
}

function cargarPlantillaTema(tem_id) {
    let tip_doc_context = $('#context_tip_doc').val() || 'Constancia';
    $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tip_doc_context }, function(data) {
        if (data && data.trim() !== "" && data.trim() !== "null" && data.trim() !== "[]" && data.trim() !== "false") {
            try {
                plantillaDataActual = JSON.parse(data);
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Plantilla Maestra Lista', text: 'Se aplicará el diseño oficial de ' + tip_doc_context, showConfirmButton: false, timer: 3000 });
            } catch(e) { console.error("Error al procesar la plantilla:", e); plantillaDataActual = null; }
        } else { plantillaDataActual = null; }
    });
}

// ==========================================
// NUEVO MOTOR: EMISIÓN INDIVIDUAL PHP
// ==========================================
function emitirDocumentoParticipante(temd_id) {
    if (!plantillaDataActual || !plantillaDataActual.plant_id) {
        Swal.fire('Sin Diseño Asignado', 'Debe crear un diseño maestro en el Diseñador de Plantillas primero.', 'warning'); return;
    }
    Swal.fire({ title: 'Generando Documento...', text: 'Procesando diseño y datos institucionales...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    
    $.ajax({
        url: "../../controller/plantilla.php?op=generar_json_impresion",
        type: "POST",
        data: { temd_id: temd_id, plant_id: plantillaDataActual.plant_id },
        dataType: "text", // Leemos crudo para evitar cuelgues
        success: function(data) {
            Swal.close();
            
            // Si el servidor devolvió "vacío" o "blanco"
            if (!data || data.trim() === "") {
                Swal.fire('Error PHP', 'El servidor devolvió una respuesta vacía. Revisa la base de datos.', 'error');
                return;
            }

            try {
                let jsonGenerado = (typeof data === 'object') ? data : JSON.parse(data);
                if(jsonGenerado.error) { Swal.fire('Atención', jsonGenerado.error, 'warning'); return; }
                generarPDFDesdeJSONBackend(jsonGenerado);
            } catch(e) { 
                console.error("Data sucia recibida:", data);
                Swal.fire({
                    title: 'Error de Servidor', 
                    html: `Existe un error oculto en PHP que ensució la respuesta:<br><textarea style="width:100%; height:80px; margin-top:10px; font-size:11px; border:1px solid #dc3545;">${data}</textarea>`, 
                    icon: 'error'
                }); 
            }
        },
        error: function() {
            Swal.fire('Fallo de Conexión', 'No se pudo comunicar con el servidor.', 'error');
        }
    });
}

// Reemplaza también el fetch de descargas masivas (está al final de tu archivo JS):
function fetchJSONBackendAsync(temd_id, plant_id) {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: "../../controller/plantilla.php?op=generar_json_impresion",
            type: "POST",
            data: { temd_id: temd_id, plant_id: plant_id },
            dataType: "text",
            success: function(data) {
                if (!data || data.trim() === "") { reject("El servidor devolvió un registro en blanco."); return; }
                try {
                    let parseado = (typeof data === 'object') ? data : JSON.parse(data);
                    if(parseado.error) reject(parseado.error);
                    else resolve(parseado);
                } catch(e) { reject("PHP arrojó un error en la cadena JSON."); }
            },
            error: function() { reject("Fallo de red al solicitar certificado."); }
        });
    });
}

function generarPDFDesdeJSONBackend(jsonGenerado) {
    var jsonFront = jsonGenerado.front || jsonGenerado;
    var jsonBack = jsonGenerado.back || null;
    var bgFrontUrl = plantillaDataActual.bg_anverso || jsonGenerado.bgFrontUrl || "";
    var bgBackUrl = plantillaDataActual.bg_reverso || jsonGenerado.bgBackUrl || "";

    fabricCanvasD.clear();
    fabricCanvasD.loadFromJSON(jsonFront, function() {
        ajustarTextosResponsivosCanvas(fabricCanvasD, jsonFront);
        aplicarFondoCanvas(fabricCanvasD, bgFrontUrl, function() {
            estamparQRValidezCanvas(fabricCanvasD, jsonGenerado, function() {
                var imgDataAnverso = fabricCanvasD.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                if (jsonBack && Object.keys(jsonBack).length > 0) {
                    fabricCanvasP.clear();
                    fabricCanvasP.loadFromJSON(jsonBack, function() {
                        ajustarTextosResponsivosCanvas(fabricCanvasP, jsonBack);
                        aplicarFondoCanvas(fabricCanvasP, bgBackUrl, function() {
                            var imgDataReverso = fabricCanvasP.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                            var doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                            doc.addImage(imgDataAnverso, 'JPEG', 0, 0, 297, 210);
                            doc.addPage();
                            doc.addImage(imgDataReverso, 'JPEG', 0, 0, 297, 210);
                            window.open(doc.output('bloburl'), '_blank');
                        });
                    });
                } else {
                    var doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                    doc.addImage(imgDataAnverso, 'JPEG', 0, 0, 297, 210);
                    window.open(doc.output('bloburl'), '_blank');
                }
            });
        });
    });
}

function estamparQRValidezCanvas(fCanvas, jsonMeta, callback) {
    if (!fCanvas || !jsonMeta || (!jsonMeta.qr_verif_url && !jsonMeta.qr_data_url)) {
        if (callback) callback();
        return;
    }

    var imgSrc = jsonMeta.qr_data_url || '';
    if (typeof QRious !== 'undefined' && jsonMeta.qr_verif_url) {
        var qr = new QRious({
            value: jsonMeta.qr_verif_url,
            size: 240,
            level: 'M',
            background: '#ffffff',
            foreground: '#0f172a'
        });
        imgSrc = qr.toDataURL('image/png');
    }

    if (!imgSrc) {
        if (callback) callback();
        return;
    }

    fabric.Image.fromURL(imgSrc, function(qrImg) {
        if (!qrImg || !qrImg.width) {
            if (callback) callback();
            return;
        }
        var qrSize = 84;
        var posX = fCanvas.width - qrSize - 32;
        var posY = 122; // Debajo del membrete superior para no tapar el logo
        qrImg.set({
            left: posX,
            top: posY,
            scaleX: qrSize / qrImg.width,
            scaleY: qrSize / qrImg.height,
            originX: 'left',
            originY: 'top'
        });
        var codTxt = jsonMeta.codigo_registro ? ('Validez QR\n' + jsonMeta.codigo_registro) : 'Validez QR';
        var lblQR = new fabric.Textbox(codTxt, {
            left: posX + (qrSize / 2),
            top: posY + qrSize + 4,
            width: 115,
            fontSize: 9,
            fontFamily: 'Montserrat',
            fontWeight: 'bold',
            fill: '#334155',
            textAlign: 'center',
            originX: 'center'
        });
        fCanvas.add(qrImg, lblQR);
        fCanvas.renderAll();
        if (callback) callback();
    });
}

function ajustarTextosResponsivosCanvas(fCanvas, jsonObj) {
    if (!fCanvas) return;
    if (jsonObj && jsonObj.width && jsonObj.height) {
        fCanvas.setDimensions({ width: jsonObj.width, height: jsonObj.height });
    }
    var maxSafeW = fCanvas.width - 70;
    var textObjs = [];

    fCanvas.getObjects().forEach(function(obj) {
        if (!obj || (obj.type !== 'textbox' && obj.type !== 'text' && obj.type !== 'i-text')) return;
        textObjs.push(obj);

        // Hornear scaleX/scaleY en fontSize y width para evitar deformaciones o espaciado roto
        var sx = obj.scaleX || 1;
        var sy = obj.scaleY || 1;
        if (sx !== 1 || sy !== 1) {
            if (obj.type === 'textbox') {
                obj.set({
                    width: Math.max(80, Math.round((obj.width || 300) * sx)),
                    fontSize: Math.max(9, Math.round((obj.fontSize || 14) * sy)),
                    scaleX: 1,
                    scaleY: 1
                });
            } else {
                obj.set({
                    fontSize: Math.max(9, Math.round((obj.fontSize || 14) * Math.min(sx, sy))),
                    scaleX: 1,
                    scaleY: 1
                });
            }
        }

        // Evitar bug de espaciado en Fabric.js con justify + cursiva
        if (obj.textAlign === 'justify') {
            obj.set('textAlign', 'center');
        }

        if (obj.type === 'textbox') {
            if (obj.width > maxSafeW) {
                obj.set('width', maxSafeW);
                if (obj.originX === 'center') obj.set('left', fCanvas.width / 2);
            }
            obj.initDimensions();
        }

        var fontSize = obj.fontSize || 14;
        var minFont = Math.max(9, Math.floor(fontSize * 0.5));
        var txtStr = (obj.text || '').trim();
        var isSingleLineCandidate = txtStr.indexOf('\n') === -1 && txtStr.length <= 55;
        var isShortOrTitle = txtStr.indexOf('\n') === -1 && txtStr.length <= 140;

        if (obj.type === 'text' || obj.type === 'i-text') {
            while (obj.getScaledWidth() > maxSafeW && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
            }
        } else if (obj.type === 'textbox') {
            var maxLinesAllowed = isSingleLineCandidate ? 1 : (isShortOrTitle ? 2 : 6);
            while (((obj._textLines && obj._textLines.length > maxLinesAllowed) || obj.getScaledWidth() > maxSafeW + 10) && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
                obj.initDimensions();
            }
        }
        obj.setCoords();
    });

    // Pasada 2: Evitar superposición vertical cuando un título o párrafo ocupa varias líneas
    var minGap = 8;
    var maxBottom = fCanvas.height - 22;
    for (var pass = 0; pass < 3; pass++) {
        textObjs.sort(function(a, b) {
            return a.getBoundingRect(true).top - b.getBoundingRect(true).top;
        });
        var changed = false;
        for (var i = 0; i < textObjs.length; i++) {
            var prev = textObjs[i];
            var pBox = prev.getBoundingRect(true);
            for (var j = i + 1; j < textObjs.length; j++) {
                var curr = textObjs[j];
                var cBox = curr.getBoundingRect(true);
                var horizOverlap = !(cBox.left >= pBox.left + pBox.width - 6 || cBox.left + cBox.width <= pBox.left + 6);
                if (!horizOverlap) continue;

                var requiredTop = pBox.top + pBox.height + minGap;
                if (cBox.top < requiredTop) {
                    var delta = requiredTop - cBox.top;
                    if (cBox.top + cBox.height + delta <= maxBottom) {
                        curr.set('top', (curr.top || 0) + delta);
                        curr.setCoords();
                        changed = true;
                    } else {
                        // Si ya no hay espacio abajo, reducir ligeramente fuente de ambos para que quepan
                        if ((prev.fontSize || 12) > 9) {
                            prev.set('fontSize', prev.fontSize - 1);
                            if (prev.type === 'textbox') prev.initDimensions();
                            prev.setCoords();
                            pBox = prev.getBoundingRect(true);
                            changed = true;
                        }
                        if ((curr.fontSize || 12) > 9) {
                            curr.set('fontSize', curr.fontSize - 1);
                            if (curr.type === 'textbox') curr.initDimensions();
                            curr.setCoords();
                            changed = true;
                        }
                    }
                }
            }
        }
        if (!changed) break;
    }

    fCanvas.renderAll();
}

function aplicarFondoCanvas(fCanvas, bgUrl, callback) {
    if (bgUrl && bgUrl !== "") {
        fabric.Image.fromURL(bgUrl, function(img) {
            if (!img || !img.width) { callback(); return; }
            img.set({ scaleX: fCanvas.width / img.width, scaleY: fCanvas.height / img.height, originX: 'left', originY: 'top' });
            fCanvas.setBackgroundImage(img, function() { fCanvas.renderAll(); callback(); });
        });
    } else {
        fCanvas.backgroundImage = null;
        fCanvas.setBackgroundColor('#ffffff', function() { fCanvas.renderAll(); callback(); });
    }
}

// ==========================================
// NUEVO MOTOR: DESCARGA MASIVA ASÍNCRONA (UNIVERSAL)
// ==========================================
async function emitirConsolidadoPDF(dataArray, nombreGrupo) {
    if (!plantillaDataActual || !plantillaDataActual.plant_id) {
        Swal.fire('Sin Diseño Asignado', 'Debe crear un diseño maestro en el Diseñador de Plantillas primero.', 'warning'); return;
    }

    if (!dataArray || dataArray.length === 0) {
        Swal.fire('Sin registros', `No hay ${nombreGrupo} registrados para generar el consolidado.`, 'info'); return;
    }

    let totalConstancias = dataArray.length;
    let confirm = await Swal.fire({
        title: `¿Generar ${totalConstancias} constancias?`,
        text: `Este proceso unirá todos los registros de ${nombreGrupo} en un solo archivo PDF. Puede demorar unos minutos.`,
        icon: 'question', showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d', confirmButtonText: '<i class="fa fa-file-pdf-o"></i> Sí, Iniciar', cancelButtonText: 'Cancelar'
    });
    if (!confirm.isConfirmed) return;

    Swal.fire({
        title: 'Procesando Lote de Constancias',
        html: `
            <div class="mb-3 text-muted" style="font-size: 14px;">Renderizando imágenes en alta calidad...</div>
            <div class="progress" style="height: 20px; border-radius: 10px;">
                <div id="pdf-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" style="width: 0%;">0%</div>
            </div>
            <div id="pdf-progress-text" class="mt-2 font-weight-bold text-danger">0 de ${totalConstancias}</div>
        `,
        allowOutsideClick: false, showConfirmButton: false
    });

    try {
        var doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        var bgFrontUrl = plantillaDataActual.bg_anverso || "";
        var bgBackUrl = plantillaDataActual.bg_reverso || "";

        for (let i = 0; i < totalConstancias; i++) {
            let row = dataArray[i];
            
            // FIX 2: Extracción inteligente del ID. Buscamos el ID oculto dentro del botón HTML de "Acciones" (la última columna)
            let lastColHTML = row[row.length - 1] || "";
            let matchID = lastColHTML.match(/constancia\((\d+)\)/) || lastColHTML.match(/certificado\((\d+)\)/) || lastColHTML.match(/eliminar\((\d+)\)/);
            let temd_id = matchID ? matchID[1] : 0;
            
            if (!temd_id || temd_id == 0) continue; // Si no hay ID válido, omitimos este registro

            let jsonData = await fetchJSONBackendAsync(temd_id, plantillaDataActual.plant_id);
            
            var jsonFront = jsonData.front || jsonData;
            var jsonBack = jsonData.back || null;

            let imgDataAnverso = await renderCanvasAsync(fabricCanvasD, jsonFront, bgFrontUrl);
            
            if (i > 0) doc.addPage();
            doc.addImage(imgDataAnverso, 'JPEG', 0, 0, 297, 210);

            if (jsonBack && Object.keys(jsonBack).length > 0) {
                let imgDataReverso = await renderCanvasAsync(fabricCanvasP, jsonBack, bgBackUrl);
                doc.addPage();
                doc.addImage(imgDataReverso, 'JPEG', 0, 0, 297, 210);
            }

            let porcentaje = Math.round(((i + 1) / totalConstancias) * 100);
            $('#pdf-progress-bar').css('width', porcentaje + '%').text(porcentaje + '%');
            $('#pdf-progress-text').text(`${i + 1} de ${totalConstancias}`);
            
            await new Promise(r => setTimeout(r, 50)); 
        }

        let nombreTema = $('#tem_nom').text().replace(/[^a-zA-Z0-9]/g, "_").substring(0, 20);
        doc.save(`Consolidado_${nombreGrupo}_${nombreTema}.pdf`);
        
        Swal.fire('¡Proceso Terminado!', `Se descargó el archivo PDF con ${totalConstancias} constancias.`, 'success');
    } catch (error) { 
        console.error(error);
        Swal.fire('Error de Procesamiento', 'Ocurrió un error al compilar las constancias. Verifica la consola para más detalles.', 'error'); 
    }
}


function renderCanvasAsync(fCanvas, json, bgUrl) {
    return new Promise((resolve) => {
        fCanvas.clear();
        fCanvas.loadFromJSON(json, function() {
            ajustarTextosResponsivosCanvas(fCanvas, json);
            if (bgUrl && bgUrl !== "") {
                fabric.Image.fromURL(bgUrl, function(img) {
                    if (img && img.width) {
                        img.set({ scaleX: fCanvas.width / img.width, scaleY: fCanvas.height / img.height, originX: 'left', originY: 'top' });
                        fCanvas.setBackgroundImage(img, function() {
                            fCanvas.renderAll();
                            resolve(fCanvas.toDataURL({ format: 'jpeg', quality: 0.9, multiplier: 1.5 })); 
                        });
                    } else {
                        fCanvas.renderAll();
                        resolve(fCanvas.toDataURL({ format: 'jpeg', quality: 0.9, multiplier: 1.5 }));
                    }
                });
            } else {
                fCanvas.backgroundImage = null;
                fCanvas.setBackgroundColor('#ffffff', function() {
                    fCanvas.renderAll();
                    resolve(fCanvas.toDataURL({ format: 'jpeg', quality: 0.9, multiplier: 1.5 }));
                });
            }
        });
    });
}

// =========================================================================
// EVALUACIÓN MULTI-EXCEL (UNIFICADO DE CERTIFICACIÓN)
// =========================================================================
let certAptosDnis = [];
let dictAsistencia = {};
let dictPre = {};
let dictPost = {};
let totalSesionesGlobal = 1;

$(document).ready(function() {
    $('#modalEmisionTabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        let targetTab = $(e.target).attr("href");
        if (targetTab === '#content-registro') {
            $('#btn_seleccionar_aptos').hide();
            $('#btn_modal_insertar').show();
        } else if (targetTab === '#content-evaluacion') {
            $('#btn_modal_insertar').hide();
            $('#btn_seleccionar_aptos').show();
            if (temaDataActual) {
                let diasEjecucion = temaDataActual.tem_ds || "";
                let numSesiones = diasEjecucion.split(/,| y /).filter(d => d.trim() !== '').length;
                totalSesionesGlobal = numSesiones > 0 ? numSesiones : 1;
                $('#lbl_total_sesiones').text(`${totalSesionesGlobal} Sesiones`);
            }
        }
    });

    $('#config_pretest').on('change', function() {
        let isChecked = $(this).is(':checked');
        $('#box_file_pre').toggle(isChecked);
        $('#col_pre').toggle(isChecked);
    });

    $('#config_posttest').on('change', function() {
        let isChecked = $(this).is(':checked');
        $('#box_file_post').toggle(isChecked);
        $('#col_post').toggle(isChecked);
    });

    $('#btn_procesar_cruce').on('click', async function() {
        if (!temaDataActual) {
            Swal.fire('Error', 'Seleccione una capacitación primero.', 'warning');
            return;
        }
        if (typeof XLSX === 'undefined') {
            Swal.fire('Error', 'La librería de lectura Excel aún no cargó.', 'error');
            return;
        }

        let fileAsist = document.getElementById('file_asist').files[0];
        let filePre = document.getElementById('file_pre').files[0];
        let filePost = document.getElementById('file_post').files[0];
        let reqPre = $('#config_pretest').is(':checked');
        let reqPost = $('#config_posttest').is(':checked');

        if (!fileAsist) { Swal.fire('Falta archivo', 'El Excel de Asistencias es obligatorio.', 'warning'); return; }
        if (reqPre && !filePre) { Swal.fire('Falta archivo', 'El Excel de Pre-Test es obligatorio.', 'warning'); return; }
        if (reqPost && !filePost) { Swal.fire('Falta archivo', 'El Excel de Post-Test es obligatorio.', 'warning'); return; }

        Swal.fire({ title: 'Cruzando Datos...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
        dictAsistencia = await leerExcelComoDiccionario(fileAsist, 'ASIST');
        if (reqPre) dictPre = await leerExcelComoDiccionario(filePre, 'NOTA');
        if (reqPost) dictPost = await leerExcelComoDiccionario(filePost, 'NOTA');
        ejecutarEvaluacionFinal();
        Swal.close();
    });

    $('#btn_seleccionar_aptos').on('click', function() {
        if (certAptosDnis.length === 0) return;

        let marcados = 0;
        $('#tbody_personal_data tr').each(function() {
            let dniCelda = $(this).find('td:nth-child(3)').text().trim();
            if (/^\d{4,7}$/.test(dniCelda)) dniCelda = dniCelda.padStart(8, '0');
            if (certAptosDnis.includes(dniCelda)) {
                $(this).find('input[type="checkbox"]').prop('checked', true);
                marcados++;
            }
        });

        $('#modalEmisionTabs a[href="#content-registro"]').tab('show');
        Swal.fire('Aptos Marcados', `Se seleccionaron ${marcados} participantes aptos en la lista. Ahora presione "Confirmar Inserción" para registrarlos.`, 'success');
    });
});

function leerExcelComoDiccionario(file, palabraClaveValor) {
    return new Promise((resolve) => {
        let reader = new FileReader();
        reader.onload = function(e) {
            let data = new Uint8Array(e.target.result);
            let workbook = XLSX.read(data, { type: 'array' });
            let rows = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], { defval: '' });
            let dict = {};
            rows.forEach(row => {
                let dniKey = Object.keys(row).find(k => k.toUpperCase().includes('DNI'));
                let valKey = Object.keys(row).find(k => k.toUpperCase().includes(palabraClaveValor) || k.toUpperCase() === 'PRE' || k.toUpperCase() === 'POST');
                if (dniKey && valKey) {
                    let dniStr = String(row[dniKey]).trim();
                    if (/^\d{4,7}$/.test(dniStr)) dniStr = dniStr.padStart(8, '0');
                    dict[dniStr] = String(row[valKey]).trim();
                }
            });
            resolve(dict);
        };
        reader.readAsArrayBuffer(file);
    });
}

function ejecutarEvaluacionFinal() {
    let tbody = $('#tbody_evaluacion');
    tbody.empty();
    certAptosDnis = [];

    let reqAsist = parseFloat($('#config_asistencia').val());
    let reqPre = $('#config_pretest').is(':checked');
    let reqPost = $('#config_posttest').is(':checked');
    let dnisEvaluar = Object.keys(dictAsistencia);

    if (dnisEvaluar.length === 0) {
        tbody.html('<tr><td colspan="6" class="text-center text-muted py-4">No se encontraron DNIs válidos en el archivo de asistencias.</td></tr>');
        $('#lbl_aptos_count').text('0 Aptos detectados');
        $('#btn_seleccionar_aptos').prop('disabled', true);
        return;
    }

    let aptosCount = 0;
    dnisEvaluar.forEach(dni => {
        let matchPers = persDataLocal.find(p => {
            let d = String(p.pers_dni || '').trim();
            if (/^\d{4,7}$/.test(d)) d = d.padStart(8, '0');
            return d === dni;
        });
        let nombre = matchPers ? matchPers.pers_nom : 'No encontrado en padrón';

        let asistidasRaw = dictAsistencia[dni] !== undefined ? dictAsistencia[dni] : '';
        let valPre = reqPre ? (dictPre[dni] !== undefined ? dictPre[dni] : '') : '';
        let valPost = reqPost ? (dictPost[dni] !== undefined ? dictPost[dni] : '') : '';

        let esApto = true;
        let motivo = 'Apto';
        let numAsist = parseFloat(asistidasRaw);
        if (isNaN(numAsist)) numAsist = 0;
        let pctAsist = Math.round((numAsist / totalSesionesGlobal) * 100);

        if (!matchPers) { esApto = false; motivo = 'DNI no registrado en Personal'; }
        else if (pctAsist < reqAsist) { esApto = false; motivo = `Inasistencias (${pctAsist}%)`; }
        else if (reqPre && valPre === '') { esApto = false; motivo = 'Falta Pre-Test'; }
        else if (reqPost) {
            let postNum = parseFloat(valPost);
            if (valPost === '' || isNaN(postNum) || postNum < 14) {
                esApto = false;
                motivo = valPost === '' ? 'Falta Post-Test' : `Reprobado (${postNum})`;
            }
        }

        let badgeClass = esApto ? 'badge-success' : 'badge-danger';
        tbody.append(`
            <tr>
                <td>${dni}</td>
                <td>${nombre}</td>
                <td class="text-center font-weight-bold">${pctAsist}%</td>
                <td class="text-center" ${reqPre ? '' : 'style="display:none;"'}>${valPre === '' ? '-' : valPre}</td>
                <td class="text-center" ${reqPost ? '' : 'style="display:none;"'}>${valPost === '' ? '-' : valPost}</td>
                <td class="text-center"><span class="badge ${badgeClass} px-2 py-1">${motivo}</span></td>
            </tr>
        `);

        if (esApto) {
            aptosCount++;
            certAptosDnis.push(dni);
        }
    });

    $('#lbl_aptos_count').text(`${aptosCount} Aptos detectados`);
    $('#btn_seleccionar_aptos').prop('disabled', aptosCount === 0);
}

init();

// =========================================================================
// SOLICITUD DE FIRMAS DIGITALES Y LÍNEA DE TIEMPO (SOLO ADMINISTRADOR)
// =========================================================================
let jefesDisponiblesCache = [];

$(document).ready(function() {
    $('#chk_all_jefes').on('change', function() {
        $('#tbody_jefes_firma input[type="checkbox"]').prop('checked', $(this).is(':checked'));
    });

    $('#firmasTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        let target = $(e.target).attr('href');
        if (target === '#panel-nueva-firma') {
            $('#btnEnviarSolicitudesFirma').show();
        } else {
            $('#btnEnviarSolicitudesFirma').hide();
            cargarSolicitudesYTimeline();
        }
    });
});

function abrirModalFirmas() {
    if (!tem_id_global) {
        Swal.fire('Atención', 'Primero seleccione una capacitación.', 'warning');
        return;
    }
    if (temaDataActual && temaDataActual.tip_doc) {
        let tipoSug = String(temaDataActual.tip_doc).toUpperCase().includes('CERTIFICAD') ? 'CERTIFICADO' : 'CONSTANCIA';
        $('#firma_tipo_doc').val(tipoSug);
    }
    cargarJefesParaFirma();
    cargarSolicitudesYTimeline();
    $('#modalFirmas').modal('show');
}

function cargarJefesParaFirma() {
    $.post("../../controller/firmasolicitud.php?op=listar_jefes_disponibles", function(data) {
        let rows = typeof data === 'string' ? JSON.parse(data) : data;
        jefesDisponiblesCache = Array.isArray(rows) ? rows : [];
        let $tbody = $('#tbody_jefes_firma');
        if (jefesDisponiblesCache.length === 0) {
            $tbody.html('<tr><td colspan="4" class="text-center text-muted py-4">No hay usuarios con rol Jefe de Departamento (rol_id=3) registrados.</td></tr>');
            return;
        }
        let html = '';
        jefesDisponiblesCache.forEach((j, idx) => {
            html += `
                <tr>
                    <td class="text-center"><input type="checkbox" class="table-checkbox chk-jefe-firma" value="${idx}"></td>
                    <td class="font-weight-bold text-dark">${j.departamento_nom || ''}</td>
                    <td>${j.usu_nom || ''}</td>
                    <td class="text-muted small">${j.usu_correo || ''}</td>
                </tr>
            `;
        });
        $tbody.html(html);
    });
}

function enviarSolicitudesFirma() {
    let destinos = [];
    $('.chk-jefe-firma:checked').each(function() {
        let j = jefesDisponiblesCache[parseInt($(this).val())];
        if (j) {
            destinos.push({
                org_id: j.org_id,
                departamento_nom: j.departamento_nom,
                jefe_usu_id: j.usu_id,
                jefe_nombre: j.usu_nom
            });
        }
    });

    if (destinos.length === 0) {
        Swal.fire('Atención', 'Seleccione al menos un Jefe / Departamento destinatario.', 'warning');
        return;
    }

    Swal.fire({ title: 'Enviando solicitudes...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    $.post("../../controller/firmasolicitud.php?op=solicitar_firmas", {
        tem_id: tem_id_global,
        tipo_doc: $('#firma_tipo_doc').val(),
        destinos: JSON.stringify(destinos),
        observacion: $('#obs_solicitud_firma').val()
    }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.error) {
            Swal.fire('Error', res.error, 'error');
            return;
        }
        Swal.fire('¡Enviado!', `Se enviaron ${res.creadas} solicitud(es) de firma digital correctamente.`, 'success');
        $('#obs_solicitud_firma').val('');
        $('#chk_all_jefes').prop('checked', false);
        $('.chk-jefe-firma').prop('checked', false);
        $('#firmasTabs a[href="#panel-timeline-firma"]').tab('show');
    });
}

function cargarSolicitudesYTimeline() {
    if (!tem_id_global) return;
    $.post("../../controller/firmasolicitud.php?op=listar_por_tema", { tem_id: tem_id_global }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.error) return;

        let $tb = $('#tbody_estado_firmas');
        let sols = Array.isArray(res.solicitudes) ? res.solicitudes : [];
        if (sols.length === 0) {
            $tb.html('<tr><td colspan="6" class="text-center text-muted py-3">Aún no se han enviado solicitudes de firma para este programa.</td></tr>');
        } else {
            let html = '';
            sols.forEach(s => {
                let badge = '<span class="badge badge-warning">PENDIENTE</span>';
                if (s.estado === 'FIRMADO') badge = '<span class="badge badge-success">FIRMADO</span>';
                else if (s.estado === 'OBSERVADO') badge = '<span class="badge badge-danger">OBSERVADO</span>';

                let firmaHtml = s.firma_imagen
                    ? `<img src="${s.firma_imagen}" class="firma-thumb" alt="Firma">`
                    : '<span class="text-muted small">Sin firma</span>';

                html += `
                    <tr>
                        <td class="font-weight-bold text-dark">${s.departamento_nom || ''}</td>
                        <td>${s.jefe_nombre || ''}</td>
                        <td class="text-center"><span class="badge badge-info">${s.tipo_doc}</span></td>
                        <td class="text-center">${badge}</td>
                        <td class="text-center">${firmaHtml}</td>
                        <td><small class="text-muted">${s.fech_respuesta || s.fech_solicitud || ''}</small></td>
                    </tr>
                `;
            });
            $tb.html(html);
        }

        let $tl = $('#timeline_firmas_container');
        let tlRows = Array.isArray(res.timeline) ? res.timeline : [];
        if (tlRows.length === 0) {
            $tl.html('<p class="text-muted small">Sin eventos en la línea de tiempo.</p>');
        } else {
            let tlHtml = '';
            tlRows.forEach(ev => {
                let dotClass = '';
                if (ev.evento === 'FIRMADO') dotClass = 'dot-success';
                else if (ev.evento === 'OBSERVADO') dotClass = 'dot-warning';

                tlHtml += `
                    <div class="timeline-item">
                        <span class="timeline-dot ${dotClass}"></span>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small">${ev.evento} — ${ev.actor_nombre}</strong>
                            <small class="text-muted">${ev.fech_crea}</small>
                        </div>
                        <div class="text-secondary small">${ev.detalle}</div>
                    </div>
                `;
            });
            $tl.html(tlHtml);
        }
    });
}

// =========================================================================
// REPORTE DE PENDIENTES DE EMISIÓN (CONSTANCIAS Y CERTIFICADOS)
// =========================================================================
let repPendProgramas = [];
let repPendDetalle = [];
let repFiltroTemIdDetalle = null;
let repEventosInicializados = false;

function escHtmlPend(str) {
    return String(str === null || str === undefined ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function abrirReportePendientes() {
    if (!repEventosInicializados) {
        $('#rep_filtro_anio, #rep_filtro_tipo, #rep_filtro_estado').on('change', function() {
            repFiltroTemIdDetalle = null;
            $('#btn_limpiar_filtro_curso_det').hide();
            $('#lbl_filtro_curso_det').text('Mostrando todos los participantes con documento pendiente.');
            cargarReportePendientes();
        });
        $('#rep_filtro_buscar').on('input', function() {
            renderizarTablasPendientes();
        });
        $(document).on('click', '.btn-rep-ir', function() {
            let $b = $(this);
            irAlProgramaDesdeReporte($b.data('tem-id'), $b.data('tem-nom'), $b.data('anio'), $b.data('unidad'));
        });
        $(document).on('click', '.btn-rep-ver-det', function() {
            let $b = $(this);
            verDetalleCursoPendiente($b.data('tem-id'), $b.data('tem-nom'));
        });
        $(document).on('click', '.btn-rep-marcar-emi', function() {
            let $b = $(this);
            marcarEmitidoManual($b.data('temd-id'), $b.data('tipo-doc'));
        });
        repEventosInicializados = true;
    }

    repFiltroTemIdDetalle = null;
    $('#btn_limpiar_filtro_curso_det').hide();
    $('#lbl_filtro_curso_det').text('Mostrando todos los participantes con documento pendiente.');
    $('#rep_filtro_buscar').val('');
    $('#pendientesTabs a[href="#panel-pend-programas"]').tab('show');
    $('#modalReportePendientes').modal('show');
    cargarReportePendientes();
}

function cargarReportePendientes() {
    let anio = $('#rep_filtro_anio').val() || 'TODOS';
    let tipoDoc = $('#rep_filtro_tipo').val() || 'TODOS';
    let estado = $('#rep_filtro_estado').val() || 'PENDIENTES';

    $('#tbody_pendientes_programas').html('<tr><td colspan="9" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Mapeando capacitaciones y documentos pendientes...</td></tr>');
    $('#tbody_pendientes_detalle').html('<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando participantes pendientes...</td></tr>');

    $.post("../../controller/consulta.php?op=reporte_pendientes_emision", {
        anio: anio,
        tipo_doc: tipoDoc,
        estado: estado
    }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.error) {
            $('#tbody_pendientes_programas').html(`<tr><td colspan="9" class="text-center text-danger py-4">${escHtmlPend(res.error)}</td></tr>`);
            return;
        }

        // Poblar años disponibles manteniendo la selección
        if (Array.isArray(res.anios)) {
            let selAnio = $('#rep_filtro_anio');
            let valPrev = selAnio.val() || 'TODOS';
            let opts = '<option value="TODOS">Todos</option>';
            res.anios.forEach(a => {
                opts += `<option value="${escHtmlPend(a)}">${escHtmlPend(a)}</option>`;
            });
            selAnio.html(opts);
            selAnio.val(selAnio.find(`option[value="${valPrev}"]`).length ? valPrev : 'TODOS');
        }

        let k = res.resumen || {};
        $('#rep_pend_programas').text((k.programas_pendientes || 0).toLocaleString('en-US'));
        $('#rep_pend_constancias').text((k.constancias_pendientes || 0).toLocaleString('en-US'));
        $('#rep_pend_certificados').text((k.certificados_pendientes || 0).toLocaleString('en-US'));
        $('#rep_pend_sin_int').text((k.sin_integrantes || 0).toLocaleString('en-US'));

        repPendProgramas = Array.isArray(res.programas) ? res.programas : [];
        repPendDetalle = Array.isArray(res.participantes_pendientes) ? res.participantes_pendientes : [];
        renderizarTablasPendientes();
    }).fail(function() {
        $('#tbody_pendientes_programas').html('<tr><td colspan="9" class="text-center text-danger py-4">Error al consultar el reporte de pendientes.</td></tr>');
    });
}

function renderizarTablasPendientes() {
    let q = ($('#rep_filtro_buscar').val() || '').trim().toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");

    // 1. Filtrar y renderizar Pestaña 1 (Por Capacitación)
    let progsFiltrados = repPendProgramas.filter(r => {
        if (!q) return true;
        let txt = `${r.tem_nom || ''} ${r.unidad_organica || ''} ${r.tipo_documento || ''} ${r.anio || ''}`
            .toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        return txt.includes(q);
    });

    $('#badge_cnt_prog_pend').text(progsFiltrados.length);

    if (progsFiltrados.length === 0) {
        $('#tbody_pendientes_programas').html('<tr><td colspan="9" class="text-center text-muted py-4"><i class="fa fa-check-circle text-success mr-2"></i> No se encontraron capacitaciones con los filtros seleccionados.</td></tr>');
    } else {
        let htmlProg = '';
        progsFiltrados.forEach(r => {
            let docBadge = r.tipo_documento === 'Certificado'
                ? '<span class="badge badge-info px-2 py-1">Certificado</span>'
                : '<span class="badge badge-primary px-2 py-1">Constancia</span>';

            let diasTxt = '';
            if (r.dias_desde_fin !== null && r.dias_desde_fin !== undefined && r.dias_desde_fin !== '') {
                let d = parseInt(r.dias_desde_fin, 10);
                if (!isNaN(d)) {
                    diasTxt = d > 0 ? `<small class="d-block text-muted">Hace ${d} día(s)</small>` : '<small class="d-block text-muted">Reciente</small>';
                }
            }

            let firmaBadge = '<span class="badge badge-secondary">Sin solicitar</span>';
            if (r.firma_estado === 'FIRMADO') firmaBadge = '<span class="badge badge-success">Firmado</span>';
            else if (r.firma_estado === 'PENDIENTE') firmaBadge = '<span class="badge badge-warning">Pendiente</span>';
            else if (r.firma_estado === 'OBSERVADO') firmaBadge = '<span class="badge badge-danger">Observado</span>';

            let estBadge = '<span class="badge badge-success">Completo</span>';
            if (r.estado_emision === 'SIN_INTEGRANTES') estBadge = '<span class="badge badge-danger">Sin Integrantes</span>';
            else if (r.estado_emision === 'PENDIENTE') estBadge = '<span class="badge badge-warning">Pendiente Emisión</span>';
            else if (r.estado_emision === 'PARCIAL') estBadge = '<span class="badge badge-info">Emisión Parcial</span>';

            let btnDetalle = r.total_pendientes > 0
                ? `<button type="button" class="btn btn-outline-info btn-sm btn-rep-ver-det" title="Ver participantes pendientes" data-tem-id="${parseInt(r.tem_id, 10)}" data-tem-nom="${escHtmlPend(r.tem_nom)}"><i class="fa fa-users"></i></button>`
                : '';

            htmlProg += `
                <tr>
                    <td class="text-center font-weight-bold">${escHtmlPend(r.anio)}</td>
                    <td style="white-space: normal; min-width: 240px;">
                        <div class="font-weight-bold text-dark" style="line-height: 1.25;">${escHtmlPend(r.tem_nom)}</div>
                        <small class="text-muted"><i class="fa fa-building-o mr-1"></i>${escHtmlPend(r.unidad_organica)}</small>
                    </td>
                    <td class="text-center">${docBadge}</td>
                    <td class="text-center">
                        <span class="small font-weight-bold text-dark">${escHtmlPend(r.fecha_fin_fmt)}</span>
                        ${diasTxt}
                    </td>
                    <td class="text-center font-weight-bold">${r.total_integrantes}</td>
                    <td class="text-center">
                        <span class="text-success font-weight-bold">${r.total_emitidos}</span> /
                        <span class="${r.total_pendientes > 0 ? 'text-danger' : 'text-muted'} font-weight-bold">${r.total_pendientes}</span>
                    </td>
                    <td class="text-center">${firmaBadge}</td>
                    <td class="text-center">${estBadge}</td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold btn-rep-ir" title="Cargar esta capacitación para emitir" data-tem-id="${parseInt(r.tem_id, 10)}" data-tem-nom="${escHtmlPend(r.tem_nom)}" data-anio="${escHtmlPend(r.anio)}" data-unidad="${escHtmlPend(r.unidad_organica)}">
                                <i class="fa fa-arrow-right mr-1"></i> Ir
                            </button>
                            ${btnDetalle}
                        </div>
                    </td>
                </tr>
            `;
        });
        $('#tbody_pendientes_programas').html(htmlProg);
    }

    // 2. Filtrar y renderizar Pestaña 2 (Detalle por Participante Pendiente)
    let detFiltrados = repPendDetalle.filter(r => {
        if (repFiltroTemIdDetalle && parseInt(r.tem_id, 10) !== parseInt(repFiltroTemIdDetalle, 10)) {
            return false;
        }
        if (!q) return true;
        let txt = `${r.pers_nom || ''} ${r.pers_dni || ''} ${r.tem_nom || ''} ${r.unidad_organica || ''} ${r.tipo_documento || ''}`
            .toUpperCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        return txt.includes(q);
    });

    $('#badge_cnt_pers_pend').text(detFiltrados.length);

    if (detFiltrados.length === 0) {
        $('#tbody_pendientes_detalle').html('<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-check-circle text-success mr-2"></i> No hay participantes pendientes de emisión para este filtro.</td></tr>');
    } else {
        let htmlDet = '';
        detFiltrados.forEach(r => {
            let docBadge = r.tipo_documento === 'Certificado'
                ? '<span class="badge badge-info px-2 py-1">Certificado</span>'
                : '<span class="badge badge-primary px-2 py-1">Constancia</span>';

            htmlDet += `
                <tr>
                    <td class="font-weight-bold text-dark">${escHtmlPend(r.pers_nom)}</td>
                    <td>${escHtmlPend(r.pers_dni)}</td>
                    <td><span class="badge badge-light border">${escHtmlPend(r.tip_part)}</span></td>
                    <td style="white-space: normal; min-width: 220px;">
                        <div class="font-weight-bold text-dark small" style="line-height: 1.25;">${escHtmlPend(r.tem_nom)}</div>
                        <small class="text-muted">${escHtmlPend(r.anio)} · ${escHtmlPend(r.unidad_organica)}</small>
                    </td>
                    <td class="text-center">${docBadge}</td>
                    <td class="text-center">
                        <div class="d-inline-flex" style="gap: 4px;">
                            <button type="button" class="btn btn-outline-success btn-sm btn-rep-marcar-emi" title="Marcar como ya emitido" data-temd-id="${parseInt(r.temd_id, 10)}" data-tipo-doc="${escHtmlPend(r.tipo_documento)}">
                                <i class="fa fa-check mr-1"></i> Emitido
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm btn-rep-ir" title="Ir al curso para emitir PDF" data-tem-id="${parseInt(r.tem_id, 10)}" data-tem-nom="${escHtmlPend(r.tem_nom)}" data-anio="${escHtmlPend(r.anio)}" data-unidad="${escHtmlPend(r.unidad_organica)}">
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
        $('#tbody_pendientes_detalle').html(htmlDet);
    }
}

function verDetalleCursoPendiente(tem_id, tem_nom) {
    repFiltroTemIdDetalle = tem_id;
    $('#lbl_filtro_curso_det').html(`Mostrando participantes pendientes de: <strong class="text-dark">${escHtmlPend(tem_nom)}</strong>`);
    $('#btn_limpiar_filtro_curso_det').show();
    renderizarTablasPendientes();
    $('#pendientesTabs a[href="#panel-pend-detalle"]').tab('show');
}

function limpiarFiltroCursoDetalle() {
    repFiltroTemIdDetalle = null;
    $('#btn_limpiar_filtro_curso_det').hide();
    $('#lbl_filtro_curso_det').text('Mostrando todos los participantes con documento pendiente.');
    renderizarTablasPendientes();
}

function irAlProgramaDesdeReporte(tem_id, tem_nom, anio, unidad) {
    $('#modalReportePendientes').modal('hide');
    isUpdatingFromProgram = true;
    if (anio) {
        if ($('#year_id option[value="' + anio + '"]').length === 0) {
            $('#year_id').append(`<option value="${escHtmlPend(anio)}">${escHtmlPend(anio)}</option>`);
        }
        $('#year_id').val(anio).trigger('change.select2');
    }
    if (unidad) {
        if ($('#dep_id option[value="' + unidad.replace(/"/g, '\\"') + '"]').length === 0) {
            $('#dep_id').append(`<option value="${escHtmlPend(unidad)}">${escHtmlPend(unidad)}</option>`);
        }
        $('#dep_id').val(unidad).trigger('change.select2');
    }
    if ($('#tem_id option[value="' + tem_id + '"]').length === 0) {
        $('#tem_id').append(`<option value="${tem_id}">${escHtmlPend(tem_nom)}</option>`);
    }
    isUpdatingFromProgram = false;
    $('#tem_id').val(String(tem_id)).trigger('change');
}

function marcarEmitidoManual(temd_id, tipo_doc) {
    Swal.fire({
        title: '¿Marcar documento como emitido?',
        text: 'Se registrará como emitido manualmente y saldrá de la lista de pendientes.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#005c97',
        confirmButtonText: 'Sí, marcar emitido',
        cancelButtonText: 'Cancelar'
    }).then(result => {
        if (!result.isConfirmed) return;
        $.post("../../controller/consulta.php?op=registrar_emision", {
            temd_id: temd_id,
            medio: 'MANUAL',
            tipo_doc: tipo_doc
        }, function(data) {
            let res = typeof data === 'string' ? JSON.parse(data) : data;
            if (res.ok) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Marcado como emitido', showConfirmButton: false, timer: 2000 });
                cargarReportePendientes();
            } else {
                Swal.fire('Error', res.error || 'No se pudo actualizar el estado.', 'error');
            }
        });
    });
}

function exportarReportePendientesCSV() {
    let enDetalle = $('#panel-pend-detalle').hasClass('active') || $('#panel-pend-detalle').hasClass('show');
    let csv = "data:text/csv;charset=utf-8,\uFEFF";

    if (enDetalle) {
        if (!repPendDetalle || repPendDetalle.length === 0) {
            Swal.fire('Sin datos', 'No hay participantes pendientes para exportar.', 'info');
            return;
        }
        csv += ["Año", "Capacitación", "Unidad Orgánica", "Documento", "Participante", "DNI", "Rol", "Correo"].join(";") + "\r\n";
        repPendDetalle.forEach(r => {
            if (repFiltroTemIdDetalle && parseInt(r.tem_id, 10) !== parseInt(repFiltroTemIdDetalle, 10)) return;
            csv += [r.anio, r.tem_nom, r.unidad_organica, r.tipo_documento, r.pers_nom, r.pers_dni, r.tip_part, r.pers_correo]
                .map(v => `"${String(v || '').replace(/"/g, '""')}"`).join(";") + "\r\n";
        });
        triggerDownloadLink(encodeURI(csv), "Pendientes_Emision_Participantes.csv");
    } else {
        if (!repPendProgramas || repPendProgramas.length === 0) {
            Swal.fire('Sin datos', 'No hay capacitaciones en el reporte para exportar.', 'info');
            return;
        }
        csv += ["Año", "Capacitación", "Unidad Orgánica", "Documento", "Fecha Fin", "Integrantes", "Emitidos", "Pendientes", "Firma", "Estado"].join(";") + "\r\n";
        repPendProgramas.forEach(r => {
            csv += [r.anio, r.tem_nom, r.unidad_organica, r.tipo_documento, r.fecha_fin_fmt, r.total_integrantes, r.total_emitidos, r.total_pendientes, r.firma_estado, r.estado_emision]
                .map(v => `"${String(v || '').replace(/"/g, '""')}"`).join(";") + "\r\n";
        });
        triggerDownloadLink(encodeURI(csv), "Reporte_Pendientes_Emision.csv");
    }
}

// =========================================================================
// ENVÍO DE CONSTANCIAS / CERTIFICADOS POR CORREO (INDIVIDUAL Y MASIVO)
// =========================================================================
function generarPDFBase64ParaEnvio(temd_id) {
    return new Promise((resolve, reject) => {
        if (!plantillaDataActual || !plantillaDataActual.plant_id) {
            reject('No hay plantilla maestra configurada.');
            return;
        }
        fetchJSONBackendAsync(temd_id, plantillaDataActual.plant_id).then(jsonData => {
            let jsonFront = jsonData.front || jsonData;
            let jsonBack = jsonData.back || null;
            let bgFrontUrl = plantillaDataActual.bg_anverso || jsonData.bgFrontUrl || "";
            let bgBackUrl = plantillaDataActual.bg_reverso || jsonData.bgBackUrl || "";

            fabricCanvasD.clear();
            fabricCanvasD.loadFromJSON(jsonFront, function() {
                ajustarTextosResponsivosCanvas(fabricCanvasD, jsonFront);
                aplicarFondoCanvas(fabricCanvasD, bgFrontUrl, function() {
                    estamparQRValidezCanvas(fabricCanvasD, jsonData, function() {
                        let imgFront = fabricCanvasD.toDataURL({ format: 'jpeg', quality: 0.95, multiplier: 2.0 });
                        let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                        doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);

                        if (jsonBack && Object.keys(jsonBack).length > 0) {
                            fabricCanvasP.clear();
                            fabricCanvasP.loadFromJSON(jsonBack, function() {
                                ajustarTextosResponsivosCanvas(fabricCanvasP, jsonBack);
                                aplicarFondoCanvas(fabricCanvasP, bgBackUrl, function() {
                                    let imgBack = fabricCanvasP.toDataURL({ format: 'jpeg', quality: 0.95, multiplier: 2.0 });
                                    doc.addPage();
                                    doc.addImage(imgBack, 'JPEG', 0, 0, 297, 210);
                                    resolve(doc.output('datauristring'));
                                });
                            });
                        } else {
                            resolve(doc.output('datauristring'));
                        }
                    });
                });
            });
        }).catch(err => reject(err));
    });
}

async function enviarCorreoIndividual(temd_id) {
    let tipoDoc = (temaDataActual && temaDataActual.tip_doc) ? temaDataActual.tip_doc : 'Constancia';
    Swal.fire({ title: 'Generando y enviando documento...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    try {
        let pdfDataUri = await generarPDFBase64ParaEnvio(temd_id);
        let respRaw = await $.post("../../controller/plantilla.php?op=enviar_documento_correo", {
            temd_id: temd_id,
            tipo_doc: tipoDoc,
            pdf_base64: pdfDataUri
        });
        let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
        if (res.ok) {
            Swal.fire('¡Enviado!', `Documento enviado correctamente a ${res.correo}.`, 'success');
        } else if (res.sin_correo) {
            Swal.fire('Sin correo registrado', res.mensaje || 'Este trabajador no cuenta con correo electrónico registrado.', 'warning');
        } else if (res.smtp_no_configurado) {
            Swal.fire({
                title: 'Correo SMTP no configurado',
                html: 'Para enviar documentos por correo, primero active y configure su cuenta remitente (Outlook o Gmail con contraseña de aplicación) en <b>Cuentas de Usuario → Configurar Correo (SMTP)</b>.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Ir a Configurar SMTP',
                cancelButtonText: 'Cerrar'
            }).then(r => { if (r.isConfirmed) window.location.href = '../AdminMntUsuario/?open_smtp=1'; });
        } else {
            Swal.fire('No enviado', res.mensaje || 'No se pudo enviar el correo.', 'warning');
        }
    } catch (e) {
        Swal.fire('Error', String(e), 'error');
    }
}

async function enviarCorreosMasivos(dataArray, nombreGrupo) {
    if (!dataArray || dataArray.length === 0) {
        Swal.fire('Sin registros', `No hay ${nombreGrupo} para enviar.`, 'info');
        return;
    }
    let tipoDoc = (temaDataActual && temaDataActual.tip_doc) ? temaDataActual.tip_doc : 'Constancia';
    let conf = await Swal.fire({
        title: `¿Enviar ${dataArray.length} documentos por correo?`,
        text: 'Se enviarán adjuntos en PDF a los trabajadores que cuenten con correo registrado.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, Enviar',
        cancelButtonText: 'Cancelar'
    });
    if (!conf.isConfirmed) return;

    Swal.fire({ title: 'Enviando correos...', html: '<div id="mail_prog_txt">Iniciando...</div>', allowOutsideClick: false, showConfirmButton: false });

    let enviados = 0;
    let sinCorreo = [];
    let errores = [];

    for (let i = 0; i < dataArray.length; i++) {
        let row = dataArray[i];
        let lastCol = row[row.length - 1] || '';
        let mId = String(lastCol).match(/constancia\((\d+)\)/) || String(lastCol).match(/eliminar\((\d+)\)/);
        let temd_id = mId ? mId[1] : 0;
        if (!temd_id) continue;

        $('#mail_prog_txt').text(`Procesando ${i + 1} de ${dataArray.length}...`);
        try {
            let pdfDataUri = await generarPDFBase64ParaEnvio(temd_id);
            let respRaw = await $.post("../../controller/plantilla.php?op=enviar_documento_correo", {
                temd_id: temd_id,
                tipo_doc: tipoDoc,
                pdf_base64: pdfDataUri
            });
            let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
            if (res.ok) {
                enviados++;
            } else if (res.smtp_no_configurado) {
                Swal.fire({
                    title: 'Correo SMTP no configurado',
                    html: 'Para enviar documentos por correo, primero active y configure su cuenta remitente (Outlook o Gmail con contraseña de aplicación) en <b>Cuentas de Usuario → Configurar Correo (SMTP)</b>.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Ir a Configurar SMTP',
                    cancelButtonText: 'Cerrar'
                }).then(r => { if (r.isConfirmed) window.location.href = '../AdminMntUsuario/?open_smtp=1'; });
                return;
            } else if (res.sin_correo) {
                sinCorreo.push(res.pers_nom || ('ID ' + temd_id));
            } else {
                errores.push(res.mensaje || 'Error');
            }
        } catch (err) {
            errores.push(String(err));
        }
    }

    let resumenHtml = `<p><strong>Enviados:</strong> ${enviados}</p>`;
    if (sinCorreo.length > 0) {
        resumenHtml += `<p class="text-warning mb-1"><strong>No cuentan con correo registrado (${sinCorreo.length}):</strong></p><div style="max-height:110px; overflow:auto; font-size:12px;" class="border rounded p-2 bg-light text-left">${sinCorreo.join('<br>')}</div>`;
    }
    if (errores.length > 0) {
        resumenHtml += `<p class="text-danger mt-2 mb-0 small">Errores: ${errores[0]}</p>`;
    }

    Swal.fire({ title: 'Resumen de Envío', html: resumenHtml, icon: enviados > 0 ? 'success' : 'warning' });
}

// =========================================================================
// MODO 2: EMISIÓN INDIVIDUAL POR PERSONA (TODOS SUS CURSOS Y EMISIÓN TOTAL)
// =========================================================================
let indPersonaActual = null;
let indCursosAll = [];
let indCursosFiltered = [];
let indSelectedIds = new Set();
let indCurrentPage = 1;
let indCurrentLimit = 10;
let indPersonalCargado = false;
let cachePlantillasMaestras = {};

function escHtmlInd(str) {
    return $('<div>').text(str == null ? '' : String(str)).html();
}

function cargarComboPersonalEmision() {
    if (indPersonalCargado) return;
    indPersonalCargado = true;
    $.post("../../controller/personal.php?op=combo_personal_emision", function(data) {
        let lista = typeof data === 'string' ? JSON.parse(data) : data;
        let $sel = $('#ind_pers_id');
        $sel.empty().append('<option value=""></option>');
        (Array.isArray(lista) ? lista : []).forEach(p => {
            let cnt = parseInt(p.total_cursos || 0, 10);
            let etiqueta = `${p.pers_dni || 'S/D'} — ${p.pers_nom || ''} (${cnt} ${cnt === 1 ? 'curso' : 'cursos'})`;
            $sel.append($('<option>').val(p.pers_id).text(etiqueta));
        });
        $sel.trigger('change.select2');
    }).fail(function() {
        indPersonalCargado = false;
    });
}

function obtenerPlantillaPorTipoAsync(tipoDoc) {
    let key = (String(tipoDoc || '').toLowerCase().includes('certific')) ? 'Certificado' : 'Constancia';
    if (cachePlantillasMaestras[key]) {
        return Promise.resolve(cachePlantillasMaestras[key]);
    }
    const consultar = (tipo) => new Promise((resolve) => {
        $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tipo }, function(data) {
            if (data && data.trim() !== "" && data.trim() !== "null" && data.trim() !== "[]" && data.trim() !== "false") {
                try {
                    let parsed = JSON.parse(data);
                    if (parsed && parsed.plant_id) {
                        resolve(parsed);
                        return;
                    }
                } catch (e) {}
            }
            resolve(null);
        }).fail(() => resolve(null));
    });

    let altKey = key === 'Constancia' ? 'Certificado' : 'Constancia';
    return consultar(key).then(res => res || consultar(altKey)).then(finalPl => {
        if (finalPl) cachePlantillasMaestras[key] = finalPl;
        return finalPl;
    });
}

function renderCanvasConQRAsync(fCanvas, jsonObj, bgUrl, jsonMetaForQR, quality, multiplier) {
    return new Promise((resolve) => {
        fCanvas.clear();
        fCanvas.loadFromJSON(jsonObj, function() {
            ajustarTextosResponsivosCanvas(fCanvas, jsonObj);
            aplicarFondoCanvas(fCanvas, bgUrl, function() {
                const finish = () => {
                    fCanvas.renderAll();
                    resolve(fCanvas.toDataURL({
                        format: 'jpeg',
                        quality: quality || 0.95,
                        multiplier: multiplier || 2.0
                    }));
                };
                if (jsonMetaForQR) {
                    estamparQRValidezCanvas(fCanvas, jsonMetaForQR, finish);
                } else {
                    finish();
                }
            });
        });
    });
}

function cargarCursosEmisionPersona(pers_id) {
    if (!pers_id) {
        indPersonaActual = null;
        indCursosAll = [];
        indCursosFiltered = [];
        indSelectedIds.clear();
        $('#ind_ficha_persona').hide();
        $('#ind_badge_total_cursos').text('0 capacitaciones');
        $('#tbody_emision_persona').html('<tr><td colspan="10" class="text-center text-muted py-5"><i class="fa fa-user-circle-o fa-2x mb-2 d-block text-primary opacity-50"></i>Seleccione un servidor arriba para listar todas sus capacitaciones y emitir sus documentos.</td></tr>');
        actualizarPaginacionInd(0);
        actualizarContadorSeleccionInd();
        return;
    }

    $('#tbody_emision_persona').html('<tr><td colspan="10" class="text-center text-muted py-5"><i class="fa fa-spinner fa-spin fa-2x mb-2 d-block text-primary"></i>Cargando todas las capacitaciones del servidor...</td></tr>');

    $.post("../../controller/personal.php?op=listar_emision_persona", { pers_id: pers_id }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (!res || !res.ok) {
            Swal.fire('Atención', (res && res.mensaje) ? res.mensaje : 'No se pudo cargar la información del servidor.', 'warning');
            return;
        }

        indPersonaActual = res.persona;
        indCursosAll = Array.isArray(res.cursos) ? res.cursos : [];
        indSelectedIds = new Set(indCursosAll.map(c => String(c.temd_id)));

        // Poblar ficha resumen del servidor
        $('#ind_lbl_nombre').text(indPersonaActual.pers_nom || '---');
        $('#ind_lbl_dni').text(indPersonaActual.pers_dni || '---');
        $('#ind_lbl_condicion').text(indPersonaActual.pers_condicion || 'Sin condición registrada');
        $('#ind_lbl_unidad').text(indPersonaActual.pers_unidad_organica || 'Sin unidad asignada');
        if (indPersonaActual.pers_correo && indPersonaActual.pers_correo.trim() !== '') {
            $('#ind_lbl_correo').html(`<i class="fa fa-envelope-o text-primary mr-1"></i> ${escHtmlInd(indPersonaActual.pers_correo)}`);
        } else {
            $('#ind_lbl_correo').html('<span class="text-danger"><i class="fa fa-exclamation-triangle mr-1"></i> Sin correo registrado</span>');
        }

        let cntConst = indCursosAll.filter(c => c.tipo_documento !== 'Certificado').length;
        let cntCert  = indCursosAll.filter(c => c.tipo_documento === 'Certificado').length;
        $('#ind_kpi_constancias').text(`${cntConst} ${cntConst === 1 ? 'Constancia' : 'Constancias'}`);
        $('#ind_kpi_certificados').text(`${cntCert} ${cntCert === 1 ? 'Certificado' : 'Certificados'}`);
        $('#ind_badge_total_cursos').text(`${indCursosAll.length} ${indCursosAll.length === 1 ? 'capacitación' : 'capacitaciones'}`);
        $('#ind_ficha_persona').show();

        // Poblar filtro de años dinámicamente
        let aniosUnicos = [...new Set(indCursosAll.map(c => String(c.tem_year || '')))].filter(Boolean).sort((a, b) => b.localeCompare(a));
        let $selAnio = $('#ind_filtro_anio');
        $selAnio.empty().append('<option value="TODOS">Todos los años</option>');
        aniosUnicos.forEach(a => $selAnio.append(`<option value="${escHtmlInd(a)}">Año ${escHtmlInd(a)}</option>`));

        $('#ind_filtro_tipo').val('TODOS');
        $('#ind_custom_search').val('');
        aplicarFiltrosIndPersona();
    }).fail(function() {
        $('#tbody_emision_persona').html('<tr><td colspan="10" class="text-center text-danger py-4">Error al consultar las capacitaciones del servidor.</td></tr>');
    });
}

function aplicarFiltrosIndPersona() {
    let anio = $('#ind_filtro_anio').val() || 'TODOS';
    let tipo = $('#ind_filtro_tipo').val() || 'TODOS';
    let q = ($('#ind_custom_search').val() || '').trim().toLowerCase();

    indCursosFiltered = indCursosAll.filter(c => {
        if (anio !== 'TODOS' && String(c.tem_year) !== String(anio)) return false;
        if (tipo !== 'TODOS' && String(c.tipo_documento) !== String(tipo)) return false;
        if (q !== '') {
            let blob = `${c.tem_nom || ''} ${c.codigo_qr || ''} ${c.unidad_organica || ''} ${c.tip_part || ''} ${c.tem_year || ''} ${c.tipo_documento || ''}`.toLowerCase();
            if (!blob.includes(q)) return false;
        }
        return true;
    });

    indCurrentPage = 1;
    renderTablaEmisionPersona();
}

function actualizarContadorSeleccionInd() {
    let seleccionVisible = indCursosFiltered.filter(c => indSelectedIds.has(String(c.temd_id))).length;
    $('#ind_lbl_seleccionados').text(`${seleccionVisible} ${seleccionVisible === 1 ? 'curso seleccionado' : 'cursos seleccionados'} para emitir`);
    let todosMarcados = indCursosFiltered.length > 0 && seleccionVisible === indCursosFiltered.length;
    $('#chk_all_ind_cursos').prop('checked', todosMarcados);
}

function renderTablaEmisionPersona() {
    let $tb = $('#tbody_emision_persona');
    $tb.empty();

    if (!indPersonaActual) {
        actualizarPaginacionInd(0);
        actualizarContadorSeleccionInd();
        return;
    }

    if (indCursosFiltered.length === 0) {
        $tb.html('<tr><td colspan="10" class="text-center text-muted py-5"><i class="fa fa-folder-open-o fa-2x mb-2 d-block opacity-50"></i>Este servidor no registra capacitaciones con los filtros seleccionados.</td></tr>');
        actualizarPaginacionInd(0);
        actualizarContadorSeleccionInd();
        return;
    }

    let start = (indCurrentPage - 1) * indCurrentLimit;
    let slice = indCursosFiltered.slice(start, start + indCurrentLimit);

    slice.forEach(c => {
        let idStr = String(c.temd_id);
        let checked = indSelectedIds.has(idStr) ? 'checked' : '';
        let badgeDoc = c.tipo_documento === 'Certificado'
            ? '<span class="badge badge-info px-2 py-1">Certificado</span>'
            : '<span class="badge badge-primary px-2 py-1">Constancia</span>';
        let badgeEst = String(c.fase_estado || '').toUpperCase() === 'CONCLUIDO'
            ? '<span class="badge badge-success px-2 py-1">CONCLUIDO</span>'
            : `<span class="badge badge-secondary px-2 py-1">${escHtmlInd(c.fase_estado || 'ACTIVO')}</span>`;
        let tipoSafe = c.tipo_documento === 'Certificado' ? 'Certificado' : 'Constancia';

        $tb.append(`
            <tr>
                <td class="text-center">
                    <input type="checkbox" class="table-checkbox chk-ind-curso" value="${idStr}" ${checked}>
                </td>
                <td class="text-center"><span class="badge badge-dark px-2 py-1">${escHtmlInd(c.tem_year)}</span></td>
                <td><span class="badge badge-light border font-weight-bold text-primary">${escHtmlInd(c.codigo_qr)}</span></td>
                <td style="white-space: normal; min-width: 240px; max-width: 340px;" class="font-weight-bold text-dark">${escHtmlInd(c.tem_nom)}</td>
                <td>${escHtmlInd(c.unidad_organica)}</td>
                <td><span class="badge badge-light border text-dark">${escHtmlInd(c.tip_part)}</span></td>
                <td class="text-center">${badgeDoc}</td>
                <td>${escHtmlInd(c.modalidad)} &middot; <strong>${escHtmlInd(c.duracion_horas)} h</strong></td>
                <td class="text-center">${badgeEst}</td>
                <td class="text-center">
                    <button type="button" onclick="verDocumentoPersona(${parseInt(c.temd_id, 10)}, '${tipoSafe}')" class="btn btn-outline-primary btn-sm font-weight-bold mr-1" title="Emitir / Ver PDF">
                        <i class="fa fa-file-pdf-o mr-1"></i> Ver
                    </button>
                    <button type="button" onclick="enviarCorreoCursoPersona(${parseInt(c.temd_id, 10)}, '${tipoSafe}')" class="btn btn-outline-info btn-sm font-weight-bold" title="Enviar documento al correo del servidor">
                        <i class="fa fa-envelope"></i>
                    </button>
                </td>
            </tr>
        `);
    });

    actualizarPaginacionInd(indCursosFiltered.length);
    actualizarContadorSeleccionInd();
}

function actualizarPaginacionInd(total) {
    let totalPages = Math.ceil(total / indCurrentLimit) || 1;
    $('#ind_page_indicator').text(`Página ${indCurrentPage} de ${totalPages}`);
    let start = total === 0 ? 0 : ((indCurrentPage - 1) * indCurrentLimit) + 1;
    let end = Math.min(indCurrentPage * indCurrentLimit, total);
    $('#ind_pagination_info').text(`Mostrando ${start} al ${end} de ${total} registros`);
    $('#btnIndPrev').prop('disabled', indCurrentPage <= 1);
    $('#btnIndNext').prop('disabled', indCurrentPage >= totalPages || total === 0);
}

function obtenerCursosSeleccionadosPersona() {
    return indCursosFiltered.filter(c => indSelectedIds.has(String(c.temd_id)));
}

async function verDocumentoPersona(temd_id, tipoDoc) {
    Swal.fire({ title: 'Generando Documento...', text: 'Preparando diseño oficial y código QR...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    try {
        let plantilla = await obtenerPlantillaPorTipoAsync(tipoDoc);
        if (!plantilla || !plantilla.plant_id) {
            Swal.fire('Sin Plantilla', 'No hay una plantilla maestra configurada en el Diseñador de Plantillas.', 'warning');
            return;
        }
        let jsonData = await fetchJSONBackendAsync(temd_id, plantilla.plant_id);
        let jsonFront = jsonData.front || jsonData;
        let jsonBack  = jsonData.back || null;
        let bgFront   = plantilla.bg_anverso || jsonData.bgFrontUrl || "";
        let bgBack    = plantilla.bg_reverso || jsonData.bgBackUrl || "";

        let imgFront = await renderCanvasConQRAsync(fabricCanvasD, jsonFront, bgFront, jsonData, 1.0, 2.5);
        let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);

        if (jsonBack && Object.keys(jsonBack).length > 0) {
            let imgBack = await renderCanvasConQRAsync(fabricCanvasP, jsonBack, bgBack, null, 1.0, 2.5);
            doc.addPage();
            doc.addImage(imgBack, 'JPEG', 0, 0, 297, 210);
        }

        Swal.close();
        let win = window.open(doc.output('bloburl'), '_blank');
        if (!win) {
            doc.save(`${tipoDoc}_${temd_id}.pdf`);
        }
    } catch (err) {
        console.error(err);
        Swal.fire('Error', 'No se pudo generar el documento PDF: ' + err, 'error');
    }
}

async function generarPDFBase64CursoPersona(temd_id, tipoDoc) {
    let plantilla = await obtenerPlantillaPorTipoAsync(tipoDoc);
    if (!plantilla || !plantilla.plant_id) {
        throw new Error('No hay plantilla maestra configurada.');
    }
    let jsonData = await fetchJSONBackendAsync(temd_id, plantilla.plant_id);
    let jsonFront = jsonData.front || jsonData;
    let jsonBack  = jsonData.back || null;
    let bgFront   = plantilla.bg_anverso || jsonData.bgFrontUrl || "";
    let bgBack    = plantilla.bg_reverso || jsonData.bgBackUrl || "";

    let imgFront = await renderCanvasConQRAsync(fabricCanvasD, jsonFront, bgFront, jsonData, 0.95, 2.0);
    let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);

    if (jsonBack && Object.keys(jsonBack).length > 0) {
        let imgBack = await renderCanvasConQRAsync(fabricCanvasP, jsonBack, bgBack, null, 0.95, 2.0);
        doc.addPage();
        doc.addImage(imgBack, 'JPEG', 0, 0, 297, 210);
    }
    return doc.output('datauristring');
}

async function enviarCorreoCursoPersona(temd_id, tipoDoc) {
    Swal.fire({ title: 'Generando y enviando documento...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    try {
        let pdfDataUri = await generarPDFBase64CursoPersona(temd_id, tipoDoc);
        let respRaw = await $.post("../../controller/plantilla.php?op=enviar_documento_correo", {
            temd_id: temd_id,
            tipo_doc: tipoDoc,
            pdf_base64: pdfDataUri
        });
        let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
        if (res.ok) {
            Swal.fire('¡Enviado!', `Documento enviado correctamente a ${res.correo}.`, 'success');
        } else if (res.sin_correo) {
            Swal.fire('Sin correo registrado', res.mensaje || 'Este trabajador no cuenta con correo electrónico registrado.', 'warning');
        } else if (res.smtp_no_configurado) {
            Swal.fire({
                title: 'Correo SMTP no configurado',
                html: 'Active y configure su cuenta remitente en <b>Cuentas de Usuario → Configurar Correo (SMTP)</b>.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Ir a Configurar SMTP',
                cancelButtonText: 'Cerrar'
            }).then(r => { if (r.isConfirmed) window.location.href = '../AdminMntUsuario/?open_smtp=1'; });
        } else {
            Swal.fire('No enviado', res.mensaje || 'No se pudo enviar el correo.', 'warning');
        }
    } catch (e) {
        Swal.fire('Error', String(e), 'error');
    }
}

async function emitirTodoPersonaPDF() {
    if (!indPersonaActual) {
        Swal.fire('Seleccione un servidor', 'Primero seleccione una persona en el buscador superior.', 'info');
        return;
    }
    let lista = obtenerCursosSeleccionadosPersona();
    if (lista.length === 0) {
        Swal.fire('Sin selección', 'Marque al menos una capacitación de la tabla para emitir.', 'warning');
        return;
    }

    let conf = await Swal.fire({
        title: `¿Emitir ${lista.length} documento(s) en un solo PDF?`,
        html: `Se consolidarán todas las constancias y certificados seleccionados de <strong>${escHtmlInd(indPersonaActual.pers_nom)}</strong> con su código QR oficial.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: '<i class="fa fa-file-pdf-o mr-1"></i> Sí, Emitir Todo',
        cancelButtonText: 'Cancelar'
    });
    if (!conf.isConfirmed) return;

    Swal.fire({
        title: 'Emitiendo Documentos del Servidor',
        html: `
            <div class="mb-2 text-muted small">Compilando constancias y certificados con QR oficial...</div>
            <div class="progress" style="height: 20px; border-radius: 10px;">
                <div id="ind-pdf-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" style="width: 0%;">0%</div>
            </div>
            <div id="ind-pdf-txt" class="mt-2 font-weight-bold text-danger">0 de ${lista.length}</div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false
    });

    try {
        let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        let primeraPagina = true;

        for (let i = 0; i < lista.length; i++) {
            let c = lista[i];
            let plantilla = await obtenerPlantillaPorTipoAsync(c.tipo_documento);
            if (!plantilla || !plantilla.plant_id) {
                throw new Error('No hay plantilla maestra configurada para ' + c.tipo_documento);
            }
            let jsonData = await fetchJSONBackendAsync(c.temd_id, plantilla.plant_id);
            let jsonFront = jsonData.front || jsonData;
            let jsonBack  = jsonData.back || null;
            let bgFront   = plantilla.bg_anverso || jsonData.bgFrontUrl || "";
            let bgBack    = plantilla.bg_reverso || jsonData.bgBackUrl || "";

            let imgFront = await renderCanvasConQRAsync(fabricCanvasD, jsonFront, bgFront, jsonData, 0.92, 1.8);
            if (!primeraPagina) doc.addPage();
            primeraPagina = false;
            doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);

            if (jsonBack && Object.keys(jsonBack).length > 0) {
                let imgBack = await renderCanvasConQRAsync(fabricCanvasP, jsonBack, bgBack, null, 0.92, 1.8);
                doc.addPage();
                doc.addImage(imgBack, 'JPEG', 0, 0, 297, 210);
            }

            let pct = Math.round(((i + 1) / lista.length) * 100);
            $('#ind-pdf-bar').css('width', pct + '%').text(pct + '%');
            $('#ind-pdf-txt').text(`${i + 1} de ${lista.length}`);
            await new Promise(r => setTimeout(r, 40));
        }

        let nomLimpio = String(indPersonaActual.pers_nom || 'Servidor').replace(/[^a-zA-Z0-9]+/g, '_').substring(0, 30);
        let dniLimpio = String(indPersonaActual.pers_dni || '').replace(/[^0-9A-Za-z]/g, '');
        doc.save(`Documentos_${nomLimpio}_${dniLimpio}.pdf`);
        Swal.fire('¡Emisión Completada!', `Se generó y descargó el PDF consolidado con ${lista.length} documento(s) de ${indPersonaActual.pers_nom}.`, 'success');
    } catch (err) {
        console.error(err);
        Swal.fire('Error', 'Ocurrió un problema al generar los documentos: ' + err, 'error');
    }
}

async function enviarTodoPersonaCorreo() {
    if (!indPersonaActual) {
        Swal.fire('Seleccione un servidor', 'Primero seleccione una persona en el buscador superior.', 'info');
        return;
    }
    if (!indPersonaActual.pers_correo || indPersonaActual.pers_correo.trim() === '') {
        Swal.fire('Sin correo registrado', `${indPersonaActual.pers_nom} no cuenta con correo electrónico registrado en el Padrón de Personal.`, 'warning');
        return;
    }
    let lista = obtenerCursosSeleccionadosPersona();
    if (lista.length === 0) {
        Swal.fire('Sin selección', 'Marque al menos una capacitación de la tabla para enviar por correo.', 'warning');
        return;
    }

    let conf = await Swal.fire({
        title: `¿Enviar ${lista.length} documento(s) por correo?`,
        html: `Se enviarán a <strong>${escHtmlInd(indPersonaActual.pers_correo)}</strong> con el formato formal del Hospital San Juan de Lurigancho.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#005c97',
        confirmButtonText: '<i class="fa fa-envelope mr-1"></i> Sí, Enviar Todo',
        cancelButtonText: 'Cancelar'
    });
    if (!conf.isConfirmed) return;

    Swal.fire({
        title: 'Enviando Documentos por Correo...',
        html: `<div id="ind_mail_prog_txt">Procesando 0 de ${lista.length}...</div>`,
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => { Swal.showLoading(); }
    });

    let enviados = 0;
    let errores = [];
    for (let i = 0; i < lista.length; i++) {
        let c = lista[i];
        $('#ind_mail_prog_txt').text(`Enviando ${i + 1} de ${lista.length}: ${c.tem_nom}`);
        try {
            let pdfDataUri = await generarPDFBase64CursoPersona(c.temd_id, c.tipo_documento);
            let respRaw = await $.post("../../controller/plantilla.php?op=enviar_documento_correo", {
                temd_id: c.temd_id,
                tipo_doc: c.tipo_documento,
                pdf_base64: pdfDataUri
            });
            let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
            if (res.ok) {
                enviados++;
            } else if (res.smtp_no_configurado) {
                Swal.fire({
                    title: 'Correo SMTP no configurado',
                    html: 'Active y configure su cuenta remitente en <b>Cuentas de Usuario → Configurar Correo (SMTP)</b>.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Ir a Configurar SMTP',
                    cancelButtonText: 'Cerrar'
                }).then(r => { if (r.isConfirmed) window.location.href = '../AdminMntUsuario/?open_smtp=1'; });
                return;
            } else {
                errores.push(`${c.tem_nom}: ${res.mensaje || 'Error'}`);
            }
        } catch (err) {
            errores.push(`${c.tem_nom}: ${String(err)}`);
        }
    }

    let htmlRes = `<p class="mb-1"><strong>Documentos enviados:</strong> ${enviados} de ${lista.length}</p>`;
    htmlRes += `<p class="small text-muted mb-0">Destinatario: <strong>${escHtmlInd(indPersonaActual.pers_correo)}</strong></p>`;
    if (errores.length > 0) {
        htmlRes += `<div class="alert alert-danger small text-left mt-2 mb-0" style="max-height:110px;overflow:auto;">${errores.map(escHtmlInd).join('<br>')}</div>`;
    }
    Swal.fire({ title: 'Resumen de Envío Individual', html: htmlRes, icon: enviados > 0 ? 'success' : 'warning' });
}

function exportarCursosPersonaCSV() {
    if (!indPersonaActual || indCursosFiltered.length === 0) {
        Swal.fire('Sin datos', 'Seleccione un servidor con capacitaciones para exportar.', 'info');
        return;
    }
    let csv = "data:text/csv;charset=utf-8,\uFEFF";
    csv += ["DNI", "Servidor", "Año", "Código QR", "Capacitación", "Unidad Organizadora", "Participación", "Documento", "Modalidad", "Horas", "Estado"].join(";") + "\r\n";
    indCursosFiltered.forEach(c => {
        csv += [
            indPersonaActual.pers_dni, indPersonaActual.pers_nom,
            c.tem_year, c.codigo_qr, c.tem_nom, c.unidad_organica,
            c.tip_part, c.tipo_documento, c.modalidad, c.duracion_horas, c.fase_estado
        ].map(v => `"${String(v || '').replace(/"/g, '""')}"`).join(";") + "\r\n";
    });
    let dniLimpio = String(indPersonaActual.pers_dni || 'servidor').replace(/[^0-9A-Za-z]/g, '');
    triggerDownloadLink(encodeURI(csv), `Capacitaciones_${dniLimpio}.csv`);
}

$(document).ready(function() {
    if ($('#ind_pers_id').length) {
        $('#ind_pers_id').select2({
            width: '100%',
            placeholder: 'Seleccione o escriba DNI / Nombre del servidor...',
            allowClear: true
        });

        $('#tab-modo-persona').on('shown.bs.tab', function() {
            cargarComboPersonalEmision();
        });

        $('#ind_pers_id').on('change', function() {
            cargarCursosEmisionPersona($(this).val());
        });

        $('#ind_filtro_anio, #ind_filtro_tipo').on('change', function() {
            aplicarFiltrosIndPersona();
        });

        $('#ind_custom_search').on('keyup', function() {
            aplicarFiltrosIndPersona();
        });

        $('#ind_custom_limit').on('change', function() {
            indCurrentLimit = parseInt($(this).val(), 10) || 10;
            indCurrentPage = 1;
            renderTablaEmisionPersona();
        });

        $('#btnIndPrev').on('click', function() {
            if (indCurrentPage > 1) {
                indCurrentPage--;
                renderTablaEmisionPersona();
            }
        });

        $('#btnIndNext').on('click', function() {
            let totalPages = Math.ceil(indCursosFiltered.length / indCurrentLimit) || 1;
            if (indCurrentPage < totalPages) {
                indCurrentPage++;
                renderTablaEmisionPersona();
            }
        });

        $('#chk_all_ind_cursos').on('change', function() {
            let marcar = $(this).is(':checked');
            indCursosFiltered.forEach(c => {
                if (marcar) indSelectedIds.add(String(c.temd_id));
                else indSelectedIds.delete(String(c.temd_id));
            });
            $('.chk-ind-curso').prop('checked', marcar);
            actualizarContadorSeleccionInd();
        });

        $(document).on('change', '.chk-ind-curso', function() {
            let id = String($(this).val());
            if ($(this).is(':checked')) indSelectedIds.add(id);
            else indSelectedIds.delete(id);
            actualizarContadorSeleccionInd();
        });
    }
});