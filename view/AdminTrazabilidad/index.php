<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && (int)($_SESSION["rol_id"] ?? 0) === 2){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Trazabilidad de Certificados | Hospital SJL</title>
    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; overflow-x: hidden; }
        .br-mainpanel { padding: 15px 0 40px 0; }
        .dash-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); margin-bottom: 1.25rem; overflow: hidden; }
        .kpi-card { border-radius: 12px; padding: 16px 18px; border: 1px solid #e2e8f0; background: #fff; box-shadow: 0 2px 6px rgba(15,23,42,0.03); height: 100%; }
        .kpi-title { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.4px; }
        .kpi-val { font-size: 1.75rem; font-weight: 800; line-height: 1.1; margin: 4px 0; font-variant-numeric: tabular-nums; }
        .table-custom { margin-bottom: 0; white-space: nowrap; }
        .table-custom thead th { background: #f8fafc; color: #475569; font-size: 0.74rem; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #cbd5e1; padding: 12px 14px; }
        .table-custom tbody td { padding: 11px 14px; vertical-align: middle; font-size: 0.84rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .table-custom tbody tr:hover td { background: #f0f7ff; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-3 px-xl-5">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-qrcode text-primary mr-2"></i> Trazabilidad y Auditoría de Certificados</h4>
                    <small class="text-muted">Control global de emisión, códigos QR de validez legal y monitoreo de descargas por trabajador.</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex" style="gap:8px;">
                    <button type="button" class="btn btn-success btn-sm font-weight-bold rounded-pill px-3" onclick="exportarTrazabilidadCSV()">
                        <i class="fa fa-file-excel-o mr-1"></i> Exportar Excel / CSV
                    </button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3" onclick="cargarTrazabilidad()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- KPIs -->
            <div class="row mb-3">
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card" style="border-left: 4px solid #2563eb;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="kpi-title">Documentos Emitidos</div>
                                <div class="kpi-val text-primary" id="traza_kpi_emitidos">0</div>
                                <small class="text-muted">Cursos concluidos</small>
                            </div>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px;background:rgba(37,99,235,0.12);color:#2563eb;"><i class="fa fa-certificate"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card" style="border-left: 4px solid #10b981;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="kpi-title">Descargados</div>
                                <div class="kpi-val text-success" id="traza_kpi_descargados">0</div>
                                <small class="text-muted" id="traza_kpi_acumulado">0 descargas totales</small>
                            </div>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px;background:rgba(16,185,129,0.12);color:#10b981;"><i class="fa fa-check-circle"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
                    <div class="kpi-card" style="border-left: 4px solid #f59e0b;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="kpi-title">Pendientes de Descarga</div>
                                <div class="kpi-val text-warning" id="traza_kpi_pendientes">0</div>
                                <small class="text-muted">Aún no acceden al portal</small>
                            </div>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px;background:rgba(245,158,11,0.14);color:#d97706;"><i class="fa fa-hourglass-half"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kpi-card" style="border-left: 4px solid #0284c7;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="kpi-title">Tasa de Entrega</div>
                                <div class="kpi-val text-info" id="traza_kpi_tasa">0%</div>
                                <small class="text-muted">Efectividad de acceso</small>
                            </div>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:40px;height:40px;background:rgba(2,132,199,0.12);color:#0284c7;"><i class="fa fa-line-chart"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILTROS -->
            <div class="dash-card p-3 mb-3">
                <div class="row align-items-end">
                    <div class="col-12 col-md-2 mb-2 mb-md-0">
                        <label class="kpi-title mb-1 d-block">Año</label>
                        <select id="traza_anio" class="form-control form-control-sm font-weight-bold">
                            <option value="TODOS">Todos los años</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <label class="kpi-title mb-1 d-block">Unidad Orgánica</label>
                        <select id="traza_unidad" class="form-control form-control-sm">
                            <option value="TODOS">Todas las unidades</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="kpi-title mb-1 d-block">Estado de Descarga</label>
                        <select id="traza_estado" class="form-control form-control-sm font-weight-bold">
                            <option value="TODOS">Todos</option>
                            <option value="DESCARGADO">Descargados</option>
                            <option value="PENDIENTE">Pendientes de descarga</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="kpi-title mb-1 d-block">Búsqueda rápida</label>
                        <input type="text" id="traza_buscar" class="form-control form-control-sm" placeholder="DNI, nombre, curso o código QR...">
                    </div>
                </div>
            </div>

            <!-- TABLA -->
            <div class="dash-card">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-dark">
                        <i class="fa fa-list-alt mr-2 text-primary"></i> Listado de Trazabilidad de Certificados y Constancias
                    </h6>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll" style="max-height: 60vh;">
                        <table class="table table-custom table-sticky-actions w-100" id="tabla_trazabilidad">
                            <thead>
                                <tr>
                                    <th>Código QR</th>
                                    <th>Año</th>
                                    <th>DNI</th>
                                    <th>Trabajador</th>
                                    <th>Unidad Orgánica</th>
                                    <th>Capacitación / Curso</th>
                                    <th>Tipo</th>
                                    <th class="text-center">Estado Descarga</th>
                                    <th>Última Descarga</th>
                                    <th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Validar QR</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_trazabilidad">
                                <tr><td colspan="10" class="text-center text-muted py-4">Cargando trazabilidad...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="custom-pagination-container">
                        <div class="pagination-info" id="traza_info">Mostrando 0 registros</div>
                        <div class="pagination-actions">
                            <button type="button" id="btnTrazaPrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                            <span class="page-number-display" id="traza_page_lbl">1 / 1</span>
                            <button type="button" id="btnTrazaNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="admintrazabilidad.js?v=<?php echo filemtime('admintrazabilidad.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
