// =========================================================================
// CENTRO DE AUDITORÍA, MONITOREO DE CAMBIOS Y ALERTAS - HOSPITAL SJL
// =========================================================================

// Estado Tab 1: Bitácora de Auditoría
let audAllData = [];
let audFilteredData = [];
let audCurrentPage = 1;
let audRowsPerPage = 25;
let audSortColumn = 'fecha';
let audSortDirection = 'desc';

// Estado Tab 2: Alertas e Incidencias
let allData = [];
let filteredData = [];
let currentPage = 1;
let rowsPerPage = 10;
let currentSortColumn = 'fecha';
let currentSortDirection = 'desc';

$(document).ready(function() {
    cargarAuditoria();
    cargarNotificaciones();

    $('#btnRefrescarMonitoreo').on('click', function() {
        cargarAuditoria();
        cargarNotificaciones();
    });

    $('#btnMarcarLeidas').on('click', function() {
        $.post("../../controller/reporte.php?op=marcar_leidas", function(res) {
            let parsed = typeof res === 'string' ? JSON.parse(res) : res;
            if (parsed.status === 'ok') {
                cargarNotificaciones();
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Listo', 'Las notificaciones manuales fueron marcadas como leídas.', 'success');
                }
            }
        });
    });

    // --------------------------------------------------
    // Eventos Tab 1: Bitácora de Auditoría
    // --------------------------------------------------
    $('#aud_filter_modulo, #aud_filter_accion, #aud_fecha_inicio, #aud_fecha_fin').on('change', function() {
        cargarAuditoria();
    });

    $('#aud_search').on('keyup change', function() {
        filtrarAuditoria();
    });

    $('#aud_limit').on('change', function() {
        audRowsPerPage = parseInt($(this).val()) || 25;
        audCurrentPage = 1;
        renderTablaAuditoria();
    });

    $('#btnAudPrev').on('click', function() {
        if (audCurrentPage > 1) {
            audCurrentPage--;
            renderTablaAuditoria();
        }
    });

    $('#btnAudNext').on('click', function() {
        let maxPages = Math.ceil(audFilteredData.length / audRowsPerPage);
        if (audCurrentPage < maxPages) {
            audCurrentPage++;
            renderTablaAuditoria();
        }
    });

    $('#btnExportarAuditoria').on('click', function() {
        exportarAuditoriaExcel();
    });

    $('.sortable-audit').on('click', function() {
        let column = $(this).data('sort');
        if (audSortColumn === column) {
            audSortDirection = audSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            audSortColumn = column;
            audSortDirection = 'asc';
        }
        $('.sortable-audit').removeClass('active');
        $('.sortable-audit .sort-icon').removeClass('fa-sort-asc fa-sort-desc text-primary').addClass('fa-sort');
        $(this).addClass('active');
        $(this).find('.sort-icon').removeClass('fa-sort').addClass(audSortDirection === 'asc' ? 'fa-sort-asc text-primary' : 'fa-sort-desc text-primary');
        filtrarAuditoria();
    });

    // --------------------------------------------------
    // Eventos Tab 2: Alertas e Incidencias
    // --------------------------------------------------
    $('#custom_search, #filter_tipo, #filter_estado').on('keyup change', function() {
        filtrarData();
    });

    $('#custom_limit').on('change', function() {
        rowsPerPage = parseInt($(this).val());
        currentPage = 1;
        renderTabla();
    });

    $('#btnPagePrev').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            renderTabla();
        }
    });

    $('#btnPageNext').on('click', function() {
        let maxPages = Math.ceil(filteredData.length / rowsPerPage);
        if (currentPage < maxPages) {
            currentPage++;
            renderTabla();
        }
    });

    $('#btnExportarExcel').on('click', function() {
        exportarExcel();
    });

    $('.sortable-header').on('click', function() {
        let column = $(this).data('sort');
        if (currentSortColumn === column) {
            currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            currentSortColumn = column;
            currentSortDirection = 'asc';
        }
        $('.sortable-header').removeClass('active');
        $('.sortable-header .sort-icon').removeClass('fa-sort-asc fa-sort-desc text-primary').addClass('fa-sort');
        $(this).addClass('active');
        $(this).find('.sort-icon').removeClass('fa-sort').addClass(currentSortDirection === 'asc' ? 'fa-sort-asc text-primary' : 'fa-sort-desc text-primary');
        filtrarData();
    });
});

