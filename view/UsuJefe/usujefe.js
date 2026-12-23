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

            let btnPreview = r.sample_temd_id
                ? `<button class="btn btn-outline-primary btn-sm mr-1" onclick="previsualizarDocJefe(${parseInt(r.sample_temd_id)}, '${r.tipo_doc}')" title="Visualizar documento"><i class="fa fa-eye"></i> Ver</button>`
                : '';

            let btnFirmar = (r.estado !== 'FIRMADO')
                ? `<button class="btn btn-success btn-sm font-weight-bold" onclick="abrirModalFirmarJefe(${parseInt(r.sol_id)}, '${String(r.tem_nom || '').replace(/'/g, "\\'")}')"><i class="fa fa-pencil mr-1"></i> Firmar</button>`
                : `<span class="text-success small font-weight-bold"><i class="fa fa-check-circle"></i> Firmado</span>`;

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

function abrirModalFirmarJefe(sol_id, cursoNombre) {
    $('#firma_sol_id').val(sol_id);
    $('#firma_curso_nombre').text(cursoNombre);
    $('#firma_observacion').val('');
    limpiarSignaturePad();
    $('#modalFirmarJefe').modal('show');
}

function enviarRespuestaFirma(estado) {
    let sol_id = $('#firma_sol_id').val();
    let obs = $('#firma_observacion').val().trim();
    let firmaImg = null;

    if (estado === 'FIRMADO') {
        if (!sigPadHasInk) {
            Swal.fire('Firma requerida', 'Por favor dibuje su firma en el recuadro antes de confirmar.', 'warning');
            return;
        }
        let canvas = document.getElementById('sigPadCanvas');
        firmaImg = canvas.toDataURL('image/png');
    } else if (estado === 'OBSERVADO' && obs === '') {
        Swal.fire('Observación requerida', 'Indique el motivo de la observación.', 'warning');
        return;
    }

    Swal.fire({ title: 'Procesando...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    $.post("../../controller/firmasolicitud.php?op=firmar_solicitud", {
        sol_id: sol_id,
        estado: estado,
        firma_imagen: firmaImg,
        observacion: obs
    }, function(data) {
        let res = typeof data === 'string' ? JSON.parse(data) : data;
        if (res.error) {
            Swal.fire('Error', res.error, 'error');
            return;
        }
        $('#modalFirmarJefe').modal('hide');
        cargarSolicitudesFirmaJefe();
        Swal.fire('¡Registrado!', estado === 'FIRMADO' ? 'Documento firmado digitalmente con éxito.' : 'Solicitud marcada como observada.', 'success');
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
            let fCanvas = new fabric.Canvas('canvasD', { backgroundColor: '#ffffff' });
            let jsonFront = jsonGen.front || jsonGen;
            fCanvas.loadFromJSON(jsonFront, function() {
                let bg = plantilla.bg_anverso || '';
                const renderOut = () => {
                    let img = fCanvas.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.0 });
                    let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                    doc.addImage(img, 'JPEG', 0, 0, 297, 210);
                    window.open(doc.output('bloburl'), '_blank');
                };
                if (bg) {
                    fabric.Image.fromURL(bg, function(img) {
                        if (img && img.width) {
                            img.set({ scaleX: fCanvas.width / img.width, scaleY: fCanvas.height / img.height, originX: 'left', originY: 'top' });
                            fCanvas.setBackgroundImage(img, function() { fCanvas.renderAll(); renderOut(); });
                        } else { fCanvas.renderAll(); renderOut(); }
                    });
                } else { fCanvas.renderAll(); renderOut(); }
            });
        });
    });
}