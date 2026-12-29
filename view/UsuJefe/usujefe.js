// ==========================================
// VARIABLES GLOBALES
// ==========================================
var usu_id = $('#usu_idx').val();

// Configuración de la Tabla de Cursos (Renderizado Nativo)
let cursosDataLocal = [];     
let cursosDataFiltered = [];  
let currentPage = 1;
let currentLimit = 10;
let sortColumn = -1; 
let isAscending = true;

$(document).ready(function(){
    // Iniciar carga de datos al abrir la vista
    cargarCursosJefe();

    // ==========================================
    // EVENTOS DE LA TABLA Y FILTROS
    // ==========================================
    $('#custom_search').on('keyup', function() { aplicarFiltros(); });
    $('#custom_limit').change(function() { 
        currentLimit = parseInt($(this).val()); 
        currentPage = 1; 
        renderizarTabla(); 
    });
    
    $('#btnPagePrev').click(function() { 
        if (currentPage > 1) { 
            currentPage--; 
            renderizarTabla(); 
        } 
    });
    
    $('#btnPageNext').click(function() { 
        let totalPages = Math.ceil(cursosDataFiltered.length / currentLimit) || 1; 
        if (currentPage < totalPages) { 
            currentPage++; 
            renderizarTabla(); 
        } 
    });

    configurarCabeceras();
    cargarSolicitudesFirmaJefe();
    inicializarSignaturePad();
    verificarEstadoFirmaPeru();

    $('#jefeFirmaTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        let target = $(e.target).attr('href');
        if (target === '#pane-manual') {
            $('#btnIniciarFirmaPeru, #btnFirmarPilotoLote').hide();
            $('#btnConfirmarFirmaManual').show();
        } else {
            $('#btnConfirmarFirmaManual').hide();
            $('#btnIniciarFirmaPeru, #btnFirmarPilotoLote').show();
        }
    });

    $('#buscar_part_lote').on('keyup change', function() {
        renderTablaParticipantesLote();
    });

    $('#fp_cargo, #fp_motivo, #fp_ubicacion').on('keyup change', function() {
        actualizarVistaPreviaSelloDigital();
    });
});

// ==========================================
// 1. CARGA DE DATOS DESDE EL CONTROLADOR
// ==========================================
function cargarCursosJefe() {
    let loadingRow = '<tr><td colspan="6" class="text-center text-muted py-5"><i class="fa fa-spinner fa-spin fa-2x mb-3 d-block text-primary"></i> Cargando sus programas asignados...</td></tr>';
    $('#tbody_cursos_jefe').html(loadingRow); 
    
    $.ajax({
        // Este endpoint traerá solo los cursos del departamento del Jefe
        url: "../../controller/tema.php?op=listar_cursos_jefe", 
        type: "post", 
        dataType: "json",
        success: function(response) {
            cursosDataLocal = (response && response.aaData) ? response.aaData : []; 
            aplicarFiltros(); 
        },
        error: function(xhr, status, error) {
            console.error("Error obteniendo datos del Jefe:", error);
            let errorRow = '<tr><td colspan="6" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle fa-2x mb-2 d-block"></i> Error al sincronizar con el servidor.</td></tr>';
            $('#tbody_cursos_jefe').html(errorRow); 
        }
    });
}

// ==========================================
// 2. MOTOR DE FILTRADO Y ORDENAMIENTO
// ==========================================
function aplicarFiltros() {
    let fSearch = ($('#custom_search').val() || "").trim().toLowerCase();
    
    cursosDataFiltered = cursosDataLocal.filter(row => { 
        let rowText = row.map(cell => extraerTextoPlano(cell)).join(" "); 
        return fSearch === "" || rowText.includes(fSearch);
    });
    
    if (sortColumn !== -1) {
        cursosDataFiltered.sort((a, b) => {
            let valA = extraerTextoPlano(a[sortColumn]); 
            let valB = extraerTextoPlano(b[sortColumn]);
            let numA = parseFloat(valA); 
            let numB = parseFloat(valB);
            
            if (!isNaN(numA) && !isNaN(numB)) { return isAscending ? numA - numB : numB - numA; }
            if (valA < valB) return isAscending ? -1 : 1;
            if (valA > valB) return isAscending ? 1 : -1;
            return 0;
        });
    }

    currentPage = 1;
    renderizarTabla();
}

// ==========================================
// 3. RENDERIZADO DINÁMICO DE LA TABLA
// ==========================================
function renderizarTabla() {
    let tbody = $('#tbody_cursos_jefe'); 
    tbody.empty();

    if (!cursosDataFiltered || cursosDataFiltered.length === 0) { 
        tbody.append('<tr><td colspan="6" class="text-center text-muted py-5"><i class="fa fa-folder-open-o fa-2x mb-3 d-block"></i> No hay programas pendientes o registrados en su departamento.</td></tr>'); 
        actualizarPaginacion();
        return; 
    }

    let start = (currentPage - 1) * currentLimit; 
    let end = start + currentLimit;

    // Estructura esperada desde PHP:
    // [0] ID, [1] Tema, [2] Fecha, [3] Modalidad, [4] Estado Firma, [5] Acciones
    cursosDataFiltered.slice(start, end).forEach(row => { 
        let tr = $('<tr>'); 
        row.forEach((cell, idx) => { 
            let safeCell = (cell === null || cell === undefined) ? '---' : cell;

            if (idx === 4) {
                // Formateo visual del Estado de Firma
                let estadoHTML = '';
                if (String(safeCell) === '0' || String(safeCell).toLowerCase().includes('pendiente')) {
                    estadoHTML = '<span class="badge badge-warning text-dark px-3 py-1"><i class="fa fa-clock-o mr-1"></i> Pendiente de Firma</span>';
                } else {
                    estadoHTML = '<span class="badge badge-success px-3 py-1"><i class="fa fa-check-circle mr-1"></i> Autorizado / Firmado</span>';
                }
                tr.append(`<td class="align-middle text-center">${estadoHTML}</td>`);
            } 
            else if (idx === 5) {
                // Columna de Acciones renderizada desde JS (Los botones los inyecta PHP, aquí solo los pintamos)
                tr.append(`<td class="align-middle text-center">${safeCell}</td>`);
            } 
            else {
                tr.append(`<td class="align-middle">${safeCell}</td>`);
            }
        }); 
        tbody.append(tr); 
    });

    actualizarPaginacion();
}

