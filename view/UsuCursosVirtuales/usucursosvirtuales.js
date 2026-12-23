let usuCursosAll = [];
let aulaCursoActual = null;
let aulaPreguntas = [];
let aulaProgreso = null;
let videoTimerInterval = null;

$(document).ready(function() {
    cargarCatalogoCursos();
    $('#usu_buscar_curso').on('input', renderCatalogoFiltrado);
    $('#usu_filtro_estado').on('change', renderCatalogoFiltrado);
});

function cargarCatalogoCursos() {
    $.post('../../controller/cursovirtual.php?op=listar_usuario', function(res) {
        if (!res.ok) return;
        usuCursosAll = res.data || [];

        let disp = usuCursosAll.length;
        let prog = 0, aprob = 0, hrs = 0;
        usuCursosAll.forEach(c => {
            if (parseInt(c.aprobado || 0, 10) === 1) {
                aprob++;
                hrs += parseFloat(c.horas || 0);
            } else if (c.nota_pretest !== null && c.nota_pretest !== undefined) {
                prog++;
            }
        });
        $('#usu_k_disp').text(disp);
        $('#usu_k_prog').text(prog);
        $('#usu_k_aprob').text(aprob);
        $('#usu_k_hrs').text(hrs.toFixed(1).replace(/\.0$/, '') + ' hrs');

        renderCatalogoFiltrado();
    }, 'json');
}

function renderCatalogoFiltrado() {
    let q = ($('#usu_buscar_curso').val() || '').toLowerCase().trim();
    let est = $('#usu_filtro_estado').val() || 'TODOS';

    let filtrados = usuCursosAll.filter(c => {
        let mTxt = q === '' || `${c.titulo} ${c.ponente || ''} ${c.unidad_organica || ''}`.toLowerCase().includes(q);
        if (!mTxt) return false;
        let aprobado = parseInt(c.aprobado || 0, 10) === 1;
        let iniciado = c.nota_pretest !== null && c.nota_pretest !== undefined;
        if (est === 'APROBADO') return aprobado;
        if (est === 'PROGRESO') return !aprobado && iniciado;
        if (est === 'PENDIENTE') return !aprobado && !iniciado;
        return true;
    });

    let html = '';
    if (filtrados.length === 0) {
        html = '<div class="col-12 text-center text-muted py-5">No se encontraron cursos con los filtros aplicados.</div>';
    } else {
        filtrados.forEach(c => {
            let aprobado = parseInt(c.aprobado || 0, 10) === 1;
            let pct = parseInt(c.video_progreso_pct || 0, 10);
            let badge = aprobado
                ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> Aprobado</span>'
                : (c.nota_pretest !== null ? `<span class="badge badge-warning text-dark px-2 py-1">En progreso (${pct}%)</span>` : '<span class="badge badge-light text-dark px-2 py-1">Nuevo</span>');
            let btnTxt = aprobado ? 'Ver / Descargar Constancia' : (c.nota_pretest !== null ? 'Continuar Curso' : 'Iniciar Curso');
            let btnCls = aprobado ? 'btn-success' : 'btn-primary';

            html += `
            <div class="col-12 col-md-6 col-xl-4 mb-4">
                <div class="hsjl-card curso-card h-100 d-flex flex-column justify-content-between overflow-hidden">
                    <div>
                        <div class="curso-thumb cursor-pointer" onclick="abrirAulaCurso(${c.curv_id})" style="cursor:pointer;">
                            <div class="curso-thumb-badge">${badge}</div>
                            <div class="play-circle"><i class="fa fa-${aprobado ? 'certificate' : 'play'}"></i></div>
                            <div class="curso-thumb-hrs"><i class="fa fa-clock-o mr-1"></i> ${c.horas} hrs</div>
                        </div>
                        <div class="p-3">
                            <h6 class="font-weight-bold text-dark mb-1">${c.titulo}</h6>
                            <small class="text-primary font-weight-bold d-block mb-2">${c.unidad_organica || ''}</small>
                            <p class="small text-muted mb-2">${c.descripcion || 'Capacitación virtual asíncrona.'}</p>
                            <div class="progress mb-1" style="height: 6px;">
                                <div class="progress-bar bg-${aprobado ? 'success' : 'info'}" style="width: ${aprobado ? 100 : pct}%;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 pb-3 pt-1">
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span><i class="fa fa-user mr-1"></i> ${c.ponente || 'Equipo Capacitación'}</span>
                            <span><strong>Mín:</strong> ${c.nota_minima} pts</span>
                        </div>
                        <button class="btn ${btnCls} btn-block btn-sm font-weight-bold" onclick="abrirAulaCurso(${c.curv_id})">${btnTxt}</button>
                    </div>
                </div>
            </div>`;
        });
    }
    $('#grid_cursos_usuario').html(html);
}

