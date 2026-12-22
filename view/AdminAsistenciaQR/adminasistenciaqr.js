let qrBaseUrl = '';
let qrCursosLista = [];
let qrCursoActual = null;
let qrAsistentesCache = [];

$(document).ready(function() {
    $('#qr_dep, #qr_curso_select').select2({ width: '100%' });

    cargarFiltrosQR();

    $('#qr_anio, #qr_dep').on('change', function() {
        cargarCursosQR();
    });

    $('#qr_curso_select').on('change', function() {
        let id = $(this).val();
        qrCursoActual = qrCursosLista.find(c => String(c.tem_id) === String(id)) || null;
        poblarCamposDesdeCurso(qrCursoActual);
        actualizarAficheYQR();
        cargarAsistentesEnVivo();
    });

    $('#qr_modo').on('change', actualizarAficheYQR);
    $('#afiche_fecha_input, #afiche_hora_input, #afiche_org_input, #afiche_nota_input').on('input', renderizarTextosAfiche);

    // Auto-refresco cada 12 segundos del monitor en vivo
    setInterval(function() {
        if (qrCursoActual) cargarAsistentesEnVivo(true);
    }, 12000);
});

function cargarFiltrosQR() {
    $.post('../../controller/asistencia_qr.php?op=filtros', function(res) {
        if (!res.ok) return;
        let htmlAnio = '<option value="TODOS">Todos</option>';
        (res.anios || []).forEach(a => { htmlAnio += `<option value="${a}">${a}</option>`; });
        $('#qr_anio').html(htmlAnio);

        let htmlDep = '<option value="TODOS">Todos los departamentos</option>';
        (res.departamentos || []).forEach(d => { htmlDep += `<option value="${d}">${d}</option>`; });
        $('#qr_dep').html(htmlDep);

        cargarCursosQR();
    }, 'json');
}

function cargarCursosQR() {
    $.post('../../controller/asistencia_qr.php?op=listar_cursos_activos', {
        anio: $('#qr_anio').val() || 'TODOS',
        departamento: $('#qr_dep').val() || 'TODOS'
    }, function(res) {
        if (!res.ok) return;
        qrBaseUrl = res.base_url || '';
        qrCursosLista = res.data || [];

        let html = '';
        if (qrCursosLista.length === 0) {
            html = '<option value="">Sin capacitaciones para estos filtros</option>';
        } else {
            qrCursosLista.forEach(c => {
                html += `<option value="${c.tem_id}">${c.anio} | ${c.tem_nom} (${c.total_asistentes} reg.)</option>`;
            });
        }
        $('#qr_curso_select').html(html).trigger('change');
    }, 'json');
}

function formatearFechaLargaEs(fechaIso, fallbackDs) {
    if (fechaIso && /^\d{4}-\d{2}-\d{2}/.test(fechaIso)) {
        let p = fechaIso.substring(0, 10).split('-');
        let dt = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
        const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        return `${dias[dt.getDay()]}, ${dt.getDate()} ${meses[dt.getMonth()]} de ${dt.getFullYear()}`;
    }
    return fallbackDs || 'Por definir';
}

function formatearHoraCorta(h) {
    if (!h) return '';
    let p = String(h).split(':');
    let hh = parseInt(p[0], 10);
    let mm = p[1] || '00';
    if (isNaN(hh)) return h;
    let suf = hh >= 12 ? 'pm' : 'am';
    let h12 = hh % 12 || 12;
    return `${h12}:${mm}${suf}`;
}

function poblarCamposDesdeCurso(c) {
    if (!c) {
        $('#afiche_fecha_input').val('---');
        $('#afiche_hora_input').val('---');
        $('#afiche_org_input').val('---');
        actualizarBotonEstadoQR(true);
        return;
    }
    $('#afiche_fecha_input').val(formatearFechaLargaEs(c.fecha_inicio, c.tem_ds));
    let hIni = formatearHoraCorta(c.hora_inicio);
    let hFin = formatearHoraCorta(c.hora_fin);
    $('#afiche_hora_input').val((hIni && hFin) ? `${hIni} – ${hFin}` : (hIni || 'Por definir'));
    $('#afiche_org_input').val(c.departamento || 'Hospital San Juan de Lurigancho');
    actualizarBotonEstadoQR(c.qr_habilitado !== false);
}

function actualizarBotonEstadoQR(abierto) {
    let $btn = $('#btn_toggle_qr');
    if (abierto) {
        $btn.removeClass('btn-outline-danger').addClass('btn-outline-success')
            .html('<i class="fa fa-unlock mr-1"></i> Registro Abierto');
    } else {
        $btn.removeClass('btn-outline-success').addClass('btn-outline-danger')
            .html('<i class="fa fa-lock mr-1"></i> Registro Cerrado');
    }
}