function actualizarPaginacion() {
    let total = cursosDataFiltered.length; 
    let pages = Math.ceil(total / currentLimit) || 1;
    $('#custom_page_indicator').text(`Página ${currentPage} de ${pages}`);
    let start = total === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    let end = Math.min(currentPage * currentLimit, total);
    $('#custom_pagination_info').text(`Mostrando ${start} al ${end} de ${total} registros`);
    $('#btnPagePrev').prop('disabled', currentPage === 1); 
    $('#btnPageNext').prop('disabled', currentPage === pages || total === 0);
}

// ==========================================
// 4. ACCIONES DEL JEFE DE DEPARTAMENTO
// ==========================================

/* Acción 1: Firmar el Programa en Lote */
function firmarPrograma(tem_id) {
    Swal.fire({
        title: '¿Autorizar y Firmar Programa?',
        text: 'Su firma digital será anexada oficialmente a los certificados de todos los participantes aprobados en esta capacitación. Esta acción es irreversible y quedará registrada en auditoría.',
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="fa fa-pencil-square-o mr-1"></i> Sí, autorizar firma',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar estado de carga (Evita multiclics)
            Swal.fire({
                title: 'Procesando Firmas...',
                text: 'Por favor espere mientras se inyecta su credencial digital.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            // Llamada al backend para ejecutar el firmado
            $.ajax({
                url: "../../controller/tema.php?op=firmar_curso_jefe",
                type: "POST",
                data: { tem_id: tem_id },
                success: function(data) {
                    Swal.fire({
                        title: '¡Programa Autorizado!',
                        text: 'Los certificados han sido firmados y están listos para su emisión final por Recursos Humanos.',
                        icon: 'success',
                        confirmButtonColor: '#005c97'
                    });
                    cargarCursosJefe(); // Recargar la tabla dinámicamente
                },
                error: function(xhr, status, error) {
                    console.error("Error al procesar la firma:", error);
                    Swal.fire('Error', 'No se pudo procesar la firma. Contacte a soporte de TI.', 'error');
                }
            });
        }
    });
}

/* Acción 2: Ver Muestra Preliminar (Opcional) */
function verMuestraCertificado(tem_id) {
    // Abre una vista previa genérica del certificado para que el Jefe vea cómo luce antes de firmar
    window.open('../Certificado/preview_jefe.php?tem_id=' + tem_id, '_blank');
}

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================
function extraerTextoPlano(html) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = String(html || "");
    return (tmp.textContent || tmp.innerText || "").toLowerCase().trim();
}

function configurarCabeceras() {
    let theadRow = $('#cursos_jefe_table thead tr');
    theadRow.find('th').each(function(index) {
        let th = $(this);
        // Evitamos que ordene por la columna de Acciones (índice 5)
        if (index < 5) {
            th.css({'cursor': 'pointer', 'user-select': 'none'}).attr('title', 'Clic para ordenar');
            th.append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>');
            
            th.on('click', function() {
                if (sortColumn === index) { isAscending = !isAscending; } else { sortColumn = index; isAscending = true; }
                theadRow.find('i.fa-sort, i.fa-sort-asc, i.fa-sort-desc').remove();
                theadRow.find('th').each(function(i) { if (i < 5 && i !== index) $(this).append(' <i class="fa fa-sort text-muted ml-1" style="font-size: 0.85em; opacity: 0.5;"></i>'); });
                let icon = isAscending ? ' <i class="fa fa-sort-asc text-primary ml-1" style="font-size: 1em;"></i>' : ' <i class="fa fa-sort-desc text-primary ml-1" style="font-size: 1em;"></i>';
                th.append(icon); 
                aplicarFiltros();
            });
        }
    });
}

// =========================================================================
// BANDEJA DE FIRMAS DIGITALES PARA JEFES (ROL 3)
// =========================================================================
let sigPadHasInk = false;
let sigPadCtx = null;
let sigPadDrawing = false;