function volverAlCatalogo() {
    if (videoTimerInterval) clearInterval(videoTimerInterval);
    $('#contenedor_reproductor').empty();
    $('#vista_aula').hide();
    $('#vista_catalogo').fadeIn(150);
    cargarCatalogoCursos();
}

function abrirAulaCurso(curvId) {
    $.post('../../controller/cursovirtual.php?op=detalle_usuario', { curv_id: curvId }, function(res) {
        if (!res.ok) return Swal.fire('Error', res.mensaje || 'No se pudo cargar.', 'error');
        aulaCursoActual = res.curso;
        aulaPreguntas = res.preguntas || [];
        aulaProgreso = res.progreso || {};

        $('#aula_titulo').text(aulaCursoActual.titulo);
        $('#aula_horas_badge').text(aulaCursoActual.horas + ' horas académicas');
        $('#aula_desc').text(aulaCursoActual.descripcion || 'Capacitación virtual institucional.');
        $('#aula_unidad').text(aulaCursoActual.unidad_organica || '---');
        $('#aula_ponente').text(aulaCursoActual.ponente || 'Equipo de Capacitación');
        $('#aula_nota_min_info').text(aulaCursoActual.nota_minima);
        $('#lbl_nota_min_eval').text(aulaCursoActual.nota_minima);

        $('#vista_catalogo').hide();
        $('#vista_aula').fadeIn(150);

        if (parseInt(aulaProgreso.aprobado || 0, 10) === 1) {
            mostrarPasoConstancia(aulaProgreso.nota_final, aulaProgreso.codigo_constancia);
        } else if (aulaProgreso.nota_pretest === null || aulaProgreso.nota_pretest === undefined) {
            mostrarPasoPretest();
        } else if (parseInt(aulaProgreso.video_completado || 0, 10) !== 1) {
            mostrarPasoVideo();
        } else {
            mostrarEvaluacionFinal();
        }
    }, 'json');
}

function activarBadgePaso(num) {
    for (let i = 1; i <= 4; i++) {
        $('#ruta_' + i).removeClass('active done').addClass(i < num ? 'done' : (i === num ? 'active' : ''));
    }
    $('#ruta_1_sub').text(aulaProgreso.nota_pretest !== null && aulaProgreso.nota_pretest !== undefined ? `Nota: ${aulaProgreso.nota_pretest}` : (num === 1 ? 'En curso' : 'Pendiente'));
    $('#ruta_2_sub').text(parseInt(aulaProgreso.video_completado || 0, 10) === 1 ? 'Completado 100%' : (num === 2 ? `Visto ${aulaProgreso.video_progreso_pct || 0}%` : 'Bloqueado'));
    $('#ruta_3_sub').text(parseInt(aulaProgreso.aprobado || 0, 10) === 1 ? `Aprobado (${aulaProgreso.nota_final})` : (num === 3 ? 'En curso' : 'Bloqueado'));
    $('#ruta_4_sub').text(parseInt(aulaProgreso.aprobado || 0, 10) === 1 ? 'Lista para descargar' : 'Bloqueado');

    $('#aula_paso_1, #aula_paso_2, #aula_paso_3, #aula_paso_4').hide();
    $('#aula_paso_' + num).show();
}

function renderizarPreguntas(containerId, prefix) {
    if (aulaPreguntas.length === 0) {
        $('#' + containerId).html('<div class="alert alert-warning small">Este curso aún no tiene preguntas registradas.</div>');
        return;
    }
    let html = '';
    aulaPreguntas.forEach((q, idx) => {
        html += `<div class="p-3 mb-2 border rounded bg-light">
            <div class="font-weight-bold text-dark mb-2">${idx + 1}. ${q.enunciado} <span class="badge badge-primary ml-1">${q.puntaje} pts</span></div>
            ${['A', 'B', 'C', 'D'].map(l => `
                <div class="custom-control custom-radio mb-1">
                    <input type="radio" id="${prefix}_${q.preg_id}_${l}" name="${prefix}_${q.preg_id}" value="${l}" class="custom-control-input">
                    <label class="custom-control-label small" for="${prefix}_${q.preg_id}_${l}"><strong>${l})</strong> ${q['opcion_' + l.toLowerCase()]}</label>
                </div>
            `).join('')}
        </div>`;
    });
    $('#' + containerId).html(html);
}

function mostrarPasoPretest() {
    activarBadgePaso(1);
    renderizarPreguntas('contenedor_preg_pretest', 'pre');
}