// =========================================================================
// TAB 1: BITÁCORA DE AUDITORÍA
// =========================================================================
function cargarAuditoria() {
    let modulo = $('#aud_filter_modulo').val() || '';
    let accion = $('#aud_filter_accion').val() || '';
    let fecha_inicio = $('#aud_fecha_inicio').val() || '';
    let fecha_fin = $('#aud_fecha_fin').val() || '';

    $.post("../../controller/reporte.php?op=listar_auditoria", {
        modulo: modulo,
        accion: accion,
        fecha_inicio: fecha_inicio,
        fecha_fin: fecha_fin
    }, function(data) {
        try {
            let res = typeof data === 'string' ? JSON.parse(data) : data;
            if (res.error) {
                $('#tbody_auditoria_data').html(`<tr><td colspan="7" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i> ${escapeHtml(res.error)}</td></tr>`);
                return;
            }

            audAllData = Array.isArray(res.registros) ? res.registros : [];

            if (res.resumen) {
                $('#kpi_cambios_hoy').text((parseInt(res.resumen.cambios_hoy) || 0).toLocaleString('en-US'));
                $('#kpi_total_auditoria').text((parseInt(res.resumen.total_auditoria) || 0).toLocaleString('en-US'));

                if (Array.isArray(res.resumen.modulos)) {
                    let $selMod = $('#aud_filter_modulo');
                    let valActual = $selMod.val() || '';
                    let optHtml = '<option value="">Todos los Módulos</option>';
                    res.resumen.modulos.forEach(m => {
                        let esc = escapeHtml(m);
                        optHtml += `<option value="${esc}">${esc}</option>`;
                    });
                    $selMod.html(optHtml);
                    let existe = $selMod.find('option').filter(function() { return $(this).val() === valActual; }).length > 0;
                    $selMod.val(existe ? valActual : '');
                }
            }

            filtrarAuditoria();
        } catch (e) {
            $('#tbody_auditoria_data').html(`<tr><td colspan="7" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i> Error al procesar bitácora.</td></tr>`);
        }
    }).fail(function() {
        $('#tbody_auditoria_data').html(`<tr><td colspan="7" class="text-center text-danger py-4"><i class="fa fa-warning mr-2"></i> Error de conexión con el servidor.</td></tr>`);
    });
}

function filtrarAuditoria() {
    let query = ($('#aud_search').val() || '').toLowerCase().trim();

    audFilteredData = audAllData.filter(item => {
        if (query === '') return true;
        let usr = (item.usu_nombre || '').toLowerCase();
        let mod = (item.modulo || '').toLowerCase();
        let desc = (item.descripcion || '').toLowerCase();
        let ip = (item.ip_address || '').toLowerCase();
        let acc = (item.accion || '').toLowerCase();
        return usr.includes(query) || mod.includes(query) || desc.includes(query) || ip.includes(query) || acc.includes(query);
    });

    audFilteredData.sort((a, b) => {
        let valA = '', valB = '';
        switch (audSortColumn) {
            case 'accion': valA = a.accion || ''; valB = b.accion || ''; break;
            case 'usuario': valA = a.usu_nombre || ''; valB = b.usu_nombre || ''; break;
            case 'modulo': valA = a.modulo || ''; valB = b.modulo || ''; break;
            case 'descripcion': valA = a.descripcion || ''; valB = b.descripcion || ''; break;
            case 'fecha':
            default:
                valA = new Date((a.fech_crea || '').replace(' ', 'T')).getTime() || 0;
                valB = new Date((b.fech_crea || '').replace(' ', 'T')).getTime() || 0;
                break;
        }
        if (valA < valB) return audSortDirection === 'asc' ? -1 : 1;
        if (valA > valB) return audSortDirection === 'asc' ? 1 : -1;
        return 0;
    });

    audCurrentPage = 1;
    renderTablaAuditoria();
}

