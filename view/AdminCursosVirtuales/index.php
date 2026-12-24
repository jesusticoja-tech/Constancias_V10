<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && (int)($_SESSION["rol_id"] ?? 0) === 2){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Gestión de Cursos Grabados | Hospital SJL</title>
</head>
<body class="d-flex flex-column min-vh-100" style="background:#f4f7f9;">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-play-circle text-primary mr-2"></i> Aula Virtual — Gestión de Cursos Grabados</h4>
                    <small class="text-muted">Suba videos o enlaces, configure el Pre-Test / Evaluación con puntaje por pregunta y monitoree aprobados.</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3 mt-2 mt-md-0" onclick="nuevoCursoVirtual()">
                    <i class="fa fa-plus mr-1"></i> Nuevo Curso Grabado
                </button>
            </div>

            <div class="dash-card">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-dark">
                        <i class="fa fa-list-alt mr-2 text-primary"></i> Listado de Cursos Grabados
                    </h6>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm px-3" onclick="nuevoCursoVirtual()">
                        <i class="fa fa-plus-circle mr-1"></i> Nuevo Curso Grabado
                    </button>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll">
                        <table class="table table-custom table-sticky-actions w-100">
                            <thead>
                                <tr>
                                    <th>Curso Grabado</th>
                                    <th>Unidad / Ponente</th>
                                    <th class="text-center">Horas</th>
                                    <th class="text-center">Video</th>
                                    <th class="text-center">Preguntas / Puntaje</th>
                                    <th class="text-center">Nota Mín.</th>
                                    <th class="text-center">Aprobados</th>
                                    <th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cursos_admin">
                                <tr><td colspan="8" class="text-center text-muted py-4">Cargando cursos virtuales...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL CURSO VIRTUAL -->
    <div class="modal fade" id="modalCursoVirtual" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-play-circle mr-2"></i> <span id="lblModalCurso">Nuevo Curso Grabado</span>
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_curso_virtual">
                    <div class="modal-body">
                        <input type="hidden" id="curv_id" name="curv_id">
                        <div class="form-section-title">
                            <i class="fa fa-book mr-2"></i> 1. Datos Generales del Curso
                        </div>
                        <div class="row row-sm">
                            <div class="col-12 col-md-8 mb-3">
                                <label class="form-control-label form-label-modal">Título del Curso: <span class="tx-danger">*</span></label>
                                <input type="text" id="curv_titulo" name="titulo" class="form-control form-control-modal" required placeholder="Ej: Bioseguridad y Lavado de Manos">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="form-control-label form-label-modal">Horas Académicas: <span class="tx-danger">*</span></label>
                                <input type="number" step="0.5" min="0.5" id="curv_horas" name="horas" class="form-control form-control-modal" value="2" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-control-label form-label-modal">Unidad Organizadora:</label>
                                <input type="text" id="curv_unidad" name="unidad_organica" class="form-control form-control-modal text-uppercase" value="UNIDAD DE RECURSOS HUMANOS">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-control-label form-label-modal">Ponente / Expositor:</label>
                                <input type="text" id="curv_ponente" name="ponente" class="form-control form-control-modal" placeholder="Nombre del ponente">
                            </div>
                            <div class="col-12 mb-1">
                                <label class="form-control-label form-label-modal">Descripción:</label>
                                <textarea id="curv_desc" name="descripcion" class="form-control form-control-modal" rows="2"></textarea>
                            </div>
                        </div>

                        <div class="form-section-title">
                            <i class="fa fa-video-camera mr-2"></i> 2. Configuración de Video y Evaluación
                        </div>
                        <div class="row row-sm mb-0">
                            <div class="col-12 col-md-4 mb-3">
                                <label class="form-control-label form-label-modal">Origen del Video: <span class="tx-danger">*</span></label>
                                <select id="curv_video_tipo" name="video_tipo" class="form-control form-control-modal">
                                    <option value="URL">Enlace / YouTube / URL</option>
                                    <option value="ARCHIVO">Subir Video MP4/WebM</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="form-control-label form-label-modal">Nota Mínima Aprobatoria: <span class="tx-danger">*</span></label>
                                <input type="number" step="0.5" min="1" id="curv_nota_min" name="nota_minima" class="form-control form-control-modal" value="14" required>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="form-control-label form-label-modal">Duración Mín. (segundos):</label>
                                <input type="number" min="10" id="curv_duracion" name="duracion_seg" class="form-control form-control-modal" value="60">
                            </div>
                            <div class="col-12 mb-2" id="box_video_url">
                                <label class="form-control-label form-label-modal">URL del Video (YouTube o MP4 directo): <span class="tx-danger">*</span></label>
                                <input type="text" id="curv_video_ruta" name="video_ruta" class="form-control form-control-modal" placeholder="https://www.youtube.com/watch?v=... o ../../public/videos_cursos/...">
                            </div>
                            <div class="col-12 mb-2" id="box_video_archivo" style="display:none;">
                                <label class="form-control-label form-label-modal">Subir Archivo de Video (Máx. 120 MB):</label>
                                <input type="file" id="curv_video_file" accept="video/mp4,video/webm,video/ogg" class="form-control-file border rounded p-2 bg-light">
                                <div class="progress mt-2" id="video_upload_prog_box" style="display:none; height:14px;">
                                    <div id="video_upload_prog" class="progress-bar bg-success" style="width:0%;">0%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                            <i class="fa fa-times mr-2"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary font-weight-bold shadow-sm">
                            <i class="fa fa-save mr-2"></i> Guardar Curso
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PREGUNTAS / PRE-TEST Y NOTAS -->
    <div class="modal fade" id="modalPreguntas" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-list-alt mr-2"></i> Banco de Preguntas (Pre-Test y Evaluación) — <span id="lbl_curso_preg"></span>
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-lg-5 mb-3 mb-lg-0">
                            <div class="form-section-title">
                                <i class="fa fa-plus-circle mr-2"></i> 1. <span id="lbl_form_preg">Agregar Pregunta</span>
                            </div>
                            <form id="form_pregunta" class="p-3 bg-light border rounded">
                                <input type="hidden" id="preg_id" name="preg_id">
                                <input type="hidden" id="preg_curv_id" name="curv_id">
                                <div class="form-group mb-2">
                                    <label class="form-control-label form-label-modal">Enunciado: <span class="tx-danger">*</span></label>
                                    <textarea id="preg_enunciado" name="enunciado" class="form-control form-control-modal" rows="2" required></textarea>
                                </div>
                                <div class="form-group mb-2"><input type="text" id="preg_a" name="opcion_a" class="form-control form-control-modal" placeholder="Opción A *" required></div>
                                <div class="form-group mb-2"><input type="text" id="preg_b" name="opcion_b" class="form-control form-control-modal" placeholder="Opción B *" required></div>
                                <div class="form-group mb-2"><input type="text" id="preg_c" name="opcion_c" class="form-control form-control-modal" placeholder="Opción C *" required></div>
                                <div class="form-group mb-2"><input type="text" id="preg_d" name="opcion_d" class="form-control form-control-modal" placeholder="Opción D *" required></div>
                                <div class="row">
                                    <div class="col-6">
                                        <label class="form-control-label form-label-modal">Correcta: <span class="tx-danger">*</span></label>
                                        <select id="preg_correcta" name="respuesta_correcta" class="form-control form-control-modal">
                                            <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-control-label form-label-modal">Valor (Puntos): <span class="tx-danger">*</span></label>
                                        <input type="number" step="0.5" min="0.5" id="preg_puntaje" name="puntaje" class="form-control form-control-modal" value="5" required>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex" style="gap:8px;">
                                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold flex-grow-1"><i class="fa fa-save mr-1"></i> Guardar Pregunta</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm font-weight-bold" onclick="limpiarFormPregunta()">Nueva</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-lg-7">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="form-section-title mb-0 flex-grow-1 mr-3">
                                    <i class="fa fa-check-square-o mr-2"></i> 2. Preguntas Registradas
                                </div>
                                <span class="badge badge-primary px-3 py-1" id="badge_puntaje_total">Puntaje Total: 0 pts</span>
                            </div>
                            <div class="table-wrapper-scroll" style="max-height: 400px;">
                                <table class="table table-custom w-100">
                                    <thead><tr><th>Pregunta</th><th class="text-center">Resp.</th><th class="text-center">Pts</th><th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Acción</th></tr></thead>
                                    <tbody id="tbody_preguntas"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PROGRESO PARTICIPANTES -->
    <div class="modal fade" id="modalProgreso" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-users mr-2"></i> Avance y Notas de Participantes
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-section-title">
                        <i class="fa fa-bar-chart mr-2"></i> 1. Seguimiento de Participantes
                    </div>
                    <div class="table-wrapper-scroll" style="max-height: 420px;">
                        <table class="table table-custom w-100">
                            <thead><tr><th>Usuario</th><th class="text-center">Pre-Test</th><th class="text-center">Video</th><th class="text-center">Nota Final</th><th class="text-center">Estado</th><th>Constancia</th></tr></thead>
                            <tbody id="tbody_progreso_admin"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="admincursosvirtuales.js?v=<?php echo filemtime('admincursosvirtuales.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
