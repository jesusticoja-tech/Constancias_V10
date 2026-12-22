<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Calendario de Capacitaciones | Hospital SJL</title>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/locales/es.global.min.js"></script>

    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        .br-mainpanel { padding: 20px 0 50px 0; }
        .dash-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 1.5rem; overflow: hidden; }
        .dash-card-header { padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
        .dash-card-title { font-size: 0.9rem; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; }
        #calendar_admin { min-height: 580px; }
        .fc-event { cursor: pointer; font-weight: 600; font-size: 0.8rem; padding: 2px 5px; border-radius: 4px; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-5">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1"><i class="fa fa-calendar text-primary mr-2"></i> Calendario de Capacitaciones Programadas</h3>
                    <p class="text-muted mb-0">Visualización cronológica de cursos planificados y ejecutados por la institución.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                    <select id="cal_filter_estado" class="form-control form-control-sm" style="width: 170px; height: 36px;">
                        <option value="">Todos los Estados</option>
                        <option value="PLANIFICADO">Planificados</option>
                        <option value="CONCLUIDO">Concluidos</option>
                    </select>
                    <button class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3" onclick="cargarCalendarioAdmin()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
            </div>

            <div class="dash-card" style="border-top: 4px solid #005c97;">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-primary"><i class="fa fa-calendar-check-o mr-2"></i> Agenda Institucional</h6>
                    <div class="small">
                        <span class="badge badge-primary mr-1">Planificado</span>
                        <span class="badge badge-success">Concluido</span>
                    </div>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div id="calendar_admin"></div>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL DETALLE -->
    <div id="modalCalAdmin" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
                <div class="modal-header bg-light">
                    <h5 class="modal-title font-weight-bold text-primary"><i class="fa fa-info-circle mr-2"></i> Detalle del Curso Programado</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <h6 id="cal_titulo" class="font-weight-bold text-dark mb-3"></h6>
                    <p class="mb-1 small"><strong>Estado:</strong> <span id="cal_estado"></span></p>
                    <p class="mb-1 small"><strong>Unidad:</strong> <span id="cal_unidad"></span></p>
                    <p class="mb-1 small"><strong>Modalidad:</strong> <span id="cal_modalidad"></span></p>
                    <p class="mb-1 small"><strong>Fechas:</strong> <span id="cal_fechas"></span></p>
                    <p class="mb-1 small"><strong>Horario:</strong> <span id="cal_horario"></span></p>
                    <p class="mb-1 small"><strong>Duración:</strong> <span id="cal_horas"></span></p>
                    <p class="mb-0 small"><strong>Lugar:</strong> <span id="cal_lugar"></span></p>
                </div>
                <div class="modal-footer bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4" data-dismiss="modal">Cerrar</button>
                    <?php if ((int)$_SESSION["rol_id"] === 2) { ?>
                        <a href="../AdminMntTema/" class="btn btn-primary btn-sm rounded-pill px-4 font-weight-bold">
                            Ir a Formatos y Planes <i class="fa fa-arrow-right ml-1"></i>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="admincalendario.js?v=<?php echo filemtime('admincalendario.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>