function toggleEstadoQR() {
    if (!qrCursoActual) return;
    let nuevo = qrCursoActual.qr_habilitado === false ? '1' : '0';
    $.post('../../controller/asistencia_qr.php?op=toggle_estado_qr', {
        tem_id: qrCursoActual.tem_id,
        habilitado: nuevo
    }, function(res) {
        if (res.ok) {
            qrCursoActual.qr_habilitado = res.habilitado;
            actualizarBotonEstadoQR(res.habilitado);
            Swal.fire('Actualizado', res.habilitado ? 'Registro QR habilitado.' : 'Registro QR cerrado.', 'success');
        }
    }, 'json');
}

function renderizarTextosAfiche() {
    let modo = $('#qr_modo').val();
    let tituloModo = modo === 'ENCUESTA'
        ? 'ENCUESTA DE SATISFACCIÓN'
        : (modo === 'INSCRIPCION' ? 'REGISTRO DE INSCRIPCIÓN' : 'REGISTRO DE ASISTENCIA');
    $('#afiche_modo_lbl').text(tituloModo);

    let nomCurso = qrCursoActual ? (qrCursoActual.tem_nom || '').toUpperCase() : 'SELECCIONE UNA CAPACITACIÓN';
    $('#afiche_sesion_lbl').text(`Sesión: “${nomCurso}”`);
    $('#afiche_fecha_lbl').text('Fecha: ' + ($('#afiche_fecha_input').val() || '---'));
    $('#afiche_hora_lbl').text('Hora: ' + ($('#afiche_hora_input').val() || '---'));
    $('#afiche_org_lbl').text($('#afiche_org_input').val() || '---');
    $('#afiche_nota_lbl').text($('#afiche_nota_input').val() || '');
}

function actualizarAficheYQR() {
    renderizarTextosAfiche();
    if (!qrCursoActual || !qrBaseUrl) return;

    let modo = $('#qr_modo').val();
    let url = modo === 'ENCUESTA'
        ? `${qrBaseUrl}view/Encuesta/?t=${qrCursoActual.tem_id}`
        : `${qrBaseUrl}view/AsistenciaQR/?t=${qrCursoActual.tem_id}`;

    $('#qr_enlace_txt').val(url);
    $('#qr_enlace_open').attr('href', url);

    new QRious({
        element: document.getElementById('qr_afiche_canvas'),
        value: url,
        size: 260,
        level: 'M',
        background: '#ffffff',
        foreground: '#0f172a'
    });
}

function cargarAsistentesEnVivo(silencioso = false) {
    if (!qrCursoActual) {
        $('#tbody_qr_asistentes').html('<tr><td colspan="6" class="text-center text-muted py-3">Seleccione una capacitación...</td></tr>');
        $('#qr_total_asist').text('0 registrados');
        return;
    }
    $.post('../../controller/asistencia_qr.php?op=listar_asistentes', { tem_id: qrCursoActual.tem_id }, function(res) {
        if (!res.ok) return;
        qrAsistentesCache = res.data || [];
        $('#qr_total_asist').text(`${qrAsistentesCache.length} registrados`);

        if (qrAsistentesCache.length === 0) {
            $('#tbody_qr_asistentes').html('<tr><td colspan="6" class="text-center text-muted py-3">Aún no hay asistentes registrados en esta sesión.</td></tr>');
            return;
        }
        let tb = '';
        qrAsistentesCache.forEach((r, idx) => {
            tb += `<tr>
                <td class="text-center font-weight-bold">${idx + 1}</td>
                <td class="font-weight-bold">${r.pers_dni}</td>
                <td class="font-weight-bold text-dark">${r.pers_nom}</td>
                <td>${r.unidad}</td>
                <td><span class="badge badge-info">${r.rol}</span></td>
                <td><span class="badge badge-light border">${r.fechas}</span></td>
            </tr>`;
        });
        $('#tbody_qr_asistentes').html(tb);
    }, 'json');
}

function copiarEnlaceQR() {
    let url = $('#qr_enlace_txt').val();
    if (!url) return;
    navigator.clipboard.writeText(url).then(() => {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Enlace copiado', showConfirmButton: false, timer: 1800 });
    });
}

function descargarQRPng() {
    let canvas = document.getElementById('qr_afiche_canvas');
    if (!canvas) return;
    let a = document.createElement('a');
    a.href = canvas.toDataURL('image/png');
    a.download = `QR_${qrCursoActual ? qrCursoActual.tem_id : 'capacitacion'}.png`;
    a.click();
}

function exportarAsistentesQRCSV() {
    if (!qrAsistentesCache.length) {
        Swal.fire('Sin datos', 'No hay asistentes registrados para exportar.', 'info');
        return;
    }
    let lines = ['"N°";"DNI";"Trabajador";"Unidad Orgánica";"Rol";"Fechas Registradas"'];
    qrAsistentesCache.forEach((r, i) => {
        lines.push([i + 1, r.pers_dni, r.pers_nom, r.unidad, r.rol, r.fechas]
            .map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(';'));
    });
    let blob = new Blob(["\uFEFF" + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
    let a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = `Asistentes_QR_${qrCursoActual ? qrCursoActual.tem_id : 'sesion'}.csv`;
    a.click();
}