function renderTablaAuditoria() {
    let tbody = $('#tbody_auditoria_data');
    tbody.empty();

    if (audFilteredData.length === 0) {
        tbody.html(`<tr><td colspan="7" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-2"></i> No hay cambios registrados aún con los filtros actuales.</td></tr>`);
        actualizarPaginacionAud(0, 0, 0);
        return;
    }

    let start = (audCurrentPage - 1) * audRowsPerPage;
    let end = start + audRowsPerPage;
    let items = audFilteredData.slice(start, end);

    items.forEach(item => {
        let acc = (item.accion || 'INFO').toUpperCase();
        let badgeAcc = 'badge-secondary';
        if (acc === 'CREAR') badgeAcc = 'badge-success';
        else if (acc === 'EDITAR') badgeAcc = 'badge-primary';
        else if (acc === 'ELIMINAR') badgeAcc = 'badge-danger';
        else if (acc === 'ESTADO') badgeAcc = 'badge-warning';
        else if (acc === 'IMPORTAR') badgeAcc = 'badge-info';

        let timeAgo = calcularTiempoTranscurrido(item.fech_crea);
        let regBadge = item.registro_id ? `<span class="badge badge-light border ml-1 text-muted">#${escapeHtml(item.registro_id)}</span>` : '';

        let tr = `
            <tr>
                <td class="text-center"><span class="badge ${badgeAcc} px-2 py-1" style="font-size: 0.72rem;">${escapeHtml(acc)}</span></td>
                <td><i class="fa fa-user-circle-o text-primary mr-1"></i> <strong>${escapeHtml(item.usu_nombre || 'Sistema')}</strong></td>
                <td><span class="badge badge-light border text-dark">${escapeHtml(item.modulo || 'Sistema')}</span></td>
                <td>${escapeHtml(item.descripcion)}${regBadge}</td>
                <td class="text-center"><small class="text-muted font-weight-bold">${escapeHtml(item.ip_address || '-')}</small></td>
                <td>
                    <div class="font-weight-bold text-dark">${timeAgo}</div>
                    <small class="text-muted">${escapeHtml(item.fech_crea || '')}</small>
                </td>
                <td class="text-center">
                    <button class="btn btn-outline-primary btn-sm rounded shadow-sm font-weight-bold" onclick="verDetalleAuditoria(${parseInt(item.aud_id)})">
                        <i class="fa fa-eye"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(tr);
    });

    actualizarPaginacionAud(start, end, audFilteredData.length);
}

function actualizarPaginacionAud(start, end, total) {
    let maxPages = Math.ceil(total / audRowsPerPage) || 1;
    let showingEnd = Math.min(end, total);
    $('#aud_pagination_info').text(`Mostrando ${total === 0 ? 0 : start + 1} al ${showingEnd} de ${total} registros`);
    $('#aud_page_indicator').text(`Página ${audCurrentPage} de ${maxPages}`);
    $('#btnAudPrev').prop('disabled', audCurrentPage === 1);
    $('#btnAudNext').prop('disabled', audCurrentPage >= maxPages);
}

function verDetalleAuditoria(aud_id) {
    let item = audAllData.find(x => parseInt(x.aud_id) === parseInt(aud_id));
    if (!item) return;

    $('#lbltitulo').text('Registro de Auditoría #' + item.aud_id);
    $('#det_modulo').val(item.modulo || 'Sistema');
    $('#det_fecha').val(item.fech_crea || '');
    $('#det_tipo').val(item.accion || 'EVENTO').removeClass('text-danger text-warning text-success text-info').addClass('text-primary');
    $('#det_usuario').val(item.usu_nombre || 'Sistema');
    $('#det_ip').val(item.ip_address || '-');
    $('#det_mensaje').val(item.descripcion || '');

    $('#row_auditoria_meta').show();
    $('#btn_resolver_incidencia').hide();

    if (item.datos_detalle) {
        let formatted = item.datos_detalle;
        try {
            formatted = JSON.stringify(JSON.parse(item.datos_detalle), null, 2);
        } catch (e) {}
        $('#det_json').text(formatted);
        $('#bloque_datos_tecnicos').show();
    } else {
        $('#bloque_datos_tecnicos').hide();
    }

    $('#modalreporte').modal('show');
}

function exportarAuditoriaExcel() {
    if (audFilteredData.length === 0) {
        alert("No hay registros de bitácora para exportar.");
        return;
    }

    let exportData = audFilteredData.map(item => ({
        "ID": item.aud_id,
        "Fecha / Hora": item.fech_crea || '',
        "Usuario": item.usu_nombre || 'Sistema',
        "Acción": item.accion || '',
        "Módulo": item.modulo || '',
        "ID Registro": item.registro_id || '-',
        "Descripción": item.descripcion || '',
        "Datos Técnicos": item.datos_detalle || '',
        "IP": item.ip_address || ''
    }));

    let ws = XLSX.utils.json_to_sheet(exportData);
    let wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Bitacora_Cambios");
    XLSX.writeFile(wb, "Bitacora_Auditoria_SJL.xlsx");
}

// =========================================================================
// TAB 2: ALERTAS E INCIDENCIAS
// =========================================================================
function cargarNotificaciones() {
    $.post("../../controller/reporte.php?op=listar_notificaciones", function(data) {
        try {
            allData = typeof data === 'string' ? JSON.parse(data) : data;
            if (!Array.isArray(allData)) allData = [];

            let incidencias = allData.filter(x => String(x.notif_id).startsWith('AUDIT-')).length;
            let sinLeer = allData.filter(x => x.estado_lectura == 0).length;
            $('#kpi_incidencias').text(incidencias.toLocaleString('en-US'));
            $('#kpi_sin_leer').text(sinLeer.toLocaleString('en-US'));
            $('#badge_tab_alertas').text(sinLeer);

            filteredData = [...allData];
            filtrarData(); 
        } catch (e) {
            $('#tbody_reporte_data').html(`<tr><td colspan="6" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i> Error al cargar datos.</td></tr>`);
        }
    }).fail(function() {
        $('#tbody_reporte_data').html(`<tr><td colspan="6" class="text-center text-danger py-4"><i class="fa fa-warning mr-2"></i> Error de conexión con el servidor.</td></tr>`);
    });
}

function filtrarData() {
    let query = $('#custom_search').val().toLowerCase().trim();
    let tipoFilter = $('#filter_tipo').val();
    let estadoFilter = $('#filter_estado').val();
    
    filteredData = allData.filter(item => {
        let mensaje = (item.mensaje || '').toLowerCase();
        let modulo = (item.modulo || '').toLowerCase();
        
        let matchQuery = query === '' || mensaje.includes(query) || modulo.includes(query);
        let matchTipo = tipoFilter === '' || item.tipo === tipoFilter;
        let matchEstado = estadoFilter === '' || item.estado_lectura == estadoFilter;

        return matchQuery && matchTipo && matchEstado;
    });

    filteredData.sort((a, b) => {
        let valA = '';
        let valB = '';

        switch(currentSortColumn) {
            case 'tipo': valA = a.tipo || ''; valB = b.tipo || ''; break;
            case 'mensaje': valA = a.mensaje || ''; valB = b.mensaje || ''; break;
            case 'modulo': valA = a.modulo || ''; valB = b.modulo || ''; break;
            case 'estado':
                valA = String(a.notif_id).startsWith('AUDIT-') ? 'Pendiente' : (a.tipo === 'success' ? 'Solucionado' : (a.tipo === 'info' ? 'Informativo' : 'Registrado'));
                valB = String(b.notif_id).startsWith('AUDIT-') ? 'Pendiente' : (b.tipo === 'success' ? 'Solucionado' : (b.tipo === 'info' ? 'Informativo' : 'Registrado'));
                break;
            case 'fecha':
            default:
                valA = new Date((a.fecha || a.fech_crea || "").replace(' ', 'T')).getTime() || 0;
                valB = new Date((b.fecha || b.fech_crea || "").replace(' ', 'T')).getTime() || 0;
                break;
        }

        if (valA < valB) return currentSortDirection === 'asc' ? -1 : 1;
        if (valA > valB) return currentSortDirection === 'asc' ? 1 : -1;
        return 0;
    });

    currentPage = 1;
    renderTabla();
}

function renderTabla() {
    let tbody = $('#tbody_reporte_data');
    tbody.empty();

    if (filteredData.length === 0) {
        tbody.html(`<tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-2"></i> No se encontraron notificaciones o reportes.</td></tr>`);
        actualizarPaginacion(0, 0, 0);
        return;
    }

    let start = (currentPage - 1) * rowsPerPage;
    let end = start + rowsPerPage;
    let paginatedItems = filteredData.slice(start, end);

    paginatedItems.forEach(item => {
        let iconHtml = '';
        if (item.tipo === 'success') {
            iconHtml = `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 35px; height: 35px; background-color: #10b981; color: white;"><i class="fa fa-check"></i></div>`;
        } else if (item.tipo === 'warning') {
            iconHtml = `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 35px; height: 35px; background-color: #f59e0b; color: white;"><i class="fa fa-exclamation-triangle"></i></div>`;
        } else if (item.tipo === 'danger') {
            iconHtml = `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 35px; height: 35px; background-color: #ef4444; color: white;"><i class="fa fa-times"></i></div>`;
        } else {
            iconHtml = `<div class="rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 35px; height: 35px; background-color: #3b82f6; color: white;"><i class="fa fa-info"></i></div>`;
        }

        let badgeEstado = '';
        if (String(item.notif_id).startsWith('AUDIT-')) {
            badgeEstado = `<span class="badge badge-danger" style="font-size: 0.75rem; padding: 5px 10px; border-radius: 6px;"><i class="fa fa-exclamation-circle mr-1"></i> Pendiente</span>`;
        } else if (item.tipo === 'success') {
            badgeEstado = `<span class="badge badge-success" style="font-size: 0.75rem; padding: 5px 10px; border-radius: 6px;"><i class="fa fa-check-circle mr-1"></i> Solucionado</span>`;
        } else if (item.tipo === 'info') {
            badgeEstado = `<span class="badge badge-info" style="font-size: 0.75rem; padding: 5px 10px; border-radius: 6px;"><i class="fa fa-info-circle mr-1"></i> Informativo</span>`;
        } else {
            badgeEstado = `<span class="badge badge-secondary" style="font-size: 0.75rem; padding: 5px 10px; border-radius: 6px;"><i class="fa fa-history mr-1"></i> Registrado</span>`;
        }

        let isUnreadClass = (item.estado_lectura == 0) ? 'font-weight-bold text-dark' : 'text-muted';
        let rowClass = (item.estado_lectura == 0) ? 'row-unread' : 'row-read';
        let timeAgo = calcularTiempoTranscurrido(item.fech_crea || item.fecha);

        let tr = `
            <tr class="${rowClass}">
                <td class="text-center align-middle">${iconHtml}</td>
                <td class="align-middle">
                    <div class="${isUnreadClass}" style="font-size: 0.92rem; line-height: 1.4;">${item.mensaje}</div>
                </td>
                <td class="align-middle">
                    <div class="font-weight-bold text-dark">${timeAgo}</div>
                    <small class="text-muted">${item.fech_crea || item.fecha || ''}</small>
                </td>
                <td class="align-middle">
                    <span class="badge badge-light border text-secondary" style="font-size: 0.75rem;">${escapeHtml(item.modulo || 'Sistema')}</span>
                </td>
                <td class="text-center align-middle">
                    ${badgeEstado}
                </td>
                <td class="text-center align-middle">
                    <button class="btn btn-outline-primary btn-sm rounded shadow-sm font-weight-bold" onclick="verDetalle('${escapeHtml(item.notif_id)}', this)">
                        <i class="fa fa-eye mr-1"></i> Ver
                    </button>
                </td>
            </tr>
        `;
        tbody.append(tr);
    });

    actualizarPaginacion(start, end, filteredData.length);
}

function calcularTiempoTranscurrido(fechaStr) {
    if (!fechaStr) return '';
    let fechaFormat = fechaStr.replace(' ', 'T');
    let fechaDate = new Date(fechaFormat);
    let hoy = new Date();
    
    let diffMs = hoy - fechaDate;
    if(diffMs < 0) return 'Reciente';

    let diffMins = Math.floor(diffMs / 60000);
    if (diffMins < 60) return `Hace ${diffMins} min`;
    let diffHoras = Math.floor(diffMins / 60);
    if (diffHoras < 24) return `Hace ${diffHoras} horas`;
    let diffDias = Math.floor(diffHoras / 24);
    if (diffDias === 1) return `Ayer`;
    
    return `Hace ${diffDias} días`;
}

function actualizarPaginacion(start, end, total) {
    let maxPages = Math.ceil(total / rowsPerPage) || 1;
    let showingEnd = Math.min(end, total);
    
    $('#custom_pagination_info').text(`Mostrando ${total === 0 ? 0 : start + 1} al ${showingEnd} de ${total} registros`);
    $('#custom_page_indicator').text(`Página ${currentPage} de ${maxPages}`);
    
    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage >= maxPages);
}

