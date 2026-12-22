$(document).ready(function() {
    cargarCursosAdmin();

    $('#curv_video_tipo').on('change', function() {
        let esArchivo = $(this).val() === 'ARCHIVO';
        $('#box_video_archivo').toggle(esArchivo);
    });

    $('#curv_video_file').on('change', function() {
        let file = this.files[0];
        if (!file) return;
        let fd = new FormData();
        fd.append('video', file);
        $('#video_upload_prog_box').show();
        $('#video_upload_prog').css('width', '0%').text('0%');

        $.ajax({
            url: '../../controller/cursovirtual.php?op=subir_video',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            xhr: function() {
                let xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                        let p = Math.round((e.loaded / e.total) * 100);
                        $('#video_upload_prog').css('width', p + '%').text(p + '%');
                    }
                });
                return xhr;
            },
            success: function(res) {
                if (res.ok && res.ruta) {
                    $('#curv_video_ruta').val(res.ruta);
                    Swal.fire('Video subido', 'El video se cargó correctamente.', 'success');
                } else {
                    Swal.fire('Error', res.mensaje || 'No se pudo subir el video.', 'error');
                }
            }
        });
    });

    $('#form_curso_virtual').on('submit', function(e) {
        e.preventDefault();
        $.post('../../controller/cursovirtual.php?op=guardar_curso', $(this).serialize(), function(res) {
            if (res.ok) {
                $('#modalCursoVirtual').modal('hide');
                cargarCursosAdmin();
                Swal.fire('¡Guardado!', res.mensaje, 'success');
            } else {
                Swal.fire('Error', res.mensaje || 'No se pudo guardar.', 'error');
            }
        }, 'json');
    });

    $('#form_pregunta').on('submit', function(e) {
        e.preventDefault();
        $.post('../../controller/cursovirtual.php?op=guardar_pregunta', $(this).serialize(), function(res) {
            if (res.ok) {
                limpiarFormPregunta();
                cargarPreguntasCurso($('#preg_curv_id').val());
                cargarCursosAdmin();
            }
        }, 'json');
    });
});

function cargarCursosAdmin() {
    $.post('../../controller/cursovirtual.php?op=listar_admin', function(res) {
        if (!res.ok) return;
        let rows = res.data || [];
        let tb = '';
        rows.forEach(c => {
            tb += `<tr>
                <td><div class="font-weight-bold text-dark">${c.titulo}</div><small class="text-muted">${c.descripcion || ''}</small></td>
                <td><div class="small font-weight-bold">${c.unidad_organica || ''}</div><small class="text-muted">${c.ponente || '---'}</small></td>
                <td class="text-center">${c.horas} hrs</td>
                <td class="text-center"><span class="badge badge-${c.video_tipo === 'ARCHIVO' ? 'info' : 'secondary'}">${c.video_tipo}</span></td>
                <td class="text-center"><span class="badge badge-primary">${c.total_preguntas} preg. / ${c.puntaje_total} pts</span></td>
                <td class="text-center font-weight-bold">${c.nota_minima}</td>
                <td class="text-center"><span class="badge badge-success">${c.total_aprobados}</span></td>
                <td class="text-center" style="white-space:nowrap;">
                    <button class="btn btn-sm btn-outline-dark" onclick="abrirPreguntas(${c.curv_id}, '${String(c.titulo).replace(/'/g, "\\'")}')" title="Pre-Test y Preguntas"><i class="fa fa-list-alt"></i></button>
                    <button class="btn btn-sm btn-outline-info" onclick="verProgresoAdmin(${c.curv_id})" title="Ver Notas y Avance"><i class="fa fa-users"></i></button>
                    <button class="btn btn-sm btn-outline-warning" onclick="editarCurso(${c.curv_id})" title="Editar"><i class="fa fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarCurso(${c.curv_id})" title="Eliminar"><i class="fa fa-trash"></i></button>
                </td>
            </tr>`;
        });
        if (!tb) tb = '<tr><td colspan="8" class="text-center text-muted py-4">No hay cursos grabados registrados aún.</td></tr>';
        $('#tbody_cursos_admin').html(tb);
    }, 'json');
}

function nuevoCursoVirtual() {
    $('#form_curso_virtual')[0].reset();
    $('#curv_id').val('');
    $('#curv_video_tipo').val('URL').trigger('change');
    $('#video_upload_prog_box').hide();
    $('#lblModalCurso').text('Nuevo Curso Grabado');
    $('#modalCursoVirtual').modal('show');
}

function editarCurso(id) {
    $.post('../../controller/cursovirtual.php?op=obtener_admin', { curv_id: id }, function(res) {
        if (!res.ok || !res.data) return;
        let d = res.data;
        $('#curv_id').val(d.curv_id);
        $('#curv_titulo').val(d.titulo);
        $('#curv_horas').val(d.horas);
        $('#curv_unidad').val(d.unidad_organica);
        $('#curv_ponente').val(d.ponente);
        $('#curv_desc').val(d.descripcion);
        $('#curv_video_tipo').val(d.video_tipo).trigger('change');
        $('#curv_video_ruta').val(d.video_ruta);
        $('#curv_nota_min').val(d.nota_minima);
        $('#curv_duracion').val(d.duracion_seg);
        $('#lblModalCurso').text('Editar Curso Grabado');
        $('#modalCursoVirtual').modal('show');
    }, 'json');
}