function recolectarRespuestas(prefix) {
    let map = {};
    aulaPreguntas.forEach(q => {
        let val = $(`input[name="${prefix}_${q.preg_id}"]:checked`).val();
        if (val) map[q.preg_id] = val;
    });
    return map;
}

function enviarPretest() {
    let resp = recolectarRespuestas('pre');
    if (aulaPreguntas.length > 0 && Object.keys(resp).length < aulaPreguntas.length) {
        return Swal.fire('Atención', 'Responda todas las preguntas del Pre-Test para continuar.', 'warning');
    }
    $.post('../../controller/cursovirtual.php?op=guardar_pretest', {
        curv_id: aulaCursoActual.curv_id,
        respuestas: JSON.stringify(resp)
    }, function(res) {
        if (res.ok) {
            aulaProgreso.nota_pretest = res.resultado.nota;
            Swal.fire('Pre-Test Registrado', `Tu nota diagnóstica fue ${res.resultado.nota} / ${res.resultado.max}. ¡Ahora puedes ver el video!`, 'info').then(() => {
                mostrarPasoVideo();
            });
        }
    }, 'json');
}

function convertirEmbedUrl(url) {
    let m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]+)/);
    if (m) return `https://www.youtube.com/embed/${m[1]}?rel=0`;
    return url;
}

function mostrarPasoVideo() {
    activarBadgePaso(2);
    if (videoTimerInterval) clearInterval(videoTimerInterval);

    let pctIni = parseInt(aulaProgreso.video_progreso_pct || 0, 10);
    actualizarUIVideo(pctIni);

    let $rep = $('#contenedor_reproductor');
    $rep.empty();

    if (aulaCursoActual.video_tipo === 'ARCHIVO' || /\.(mp4|webm|ogg)(\?|$)/i.test(aulaCursoActual.video_ruta)) {
        $rep.html(`<video id="aula_video_tag" controls playsinline webkit-playsinline preload="metadata" controlsList="nodownload" style="width:100%; max-height:70dvh; border-radius:8px; background:#000;"><source src="${aulaCursoActual.video_ruta}"></video>`);
        let vid = document.getElementById('aula_video_tag');
        let maxTime = 0;

        vid.addEventListener('timeupdate', function() {
            if (!vid.seeking && vid.currentTime > maxTime) maxTime = vid.currentTime;
            if (vid.duration > 0) {
                let pct = Math.min(100, Math.round((maxTime / vid.duration) * 100));
                if (pct > pctIni) {
                    pctIni = pct;
                    aulaProgreso.video_progreso_pct = pct;
                    actualizarUIVideo(pct);
                    if (pct % 20 === 0 || pct >= 98) {
                        $.post('../../controller/cursovirtual.php?op=actualizar_video', { curv_id: aulaCursoActual.curv_id, pct: pct });
                    }
                }
            }
        });
        vid.addEventListener('seeking', function() {
            if (vid.currentTime > maxTime + 1.5) vid.currentTime = maxTime;
        });
        vid.addEventListener('ended', function() {
            aulaProgreso.video_completado = 1;
            actualizarUIVideo(100);
            $.post('../../controller/cursovirtual.php?op=actualizar_video', { curv_id: aulaCursoActual.curv_id, pct: 100 });
        });
    } else {
        let embed = convertirEmbedUrl(aulaCursoActual.video_ruta);
        $rep.html(`<div class="video-embed-responsive"><iframe src="${embed}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>`);
        let dur = Math.max(15, parseInt(aulaCursoActual.duracion_seg || 60, 10));
        let elapsed = Math.round((pctIni / 100) * dur);
        videoTimerInterval = setInterval(function() {
            if (elapsed >= dur) {
                clearInterval(videoTimerInterval);
                aulaProgreso.video_completado = 1;
                actualizarUIVideo(100);
                $.post('../../controller/cursovirtual.php?op=actualizar_video', { curv_id: aulaCursoActual.curv_id, pct: 100 });
                return;
            }
            elapsed++;
            let pct = Math.min(100, Math.round((elapsed / dur) * 100));
            aulaProgreso.video_progreso_pct = pct;
            actualizarUIVideo(pct);
            if (pct === 100) {
                aulaProgreso.video_completado = 1;
                $.post('../../controller/cursovirtual.php?op=actualizar_video', { curv_id: aulaCursoActual.curv_id, pct: 100 });
            }
        }, 1000);
    }
}

function actualizarUIVideo(pct) {
    $('#lbl_video_pct').text(pct + '% completado');
    $('#bar_video_pct').css('width', pct + '%');
    $('#ruta_2_sub').text(pct >= 98 ? 'Completado 100%' : `Visto ${pct}%`);
    $('#btn_ir_evaluacion').prop('disabled', pct < 98);
}

