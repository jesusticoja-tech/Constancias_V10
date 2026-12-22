<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Gestión de PDP | Hospital SJL</title>
    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; overflow-x: hidden; }
        .br-mainpanel { padding: 20px 0 0 0; }
        
        /* TARJETAS PREMIUM */
        .dash-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 1.5rem; overflow: hidden; }
        .dash-card-header { padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; }
        .dash-card-title { font-size: 0.95rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 0; }
        .cursor-pointer { cursor: pointer; }
        
        /* CONTROLES Y BÚSQUEDA */
        .search-input-group { border: 1px solid #cbd5e1; border-radius: 6px; transition: all 0.2s; overflow: hidden; background: #fff; display: flex; align-items: center; height: 38px; }
        .search-input-group .input-group-text { background: transparent; border: none; color: #94a3b8; padding-right: 0.5rem; }
        .search-input-group .form-control { border: none; box-shadow: none; background: transparent; height: 100%; padding-left: 0; }
        .search-input-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); }
        
        .form-control-custom { border: 1px solid #cbd5e1; border-radius: 6px; padding: 0.375rem 0.75rem; transition: all 0.2s; height: 38px; }
        .form-control-custom:focus { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); outline: none; }
        
        /* ESTILO DESTACADO PARA EL AÑO DE GESTIÓN */
        .filter-highlight {
            border: 2px solid #005c97 !important;
            background-color: #f0f7ff !important;
            color: #005c97 !important;
            font-weight: 800 !important;
            box-shadow: 0 4px 6px rgba(0, 92, 151, 0.15);
        }
        .filter-highlight:focus { box-shadow: 0 0 0 4px rgba(0, 92, 151, 0.25) !important; }

        /* TABLA SCROLL Y FIJA */
        .table-wrapper-scroll { border: 1px solid #e2e8f0; border-radius: 10px; max-height: 75vh; overflow-y: auto; overflow-x: auto; box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); background-color: #ffffff; }
        .table-wrapper-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .table-wrapper-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .table-wrapper-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }
        
        .table-custom { margin-bottom: 0; white-space: nowrap; background-color: #ffffff; border-collapse: separate; border-spacing: 0; }
        .table-custom thead th { position: sticky; top: 0; z-index: 10; background-color: #f8fafc; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; padding: 14px 15px; border-bottom: 2px solid #cbd5e1; border-top: none; }
        .table-custom tbody td { padding: 12px 15px; vertical-align: middle; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .table-custom tbody tr:hover td { background-color: #f0f7ff !important; transition: background-color 0.15s ease; }
        
        /* FOOTER TABLA PARA TOTALES */
        .table-custom tfoot td { position: sticky; bottom: 0; z-index: 9; background-color: #f8fafc; border-top: 2px solid #cbd5e1; padding: 12px 15px; vertical-align: middle; }
        
        @media (min-width: 992px) {
            .table-custom th:last-child, .table-custom td:last-child { position: sticky; right: 0; background-color: #ffffff; border-left: 2px solid #e2e8f0; z-index: 5; }
            .table-custom th:last-child, .table-custom tfoot td:last-child { z-index: 11; background-color: #f8fafc; }
        }
        /* CONGELAR Y DESTACAR LA COLUMNA DE FECHAS EN LA TABLA DE PARTICIPANTES */
        @media (min-width: 992px) {
            #participantes_data th:last-child, 
            #participantes_data td:last-child {
                position: sticky !important;
                right: 0 !important;
                background-color: #f8fafc !important; /* MUY IMPORTANTE: Fondo sólido para que no se trasluzcan los datos de abajo */
                border-left: 2px solid #cbd5e1 !important; 
                z-index: 5 !important;
                box-shadow: -4px 0 8px -2px rgba(0,0,0,0.05); 
            }
            #participantes_data th:last-child {
                z-index: 12 !important;
                background-color: #f1f5f9 !important;
                text-align: center;
            }
        }

        .custom-pagination-container { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-top: 1rem; margin-top: 0.5rem; gap: 10px; }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #005c97; padding: 6px 14px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; }

        /* ESTILOS PARA TABS PREMIUM */
        .nav-tabs-premium { border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; flex-wrap: nowrap; overflow-x: auto; overflow-y: hidden; white-space: nowrap; }
        .nav-tabs-premium::-webkit-scrollbar { height: 4px; }
        .nav-tabs-premium::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
        .nav-tabs-premium .nav-item { margin-bottom: -2px; }
        .nav-tabs-premium .nav-link { border: none; color: #64748b; font-weight: 600; padding: 12px 20px; font-size: 0.95rem; transition: all 0.2s; border-bottom: 3px solid transparent; background: transparent; }
        .nav-tabs-premium .nav-link:hover { color: #005c97; border-color: rgba(0, 92, 151, 0.3); }
        .nav-tabs-premium .nav-link.active { color: #005c97; border-bottom: 3px solid #005c97; background: transparent; }

        /* MINI DASHBOARD WIDGETS */
        .widget-card { border-radius: 10px; padding: 20px; border: 1px solid #e2e8f0; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-bottom: 15px; position: relative; overflow: hidden; }
        .widget-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; border-radius: 10px 0 0 10px; }
        .widget-planificado::before { background-color: #3b82f6; }
        .widget-ejecutado::before { background-color: #10b981; }
        .widget-pendiente::before { background-color: #f59e0b; }
        .widget-primary::before { background-color: #3b82f6; }
        .widget-success::before { background-color: #10b981; }
        .widget-warning::before { background-color: #f59e0b; }
        .widget-danger::before { background-color: #ef4444; }
        
        .widget-title { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 5px; }
        .widget-value { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0; }
        .widget-icon { position: absolute; right: -10px; bottom: -15px; font-size: 4rem; opacity: 0.05; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 d-flex flex-column">
        <div class="container-fluid px-xl-5 flex-grow-1 mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1">Plan de Desarrollo de las Personas (PDP)</h3>
                    <p class="text-muted mb-0">Gestión de acciones de formación y capacitaciones programadas.</p>
                </div>
            </div>
            
            <!-- PANEL DE FILTROS AVANZADOS -->
            <div class="dash-card mb-4 border-top-0" style="border-top: 4px solid #005c97 !important;">
                <div class="dash-card-header bg-white cursor-pointer" data-toggle="collapse" data-target="#collapseFiltros" aria-expanded="true" aria-controls="collapseFiltros">
                    <h6 class="dash-card-title text-primary"><i class="fa fa-filter mr-2"></i> Filtros de Búsqueda Avanzada</h6>
                    <i class="fa fa-chevron-down text-muted"></i>
                </div>
                <div class="collapse show" id="collapseFiltros">
                    <div class="card-body bg-light p-4">
                        <div class="row align-items-end">
                            
                            <!-- FILA 1 -->
                            <div class="col-12 col-md-3 mb-3">
                                <label class="font-weight-bold text-primary small text-uppercase"><i class="fa fa-calendar mr-1"></i> Año de Gestión:</label>
                                <select id="filtro_anio" class="form-control form-control-custom filter-highlight text-center">
                                    <option value="">Todos los años</option>
                                    <?php
                                        $currentYear = date("Y");
                                        for ($i = $currentYear + 1; $i >= $currentYear - 5; $i--) {
                                            $selected = ($i == $currentYear) ? "selected" : "";
                                            echo "<option value='$i' $selected>Gestión $i</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-5 mb-3">
                                <label class="font-weight-bold text-dark small text-uppercase">Búsqueda General:</label>
                                <input type="text" id="custom_search" class="form-control form-control-custom" placeholder="Buscar por tema, unidad, puesto...">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="font-weight-bold text-dark small text-uppercase">Departamento:</label>
                                <select id="filtro_departamento" class="form-control form-control-custom">
                                    <option value="">Todos los departamentos</option>
                                </select>
                            </div>

                            <!-- NUEVA FILA 2: TEMA DE CAPACITACIÓN -->
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold text-primary small text-uppercase"><i class="fa fa-book mr-1"></i> Tema de Capacitación Registrado:</label>
                                <select id="filtro_tema_part" class="form-control form-control-custom text-primary font-weight-bold" style="border-color: #005c97;">
                                    <option value="">Todos los Temas del Filtro Actual</option>
                                </select>
                            </div>
                            
                            <!-- FILA 3 (CON EL NUEVO FILTRO DE MES) -->
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Mes Programado:</label>
                                <select class="form-control form-control-custom" name="filtro_mes" id="filtro_mes">
                                    <option value="">Todos los meses</option>
                                    <!-- Los meses se inyectarán mágicamente con JS -->
                                </select>
                            </div>
                            
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Tipo Acción:</label>
                                <select id="filtro_tipo_accion" class="form-control form-control-custom">
                                    <option value="">Todas las opciones</option>
                                    <option value="Curso">Curso</option>
                                    <option value="Taller">Taller</option>
                                    <option value="Diplomado">Diplomado</option>
                                    <option value="Seminario">Seminario</option>
                                    <option value="Capacitación Interinstitucional">Capacitación Interinstitucional</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Modalidad:</label>
                                <select id="filtro_modalidad" class="form-control form-control-custom">
                                    <option value="">Todas las modalidades</option>
                                    <option value="Presencial">Presencial</option>
                                    <option value="Virtual">Virtual</option>
                                    <option value="Mixta">Mixta</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3 mb-3 mb-md-0">
                                <label class="font-weight-bold text-info small text-uppercase"><i class="fa fa-tasks mr-1"></i> Estado:</label>
                                <select id="filtro_estado" class="form-control form-control-custom font-weight-bold text-dark" style="border-color: #0dcaf0;">
                                    <option value="">Todos los estados</option>
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="Finalizado">Finalizado</option>
                                </select>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- TABS (PESTAÑAS) - AHORA SON CUATRO -->
            <ul class="nav nav-tabs nav-tabs-premium" id="pdpTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="matriz-tab" data-toggle="tab" href="#matriz" role="tab" aria-controls="matriz" aria-selected="true">
                        <i class="fa fa-list-alt mr-2"></i> Matriz Detallada
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="resumen-tab" data-toggle="tab" href="#resumen" role="tab" aria-controls="resumen" aria-selected="false">
                        <i class="fa fa-balance-scale mr-2"></i> Balance de Ejecución
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="participantes-tab" data-toggle="tab" href="#participantes" role="tab" aria-controls="participantes" aria-selected="false">
                        <i class="fa fa-users mr-2"></i> Base de Participantes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="dashboard-tab" data-toggle="tab" href="#dashboard" role="tab" aria-controls="dashboard" aria-selected="false">
                        <i class="fa fa-pie-chart mr-2"></i> Dashboard
                    </a>
                </li>
            </ul>

            <!-- CONTENIDO DE LOS TABS -->
            <div class="tab-content" id="pdpTabContent">
                
                <!-- TABS 1: TABLA ORIGINAL DETALLADA -->
                <div class="tab-pane fade show active" id="matriz" role="tabpanel" aria-labelledby="matriz-tab">
                    <section>
                        <div class="dash-card border-top-0">
                            <div class="dash-card-header bg-white">
                                <h6 class="dash-card-title text-dark"><i class="fa fa-list-alt mr-2 text-primary"></i> Listado de Registro PDP</h6>
                                <div>
                                    <button class="btn btn-outline-info font-weight-bold shadow-sm rounded-pill px-3 mr-2" id="btnImportar"><i class="fa fa-upload mr-2"></i> Importar</button>
                                    <button class="btn btn-outline-success font-weight-bold shadow-sm rounded-pill px-3 mr-2" id="btnExportarExcel"><i class="fa fa-file-excel-o mr-2"></i> Exportar</button>
                                    <button class="btn btn-primary font-weight-bold shadow-sm rounded-pill px-4" onclick="nuevo()"><i class="fa fa-plus-circle mr-2"></i> Nuevo Registro</button>
                                </div>
                            </div>
                            
                            <div class="card-body p-4 bg-white">
                                <div class="row align-items-center mb-3">
                                    <div class="col-12 d-flex align-items-center justify-content-start">
                                        <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                        <select id="custom_limit" class="form-control form-control-custom" style="width: 80px;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                        <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                    </div>
                                </div>

                                <div class="table-wrapper-scroll">
                                    <table id="pdp_data" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th>N°</th>
                                                <th>Año</th>
                                                <th>1. Órgano o Unidad</th>
                                                <th>2. Puesto</th>
                                                <th>3. Nombres Beneficiario</th>
                                                <th>4. Cantidad</th>
                                                <th>5. Materia Formación</th>
                                                <th>6. Nombre Formación</th>
                                                <th>7. Tipo Capacitación</th>
                                                <th>8. Tipo Acción</th>
                                                <th>9. Prioridad</th>
                                                <th>10. Nivel Evaluación</th>
                                                <th>11. Modalidad</th>
                                                <th>12. Oportunidad</th>
                                                <th>Costos Directos</th>
                                                <th>Costos Indirectos</th>
                                                <th>Estado</th>
                                                <th class="text-center text-primary"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_pdp_data">
                                            <tr><td colspan="18" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando base de datos PDP...</td></tr>
                                        </tbody>
                                        <tfoot class="bg-light font-weight-bold">
                                            <tr>
                                                <td colspan="14" class="text-right text-uppercase" style="color: #64748b;">Inversión Total de la Gestión Filtrada:</td>
                                                <td id="lbl_total_dir" class="text-success">S/ 0.00</td>
                                                <td id="lbl_total_ind" class="text-warning">S/ 0.00</td>
                                                <td id="lbl_total_gen" class="text-primary text-center" style="font-size: 1rem;">S/ 0.00</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="custom-pagination-container">
                                    <div class="pagination-info" id="custom_pagination_info">Mostrando 0 al 0 de 0 registros</div>
                                    <div class="pagination-actions">
                                        <button id="btnPagePrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                        <span class="page-number-display" id="custom_page_indicator">Página 1</span>
                                        <button id="btnPageNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TABS 2: BALANCE DE EJECUCIÓN -->
                <div class="tab-pane fade" id="resumen" role="tabpanel" aria-labelledby="resumen-tab">
                    <section class="row">
                        <!-- Lado Izquierdo: Tabla Resumen Agrupada (70%) -->
                        <div class="col-12 col-xl-8 mb-4">
                            <div class="dash-card border-top-0 h-100">
                                <div class="dash-card-header bg-white">
                                    <h6 class="dash-card-title text-dark"><i class="fa fa-building mr-2 text-info"></i> Resumen de Ejecución por Órgano / Unidad</h6>
                                    <button type="button" class="btn btn-outline-success btn-sm font-weight-bold" onclick="exportarBalancePDPCSV()">
                                        <i class="fa fa-file-excel-o mr-1"></i> Exportar Balance
                                    </button>
                                </div>
                                <div class="card-body p-4 bg-white">
                                    <div class="table-wrapper-scroll" style="max-height: 500px;">
                                        <table class="table table-custom w-100" id="tabla_balance_ejecucion">
                                            <thead>
                                                <tr>
                                                    <th style="width: 35%">Órgano / Unidad Funcional</th>
                                                    <th class="text-center">Finalizados</th>
                                                    <th class="text-right">Costo Directo</th>
                                                    <th class="text-right">Costo Indirecto</th>
                                                    <th class="text-center text-warning" style="width: 140px;"><i class="fa fa-pencil"></i> Ajuste (+/-)</th>
                                                    <th class="text-right text-success">Total Ejecutado</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_balance">
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando balance presupuestal...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Lado Derecho: Estado del Presupuesto -->
                        <div class="col-12 col-xl-4 mb-4">
                            <div class="dash-card border-top-0 h-100">
                                <div class="dash-card-header bg-white">
                                    <h6 class="dash-card-title text-dark"><i class="fa fa-bar-chart mr-2 text-primary"></i> Estado del Presupuesto</h6>
                                </div>
                                <div class="card-body p-4 bg-light">
                                    
                                    <div class="widget-card widget-planificado">
                                        <i class="fa fa-calendar-check-o widget-icon text-primary"></i>
                                        <div class="widget-title">Total Planificado (PDP)</div>
                                        <div class="widget-value text-primary" id="kpi_balance_planificado">S/ 0.00</div>
                                        <small class="text-muted">Presupuesto total comprometido</small>
                                    </div>
                                    
                                    <div class="widget-card widget-ejecutado">
                                        <i class="fa fa-check-circle widget-icon text-success"></i>
                                        <div class="widget-title">Total Ejecutado</div>
                                        <div class="widget-value text-success" id="kpi_balance_ejecutado">S/ 0.00</div>
                                        <small class="text-muted">Incluye ajustes manuales</small>
                                    </div>

                                    <div class="widget-card widget-pendiente">
                                        <i class="fa fa-hourglass-half widget-icon text-warning"></i>
                                        <div class="widget-title">Saldo Pendiente</div>
                                        <div class="widget-value text-warning" id="kpi_balance_saldo">S/ 0.00</div>
                                        <small class="text-muted">Presupuesto por ejecutar</small>
                                    </div>

                                    <!-- Barra de Progreso -->
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="small font-weight-bold text-dark">Avance de Ejecución</span>
                                            <span class="small font-weight-bold text-success" id="kpi_texto_avance">0%</span>
                                        </div>
                                        <div class="progress" style="height: 10px; border-radius: 5px;">
                                            <div id="kpi_barra_avance" class="progress-bar bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TABS 3: DASHBOARD EJECUTIVO -->
                <div class="tab-pane fade" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
                    
                    <!-- 1. FILA DE KPIs PRINCIPALES (ENFOCADOS EN RESULTADOS REALES Y PDP) -->
                    <section class="row mb-3">
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-success h-100 shadow-sm border-0" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Asistencias Totales</div>
                                        <div class="widget-value text-success font-weight-bold my-1" style="font-size: 2rem;" id="dash_kpi_capacitados">0</div>
                                        <small class="text-muted">Participantes registrados</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(16,185,129,0.12);color:#10b981;">
                                        <i class="fa fa-users fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-primary h-100 shadow-sm border-0" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Capacitaciones Totales</div>
                                        <div class="widget-value text-primary font-weight-bold my-1" style="font-size: 2rem;" id="dash_kpi_total_cap">0</div>
                                        <small class="text-muted">Acciones según filtros</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(37,99,235,0.12);color:#2563eb;">
                                        <i class="fa fa-book fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-warning h-100 shadow-sm border-0" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Pendientes por Ejecutar</div>
                                        <div class="widget-value text-warning font-weight-bold my-1" style="font-size: 2rem;" id="dash_kpi_pendientes">0</div>
                                        <small class="text-muted">Planificadas / en curso</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(245,158,11,0.14);color:#d97706;">
                                        <i class="fa fa-clock-o fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-info h-100 shadow-sm border-0" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Capacitaciones Finalizadas</div>
                                        <div class="widget-value text-info font-weight-bold my-1" style="font-size: 2rem;" id="dash_kpi_finalizadas">0</div>
                                        <small class="text-info font-weight-bold" id="dash_kpi_tasa_cump">0% de avance</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(6,182,212,0.12);color:#0891b2;">
                                        <i class="fa fa-check-square-o fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 1B. SEGUNDA FILA DE KPIs ESTRATÉGICOS -->
                    <section class="row mb-4">
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm border-0" style="border-left: 4px solid #8b5cf6 !important; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Beneficiarios Planificados</div>
                                        <div class="widget-value font-weight-bold my-1" style="font-size: 1.85rem; color:#7c3aed;" id="dash_kpi_beneficiarios">0</div>
                                        <small class="text-muted">Meta total de cupos</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(124,58,237,0.12);color:#7c3aed;">
                                        <i class="fa fa-graduation-cap fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm border-0" style="border-left: 4px solid #0d9488 !important; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Presupuesto PDP</div>
                                        <div class="widget-value font-weight-bold my-1" style="font-size: 1.65rem; color:#0d9488;" id="dash_kpi_presupuesto">S/ 0.00</div>
                                        <small class="text-muted">Directos + Indirectos</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(13,148,136,0.12);color:#0d9488;">
                                        <i class="fa fa-money fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm border-0" style="border-left: 4px solid #0284c7 !important; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Virtual vs Presencial</div>
                                        <div class="widget-value font-weight-bold my-1" style="font-size: 1.7rem; color:#0284c7;" id="dash_kpi_modalidad">0 / 0</div>
                                        <small class="text-muted">Distribución por modalidad</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(2,132,199,0.12);color:#0284c7;">
                                        <i class="fa fa-laptop fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="widget-card h-100 shadow-sm border-0" style="border-left: 4px solid #db2777 !important; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-muted text-uppercase small font-weight-bold">Unidades Solicitantes</div>
                                        <div class="widget-value font-weight-bold my-1" style="font-size: 1.85rem; color:#db2777;" id="dash_kpi_unidades_pdp">0</div>
                                        <small class="text-muted">Áreas con PDP asignado</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(219,39,119,0.12);color:#db2777;">
                                        <i class="fa fa-building-o fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. GRÁFICO + ELEMENTO INTERACTIVO (BARRAS DE PROGRESO) -->
                    <section class="row mb-4">
                        <div class="col-12 col-xl-5 mb-4 mb-xl-0">
                            <div class="dash-card border-0 shadow-sm h-100">
                                <div class="dash-card-header bg-white border-bottom">
                                    <h6 class="dash-card-title text-dark mb-0 font-weight-bold">
                                        <i class="fa fa-pie-chart mr-2 text-primary"></i> Por Condición Laboral
                                    </h6>
                                </div>
                                <div class="card-body p-4 bg-white d-flex align-items-center justify-content-center">
                                    <div style="position: relative; height: 250px; width: 100%;">
                                        <canvas id="chartCondicion"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7">
                            <div class="dash-card border-0 shadow-sm h-100">
                                <div class="dash-card-header bg-white border-bottom">
                                    <h6 class="dash-card-title text-dark mb-0 font-weight-bold">
                                        <i class="fa fa-trophy mr-2 text-info"></i> Unidades con Mayor Participación
                                    </h6>
                                </div>
                                <div class="card-body p-4 bg-white overflow-auto" style="max-height: 300px;" id="contenedor_unidades_progreso">
                                    <!-- Aquí se inyectarán las barras de progreso dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 3. NUEVO GRÁFICO (GRUPOS) + LISTA DE CARGOS -->
                    <section class="row">
                        <div class="col-12 col-xl-7 mb-4 mb-xl-0">
                            <div class="dash-card border-0 shadow-sm h-100">
                                <div class="dash-card-header bg-white border-bottom">
                                    <h6 class="dash-card-title text-dark mb-0 font-weight-bold">
                                        <i class="fa fa-bar-chart mr-2 text-success"></i> Top Grupos Ocupacionales
                                    </h6>
                                </div>
                                <div class="card-body p-4 bg-white">
                                    <div style="position: relative; height: 280px; width: 100%;">
                                        <canvas id="chartGrupoOcupacional"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-5">
                            <div class="dash-card border-0 shadow-sm h-100">
                                <div class="dash-card-header bg-white border-bottom">
                                    <h6 class="dash-card-title text-dark mb-0 font-weight-bold">
                                        <i class="fa fa-id-badge mr-2 text-warning"></i> Principales Cargos Funcionales
                                    </h6>
                                </div>
                                <div class="card-body p-4 bg-white" id="contenedor_cargos_lista">
                                    <ul class="list-group list-group-flush border-0">
                                        <!-- Aquí se inyectará la lista dinámica -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TABS 4: BASE DE PARTICIPANTES -->
                <div class="tab-pane fade" id="participantes" role="tabpanel" aria-labelledby="participantes-tab">
                    <section>
                        <div class="dash-card border-top-0">
                            <div class="dash-card-header bg-white">
                                <h6 class="dash-card-title text-dark"><i class="fa fa-users mr-2 text-primary"></i> Listado General de Participantes</h6>
                                <div>
                                    <button type="button" class="btn btn-outline-success font-weight-bold shadow-sm rounded-pill px-3 mr-2" id="btnExportarParticipantes" onclick="window.location.href='../../controller/pdp.php?op=exportar_participantes_excel&anio=' + ($('#filtro_anio').val() || 'TODOS')"><i class="fa fa-file-excel-o mr-2"></i> Exportar</button>
                                </div>
                            </div>
                            
                            <div class="card-body p-4 bg-white">
                                <div class="row align-items-center mb-3">
                                    <div class="col-12 col-md-6 d-flex align-items-center justify-content-start mb-3 mb-md-0">
                                        <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                        <select id="custom_limit_part" class="form-control form-control-custom" style="width: 80px;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                        <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                    </div>
                                    <div class="col-12 col-md-6 d-flex justify-content-md-end justify-content-start">
                                        <div class="search-input-group w-100">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-search"></i></span>
                                            </div>
                                            <input type="text" id="custom_search_part" class="form-control" placeholder="Buscar participante...">
                                        </div>
                                    </div>
                                </div>

                                <div class="table-wrapper-scroll">
                                        <table id="participantes_data" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%;">N°</th>
                                                <th style="width: 15%;">Tema</th>
                                                <th style="width: 20%;">Fecha de Programación</th>
                                                <th style="width: 20%;">Nombres y Apellidos</th>
                                                <th style="width: 20%;">Unidad y Departamento</th>
                                                <th style="width: 10%;">Condición Laboral</th>
                                                <th style="width: 10%;">Grupo Ocupacional</th>
                                                <th style="width: 10%;">Cargo Funcional</th>
                                                <th style="width: 5%;">Rol / Participación</th> 
                                                <th style="position: sticky; right: 220px; background-color: #f8f9fa; z-index: 10; box-shadow: -3px 0 5px rgba(0,0,0,0.05);">Sesiones asistidas</th>
                                                <th style="position: sticky; right: 0; background-color: #f8f9fa; z-index: 10; width: 220px; min-width: 220px;">Fechas de asistencia</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_participantes_data">
                                            <tr><td colspan="11" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando base de datos de participantes...</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="custom-pagination-container">
                                    <div class="pagination-info" id="custom_pagination_info_part">Mostrando 0 al 0 de 0 registros</div>
                                    <div class="pagination-actions">
                                        <button id="btnPagePrevPart" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                        <span class="page-number-display" id="custom_page_indicator_part">Página 1</span>
                                        <button id="btnPageNextPart" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </div> <!-- Cierre Tab Content -->
        </div>
        
        <footer class="bg-white border-top py-3 mt-auto text-center w-100">
            <small class="text-muted font-weight-bold">&copy; 2026 Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
        </footer>
    </div>

    <?php require_once("modalmantenimiento.php"); ?>
    <?php require_once("modalcarga.php"); ?>

    <?php require_once("../html/MainJs.php"); ?>
    
    <!-- LIBRERÍAS DE TABLAS Y GRÁFICOS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script type="text/javascript" src="adminmntpdp.js?v=<?php echo filemtime('adminmntpdp.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>