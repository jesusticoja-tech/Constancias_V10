<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && in_array((int)($_SESSION["rol_id"] ?? 0), [2, 3], true)){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Análisis de Brechas de Capacitación | Hospital SJL</title>
</head>
<body class="d-flex flex-column min-vh-100" style="background:#f4f7f9;">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-exclamation-triangle text-warning mr-2"></i> Análisis de Brechas de Capacitación</h4>
                    <small class="text-muted">Identifique al personal activo sin capacitaciones en el periodo para priorizar convocatorias y cumplimiento SERVIR.</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex" style="gap: 8px;">
                    <button type="button" class="btn btn-success btn-sm font-weight-bold rounded-pill px-3" onclick="exportarBrechasCSV()">
                        <i class="fa fa-file-excel-o mr-1"></i> Exportar Brechas CSV
                    </button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3" onclick="cargarBrechas()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- KPIs -->
            <div class="row mb-3">
                <div class="col-6 col-xl-3 mb-2">
                    <div class="hsjl-card p-3" style="border-left: 4px solid #2563eb;">
                        <small class="text-muted font-weight-bold">PADRÓN ACTIVO</small>
                        <h3 class="mb-0 font-weight-bold text-primary hsjl-kpi-val" id="brecha_k_total">0</h3>
                    </div>
                </div>
                <div class="col-6 col-xl-3 mb-2">
                    <div class="hsjl-card p-3" style="border-left: 4px solid #10b981;">
                        <small class="text-muted font-weight-bold">CAPACITADOS</small>
                        <h3 class="mb-0 font-weight-bold text-success hsjl-kpi-val" id="brecha_k_cap">0</h3>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="hsjl-card p-3" style="border-left: 4px solid #ef4444;">
                        <small class="text-muted font-weight-bold">EN BRECHA (0 CURSOS)</small>
                        <h3 class="mb-0 font-weight-bold text-danger hsjl-kpi-val" id="brecha_k_sin">0</h3>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="hsjl-card p-3" style="border-left: 4px solid #0ea5e9;">
                        <small class="text-muted font-weight-bold">% COBERTURA REAL</small>
                        <h3 class="mb-0 font-weight-bold text-info hsjl-kpi-val" id="brecha_k_cob">0%</h3>
                    </div>
                </div>
            </div>

            <!-- FILTROS -->
            <div class="hsjl-card p-3 mb-3">
                <div class="row align-items-end">
                    <div class="col-12 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Año</label>
                        <select id="br_anio" class="form-control form-control-sm font-weight-bold"><option value="TODOS">Todos</option></select>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Unidad Orgánica</label>
                        <select id="br_unidad" class="form-control form-control-sm"><option value="TODOS">Todas</option></select>
                    </div>
                    <div class="col-12 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Condición</label>
                        <select id="br_condicion" class="form-control form-control-sm"><option value="TODOS">Todas</option></select>
                    </div>
                    <div class="col-12 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Estado</label>
                        <select id="br_estado" class="form-control form-control-sm font-weight-bold">
                            <option value="BRECHA" selected>En Brecha (0 cursos)</option>
                            <option value="CAPACITADO">Capacitados</option>
                            <option value="TODOS">Todos</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="small font-weight-bold text-muted mb-1">Buscar</label>
                        <input type="text" id="br_buscar" class="form-control form-control-sm" placeholder="DNI, nombre o cargo...">
                    </div>
                </div>
            </div>

            <!-- TABLA -->
            <div class="dash-card">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-dark">
                        <i class="fa fa-list-alt mr-2 text-primary"></i> Listado de Análisis de Brechas de Capacitación
                    </h6>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll" style="max-height: 58vh;">
                        <table class="table table-custom w-100">
                            <thead>
                                <tr>
                                    <th>DNI</th>
                                    <th>Trabajador</th>
                                    <th>Unidad Orgánica</th>
                                    <th>Condición</th>
                                    <th>Cargo</th>
                                    <th class="text-center">Cursos</th>
                                    <th class="text-center">Horas</th>
                                    <th class="text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_brechas">
                                <tr><td colspan="8" class="text-center text-muted py-4">Cargando análisis...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="custom-pagination-container">
                        <div class="pagination-info" id="br_info">Mostrando 0 registros</div>
                        <div class="pagination-actions">
                            <button type="button" id="btnBrPrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                            <span class="page-number-display" id="br_page_lbl">1 / 1</span>
                            <button type="button" id="btnBrNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="adminbrechas.js?v=<?php echo filemtime('adminbrechas.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
