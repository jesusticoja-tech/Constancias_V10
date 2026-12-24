<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Mi Portal de Capacitaciones | Hospital SJL</title>

    <!-- ApexCharts, FullCalendar, Fabric.js, jsPDF -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/locales/es.global.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        .br-mainpanel { padding: 20px 0 50px 0; }

        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .dash-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dash-card-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .dash-card-body { padding: 1.25rem; }

        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            transition: transform 0.2s ease;
        }
        .kpi-card:hover { transform: translateY(-2px); }
        .kpi-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; display: block; margin-bottom: 4px; }
        .kpi-value { font-size: 1.75rem; font-weight: 800; color: #0f172a; line-height: 1; }
        .kpi-sub { font-size: 0.72rem; font-weight: 600; color: #64748b; margin-top: 5px; display: block; }
        .kpi-icon { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; color: #fff; flex-shrink: 0; }
        .bg-grad-primary { background: linear-gradient(135deg, #005c97 0%, #363795 100%); }
        .bg-grad-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .bg-grad-info { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
        .bg-grad-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }

        #calendar_programacion { min-height: 500px; }
        .fc-event { cursor: pointer; font-weight: 600; font-size: 0.8rem; padding: 2px 4px; border-radius: 4px; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-5">

            <!-- CABECERA -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1">
                        <i class="fa fa-graduation-cap text-primary mr-2"></i> Mi Portal de Capacitaciones
                    </h3>
                    <p class="text-muted mb-0" id="lbl_bienvenida_usuario">
                        Bienvenido, <strong><?php echo htmlspecialchars($_SESSION["usu_nom"], ENT_QUOTES, 'UTF-8'); ?></strong>. Consulta tus cursos, indicadores y programación académica.
                    </p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3 shadow-sm" onclick="cargarPortalUsuario()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- ALERTA SI NO ESTÁ VINCULADO A PERSONAL -->
            <div id="alerta_sin_vinculo" class="alert alert-warning border-0 shadow-sm mb-4" style="display: none;">
                <i class="fa fa-info-circle mr-2"></i> No se encontró una ficha de trabajador vinculada a tu correo o nombre en el padrón de Personal. Si participaste en cursos, solicita a Recursos Humanos verificar tu correo institucional.
            </div>

            <!-- ACCESO RÁPIDO AL AULA VIRTUAL -->
            <div class="alert border-0 shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center text-white" style="background: linear-gradient(135deg, #0f172a 0%, #005c97 100%); border-radius: 12px; padding: 16px 22px;">
                <div>
                    <h6 class="font-weight-bold mb-1 text-white"><i class="fa fa-play-circle mr-2"></i> Aula Virtual — Cursos Grabados Disponibles</h6>
                    <small style="opacity:0.9;">Completa el Pre-Test, visualiza el video al 100% y aprueba la evaluación para obtener tu constancia automática.</small>
                </div>
                <a href="../UsuCursosVirtuales/" class="btn btn-light btn-sm font-weight-bold rounded-pill px-4 mt-2 mt-md-0 text-primary shadow-sm">
                    Ir al Aula Virtual <i class="fa fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- KPIs PERSONALES -->
            <div class="row mb-4">
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Cursos Participados</span>
                            <span class="kpi-value text-primary" id="kpi_usu_cursos">0</span>
                            <span class="kpi-sub">Total de participaciones</span>
                        </div>
                        <div class="kpi-icon bg-grad-primary"><i class="fa fa-book"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Horas Acumuladas</span>
                            <span class="kpi-value text-info" id="kpi_usu_horas">0 hrs</span>
                            <span class="kpi-sub">En cursos concluidos</span>
                        </div>
                        <div class="kpi-icon bg-grad-info"><i class="fa fa-clock-o"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Documentos Listos</span>
                            <span class="kpi-value text-success" id="kpi_usu_docs">0</span>
                            <span class="kpi-sub">Constancias / Certificados</span>
                        </div>
                        <div class="kpi-icon bg-grad-success"><i class="fa fa-certificate"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Cursos Programados</span>
                            <span class="kpi-value text-warning" id="kpi_usu_programados">0</span>
                            <span class="kpi-sub">Próximas capacitaciones</span>
                        </div>
                        <div class="kpi-icon bg-grad-warning"><i class="fa fa-calendar-check-o"></i></div>
                    </div>
                </div>
            </div>

            <!-- GRÁFICOS DEL USUARIO -->
            <div class="row mb-4">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <div class="dash-card h-100">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-line-chart mr-2 text-primary"></i> Mi Participación por Mes</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartUsuMes" style="min-height: 280px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="dash-card h-100">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-pie-chart mr-2 text-info"></i> Modalidad de Participación</h6>
                        </div>
                        <div class="dash-card-body d-flex align-items-center justify-content-center">
                            <div id="chartUsuModalidad" class="w-100" style="min-height: 280px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MIS CAPACITACIONES PARTICIPADAS -->
            <div class="dash-card" style="border-top: 4px solid #005c97;">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-primary"><i class="fa fa-list-alt mr-2"></i> Mis Capacitaciones Participadas</h6>
                    <div class="input-group input-group-sm" style="max-width: 260px;">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                        <input type="text" id="buscar_mis_cursos" class="form-control" placeholder="Buscar curso...">
                    </div>
                </div>
                <div class="dash-card-body">
                    <div class="table-wrapper-scroll" style="max-height: 55vh;">
                        <table class="table table-custom table-sticky-actions w-100" id="tabla_mis_cursos">
                            <thead>
                                <tr>
                                    <th>Capacitación / Tema</th>
                                    <th class="text-center">Rol</th>
                                    <th class="text-center">Modalidad</th>
                                    <th class="text-center">Horas</th>
                                    <th class="text-center">Año</th>
                                    <th class="text-center">Estado</th>
                                    <th class="text-center text-primary col-acciones"><i class="fa fa-file-pdf-o mr-1"></i> Documento</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="7" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando tus capacitaciones...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- CAPACITACIONES PROGRAMADAS POR EL ADMINISTRADOR -->
            <div id="seccion-programadas" class="dash-card" style="border-top: 4px solid #f59e0b;">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-warning"><i class="fa fa-bullhorn mr-2"></i> Capacitaciones Programadas por el Administrador</h6>
                    <span class="badge badge-warning px-3 py-1" id="badge_programadas_count">0 Programadas</span>
                </div>
                <div class="dash-card-body">
                    <div class="table-wrapper-scroll" style="max-height: 55vh;">
                        <table class="table table-custom w-100" id="tabla_programadas">
                            <thead>
                                <tr>
                                    <th>Capacitación</th>
                                    <th>Unidad / Organizador</th>
                                    <th class="text-center">Modalidad</th>
                                    <th class="text-center">Inicio</th>
                                    <th class="text-center">Horas</th>
                                    <th>Lugar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td colspan="6" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando programación...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- CALENDARIO DE TEMAS PROGRAMADOS -->
            <div id="seccion-calendario" class="dash-card" style="border-top: 4px solid #10b981;">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-success"><i class="fa fa-calendar mr-2"></i> Calendario de Capacitaciones Programadas</h6>
                    <div class="small">
                        <span class="badge badge-primary mr-1">Planificado</span>
                        <span class="badge badge-success">Concluido</span>
                    </div>
                </div>
                <div class="dash-card-body">
                    <div id="calendar_programacion"></div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL DETALLE DE EVENTO DEL CALENDARIO -->
    <div id="modalEventoCalendario" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-calendar-o mr-2"></i> Detalle de Capacitación
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-section-title">
                        <i class="fa fa-info-circle mr-2"></i> 1. Información de la Capacitación
                    </div>
                    <h6 id="ev_titulo" class="font-weight-bold text-dark mb-3"></h6>
                    <div class="modal-detail-box">
                        <div class="modal-detail-item"><span class="modal-detail-label">Estado</span><span class="modal-detail-value" id="ev_estado"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Unidad</span><span class="modal-detail-value" id="ev_unidad"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Modalidad</span><span class="modal-detail-value" id="ev_modalidad"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Fechas</span><span class="modal-detail-value" id="ev_fechas"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Horario</span><span class="modal-detail-value" id="ev_horario"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Duración</span><span class="modal-detail-value" id="ev_horas"></span></div>
                        <div class="modal-detail-item"><span class="modal-detail-label">Lugar</span><span class="modal-detail-value" id="ev_lugar"></span></div>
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

    <div style="display: none; visibility: hidden; position: absolute; left: -9999px;">
        <canvas id="canvasD" width="1100" height="800"></canvas>
        <canvas id="canvasP" width="1100" height="800"></canvas>
    </div>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script type="text/javascript" src="usuportal.js?v=<?php echo filemtime('usuportal.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>