function cargarSolicitudesFirmaJefe() {
    $.post("../../controller/firmasolicitud.php?op=listar_bandeja_jefe", function(data) {
        let rows = typeof data === 'string' ? JSON.parse(data) : data;
        let $tb = $('#tbody_solicitudes_jefe');
        if (!Array.isArray(rows) || rows.length === 0) {
            $('#badge_pendientes_jefe').text('0 Pendientes');
            $tb.html('<tr><td colspan="7" class="text-center text-muted py-4">No tiene solicitudes de firma digital asignadas.</td></tr>');
            return;
        }

        let pendientes = rows.filter(r => r.estado === 'PENDIENTE').length;
        $('#badge_pendientes_jefe').text(`${pendientes} Pendientes`);

        let html = '';
        rows.forEach(r => {
            let badge = '<span class="badge badge-warning">PENDIENTE</span>';
            if (r.estado === 'FIRMADO') badge = '<span class="badge badge-success">FIRMADO</span>';
            else if (r.estado === 'OBSERVADO') badge = '<span class="badge badge-danger">OBSERVADO</span>';

            let btnPreview = '';
            if (r.pdf_firmado_path) {
                btnPreview = `<a href="../../controller/firmaperu.php?op=descargar_firmado&sol_id=${parseInt(r.sol_id)}" target="_blank" class="btn btn-outline-primary btn-sm mr-1" title="Descargar PDF firmado criptográficamente (PAdES)"><i class="fa fa-file-pdf-o mr-1"></i> PDF Firmado</a>`;
            } else if (r.sample_temd_id) {
                btnPreview = `<button class="btn btn-outline-primary btn-sm mr-1" onclick="previsualizarDocJefe(${parseInt(r.sample_temd_id)}, '${r.tipo_doc}')" title="Visualizar documento"><i class="fa fa-eye"></i> Ver</button>`;
            }

            let depSafe = String(r.departamento_nom || '').replace(/'/g, "\\'");
            let nomSafe = String(r.tem_nom || '').replace(/'/g, "\\'");
            let sampleId = parseInt(r.sample_temd_id || 0, 10);

            let btnFirmar = (r.estado !== 'FIRMADO')
                ? `<button class="btn btn-primary btn-sm font-weight-bold" onclick="abrirModalFirmarJefe(${parseInt(r.sol_id)}, '${nomSafe}', ${sampleId}, '${r.tipo_doc}', '${depSafe}')"><i class="fa fa-id-card mr-1"></i> Firmar</button>`
                : `<span class="badge badge-success"><i class="fa fa-check-circle mr-1"></i> ${r.firma_metodo === 'FIRMA_PERU' ? 'Firmado DNIe' : (r.firma_metodo === 'PILOTO_DIGITAL' ? 'Firmado (Piloto)' : 'Firmado')}</span>`;

            html += `
                <tr>
                    <td class="font-weight-bold text-dark">${r.tem_nom || ''}</td>
                    <td class="text-center"><span class="badge badge-info">${r.tipo_doc}</span></td>
                    <td>${r.solicitado_por_nom || ''}</td>
                    <td class="text-center">${r.total_participantes || 0}</td>
                    <td class="text-center">${badge}</td>
                    <td><small class="text-muted">${r.fech_respuesta || r.fech_solicitud || ''}</small></td>
                    <td class="text-center">${btnPreview} ${btnFirmar}</td>
                </tr>
            `;
        });
        $tb.html(html);
    });
}

function inicializarSignaturePad() {
    let canvas = document.getElementById('sigPadCanvas');
    if (!canvas) return;
    sigPadCtx = canvas.getContext('2d');
    sigPadCtx.strokeStyle = '#0f172a';
    sigPadCtx.lineWidth = 2.5;
    sigPadCtx.lineCap = 'round';

    const getPos = (e) => {
        let rect = canvas.getBoundingClientRect();
        let clientX = e.touches ? e.touches[0].clientX : e.clientX;
        let clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    };

    const start = (e) => {
        if (e.touches) e.preventDefault();
        sigPadDrawing = true;
        sigPadHasInk = true;
        let p = getPos(e);
        sigPadCtx.beginPath();
        sigPadCtx.moveTo(p.x, p.y);
    };
    const move = (e) => {
        if (!sigPadDrawing) return;
        e.preventDefault();
        let p = getPos(e);
        sigPadCtx.lineTo(p.x, p.y);
        sigPadCtx.stroke();
    };
    const end = () => { sigPadDrawing = false; };

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    canvas.addEventListener('touchend', end);
}

function limpiarSignaturePad() {
    let canvas = document.getElementById('sigPadCanvas');
    if (!canvas || !sigPadCtx) return;
    sigPadCtx.clearRect(0, 0, canvas.width, canvas.height);
    sigPadHasInk = false;
}

// =========================================================================
// INTEGRACIÓN OFICIAL FIRMA PERÚ EN LOTE (PCM — DNIe / PAdES) + SPINNER
// =========================================================================
let firmaPeruConfigCache = { configurado: false, local_port: 48596, modo_lote: 'consolidado' };
let participantesLoteActual = [];
let modoLoteActual = 'consolidado';
let firmaEnProceso = false;

function escHtmlJefe(str) {
    return String(str === null || str === undefined ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function mostrarSpinnerFirma(titulo, subtitulo, pct, mostrarHintDnie) {
    firmaEnProceso = true;
    $('#fp_spinner_title').text(titulo || 'Procesando firma digital...');
    $('#fp_spinner_sub').text(subtitulo || 'Por favor espere...');
    let p = Math.max(0, Math.min(100, parseInt(pct || 0, 10)));
    $('#fp_progress_bar').css('width', p + '%');
    $('#fp_spinner_pct').text(p + '%');
    if (mostrarHintDnie) {
        $('#fp_spinner_hint').show();
    } else {
        $('#fp_spinner_hint').hide();
    }
    $('#fp_spinner_overlay').addClass('active');
    $('#btnIniciarFirmaPeru, #btnFirmarPilotoLote, #btnConfirmarFirmaManual, #btnObservarFirma, #btnCancelarModalFirma, #btnCerrarModalFirmaX').prop('disabled', true);
}

function ocultarSpinnerFirma() {
    firmaEnProceso = false;
    $('#fp_spinner_overlay').removeClass('active');
    $('#fp_spinner_hint').hide();
    $('#btnIniciarFirmaPeru, #btnFirmarPilotoLote, #btnConfirmarFirmaManual, #btnObservarFirma, #btnCancelarModalFirma, #btnCerrarModalFirmaX').prop('disabled', false);
}

function actualizarVistaPreviaSelloDigital() {
    if (typeof crearSelloFirmaDigitalDataURL !== 'function') return;
    let now = new Date();
    let pad = n => String(n).padStart(2, '0');
    let fechaStr = `${pad(now.getDate())}.${pad(now.getMonth() + 1)}.${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} -05:00`;
    let ubic = $('#fp_ubicacion').val() || 'JEFE';
    $('#lbl_ubicacion_sello_prev').text(ubic === 'DIRECTOR' ? 'Firma Izquierda — Dirección Ejecutiva' : 'Firma Derecha — Jefatura / RRHH');

    let info = {
        firmante_nombre: ($('#firma_usu_nom_actual').val() || 'Jefatura HSJL').trim(),
        ruc: '20512311122',
        cargo: ($('#fp_cargo').val() || 'Jefe(a)').trim(),
        motivo: ($('#fp_motivo').val() || 'Soy el autor del documento').trim(),
        fecha: fechaStr
    };

    const pintar = (imgObj) => {
        let url = crearSelloFirmaDigitalDataURL(info, imgObj);
        $('#fp_preview_sello_img').attr('src', url);
    };

    if (window._hsjlEscudoFirmaImg && window._hsjlEscudoFirmaImg.complete && window._hsjlEscudoFirmaImg.naturalWidth > 0) {
        pintar(window._hsjlEscudoFirmaImg);
        return;
    }
    let bImg = new Image();
    bImg.crossOrigin = 'anonymous';
    bImg.onload = function() {
        window._hsjlEscudoFirmaImg = bImg;
        pintar(bImg);
    };
    bImg.onerror = function() { pintar(null); };
    bImg.src = '../../public/img/hsjl.banner.png';
}

function abrirModalFirmarJefe(sol_id, cursoNombre, sampleTemdId, tipoDoc, depNom) {
    $('#firma_sol_id').val(sol_id);
    $('#firma_sample_temd_id').val(sampleTemdId || 0);
    $('#firma_tipo_doc_sel').val(tipoDoc || 'CONSTANCIA');
    $('#firma_curso_nombre').text(cursoNombre);
    $('#firma_observacion').val('');
    $('#buscar_part_lote').val('');
    $('#fp_cargo').val(depNom ? ('Jefe(a) - ' + depNom) : 'Jefe(a)');
    $('#fp_pagina').val(1);
    participantesLoteActual = [];
    ocultarSpinnerFirma();
    limpiarSignaturePad();
    $('#jefeFirmaTabs a[href="#pane-dnie"]').tab('show');
    $('#btnConfirmarFirmaManual').hide();
    $('#btnIniciarFirmaPeru, #btnFirmarPilotoLote').show();
    verificarEstadoFirmaPeru();
    cargarParticipantesSolicitudLote(sol_id);
    actualizarVistaPreviaSelloDigital();
    $('#modalFirmarJefe').modal('show');
}

function cargarParticipantesSolicitudLote(sol_id) {
    $('#tbody_participantes_lote').html('<tr><td colspan="6" class="text-center text-muted py-3"><i class="fa fa-spinner fa-spin mr-1"></i> Cargando lista completa de asistentes...</td></tr>');
    $('#badge_lote_count').html('<i class="fa fa-users mr-1"></i> Cargando...');
    $('#lblBtnFirmaPeru').text('Firmar Todos con DNIe (1 sola firma)');

    $.post("../../controller/firmaperu.php?op=listar_participantes_solicitud", { sol_id: sol_id }, function(res) {
        let r = typeof res === 'string' ? JSON.parse(res) : res;
        if (!r || !r.ok) {
            participantesLoteActual = [];
            $('#tbody_participantes_lote').html(`<tr><td colspan="6" class="text-center text-danger py-3">${escHtmlJefe((r && r.mensaje) || 'No se pudo cargar la lista de participantes.')}</td></tr>`);
            $('#badge_lote_count').html('<i class="fa fa-users mr-1"></i> 0 participantes');
            return;
        }
        participantesLoteActual = Array.isArray(r.participantes) ? r.participantes : [];
        modoLoteActual = r.modo_lote || 'consolidado';
        let total = participantesLoteActual.length;
        $('#badge_lote_count').html(`<i class="fa fa-users mr-1"></i> ${total} participante${total === 1 ? '' : 's'} en el lote`);
        $('#badge_lote_modo').html(
            modoLoteActual === '7z'
                ? '<i class="fa fa-file-archive-o text-primary mr-1"></i> Lote .7z (PDF individual)'
                : '<i class="fa fa-files-o text-primary mr-1"></i> Lote consolidado (1 firma)'
        );
        $('#lblBtnFirmaPeru').text(total > 0 ? `Firmar Todos con DNIe (${total} en 1 firma)` : 'Firmar Todos con DNIe');
        $('#lblBtnFirmaPiloto').text(total > 0 ? `Firmar Todos — Piloto (${total})` : 'Firmar Todos (Prueba Piloto)');
        renderTablaParticipantesLote();
    }).fail(function() {
        $('#tbody_participantes_lote').html('<tr><td colspan="6" class="text-center text-danger py-3">Error de conexión al obtener participantes.</td></tr>');
    });
}

function renderTablaParticipantesLote() {
    let q = ($('#buscar_part_lote').val() || '').trim().toLowerCase();
    let tipoDoc = $('#firma_tipo_doc_sel').val() || 'CONSTANCIA';
    let filtrados = participantesLoteActual.filter(p => {
        if (!q) return true;
        return String(p.pers_dni || '').toLowerCase().includes(q)
            || String(p.pers_nom || '').toLowerCase().includes(q)
            || String(p.unidad_organica || '').toLowerCase().includes(q)
            || String(p.tip_part || '').toLowerCase().includes(q);
    });

    if (filtrados.length === 0) {
        let msg = participantesLoteActual.length === 0
            ? 'Esta capacitación no tiene participantes registrados.'
            : 'No se encontraron coincidencias para la búsqueda.';
        $('#tbody_participantes_lote').html(`<tr><td colspan="6" class="text-center text-muted py-3">${msg}</td></tr>`);
        return;
    }

    let html = '';
    filtrados.forEach((p, idx) => {
        let rolBadge = '<span class="badge badge-light border text-dark">' + escHtmlJefe(p.tip_part || 'Asistente') + '</span>';
        let docBtn = `<button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" onclick="previsualizarDocJefe(${parseInt(p.temd_id, 10)}, '${escHtmlJefe(tipoDoc)}')" title="Previsualizar constancia de ${escHtmlJefe(p.pers_nom)}"><i class="fa fa-eye"></i></button>`;
        html += `
            <tr>
                <td class="text-center text-muted">${idx + 1}</td>
                <td class="font-weight-bold">${escHtmlJefe(p.pers_dni || '---')}</td>
                <td class="font-weight-bold text-dark">${escHtmlJefe(p.pers_nom || '')}</td>
                <td class="text-muted">${escHtmlJefe(p.unidad_organica || '')}</td>
                <td class="text-center">${rolBadge}</td>
                <td class="text-center">${docBtn}</td>
            </tr>
        `;
    });
    $('#tbody_participantes_lote').html(html);
}

function verificarEstadoFirmaPeru() {
    $.post("../../controller/firmaperu.php?op=estado_integracion", function(res) {
        let r = typeof res === 'string' ? JSON.parse(res) : res;
        firmaPeruConfigCache = r || { configurado: false, local_port: 48596, modo_lote: 'consolidado' };
        if (firmaPeruConfigCache.configurado) {
            $('#badge_estado_firmaperu').attr('class', 'badge badge-success px-2 py-1').html('<i class="fa fa-check-circle mr-1"></i> Firma Perú Activo');
            $('#alerta_falta_fwjson').hide();
        } else {
            $('#badge_estado_firmaperu').attr('class', 'badge badge-warning px-2 py-1').html('<i class="fa fa-clock-o mr-1"></i> Falta fwAuthorization.json');
            $('#alerta_falta_fwjson').show();
        }
        if (firmaPeruConfigCache.default_reason) {
            $('#fp_motivo').val(firmaPeruConfigCache.default_reason);
        }
    }).fail(function() {
        $('#badge_estado_firmaperu').attr('class', 'badge badge-secondary px-2 py-1').text('Sin estado');
    });
}

function obtenerPlantillaMaestraAsync(tipoDoc) {
    return new Promise((resolve, reject) => {
        let docKey = String(tipoDoc || '').toUpperCase().includes('CERTIFIC') ? 'Certificado' : 'Constancia';
        $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: docKey }, function(resPlant) {
            let plantilla = null;
            try { plantilla = typeof resPlant === 'string' ? JSON.parse(resPlant) : resPlant; } catch (e) {}
            if (!plantilla || !plantilla.plant_id) {
                reject('No existe una plantilla maestra configurada para ' + docKey);
                return;
            }
            resolve(plantilla);
        }).fail(() => reject('Error de red al consultar la plantilla maestra.'));
    });
}

function renderizarImagenesParticipanteAsync(temd_id, plantilla) {
    return new Promise((resolve, reject) => {
        if (typeof fabric === 'undefined' || typeof jsPDF === 'undefined') {
            reject('Librerías de generación PDF no disponibles.');
            return;
        }
        $.post("../../controller/plantilla.php?op=generar_json_impresion", {
            temd_id: temd_id,
            plant_id: plantilla.plant_id
        }, function(data) {
            let jsonGen = null;
            try { jsonGen = typeof data === 'object' ? data : JSON.parse(data); } catch (e) {}
            if (!jsonGen || jsonGen.error) {
                reject((jsonGen && jsonGen.error) ? jsonGen.error : 'No se pudo generar el documento del participante #' + temd_id);
                return;
            }
            if (!window._jefeFabricCanvasD) {
                window._jefeFabricCanvasD = new fabric.Canvas('canvasD', { width: 1123, height: 794, backgroundColor: '#ffffff' });
            }
            if (!window._jefeFabricCanvasP) {
                window._jefeFabricCanvasP = new fabric.Canvas('canvasP', { width: 1123, height: 794, backgroundColor: '#ffffff' });
            }
            let fD = window._jefeFabricCanvasD;
            let fP = window._jefeFabricCanvasP;
            let jsonFront = jsonGen.front || jsonGen;
            let jsonBack = jsonGen.back || null;
            let bgFront = plantilla.bg_anverso || '';
            let bgBack = plantilla.bg_reverso || '';

            esperarFuentesPlantilla(function() {
                fD.clear();
                fD.loadFromJSON(jsonFront, function() {
                    ajustarTextosResponsivosCanvas(fD, jsonFront);
                    aplicarFondoCanvas(fD, bgFront, function() {
                        estamparQRValidezCanvas(fD, jsonGen, function() {
                            let imgFront = fD.toDataURL({ format: 'jpeg', quality: 0.92, multiplier: 1.75 });
                            if (jsonBack && Object.keys(jsonBack).length > 0) {
                                fP.clear();
                                fP.loadFromJSON(jsonBack, function() {
                                    ajustarTextosResponsivosCanvas(fP, jsonBack);
                                    aplicarFondoCanvas(fP, bgBack, function() {
                                        let imgBack = fP.toDataURL({ format: 'jpeg', quality: 0.92, multiplier: 1.75 });
                                        resolve({ front: imgFront, back: imgBack });
                                    });
                                });
                            } else {
                                resolve({ front: imgFront, back: null });
                            }
                        });
                    });
                });
            });
        }).fail(() => reject('Error de red al obtener datos de impresión para participante #' + temd_id));
    });
}

async function iniciarFirmaPeruDNIe() {
    let sol_id = parseInt($('#firma_sol_id').val() || 0, 10);
    let tipo_doc = $('#firma_tipo_doc_sel').val() || 'CONSTANCIA';
    let cargo = ($('#fp_cargo').val() || '').trim();
    let motivo = ($('#fp_motivo').val() || 'Soy el autor del documento').trim();
    let ubicacion = $('#fp_ubicacion').val() || 'JEFE';
    let pagina = parseInt($('#fp_pagina').val() || 1, 10);

    if (!firmaPeruConfigCache.configurado) {
        Swal.fire({
            title: 'Falta archivo fwAuthorization.json',
            html: 'El sistema ya está preparado para Firma Perú (DNIe), pero aún necesita las credenciales oficiales de la PCM (<code>fwAuthorization.json</code>).<br><br>El Administrador debe cargarlo en <b>Configuración Institucional → Firma Perú (DNIe)</b>.',
            icon: 'info',
            confirmButtonColor: '#005c97'
        });
        return;
    }

    if (!participantesLoteActual || participantesLoteActual.length === 0) {
        Swal.fire('Sin participantes', 'Esta capacitación no tiene asistentes registrados para firmar.', 'warning');
        return;
    }

    if (typeof window.startSignature !== 'function') {
        Swal.fire({
            title: 'Cliente Web Firma Perú no disponible',
            html: 'No se pudo cargar el script oficial <code>firmaperu.min.js</code> de la PCM. Verifique su conexión a internet y que tenga instalado el aplicativo <b>Firma Perú</b> en su equipo.',
            icon: 'warning',
            confirmButtonColor: '#005c97'
        });
        return;
    }

    let total = participantesLoteActual.length;
    let temdIds = participantesLoteActual.map(p => parseInt(p.temd_id, 10)).filter(id => id > 0);
    let batchId = 'b' + Date.now() + '_' + Math.floor(Math.random() * 10000);

    mostrarSpinnerFirma(
        'Preparando lote de documentos...',
        `Cargando plantilla oficial para ${total} participante${total === 1 ? '' : 's'}...`,
        4,
        false
    );

    try {
        let plantilla = await obtenerPlantillaMaestraAsync(tipo_doc);
        let respRaw = null;

        if (modoLoteActual === '7z') {
            // MODO .7z NATIVO: sube cada constancia individualmente y Firma Perú firma todo el lote en una sola operación
            for (let i = 0; i < participantesLoteActual.length; i++) {
                let part = participantesLoteActual[i];
                let pct = 5 + Math.round(((i + 1) / total) * 75);
                mostrarSpinnerFirma(
                    `Generando constancias del lote (${i + 1} de ${total})`,
                    `Procesando: ${part.pers_nom || 'Participante'}...`,
                    pct,
                    false
                );

                let imgs = await renderizarImagenesParticipanteAsync(part.temd_id, plantilla);
                let docInd = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                docInd.addImage(imgs.front, 'JPEG', 0, 0, 297, 210);
                if (imgs.back) {
                    docInd.addPage();
                    docInd.addImage(imgs.back, 'JPEG', 0, 0, 297, 210);
                }

                let upRaw = await $.post("../../controller/firmaperu.php?op=subir_pdf_lote", {
                    sol_id: sol_id,
                    batch_id: batchId,
                    temd_id: part.temd_id,
                    pdf_base64: docInd.output('datauristring')
                });
                let upRes = typeof upRaw === 'string' ? JSON.parse(upRaw) : upRaw;
                if (!upRes || !upRes.ok) {
                    throw new Error((upRes && upRes.mensaje) || 'Error al subir PDF del lote.');
                }
            }

            mostrarSpinnerFirma(
                'Empaquetando lote para Firma Perú...',
                `Comprimiendo ${total} documentos para firma única con DNIe...`,
                86,
                false
            );

            respRaw = await $.post("../../controller/firmaperu.php?op=preparar_y_iniciar_lote", {
                sol_id: sol_id,
                modo: '7z',
                batch_id: batchId,
                temd_ids: JSON.stringify(temdIds),
                cargo: cargo,
                motivo: motivo,
                ubicacion_firma: ubicacion,
                pagina: pagina
            });
        } else {
            // MODO CONSOLIDADO: construye 1 solo PDF multipágina con TODOS los participantes y se firma UNA SOLA VEZ
            let docLote = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
            for (let i = 0; i < participantesLoteActual.length; i++) {
                let part = participantesLoteActual[i];
                let pct = 5 + Math.round(((i + 1) / total) * 75);
                mostrarSpinnerFirma(
                    `Generando constancias del lote (${i + 1} de ${total})`,
                    `Procesando: ${part.pers_nom || 'Participante'}...`,
                    pct,
                    false
                );

                let imgs = await renderizarImagenesParticipanteAsync(part.temd_id, plantilla);
                if (i > 0) docLote.addPage();
                docLote.addImage(imgs.front, 'JPEG', 0, 0, 297, 210);
                if (imgs.back) {
                    docLote.addPage();
                    docLote.addImage(imgs.back, 'JPEG', 0, 0, 297, 210);
                }
            }

            mostrarSpinnerFirma(
                'Enviando lote al servidor...',
                `Preparando archivo consolidado de ${total} participante${total === 1 ? '' : 's'} para firma única...`,
                86,
                false
            );

            respRaw = await $.post("../../controller/firmaperu.php?op=preparar_y_iniciar_lote", {
                sol_id: sol_id,
                modo: 'consolidado',
                batch_id: batchId,
                temd_ids: JSON.stringify(temdIds),
                pdf_base64: docLote.output('datauristring'),
                cargo: cargo,
                motivo: motivo,
                ubicacion_firma: ubicacion,
                pagina: pagina
            });
        }

        let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
        if (!res || !res.ok) {
            ocultarSpinnerFirma();
            Swal.fire('Atención', (res && res.mensaje) ? res.mensaje : 'No se pudo iniciar la sesión de firma.', 'warning');
            return;
        }

        mostrarSpinnerFirma(
            'Conectando con Firma Perú (DNIe)...',
            `Iniciando firma única para ${total} participante${total === 1 ? '' : 's'}. Esperando respuesta en puerto ${res.port || 48596}...`,
            94,
            true
        );

        // Invocar al agente local de Firma Perú (puerto 48596 por defecto) UNA SOLA VEZ para todo el lote
        window.startSignature(res.port || 48596, res.param_base64);
    } catch (err) {
        ocultarSpinnerFirma();
        Swal.fire('Error al preparar firma', String(err && err.message ? err.message : err), 'error');
    }
}

function firmarLotePruebaPiloto() {
    let sol_id = parseInt($('#firma_sol_id').val() || 0, 10);
    let cargo = ($('#fp_cargo').val() || '').trim();
    let motivo = ($('#fp_motivo').val() || 'Soy el autor del documento').trim();
    let ubicacion = $('#fp_ubicacion').val() || 'JEFE';
    let total = participantesLoteActual.length || 0;

    if (!sol_id) {
        Swal.fire('Error', 'Solicitud inválida.', 'error');
        return;
    }
    if (total === 0) {
        Swal.fire('Sin participantes', 'Esta capacitación no tiene asistentes registrados para firmar.', 'warning');
        return;
    }

    mostrarSpinnerFirma(
        'Firmando lote en modo Prueba Piloto...',
        `Estampando sello digital institucional MINSA / HSJL para los ${total} participante(s)...`,
        35,
        false
    );

    setTimeout(function() {
        mostrarSpinnerFirma(
            'Aplicando firma única al lote completo...',
            `Registrando evidencia digital y vinculando los ${total} documentos...`,
            72,
            false
        );

        $.post("../../controller/firmaperu.php?op=firmar_piloto_lote", {
            sol_id: sol_id,
            cargo: cargo,
            motivo: motivo,
            ubicacion_firma: ubicacion
        }, function(respRaw) {
            let res = typeof respRaw === 'string' ? JSON.parse(respRaw) : respRaw;
            if (!res || !res.ok) {
                ocultarSpinnerFirma();
                Swal.fire('Atención', (res && res.mensaje) ? res.mensaje : 'No se pudo completar la firma piloto.', 'warning');
                return;
            }
            mostrarSpinnerFirma('¡Lote firmado correctamente!', `Se autorizaron ${res.total_participantes || total} constancia(s)/certificado(s) en una sola firma.`, 100, false);
            setTimeout(function() {
                ocultarSpinnerFirma();
                $('#modalFirmarJefe').modal('hide');
                cargarSolicitudesFirmaJefe();
                cargarCursosJefe();
                Swal.fire({
                    title: '¡Lote Firmado (Prueba Piloto)!',
                    html: `Se estampó el sello de firma digital <b>MINSA / HSJL</b> encima de la línea seleccionada para los <b>${res.total_participantes || total} participantes</b>.<br><br>Ya puede visualizar el documento firmado desde <b>Ver</b> aquí o desde <b>Base de Participantes</b>.`,
                    icon: 'success',
                    confirmButtonColor: '#005c97'
                });
            }, 350);
        }).fail(function() {
            ocultarSpinnerFirma();
            Swal.fire('Error', 'No se pudo comunicar con el servidor al registrar la firma piloto.', 'error');
        });
    }, 300);
}

// Callbacks globales exigidos por https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js
function signatureInit() {
    let total = participantesLoteActual.length || 0;
    mostrarSpinnerFirma(
        'Firmando en Firma Perú Desktop...',
        total > 0
            ? `Autorizando lote completo de ${total} documento${total === 1 ? '' : 's'} en una sola firma digital...`
            : 'Complete la firma con su DNIe en la ventana de Firma Perú...',
        96,
        true
    );
}

function signatureOk() {
    let total = participantesLoteActual.length || 0;
    mostrarSpinnerFirma('¡Firma completada!', 'Guardando documentos firmados y actualizando bandeja...', 100, false);
    setTimeout(function() {
        ocultarSpinnerFirma();
        $('#modalFirmarJefe').modal('hide');
        cargarSolicitudesFirmaJefe();
        cargarCursosJefe();
        Swal.fire({
            title: '¡Lote Firmado con DNIe!',
            text: total > 0
                ? `Se firmaron ${total} constancia(s)/certificado(s) en una sola operación con validez legal (Ley N° 27269).`
                : 'La firma digital PAdES fue estampada y guardada correctamente con validez legal (Ley N° 27269).',
            icon: 'success',
            confirmButtonColor: '#005c97'
        });
    }, 350);
}

function signatureCancel() {
    ocultarSpinnerFirma();
    Swal.fire({
        title: 'Firma Cancelada',
        text: 'El proceso de firma con Firma Perú fue cancelado o el aplicativo local no respondió en el puerto 48596.',
        icon: 'info',
        confirmButtonColor: '#005c97'
    });
}

function enviarRespuestaFirma(estado) {
    let sol_id = $('#firma_sol_id').val();
    let obs = ($('#firma_observacion').val() || '').trim();
    let firmaImg = null;

    if (estado === 'FIRMADO') {
        if (!sigPadHasInk) {
            Swal.fire('Firma requerida', 'Por favor dibuje su firma en el recuadro antes de confirmar.', 'warning');
            return;
        }
        let canvas = document.getElementById('sigPadCanvas');
        firmaImg = canvas.toDataURL('image/png');
    } else if (estado === 'OBSERVADO' && obs === '') {
        Swal.fire('Observación requerida', 'Indique el motivo de la observación en la pestaña "Rúbrica Gráfica / Observar".', 'warning');
        $('#jefeFirmaTabs a[href="#pane-manual"]').tab('show');
        return;
    }

    let total = participantesLoteActual.length || 0;
    mostrarSpinnerFirma(
        estado === 'FIRMADO' ? 'Guardando rúbrica para todo el lote...' : 'Registrando observación...',
        estado === 'FIRMADO' ? `Aplicando autorización a ${total} participante(s)...` : 'Notificando al Equipo de Capacitación...',
        65,
        false
    );

    $.post("../../controller/firmasolicitud.php?op=firmar_solicitud", {
        sol_id: sol_id,
        estado: estado,
        firma_imagen: firmaImg,
        observacion: obs
    }, function(data) {
        ocultarSpinnerFirma();
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.error) {
            Swal.fire('Error', res.error, 'error');
            return;
        }
        $('#modalFirmarJefe').modal('hide');
        cargarSolicitudesFirmaJefe();
        cargarCursosJefe();
        Swal.fire('¡Registrado!', estado === 'FIRMADO' ? 'Lote firmado digitalmente con éxito.' : 'Solicitud marcada como observada.', 'success');
    }).fail(function() {
        ocultarSpinnerFirma();
        Swal.fire('Error', 'No se pudo comunicar con el servidor.', 'error');
    });
}

function previsualizarDocJefe(temd_id, tipoDoc) {
    if (typeof fabric === 'undefined' || typeof jsPDF === 'undefined') {
        Swal.fire('Error', 'Librerías de PDF no disponibles.', 'error');
        return;
    }
    Swal.fire({ title: 'Generando vista previa...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tipoDoc }, function(resPlant) {
        let plantilla = null;
        try { plantilla = typeof resPlant === 'string' ? JSON.parse(resPlant) : resPlant; } catch (e) {}
        if (!plantilla || !plantilla.plant_id) {
            Swal.fire('Sin Plantilla', 'No hay plantilla maestra para ' + tipoDoc, 'warning');
            return;
        }
        $.post("../../controller/plantilla.php?op=generar_json_impresion", {
            temd_id: temd_id,
            plant_id: plantilla.plant_id
        }, function(data) {
            Swal.close();
            let jsonGen = typeof data === 'object' ? data : JSON.parse(data);
            if (jsonGen.error) { Swal.fire('Error', jsonGen.error, 'warning'); return; }
            if (!window._jefeFabricCanvasD) {
                window._jefeFabricCanvasD = new fabric.Canvas('canvasD', { width: 1123, height: 794, backgroundColor: '#ffffff' });
            }
            let fCanvas = window._jefeFabricCanvasD;
            let jsonFront = jsonGen.front || jsonGen;
            let bg = plantilla.bg_anverso || '';
            esperarFuentesPlantilla(function() {
                fCanvas.clear();
                fCanvas.loadFromJSON(jsonFront, function() {
                    ajustarTextosResponsivosCanvas(fCanvas, jsonFront);
                    aplicarFondoCanvas(fCanvas, bg, function() {
                        estamparQRValidezCanvas(fCanvas, jsonGen, function() {
                            let img = fCanvas.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                            let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                            doc.addImage(img, 'JPEG', 0, 0, 297, 210);
                            window.open(doc.output('bloburl'), '_blank');
                        });
                    });
                });
            });
        });
    });
}