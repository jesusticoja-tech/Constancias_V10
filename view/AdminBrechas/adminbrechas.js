let brAll = [];
let brFiltered = [];
let brPage = 1;
const brLimit = 20;

$(document).ready(function() {
    $('#br_unidad').select2({ width: '100%' });
    cargarFiltrosBrechas();

    $('#br_anio, #br_unidad, #br_condicion, #br_estado').on('change', cargarBrechas);
    $('#br_buscar').on('input', filtrarBrechasLocal);
    $('#btnBrPrev').on('click', function() { if (brPage > 1) { brPage--; renderTablaBrechas(); } });
    $('#btnBrNext').on('click', function() {
        let maxP = Math.ceil(brFiltered.length / brLimit) || 1;
        if (brPage < maxP) { brPage++; renderTablaBrechas(); }
    });
});

function cargarFiltrosBrechas() {
    $.post('../../controller/brechas.php?op=filtros', function(res) {
        if (!res.ok || !res.data) return;
        let hA = '<option value="TODOS">Todos</option>';
        (res.data.anios || []).forEach(a => { hA += `<option value="${a}">${a}</option>`; });
        $('#br_anio').html(hA);

        let hU = '<option value="TODOS">Todas</option>';
        (res.data.unidades || []).forEach(u => { hU += `<option value="${u}">${u}</option>`; });
        $('#br_unidad').html(hU);

        let hC = '<option value="TODOS">Todas</option>';
        (res.data.condiciones || []).forEach(c => { hC += `<option value="${c}">${c}</option>`; });
        $('#br_condicion').html(hC);

        cargarBrechas();
    }, 'json');
}

function cargarBrechas() {
    $('#tbody_brechas').html('<tr><td colspan="8" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Analizando brechas...</td></tr>');
    $.post('../../controller/brechas.php?op=listar', {
        anio: $('#br_anio').val() || 'TODOS',
        unidad: $('#br_unidad').val() || 'TODOS',
        condicion: $('#br_condicion').val() || 'TODOS',
        estado: $('#br_estado').val() || 'BRECHA'
    }, function(res) {
        if (!res.ok) return;
        let k = res.kpis || {};
        $('#brecha_k_total').text((k.total || 0).toLocaleString('en-US'));
        $('#brecha_k_cap').text((k.capacitados || 0).toLocaleString('en-US'));
        $('#brecha_k_sin').text((k.brecha || 0).toLocaleString('en-US'));
        $('#brecha_k_cob').text((k.cobertura || 0) + '%');

        brAll = res.data || [];
        filtrarBrechasLocal();
    }, 'json');
}

function filtrarBrechasLocal() {
    let q = ($('#br_buscar').val() || '').toLowerCase().trim();
    brFiltered = q === '' ? brAll : brAll.filter(r => `${r.pers_dni} ${r.pers_nom} ${r.cargo} ${r.unidad}`.toLowerCase().includes(q));
    brPage = 1;
    renderTablaBrechas();
}

function renderTablaBrechas() {
    let $tb = $('#tbody_brechas');
    $tb.empty();
    let total = brFiltered.length;
    let maxP = Math.ceil(total / brLimit) || 1;
    if (total === 0) {
        $tb.html('<tr><td colspan="8" class="text-center text-muted py-4">No se encontraron registros con estos filtros.</td></tr>');
        $('#br_info').text('Mostrando 0 registros');
        $('#br_page_lbl').text('1 / 1');
        $('#btnBrPrev, #btnBrNext').prop('disabled', true);
        return;
    }

    let start = (brPage - 1) * brLimit;
    brFiltered.slice(start, start + brLimit).forEach(r => {
        let esBrecha = parseInt(r.cursos_concluidos, 10) === 0;
        let badge = esBrecha
            ? '<span class="badge badge-danger px-2 py-1">EN BRECHA (0)</span>'
            : '<span class="badge badge-success px-2 py-1">CAPACITADO</span>';
        $tb.append(`
            <tr>
                <td class="font-weight-bold">${r.pers_dni}</td>
                <td class="font-weight-bold text-dark">${r.pers_nom}</td>
                <td>${r.unidad}</td>
                <td>${r.condicion}</td>
                <td>${r.cargo}</td>
                <td class="text-center font-weight-bold">${r.cursos_concluidos}</td>
                <td class="text-center">${r.horas_acumuladas} hrs</td>
                <td class="text-center">${badge}</td>
            </tr>
        `);
    });

    $('#br_info').text(`Mostrando ${start + 1} al ${Math.min(start + brLimit, total)} de ${total} registros`);
    $('#br_page_lbl').text(`${brPage} / ${maxP}`);
    $('#btnBrPrev').prop('disabled', brPage <= 1);
    $('#btnBrNext').prop('disabled', brPage >= maxP);
}

function exportarBrechasCSV() {
    if (!brFiltered.length) return Swal.fire('Sin datos', 'No hay registros para exportar.', 'info');
    let lines = ['"DNI";"Trabajador";"Unidad Orgánica";"Condición";"Cargo";"Correo";"Cursos";"Horas";"Estado"'];
    brFiltered.forEach(r => {
        let est = parseInt(r.cursos_concluidos, 10) === 0 ? 'EN BRECHA' : 'CAPACITADO';
        lines.push([r.pers_dni, r.pers_nom, r.unidad, r.condicion, r.cargo, r.correo, r.cursos_concluidos, r.horas_acumuladas, est]
            .map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(';'));
    });
    let blob = new Blob(["\uFEFF" + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    let a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'Brechas_Capacitacion_HSJL.csv';
    a.click();
}
