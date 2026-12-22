<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Centro de Auditoría y Monitoreo | Hospital SJL</title>

    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }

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
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dash-card-title {
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }

        /* KPIs */
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 16px -4px rgba(0,0,0,0.08); }
        .kpi-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: #64748b; display: block; margin-bottom: 4px; }
        .kpi-val { font-size: 1.7rem; font-weight: 800; color: #0f172a; line-height: 1; }
        .kpi-sub { font-size: 0.72rem; font-weight: 600; color: #64748b; margin-top: 5px; display: block; }
        .kpi-icon { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; color: #fff; flex-shrink: 0; }
        .bg-grad-primary { background: linear-gradient(135deg, #005c97 0%, #363795 100%); }
        .bg-grad-info { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
        .bg-grad-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .bg-grad-danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

        /* Tabs */
        .nav-tabs-audit { border-bottom: 2px solid #e2e8f0; padding: 0 1.25rem; background: #f8fafc; }
        .nav-tabs-audit .nav-item { margin-bottom: -2px; }
        .nav-tabs-audit .nav-link {
            border: none;
            color: #64748b;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 0.95rem 1.25rem;
            border-bottom: 3px solid transparent;
            transition: all 0.2s;
        }
        .nav-tabs-audit .nav-link:hover { color: #005c97; }
        .nav-tabs-audit .nav-link.active {
            color: #005c97;
            background: #ffffff;
            border-bottom: 3px solid #005c97;
        }

        .form-control-custom { 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            padding: 0.35rem 0.75rem; 
            transition: all 0.2s; 
        }
        .form-control-custom:focus { 
            border-color: #005c97; 
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); 
        }
        
        .search-input-group { 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            transition: all 0.2s; 
            overflow: hidden;
            background: #fff;
        }
        .search-input-group .input-group-text { background: transparent; border: none; color: #94a3b8; }
        .search-input-group .form-control { border: none; box-shadow: none; background: transparent; font-size: 0.85rem;}
        .search-input-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); }

        .table-custom-wrapper {
            width: 100%;
            max-height: 540px;
            overflow-x: auto;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 #f1f5f9;
        }
        
        .table-custom-wrapper::-webkit-scrollbar { width: 8px; height: 8px; }
        .table-custom-wrapper::-webkit-scrollbar-track { background: #f8fafc; border-radius: 8px; }
        .table-custom-wrapper::-webkit-scrollbar-thumb { background-color: #94a3b8; border-radius: 8px; }

        .table-custom { margin-bottom: 0; background-color: #ffffff; border-collapse: separate; border-spacing: 0; }
        .table-custom thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 13px 14px;
            border-bottom: 2px solid #cbd5e1;
            border-top: none;
            white-space: nowrap;
        }

        .sortable-header, .sortable-audit { cursor: pointer; user-select: none; transition: background-color 0.2s; }
        .sortable-header:hover, .sortable-audit:hover { background-color: #e2e8f0; }
        .sort-icon { font-size: 0.85rem; opacity: 0.4; transition: all 0.2s; }
        .sortable-header.active .sort-icon, .sortable-audit.active .sort-icon { opacity: 1; color: #005c97; }

        .table-custom tbody td {
            padding: 11px 14px;
            vertical-align: middle;
            font-size: 0.85rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tbody tr:hover td { background-color: #f0f7ff !important; transition: background-color 0.15s ease; }

        .row-unread { background-color: #f8fafc; border-left: 4px solid #005c97; }
        .row-read { border-left: 4px solid transparent; }

        .custom-pagination-container { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: space-between; 
            align-items: center; 
            padding-top: 1rem; 
            margin-top: 0.5rem; 
        }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; }
        .pagination-actions button { 
            background-color: #ffffff; 
            border: 1px solid #cbd5e1; 
            color: #005c97; 
            padding: 6px 14px; 
            border-radius: 6px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            transition: all 0.2s; 
            margin-left: 5px; 
            cursor: pointer;
        }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; border-color: #005c97; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; }
        .page-number-display { display: inline-block; padding: 6px 12px; font-size: 0.85rem; font-weight: 700; color: #1e293b; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-5">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1"><i class="fa fa-shield text-primary mr-2"></i> Centro de Auditoría y Monitoreo</h3>
                    <p class="text-muted mb-0">Trazabilidad completa de cambios del sistema, usuarios responsables e incidencias en tiempo real.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap">
                    <button id="btnMarcarLeidas" class="btn btn-outline-primary btn-sm font-weight-bold rounded-pill px-3 mr-2 mb-2 mb-md-0">
                        <i class="fa fa-check-double mr-1"></i> Marcar Alertas Leídas
                    </button>
                    <button id="btnRefrescarMonitoreo" class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3 shadow-sm mb-2 mb-md-0">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- KPIs DE MONITOREO -->
            <div class="row mb-4">
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Cambios Hoy</span>
                            <span class="kpi-val text-primary" id="kpi_cambios_hoy">0</span>
                            <span class="kpi-sub">Eventos registrados hoy</span>
                        </div>
                        <div class="kpi-icon bg-grad-primary"><i class="fa fa-history"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Total Auditado</span>
                            <span class="kpi-val text-info" id="kpi_total_auditoria">0</span>
                            <span class="kpi-sub">Registros en bitácora</span>
                        </div>
                        <div class="kpi-icon bg-grad-info"><i class="fa fa-database"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Incidencias Activas</span>
                            <span class="kpi-val text-warning" id="kpi_incidencias">0</span>
                            <span class="kpi-sub">Alertas automáticas pendientes</span>
                        </div>
                        <div class="kpi-icon bg-grad-warning"><i class="fa fa-exclamation-triangle"></i></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kpi-card">
                        <div>
                            <span class="kpi-label">Alertas Sin Leer</span>
                            <span class="kpi-val text-danger" id="kpi_sin_leer">0</span>
                            <span class="kpi-sub">Notificaciones por revisar</span>
                        </div>
                        <div class="kpi-icon bg-grad-danger"><i class="fa fa-bell"></i></div>
                    </div>
                </div>
            </div>

            <section>
                <div class="dash-card border-top-0" style="border-top: 4px solid #005c97 !important;">
                    
                    <!-- PESTAÑAS -->
                    <ul class="nav nav-tabs nav-tabs-audit" id="auditTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-auditoria-link" data-toggle="tab" href="#tab-auditoria" role="tab">
                                <i class="fa fa-list-alt mr-2"></i> Bitácora de Cambios del Sistema
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-alertas-link" data-toggle="tab" href="#tab-alertas" role="tab">
                                <i class="fa fa-bell-o mr-2"></i> Alertas e Incidencias <span class="badge badge-danger ml-1" id="badge_tab_alertas">0</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content p-4">

                        <!-- ==========================================
                             TAB 1: BITÁCORA DE CAMBIOS DEL SISTEMA
                             ========================================== -->
                        <div class="tab-pane fade show active" id="tab-auditoria" role="tabpanel">
                            <div class="table-top-controls d-flex flex-column flex-xl-row justify-content-between align-items-xl-center mb-3">
                                <div class="d-flex flex-row flex-wrap align-items-center mb-2 mb-xl-0">
                                    <span class="mr-2 mb-2 text-muted small font-weight-bold">Mostrar</span>
                                    <select id="aud_limit" class="form-control form-control-sm form-control-custom mr-2 mb-2" style="width: 70px;">
                                        <option value="10">10</option>
                                        <option value="25" selected>25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>

                                    <select id="aud_filter_modulo" class="form-control form-control-sm form-control-custom mr-2 mb-2" style="width: 165px;">
                                        <option value="">Todos los Módulos</option>
                                    </select>

                                    <select id="aud_filter_accion" class="form-control form-control-sm form-control-custom mr-2 mb-2" style="width: 145px;">
                                        <option value="">Todas las Acciones</option>
                                        <option value="CREAR">CREAR</option>
                                        <option value="EDITAR">EDITAR</option>
                                        <option value="ELIMINAR">ELIMINAR</option>
                                        <option value="ESTADO">ESTADO</option>
                                        <option value="IMPORTAR">IMPORTAR</option>
                                    </select>

                                    <input type="date" id="aud_fecha_inicio" class="form-control form-control-sm form-control-custom mr-2 mb-2" title="Desde" style="width: 140px;">
                                    <input type="date" id="aud_fecha_fin" class="form-control form-control-sm form-control-custom mr-2 mb-2" title="Hasta" style="width: 140px;">
                                </div>

                                <div class="d-flex flex-row flex-wrap align-items-center">
                                    <div class="input-group input-group-sm search-input-group mr-2 mb-2" style="width: 240px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-search"></i></span>
                                        </div>
                                        <input type="text" id="aud_search" class="form-control" placeholder="Buscar usuario, cambio o IP...">
                                    </div>

                                    <button class="btn btn-outline-secondary btn-sm font-weight-bold shadow-sm px-3 mb-2" id="btnExportarAuditoria" style="border-radius: 6px; white-space: nowrap;">
                                        <i class="fa fa-file-excel-o mr-2 text-success"></i> Exportar Bitácora
                                    </button>
                                </div>
                            </div>

                            <div class="table-custom-wrapper">
                                <table id="tabla_auditoria" class="table table-custom w-100">
                                    <thead>
                                        <tr>
                                            <th style="width: 105px;" class="text-center sortable-audit" data-sort="accion">Acción <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 170px;" class="sortable-audit" data-sort="usuario"><i class="fa fa-user mr-1"></i> Usuario <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 150px;" class="sortable-audit" data-sort="modulo"><i class="fa fa-cubes mr-1"></i> Módulo <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th class="sortable-audit" data-sort="descripcion"><i class="fa fa-pencil mr-1"></i> Descripción del Cambio <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 115px;" class="text-center">IP</th>
                                            <th style="width: 165px;" class="sortable-audit active" data-sort="fecha"><i class="fa fa-clock-o mr-1"></i> Fecha / Hora <i class="fa fa-sort-desc ml-1 sort-icon text-primary"></i></th>
                                            <th style="width: 90px;" class="text-center">Detalle</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_auditoria_data">
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="fa fa-spinner fa-spin mr-2"></i> Cargando bitácora de cambios...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="custom-pagination-container">
                                <div class="pagination-info" id="aud_pagination_info">Mostrando 0 al 0 de 0 registros</div>
                                <div class="pagination-actions">
                                    <button id="btnAudPrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                    <span class="page-number-display" id="aud_page_indicator">Página 1</span>
                                    <button id="btnAudNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- ==========================================
                             TAB 2: ALERTAS E INCIDENCIAS EN TIEMPO REAL
                             ========================================== -->
                        <div class="tab-pane fade" id="tab-alertas" role="tabpanel">
                            <div class="table-top-controls d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-3">
                                <div class="d-flex flex-row flex-wrap align-items-center mb-3 mb-lg-0">
                                    <span class="mr-2 mb-2 text-muted small font-weight-bold">Mostrar</span>
                                    <select id="custom_limit" class="form-control form-control-sm form-control-custom mr-3 mb-2" style="width: 70px;">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>

                                    <select id="filter_tipo" class="form-control form-control-sm form-control-custom mr-2 mb-2" style="width: 150px;">
                                        <option value="">Todos los Tipos</option>
                                        <option value="warning">Alertas</option>
                                        <option value="success">Éxitos</option>
                                        <option value="info">Información</option>
                                        <option value="danger">Errores</option>
                                    </select>

                                    <select id="filter_estado" class="form-control form-control-sm form-control-custom mb-2" style="width: 150px;">
                                        <option value="">Cualquier Estado</option>
                                        <option value="0">No Leídos</option>
                                        <option value="1">Ya Leídos</option>
                                    </select>
                                </div>
                                
                                <div class="d-flex flex-row flex-wrap align-items-center">
                                    <div class="input-group input-group-sm search-input-group mr-2 mb-2" style="width: 260px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-search"></i></span>
                                        </div>
                                        <input type="text" id="custom_search" class="form-control" placeholder="Buscar asunto o módulo...">
                                    </div>

                                    <button class="btn btn-outline-secondary btn-sm font-weight-bold shadow-sm px-3 mb-2" id="btnExportarExcel" style="border-radius: 6px; white-space: nowrap;">
                                        <i class="fa fa-file-excel-o mr-2 text-success"></i> Exportar Alertas
                                    </button>
                                </div>
                            </div>

                            <div class="table-custom-wrapper">
                                <table id="reporte_data_custom" class="table table-custom w-100">
                                    <thead>
                                        <tr>
                                            <th style="width: 80px;" class="text-center sortable-header" data-sort="tipo">Tipo <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th class="sortable-header" data-sort="mensaje"><i class="fa fa-bookmark-o mr-1"></i> Detalle de Notificación <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 170px;" class="sortable-header active" data-sort="fecha"><i class="fa fa-clock-o mr-1"></i> Recibido <i class="fa fa-sort-desc ml-1 sort-icon text-primary"></i></th>
                                            <th style="width: 150px;" class="sortable-header" data-sort="modulo"><i class="fa fa-cubes mr-1"></i> Módulo <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 130px;" class="text-center sortable-header" data-sort="estado"><i class="fa fa-tasks mr-1"></i> Estado <i class="fa fa-sort ml-1 sort-icon"></i></th>
                                            <th style="width: 100px;" class="text-center">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_reporte_data">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fa fa-spinner fa-spin mr-2"></i> Cargando alertas e incidencias...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="custom-pagination-container">
                                <div class="pagination-info" id="custom_pagination_info">
                                    Mostrando 0 al 0 de 0 registros
                                </div>
                                <div class="pagination-actions">
                                    <button id="btnPagePrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                    <span class="page-number-display" id="custom_page_indicator">Página 1</span>
                                    <button id="btnPageNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php require_once("modalreporte.php"); ?>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/jszip.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/xlsx.js"></script>
    <script type="text/javascript" src="adminmntreportes.js?v=<?php echo filemtime('adminmntreportes.js'); ?>"></script>

</body>
</html>

<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>