function eliminarCurso(id) {
    Swal.fire({ title: '¿Eliminar curso?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, eliminar' }).then(r => {
        if (r.isConfirmed) {
            $.post('../../controller/cursovirtual.php?op=eliminar_curso', { curv_id: id }, function() {
                cargarCursosAdmin();
            }, 'json');
        }
    });
}

let preguntasCacheAdmin = [];
function abrirPreguntas(curvId, titulo) {
    $('#preg_curv_id').val(curvId);
    $('#lbl_curso_preg').text(titulo);
    limpiarFormPregunta();
    cargarPreguntasCurso(curvId);
    $('#modalPreguntas').modal('show');
}

function cargarPreguntasCurso(curvId) {
    $.post('../../controller/cursovirtual.php?op=listar_preguntas_admin', { curv_id: curvId }, function(res) {
        if (!res.ok) return;
        preguntasCacheAdmin = res.data || [];
        let suma = 0, tb = '';
        preguntasCacheAdmin.forEach((p, idx) => {
            suma += parseFloat(p.puntaje) || 0;
            tb += `<tr>
                <td class="small"><strong>${idx + 1}.</strong> ${p.enunciado}</td>
                <td class="text-center font-weight-bold text-success">${p.respuesta_correcta}</td>
                <td class="text-center font-weight-bold">${p.puntaje}</td>
                <td class="text-center" style="white-space:nowrap;">
                    <button class="btn btn-xs btn-outline-warning" onclick="editarPregunta(${p.preg_id})"><i class="fa fa-edit"></i></button>
                    <button class="btn btn-xs btn-outline-danger" onclick="eliminarPregunta(${p.preg_id})"><i class="fa fa-trash"></i></button>
                </td>
            </tr>`;
        });
        if (!tb) tb = '<tr><td colspan="4" class="text-center text-muted py-3">Agregue preguntas para el Pre-Test y Evaluación.</td></tr>';
        $('#tbody_preguntas').html(tb);
        $('#badge_puntaje_total').text(`Puntaje Total: ${suma} pts`);
    }, 'json');
}

function editarPregunta(pregId) {
    let p = preguntasCacheAdmin.find(x => String(x.preg_id) === String(pregId));
    if (!p) return;
    $('#preg_id').val(p.preg_id);
    $('#preg_enunciado').val(p.enunciado);
    $('#preg_a').val(p.opcion_a);
    $('#preg_b').val(p.opcion_b);
    $('#preg_c').val(p.opcion_c);
    $('#preg_d').val(p.opcion_d);
    $('#preg_correcta').val(p.respuesta_correcta);
    $('#preg_puntaje').val(p.puntaje);
    $('#lbl_form_preg').text('Editando Pregunta #' + p.preg_id);
}

function limpiarFormPregunta() {
    $('#form_pregunta')[0].reset();
    $('#preg_id').val('');
    $('#preg_puntaje').val('5');
    $('#lbl_form_preg').text('Agregar Pregunta');
}

function eliminarPregunta(pregId) {
    $.post('../../controller/cursovirtual.php?op=eliminar_pregunta', { preg_id: pregId }, function() {
        cargarPreguntasCurso($('#preg_curv_id').val());
        cargarCursosAdmin();
    }, 'json');
}

function verProgresoAdmin(curvId) {
    $.post('../../controller/cursovirtual.php?op=listar_progreso_admin', { curv_id: curvId }, function(res) {
        if (!res.ok) return;
        let tb = '';
        (res.data || []).forEach(r => {
            let badge = parseInt(r.aprobado, 10) === 1
                ? '<span class="badge badge-success">APROBADO</span>'
                : '<span class="badge badge-warning text-dark">EN PROCESO</span>';
            tb += `<tr>
                <td><div class="font-weight-bold">${r.usu_nom}</div><small class="text-muted">${r.usu_correo}</small></td>
                <td class="text-center">${r.nota_pretest ?? '---'}</td>
                <td class="text-center">${r.video_progreso_pct}%</td>
                <td class="text-center font-weight-bold">${r.nota_final ?? '---'}</td>
                <td class="text-center">${badge}</td>
                <td><span class="badge badge-light border text-primary">${r.codigo_constancia || '---'}</span></td>
            </tr>`;
        });
        if (!tb) tb = '<tr><td colspan="6" class="text-center text-muted py-3">Aún no hay participantes en este curso.</td></tr>';
        $('#tbody_progreso_admin').html(tb);
        $('#modalProgreso').modal('show');
    }, 'json');
}