function verDetalle(notif_id, btnObj) {
    let row = $(btnObj).closest('tr');
    row.removeClass('row-unread').addClass('row-read');
    row.find('.font-weight-bold.text-dark').removeClass('font-weight-bold text-dark').addClass('text-muted');

    let item = allData.find(x => x.notif_id == notif_id);
    if (item) item.estado_lectura = 1;

    $('#row_auditoria_meta').hide();
    $('#bloque_datos_tecnicos').hide();

    if (String(notif_id).startsWith('AUDIT-')) {
        llenarModal(item);
        
        let urlDestino = "#";
        if (String(notif_id).startsWith('AUDIT-P')) {
            urlDestino = "../AdminMntPdp/"; 
        } else if (String(notif_id).startsWith('AUDIT-A') || String(notif_id).startsWith('AUDIT-V') || String(notif_id).startsWith('AUDIT-F')) {
            urlDestino = "../AdminMntTema/"; 
        } else if (String(notif_id).startsWith('AUDIT-D')) {
            urlDestino = "../AdminMntPersonal/";
        }

        $('#btn_resolver_incidencia').attr('href', urlDestino).show();
        $('#modalreporte').modal('show');

    } else {
        $.ajax({
            url: "../../controller/reporte.php?op=mostrar_detalle",
            type: "POST",
            data: { notif_id: notif_id },
            dataType: "json",
            success: function(res) {
                if (res.error) {
                    alert("Error: " + res.error);
                    return;
                }
                llenarModal(res);
                $('#btn_resolver_incidencia').hide(); 
                $('#modalreporte').modal('show');
            }
        });
    }
}