function mostrarEvaluacionFinal() {
    if (videoTimerInterval) clearInterval(videoTimerInterval);
    activarBadgePaso(3);
    renderizarPreguntas('contenedor_preg_final', 'fin');
}

function enviarEvaluacionFinal() {
    let resp = recolectarRespuestas('fin');
    if (aulaPreguntas.length > 0 && Object.keys(resp).length < aulaPreguntas.length) {
        return Swal.fire('Atención', 'Responda todas las preguntas para calificar.', 'warning');
    }
    $.post('../../controller/cursovirtual.php?op=guardar_evaluacion', {
        curv_id: aulaCursoActual.curv_id,
        respuestas: JSON.stringify(resp)
    }, function(res) {
        if (!res.ok) return Swal.fire('Aviso', res.mensaje || 'No se pudo calificar.', 'warning');
        let r = res.resultado;
        if (r.aprobado) {
            aulaProgreso.aprobado = 1;
            mostrarPasoConstancia(r.nota, r.codigo_constancia);
        } else {
            Swal.fire('No aprobado', `Obtuviste ${r.nota} / ${r.max} puntos (mínimo requerido: ${r.nota_minima}). Puedes volver a intentarlo.`, 'warning');
        }
    }, 'json');
}

function mostrarPasoConstancia(nota, codigo) {
    aulaProgreso.aprobado = 1;
    aulaProgreso.nota_final = nota;
    aulaProgreso.codigo_constancia = codigo;
    activarBadgePaso(4);
    $('#lbl_nota_pre_ok').text(aulaProgreso.nota_pretest ?? '---');
    $('#lbl_nota_final_ok').text(nota);
    $('#lbl_cod_const_ok').text(codigo || 'CURV');
}

function descargarConstanciaCursoVirtual() {
    if (!aulaCursoActual) return;
    let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

    doc.setDrawColor(20, 116, 184);
    doc.setLineWidth(1.5);
    doc.rect(10, 10, 277, 190);
    doc.setLineWidth(0.4);
    doc.rect(14, 14, 269, 182);

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(13);
    doc.setTextColor(20, 116, 184);
    doc.text('HOSPITAL SAN JUAN DE LURIGANCHO - UNIDAD DE RECURSOS HUMANOS', 148.5, 32, { align: 'center' });

    doc.setFontSize(28);
    doc.setTextColor(220, 38, 38);
    doc.text('CONSTANCIA DE PARTICIPACIÓN', 148.5, 55, { align: 'center' });

    doc.setFontSize(12);
    doc.setTextColor(71, 85, 105);
    doc.setFont('helvetica', 'normal');
    doc.text('OTORGADO A:', 148.5, 72, { align: 'center' });

    let nomUsu = $('#usu_nomx').val() || $('.logged-name').first().text().trim() || 'PARTICIPANTE';
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(22);
    doc.setTextColor(15, 23, 42);
    doc.text(nomUsu.toUpperCase(), 148.5, 86, { align: 'center' });

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(12);
    doc.setTextColor(51, 65, 85);
    doc.text('Por haber culminado y aprobado satisfactoriamente el curso virtual:', 148.5, 102, { align: 'center' });

    doc.setFont('helvetica', 'bold');
    doc.setFontSize(15);
    doc.setTextColor(20, 116, 184);
    let tituloLines = doc.splitTextToSize(`“${aulaCursoActual.titulo.toUpperCase()}”`, 220);
    doc.text(tituloLines, 148.5, 114, { align: 'center' });

    let yDesc = 114 + (tituloLines.length * 7) + 6;
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(11);
    doc.setTextColor(71, 85, 105);
    doc.text(`Organizado por ${aulaCursoActual.unidad_organica || 'Unidad de Recursos Humanos'}, con una duración de ${aulaCursoActual.horas} horas académicas.`, 148.5, yDesc, { align: 'center' });

    let cod = aulaProgreso.codigo_constancia || ('CURV-' + aulaCursoActual.curv_id);
    let verifUrl = new URL('../Verificar/?c=' + encodeURIComponent(cod), window.location.href).href;
    let qr = new QRious({ value: verifUrl, size: 180 });
    doc.addImage(qr.toDataURL('image/png'), 'PNG', 240, 145, 32, 32);
    doc.setFontSize(8);
    doc.text(cod, 256, 181, { align: 'center' });

    doc.setFontSize(10);
    doc.text('Equipo de Gestión de la Capacitación y Rendimiento - HSJL', 148.5, 175, { align: 'center' });
    doc.save(`Constancia_${cod}.pdf`);
}
