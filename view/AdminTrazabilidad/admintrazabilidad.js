let trazaDataAll = [];
let trazaDataFiltered = [];
let trazaPage = 1;
const trazaLimit = 15;

$(document).ready(function() {
    cargarFiltrosTrazabilidad();
    cargarTrazabilidad();

    $('#traza_anio, #traza_unidad, #traza_estado').on('change', function() {
        cargarTrazabilidad();
    });
    $('#traza_buscar').on('input', function() {
        filtrarTrazabilidadLocal();
    });
    $('#btnTrazaPrev').on('click', function() {
        if (trazaPage > 1) { trazaPage--; renderizarTablaTrazabilidad(); }
    });
    $('#btnTrazaNext').on('click', function() {
        let maxP = Math.ceil(trazaDataFiltered.length / trazaLimit) || 1;
        if (trazaPage < maxP) { trazaPage++; renderizarTablaTrazabilidad(); }
    });
});

function cargarFiltrosTrazabilidad() {
    $.post("../../controller/trazabilidad.php?op=filtros", function(res) {
        try {
            let r = typeof res === 'string' ? JSON.parse(res) : res;
            if (!r.ok || !r.data) return;
            let htmlAnio = '<option value="TODOS">Todos los años</option>';
            (r.data.anios || []).forEach(a => { htmlAnio += `<option value="${a}">${a}</option>`; });
            $('#traza_anio').html(htmlAnio);

            let htmlUni = '<option value="TODOS">Todas las unidades</option>';
            (r.data.unidades || []).forEach(u => { htmlUni += `<option value="${u}">${u}</option>`; });
            $('#traza_unidad').html(htmlUni);
        } catch (e) {}
    });
}

function cargarTrazabilidad() {
    $('#tbody_trazabilidad').html('<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando trazabilidad...</td></tr>');
    $.post("../../controller/trazabilidad.php?op=listar", {
        anio: $('#traza_anio').val() || 'TODOS',
        unidad: $('#traza_unidad').val() || 'TODOS',
        estado: $('#traza_estado').val() || 'TODOS'
    }, function(res) {
        try {
            let r = typeof res === 'string' ? JSON.parse(res) : res;
            if (!r.ok) {
                $('#tbody_trazabilidad').html(`<tr><td colspan="10" class="text-center text-danger py-4">${r.error || 'Error al cargar la trazabilidad.'}</td></tr>`);
                return;
            }
            let k = r.kpis || {};
            $('#traza_kpi_emitidos').text((k.emitidos || 0).toLocaleString('en-US'));
            $('#traza_kpi_descargados').text((k.descargados || 0).toLocaleString('en-US'));
            $('#traza_kpi_pendientes').text((k.pendientes || 0).toLocaleString('en-US'));
            $('#traza_kpi_tasa').text((k.tasa || 0) + '%');
            $('#traza_kpi_acumulado').text(`${(k.acumulado || 0).toLocaleString('en-US')} descargas totales`);

            trazaDataAll = Array.isArray(r.data) ? r.data : [];
            filtrarTrazabilidadLocal();
        } catch (e) {
            $('#tbody_trazabilidad').html('<tr><td colspan="10" class="text-center text-danger py-4">Error al cargar la trazabilidad.</td></tr>');
        }
    }).fail(function() {
        $('#tbody_trazabilidad').html('<tr><td colspan="10" class="text-center text-danger py-4">Error de comunicación con el servidor al cargar la trazabilidad.</td></tr>');
    });
}

function filtrarTrazabilidadLocal() {
    let q = ($('#traza_buscar').val() || '').toLowerCase().trim();
    trazaDataFiltered = q === '' ? trazaDataAll : trazaDataAll.filter(row => {
        let blob = `${row.codigo_qr} ${row.pers_dni} ${row.pers_nom} ${row.unidad} ${row.curso}`.toLowerCase();
        return blob.includes(q);
    });
    trazaPage = 1;
    renderizarTablaTrazabilidad();
}

function renderizarTablaTrazabilidad() {
    let $tb = $('#tbody_trazabilidad');
    $tb.empty();
    let total = trazaDataFiltered.length;
    let totalPages = Math.ceil(total / trazaLimit) || 1;
    if (total === 0) {
        $tb.html('<tr><td colspan="10" class="text-center text-muted py-4">No se encontraron documentos con los filtros aplicados.</td></tr>');
        $('#traza_info').text('Mostrando 0 registros');
        $('#traza_page_lbl').text('1 / 1');
        $('#btnTrazaPrev, #btnTrazaNext').prop('disabled', true);
        return;
    }

    let start = (trazaPage - 1) * trazaLimit;
    let slice = trazaDataFiltered.slice(start, start + trazaLimit);
    slice.forEach(r => {
        let badgeEstado = r.total_descargas > 0
            ? `<span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> Descargado (${r.total_descargas})</span>`
            : `<span class="badge badge-warning text-dark px-2 py-1"><i class="fa fa-clock-o mr-1"></i> Pendiente</span>`;
        let ult = r.ultima_descarga ? r.ultima_descarga : '<span class="text-muted">---</span>';
        let qrUrl = `../Verificar/?c=${encodeURIComponent(r.codigo_qr)}`;

        $tb.append(`
            <tr>
                <td><span class="badge badge-light border font-weight-bold text-primary">${r.codigo_qr}</span></td>
                <td>${r.anio || '---'}</td>
                <td class="font-weight-bold">${r.pers_dni || '---'}</td>
                <td class="font-weight-bold text-dark">${r.pers_nom || '---'}</td>
                <td>${r.unidad || '---'}</td>
                <td style="max-width:280px; white-space:normal;">${r.curso || '---'}</td>
                <td><span class="badge badge-info">${r.tipo_doc || 'Constancia'}</span></td>
                <td class="text-center">${badgeEstado}</td>
                <td>${ult}</td>
                <td class="text-center">
                    <a href="${qrUrl}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Verificar validez legal">
                        <i class="fa fa-qrcode"></i> Ver
                    </a>
                </td>
            </tr>
        `);
    });

    $('#traza_info').text(`Mostrando ${start + 1} al ${Math.min(start + trazaLimit, total)} de ${total} registros`);
    $('#traza_page_lbl').text(`${trazaPage} / ${totalPages}`);
    $('#btnTrazaPrev').prop('disabled', trazaPage <= 1);
    $('#btnTrazaNext').prop('disabled', trazaPage >= totalPages);
}

function exportarTrazabilidadCSV() {
    if (!trazaDataFiltered.length) {
        Swal.fire('Sin datos', 'No hay registros para exportar.', 'info');
        return;
    }
    let lines = ['"Código QR";"Año";"DNI";"Trabajador";"Unidad Orgánica";"Curso";"Tipo";"Descargas";"Última Descarga"'];
    trazaDataFiltered.forEach(r => {
        lines.push([
            r.codigo_qr, r.anio, r.pers_dni, r.pers_nom, r.unidad, r.curso, r.tipo_doc, r.total_descargas, r.ultima_descarga || 'Pendiente'
        ].map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(';'));
    });
    let blob = new Blob(["\uFEFF" + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    let a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'Trazabilidad_Certificados_HSJL.csv';
    a.click();
}