function llenarModal(dataObj) {
    let div = document.createElement("div");
    div.innerHTML = dataObj.mensaje;
    let textoLimpio = div.textContent || div.innerText || "";
    
    let tipoTexto = 'Informativo';
    if(dataObj.tipo === 'danger') tipoTexto = 'Error Crítico / Inconsistencia';
    if(dataObj.tipo === 'warning') tipoTexto = 'Alerta / Advertencia';
    if(dataObj.tipo === 'success') tipoTexto = 'Acción Completada';

    $('#lbltitulo').text('Detalle de Incidencia #' + dataObj.notif_id);
    $('#det_modulo').val(dataObj.modulo || 'Sistema General');
    $('#det_fecha').val(dataObj.fech_crea || dataObj.fecha || '');
    $('#det_tipo').val(tipoTexto);
    $('#det_mensaje').val(textoLimpio);

    $('#det_tipo').removeClass('text-danger text-warning text-success text-info text-primary');
    if(dataObj.tipo === 'danger') $('#det_tipo').addClass('text-danger');
    if(dataObj.tipo === 'warning') $('#det_tipo').addClass('text-warning');
    if(dataObj.tipo === 'success') $('#det_tipo').addClass('text-success');
}

function exportarExcel() {
    if (filteredData.length === 0) {
        alert("No hay datos para exportar.");
        return;
    }
    
    let exportData = filteredData.map(item => {
        let div = document.createElement("div");
        div.innerHTML = item.mensaje || '';
        let textoLimpio = div.textContent || div.innerText || "";

        let estadoProblema = 'Registrado';
        if (String(item.notif_id).startsWith('AUDIT-')) estadoProblema = 'Pendiente';
        else if (item.tipo === 'success') estadoProblema = 'Solucionado';
        else if (item.tipo === 'info') estadoProblema = 'Informativo';

        return {
            "ID": item.notif_id || 'N/A',
            "Fecha / Hora": item.fech_crea || item.fecha || 'N/A',
            "Módulo": item.modulo || 'General',
            "Asunto / Mensaje": textoLimpio,
            "Estado del Problema": estadoProblema,
            "Estado de Lectura": item.estado_lectura == 1 ? 'Leído' : 'No Leído',
            "Tipo": item.tipo === 'success' ? 'Éxito' : (item.tipo === 'warning' ? 'Alerta' : (item.tipo === 'danger' ? 'Error' : 'Informativo'))
        };
    });

    let ws = XLSX.utils.json_to_sheet(exportData);
    let wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Alertas");
    XLSX.writeFile(wb, "Historial_Alertas_SJL.xlsx");
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
