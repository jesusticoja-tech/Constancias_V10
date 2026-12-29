<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Aula Virtual - Cursos Grabados | Hospital SJL</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <style>
        body { background-color: #f4f7f9; overflow-x: hidden; }
        .curso-thumb {
            height: 135px;
            background: linear-gradient(135deg, #0f172a 0%, #005c97 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            overflow: hidden;
        }
        .curso-thumb .play-circle {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
            border: 2px solid rgba(255,255,255,0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .curso-card:hover .play-circle {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.35);
        }
        .curso-thumb-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .curso-thumb-hrs {
            position: absolute;
            bottom: 10px;
            left: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(15,23,42,0.7);
            padding: 3px 10px;
            border-radius: 20px;
        }
        .ruta-step {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            margin-bottom: 10px;
            transition: all 0.2s;
        }
        .ruta-step.active {
            border-color: #2563eb;
            background: #eff6ff;
        }
        .ruta-step.done {
            border-color: #10b981;
            background: #ecfdf5;
        }
        .ruta-num {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #475569;
            font-weight: 800;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ruta-step.active .ruta-num { background: #2563eb; color: #ffffff; }
        .ruta-step.done .ruta-num { background: #10b981; color: #ffffff; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">

            <!-- ==========================================
                 VISTA 1: CATÁLOGO DE CURSOS PARA USUARIO
                 ========================================== -->
            <div id="vista_catalogo">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom">
                    <div>
                        <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-play-circle text-primary mr-2"></i> Aula Virtual — Cursos Grabados</h4>
                        <small class="text-muted">Complete el Pre-Test, visualice el video al 100% y apruebe la evaluación para obtener su constancia oficial.</small>
                    </div>
                    <a href="../UsuPortal/" class="btn btn-outline-secondary btn-sm rounded-pill px-3 font-weight-bold mt-2 mt-md-0">
                        <i class="fa fa-arrow-left mr-1"></i> Volver a Mi Panel
                    </a>
                </div>

                <!-- KPIs PERSONALES DEL AULA -->
                <div class="row mb-3">
                    <div class="col-6 col-xl-3 mb-2">
                        <div class="hsjl-card p-3" style="border-left: 4px solid #2563eb;">
                            <small class="text-muted font-weight-bold">CURSOS DISPONIBLES</small>
                            <h3 class="mb-0 font-weight-bold text-primary hsjl-kpi-val" id="usu_k_disp">0</h3>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3 mb-2">
                        <div class="hsjl-card p-3" style="border-left: 4px solid #f59e0b;">
                            <small class="text-muted font-weight-bold">EN PROGRESO</small>
                            <h3 class="mb-0 font-weight-bold text-warning hsjl-kpi-val" id="usu_k_prog">0</h3>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="hsjl-card p-3" style="border-left: 4px solid #10b981;">
                            <small class="text-muted font-weight-bold">APROBADOS</small>
                            <h3 class="mb-0 font-weight-bold text-success hsjl-kpi-val" id="usu_k_aprob">0</h3>
                        </div>
                    </div>
                    <div class="col-6 col-xl-3">
                        <div class="hsjl-card p-3" style="border-left: 4px solid #0ea5e9;">
                            <small class="text-muted font-weight-bold">HORAS GANADAS</small>
                            <h3 class="mb-0 font-weight-bold text-info hsjl-kpi-val" id="usu_k_hrs">0 hrs</h3>
                        </div>
                    </div>
                </div>

                <!-- BUSCADOR Y FILTROS -->
                <div class="hsjl-card p-3 mb-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-7 mb-2 mb-md-0">
                            <input type="text" id="usu_buscar_curso" class="form-control form-control-sm" placeholder="Buscar curso por título, tema o ponente...">
                        </div>
                        <div class="col-12 col-md-5">
                            <select id="usu_filtro_estado" class="form-control form-control-sm font-weight-bold">
                                <option value="TODOS">Todos los cursos</option>
                                <option value="PENDIENTE">Por iniciar</option>
                                <option value="PROGRESO">En progreso</option>
                                <option value="APROBADO">Aprobados (Con constancia)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- GRID DE CURSOS -->
                <div class="row" id="grid_cursos_usuario">
                    <div class="col-12 text-center text-muted py-5"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando cursos disponibles...</div>
                </div>
            </div>

            <!-- ==========================================
                 VISTA 2: SALA DE CLASE (MODO TEATRO)
                 ========================================== -->
            <div id="vista_aula" style="display:none;">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 font-weight-bold mr-2" onclick="volverAlCatalogo()">
                            <i class="fa fa-arrow-left mr-1"></i> Volver al Catálogo
                        </button>
                        <span class="h5 font-weight-bold text-dark align-middle mb-0" id="aula_titulo">Curso Virtual</span>
                    </div>
                    <span class="badge badge-primary px-3 py-2" id="aula_horas_badge">2 hrs</span>
                </div>

                <div class="row">
                    <!-- ESCENARIO PRINCIPAL -->
                    <div class="col-12 col-xl-8 mb-4">
                        <div class="hsjl-card p-4">

                            <!-- PASO 1: PRE-TEST -->
                            <div id="aula_paso_1" style="display:none;">
                                <h5 class="font-weight-bold text-primary mb-2"><i class="fa fa-pencil-square-o mr-2"></i> Paso 1: Pre-Test Diagnóstico</h5>
                                <div class="alert alert-info small">Responda este cuestionario inicial para medir sus conocimientos previos y desbloquear el video de capacitación.</div>
                                <div id="contenedor_preg_pretest"></div>
                                <button type="button" class="btn btn-primary btn-lg font-weight-bold mt-3 px-4" onclick="enviarPretest()">
                                    Enviar Pre-Test y Desbloquear Video <i class="fa fa-arrow-right ml-1"></i>
                                </button>
                            </div>

                            <!-- PASO 2: VIDEO -->
                            <div id="aula_paso_2" style="display:none;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                    <h5 class="font-weight-bold text-dark mb-0"><i class="fa fa-film text-primary mr-2"></i> Paso 2: Clase Grabada</h5>
                                    <span class="badge badge-info px-3 py-1" id="lbl_video_pct">0% completado</span>
                                </div>
                                <div class="progress mb-3" style="height: 10px; border-radius: 5px;">
                                    <div id="bar_video_pct" class="progress-bar bg-success" style="width: 0%;"></div>
                                </div>
                                <div id="contenedor_reproductor" class="bg-dark rounded text-center p-2 mb-3"></div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    <small class="text-muted"><i class="fa fa-lock mr-1"></i> Visualice el video completo (sin adelantar) para habilitar la evaluación final.</small>
                                    <button type="button" id="btn_ir_evaluacion" class="btn btn-primary font-weight-bold px-4 mt-2 mt-sm-0" disabled onclick="mostrarEvaluacionFinal()">
                                        Continuar a Evaluación Final <i class="fa fa-arrow-right ml-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- PASO 3: EVALUACIÓN FINAL -->
                            <div id="aula_paso_3" style="display:none;">
                                <h5 class="font-weight-bold text-success mb-2"><i class="fa fa-check-square-o mr-2"></i> Paso 3: Evaluación Final de Aprobación</h5>
                                <div class="alert alert-warning small">Nota mínima requerida para obtener su constancia: <strong id="lbl_nota_min_eval">14</strong> puntos.</div>
                                <div id="contenedor_preg_final"></div>
                                <button type="button" class="btn btn-primary btn-lg font-weight-bold mt-3 px-4" onclick="enviarEvaluacionFinal()">
                                    <i class="fa fa-check mr-1"></i> Calificar y Finalizar
                                </button>
                            </div>

                            <!-- PASO 4: CONSTANCIA -->
                            <div id="aula_paso_4" class="text-center py-4" style="display:none;">
                                <div class="mb-3"><i class="fa fa-certificate fa-5x text-success"></i></div>
                                <h3 class="font-weight-bold text-dark">¡Felicitaciones! Curso Aprobado</h3>
                                <p class="text-muted">Has completado el video y aprobado la evaluación satisfactoriamente.</p>
                                <div class="d-inline-flex flex-wrap justify-content-center p-3 bg-light rounded border mb-4" style="gap: 24px;">
                                    <div><small class="text-muted d-block font-weight-bold">PRE-TEST</small><strong class="h5 text-dark mb-0" id="lbl_nota_pre_ok">---</strong></div>
                                    <div><small class="text-muted d-block font-weight-bold">NOTA FINAL</small><strong class="h5 text-success mb-0" id="lbl_nota_final_ok">---</strong></div>
                                    <div><small class="text-muted d-block font-weight-bold">CÓDIGO</small><strong class="h5 text-primary mb-0" id="lbl_cod_const_ok">---</strong></div>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary btn-lg font-weight-bold rounded-pill px-5 shadow" onclick="descargarConstanciaCursoVirtual()">
                                        <i class="fa fa-file-pdf-o mr-2"></i> Descargar Constancia PDF
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- PANEL LATERAL: RUTA DE APRENDIZAJE -->
                    <div class="col-12 col-xl-4">
                        <div class="hsjl-card p-3 mb-3">
                            <h6 class="font-weight-bold text-uppercase text-muted small mb-3">Ruta del Curso</h6>
                            <div class="ruta-step" id="ruta_1">
                                <div class="ruta-num">1</div>
                                <div><div class="font-weight-bold text-dark small">Pre-Test Diagnóstico</div><small class="text-muted" id="ruta_1_sub">Pendiente</small></div>
                            </div>
                            <div class="ruta-step" id="ruta_2">
                                <div class="ruta-num">2</div>
                                <div><div class="font-weight-bold text-dark small">Video de Capacitación</div><small class="text-muted" id="ruta_2_sub">Bloqueado</small></div>
                            </div>
                            <div class="ruta-step" id="ruta_3">
                                <div class="ruta-num">3</div>
                                <div><div class="font-weight-bold text-dark small">Evaluación Final</div><small class="text-muted" id="ruta_3_sub">Bloqueado</small></div>
                            </div>
                            <div class="ruta-step" id="ruta_4">
                                <div class="ruta-num">4</div>
                                <div><div class="font-weight-bold text-dark small">Constancia Oficial</div><small class="text-muted" id="ruta_4_sub">Bloqueado</small></div>
                            </div>
                        </div>

                        <div class="hsjl-card p-3">
                            <h6 class="font-weight-bold text-uppercase text-muted small mb-2">Información del Curso</h6>
                            <p class="small text-muted mb-2" id="aula_desc">---</p>
                            <div class="small"><strong>Unidad:</strong> <span id="aula_unidad">---</span></div>
                            <div class="small"><strong>Ponente:</strong> <span id="aula_ponente">---</span></div>
                            <div class="small"><strong>Nota mínima:</strong> <span id="aula_nota_min_info">---</span> pts</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="usucursosvirtuales.js?v=<?php echo filemtime('usucursosvirtuales.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
