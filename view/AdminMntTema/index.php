<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Gestión de Capacitaciones | Hospital SJL</title>

    <!-- Librería DHTMLX Gantt CSS (Versión Premium / Edge) -->
    <link rel="stylesheet" href="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.css" />

    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            overflow-x: hidden;
        }

        .br-mainpanel { padding: 15px 0 40px 0; }

        @media (min-width: 768px) {
            .br-mainpanel { padding: 20px 0 50px 0; }
        }

        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .form-control-custom {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            transition: all 0.2s;
            color: #334155;
            width: 100%;
        }
        .form-control-custom:focus {
            border-color: #005c97;
            box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1);
            outline: none;
        }

        /* --- ESTILOS DEL PANEL DE FILTROS RESPONSIVE --- */
        .filter-panel-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            border-top: 4px solid #005c97;
            padding: 0.85rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filter-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #005c97;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            letter-spacing: 0.3px;
        }
        
        .filter-label i { margin-right: 6px; font-size: 0.85rem; }

        /* --- SELECT 2 RESPONSIVE HACKS --- */
        .select2-container { width: 100% !important; }
        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #334155 !important;
            line-height: normal !important;
            padding-left: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        #filtro_year + .select2-container .select2-selection--single {
            border: 2px solid #005c97 !important;
            background-color: #f8fafc !important;
            height: 40px !important;
        }
        #filtro_year + .select2-container .select2-selection--single .select2-selection__rendered {
            color: #005c97 !important;
            font-weight: 700 !important;
            text-align: center !important;
            width: 100%;
            font-size: 0.95rem;
            padding-right: 20px !important;
        }
        #filtro_year + .select2-container .select2-selection--single .select2-selection__arrow b {
            border-color: #005c97 transparent transparent transparent !important;
            border-width: 6px 5px 0 5px !important;
        }

        #filtro_fase + .select2-container .select2-selection--single {
            border: 2px solid #0dcaf0 !important;
            height: 40px !important;
        }
        #filtro_fase + .select2-container .select2-selection--single .select2-selection__rendered {
            color: #1e293b !important;
            font-weight: 700 !important;
        }

        /* --- TABS PREMIUM RESPONSIVE --- */
        .nav-tabs-premium {
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 20px;
            padding: 0;
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .nav-tabs-premium::-webkit-scrollbar { display: none; }
        
        .nav-tabs-premium .nav-item { 
            margin-bottom: -2px; 
            flex: 0 0 auto;
        }
        .nav-tabs-premium .nav-link {
            border: none;
            color: #64748b;
            font-weight: 600;
            padding: 10px 15px;
            font-size: 0.85rem;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            background: transparent;
            cursor: pointer;
            white-space: nowrap;
        }
        @media (min-width: 768px) {
            .nav-tabs-premium .nav-link {
                padding: 12px 20px;
                font-size: 0.95rem;
            }
        }
        .nav-tabs-premium .nav-link:hover {
            color: #005c97;
            border-color: rgba(0, 92, 151, 0.3);
        }
        .nav-tabs-premium .nav-link.active {
            color: #005c97;
            border-bottom: 3px solid #005c97;
            background: transparent;
        }

        /* --- TABLA NATIVA RESPONSIVE --- */
        .table-custom-wrapper {
            width: 100%;
            max-height: 600px;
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

        .table-custom { 
            margin-bottom: 0; 
            white-space: nowrap; 
            background-color: #ffffff; 
            border-collapse: separate; 
            border-spacing: 0; 
            width: 100%;
        }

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
            padding: 12px 14px;
            border-bottom: 2px solid #cbd5e1;
            border-top: none;
        }
        .table-custom tbody td {
            padding: 10px 14px;
            vertical-align: middle;
            font-size: 0.85rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-custom th:last-child, 
        .table-custom td:last-child {
            position: sticky;
            right: 0;
            background-color: #ffffff;
            border-left: 2px solid #e2e8f0;
            z-index: 5;
            text-align: center;
        }
        .table-custom th:last-child { z-index: 11; background-color: #f8fafc; }
        .table-custom tbody tr:hover td { background-color: #f0f7ff !important; transition: background-color 0.15s ease; }

        .table-top-controls { background-color: #ffffff; padding-bottom: 1rem; }
        
        /* PAGINACIÓN RESPONSIVE */
        .custom-pagination-container { 
            display: flex; 
            flex-direction: column;
            gap: 12px;
            align-items: center; 
            padding-top: 1rem; 
            margin-top: 0.5rem; 
        }
        @media (min-width: 576px) {
            .custom-pagination-container {
                flex-direction: row;
                justify-content: space-between;
            }
        }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; text-align: center; }
        .pagination-actions { display: flex; align-items: center; justify-content: center; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #005c97; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; cursor: pointer; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; border-color: #005c97; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; }
        .page-number-display { display: inline-block; padding: 6px 10px; font-size: 0.85rem; font-weight: 700; color: #1e293b; }


        /* ========================================================
           MEJORAS PROFESIONALES DEL GANTT (DISEÑO PREMIUM)
           ======================================================== */
        
        /* Botones de Zoom del Gantt */
        .btn-gantt-zoom {
            background-color: #f8fafc;
            color: #475569;
            border-color: #cbd5e1;
            transition: all 0.2s;
            font-size: 0.85rem;
        }
        .btn-gantt-zoom:hover { background-color: #e2e8f0; }
        .btn-gantt-zoom.active {
            background-color: #005c97 !important;
            color: #ffffff !important;
            border-color: #005c97 !important;
        }

        /* Contenedor Principal */
        .gantt-container-custom {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
            overflow: hidden; 
            height: 550px; 
            transition: all 0.3s ease;
            position: relative;
        }
        
        /* Fullscreen con JS */
        .gantt-fullscreen-mode {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: 9999;
            border-radius: 0;
            background-color: #ffffff;
        }

        /* 1. CABECERAS Y GRILLA PRINCIPAL */
        .gantt_grid_head_cell { 
            font-weight: 700 !important; 
            color: #334155 !important; 
            background-color: #f1f5f9 !important;
            font-size: 11px !important; 
            text-transform: uppercase;
            border-right: 1px solid #e2e8f0 !important;
            border-bottom: 2px solid #cbd5e1 !important;
        }
        .gantt_scale_cell {
            font-weight: 700 !important; 
            color: #475569 !important; 
            background-color: #f8fafc !important;
            border-right: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        /* Celdas de datos de la Grilla (Izquierda) */
        .gantt_grid_data .gantt_cell {
            white-space: normal !important;
            word-wrap: break-word !important;
            line-height: 1.4 !important;
            padding: 10px !important;
            display: flex;
            align-items: center;
            border-right: 1px solid #f1f5f9 !important;
            border-bottom: 1px solid #f1f5f9 !important;
            color: #334155;
            font-size: 12px;
        }

        /* Alternancia y Hover de Filas */
        .gantt_row, .gantt_task_row { 
            border-bottom: 1px solid #f1f5f9 !important; 
            transition: background-color 0.2s ease; 
        }
        .gantt_row:hover, .gantt_task_row:hover { 
            background-color: #f0f7ff !important; 
        }

        /* 2. ÁREA DEL CRONOGRAMA (Líneas verticales del calendario) */
        .gantt_task_cell {
            border-right: 1px solid #f8fafc !important; /* Líneas muy suaves */
        }
        .gantt_task_cell.week_end { 
            background-color: #f8fafc; /* Sombreado sutil para fines de semana */
        }

        /* 3. BARRAS DE TAREAS (Los bloques de colores) */
        .gantt_task_line { 
            border-radius: 6px !important; 
            box-shadow: 0 3px 6px rgba(0,0,0,0.12) !important; 
            border: 1px solid rgba(0,0,0,0.05) !important; 
        }
        .gantt_task_progress { 
            border-radius: 6px 0 0 6px; 
            background-color: rgba(255,255,255,0.25) !important; /* Estilo cristalino */
        }
        .gantt_task_content {
            font-size: 11px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            text-shadow: 0px 1px 2px rgba(0,0,0,0.3); 
            text-align: left !important;
            padding-left: 10px !important;
        }
        .gantt_task_text_ext {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-left: 8px;
        }

        /* 4. TOOLTIPS FLOTANTES Y BADGES INTERNOS */
        .gantt_tooltip {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            padding: 12px !important;
            font-family: inherit !important;
            z-index: 10000 !important;
        }
        .gantt-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
            color: white;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .gantt-badge-plan { background-color: #f59e0b; }
        .gantt-badge-conc { background-color: #10b981; }
        .gantt-badge-canc { background-color: #ef4444; }
        .gantt-text-muted { color: #94a3b8; font-size: 10px; }

        /* 5. SCROLLBARS INTERNOS DEL GANTT */
        .gantt_hor_scroll::-webkit-scrollbar, .gantt_ver_scroll::-webkit-scrollbar {
            width: 8px; height: 8px;
        }
        .gantt_hor_scroll::-webkit-scrollbar-track, .gantt_ver_scroll::-webkit-scrollbar-track {
            background: #f8fafc; border-radius: 8px;
        }
        .gantt_hor_scroll::-webkit-scrollbar-thumb, .gantt_ver_scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1; border-radius: 8px; border: 2px solid #f8fafc;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-2 px-sm-3 px-xl-5">
            
            <!-- CABECERA PRINCIPAL -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 border-bottom pb-3 mt-2 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1 h4-md h3-lg">Planificación y Documentación de Capacitaciones</h3>
                    <p class="text-muted mb-0 small">Complete la planificación (Formato 1) y registre los resultados (Formato 2) de los temas aprobados en el PDP.</p>
                </div>
            </div>

            <!-- FILTROS DE BÚSQUEDA AVANZADA (GLOBALES RESPONSIVE) -->
            <div class="dash-card mb-4 border-0 shadow-sm" style="border-radius: 12px;">
                <div class="filter-panel-header cursor-pointer" data-toggle="collapse" data-target="#collapseFiltros" aria-expanded="true">
                    <h6 class="font-weight-bold text-primary mb-0" style="font-size: 0.9rem;">
                        <i class="fa fa-filter mr-2"></i> FILTROS DE BÚSQUEDA AVANZADA
                    </h6>
                    <i class="fa fa-chevron-down text-muted"></i>
                </div>
                
                <div class="collapse show" id="collapseFiltros">
                    <div class="card-body bg-white p-3 p-md-4" style="border-radius: 0 0 12px 12px; border: 1px solid #e2e8f0; border-top: none;">
                        <!-- PRIMERA FILA -->
                        <div class="row">
                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <label class="filter-label"><i class="fa fa-calendar"></i> AÑO DE GESTIÓN:</label>
                                <select id="filtro_year" class="form-control text-center">
                                    <option value="" selected>Todos los años</option>
                                    <?php
                                        $currentYear = date("Y");
                                        for ($i = $currentYear + 1; $i >= 2018; $i--) {
                                            echo "<option value='$i'>Gestión $i</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="col-12 col-lg-6 mb-3">
                                <label class="filter-label"><i class="fa fa-search"></i> BÚSQUEDA GENERAL:</label>
                                <input type="text" id="custom_search" class="form-control form-control-custom" placeholder="Buscar por tema, unidad, puesto...">
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <label class="filter-label"><i class="fa fa-building"></i> DEPARTAMENTO:</label>
                                <select id="filtro_unidad" class="form-control">
                                    <option value="">Todos los departamentos</option>
                                </select>
                            </div>
                        </div>

                        <!-- SEGUNDA FILA -->
                        <div class="row">
                            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                                <label class="filter-label">TIPO CAPACITACIÓN:</label>
                                <select id="filtro_tipo_capa" class="form-control">
                                    <option value="">Todas las opciones</option>
                                    <option value="Formacion">Formación</option>
                                    <option value="Capacitacion">Capacitación</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                                <label class="filter-label">TIPO ACCIÓN:</label>
                                <select id="filtro_tipo_accion" class="form-control">
                                    <option value="">Todas las opciones</option>
                                    <option value="Curso">Curso / Taller</option>
                                    <option value="Diplomado">Diplomado</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0">
                                <label class="filter-label">MODALIDAD:</label>
                                <select id="filtro_modalidad" class="form-control">
                                    <option value="">Todas las modalidades</option>
                                    <option value="Presencial">Presencial</option>
                                    <option value="Virtual">Virtual</option>
                                    <option value="Semipresencial">Semipresencial</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="filter-label"><i class="fa fa-tasks"></i> ESTADO:</label>
                                <select id="filtro_fase" class="form-control">
                                    <option value="">Todos los estados</option>
                                    <option value="PLANIFICADO">Planificado</option>
                                    <option value="CONCLUIDO">Concluido</option>
                                    <option value="CANCELADO">Cancelado</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NAVEGADOR DE PESTAÑAS -->
            <ul class="nav nav-tabs nav-tabs-premium" id="tabVistas" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="grilla-tab" data-toggle="tab" href="#grilla" role="tab" aria-controls="grilla" aria-selected="true">
                        <i class="fa fa-list-alt mr-1 mr-sm-2 text-success"></i> Portafolio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="gantt-tab" data-toggle="tab" href="#gantt" role="tab" aria-controls="gantt" aria-selected="false">
                        <i class="fa fa-sitemap mr-1 mr-sm-2 text-primary"></i> Cronograma Analítico
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="servir-tab" data-toggle="tab" href="#servir" role="tab" aria-controls="servir" aria-selected="false">
                        <i class="fa fa-file-excel-o mr-1 mr-sm-2 text-info"></i> Matriz de Ejecución
                    </a>
                </li>
            </ul>

            <!-- CONTENIDO DE LAS PESTAÑAS -->
            <div class="tab-content" id="tabVistasContent">
                
                <!-- PESTAÑA 1: GRILLA / TABLA -->
                <div class="tab-pane fade show active" id="grilla" role="tabpanel" aria-labelledby="grilla-tab">
                    <div class="dash-card border-0 shadow-sm">
                        <div class="card-body p-0"> 
                            <div class="p-3 p-md-4">
                                
                                <div class="table-top-controls d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center mb-3">
                                    <div class="d-flex align-items-center justify-content-center justify-content-sm-start mb-2 mb-sm-0">
                                        <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                        <select id="custom_limit" class="form-control form-control-custom w-auto" style="padding: 0.25rem 2rem 0.25rem 0.75rem; height: 36px;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                        <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-outline-success font-weight-bold shadow-sm rounded-pill px-3 px-md-4 w-100 w-sm-auto" id="btnExportarExcel">
                                            <i class="fa fa-file-excel-o mr-2"></i> Exportar
                                        </button>
                                    </div>
                                </div>

                                <div class="table-custom-wrapper mt-3">
                                    <table id="tema_data_custom" class="table table-custom">
                                        <thead>
                                            <tr>
                                                <th>Código PDP</th>
                                                <th>Tema / Capacitación</th>
                                                <th>Unidad Orgánica</th>
                                                <th>Modalidad</th>
                                                <th>Fecha Especificas</th>
                                                <th>Horario</th>
                                                <th>Fase / Estado</th>
                                                <th class="text-primary"><i class="fa fa-cogs mr-1"></i> Completar / Editar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_tema_data">
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <i class="fa fa-spinner fa-spin mr-2"></i> Obteniendo portafolio de capacitaciones del PDP...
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
                </div>

                <!-- PESTAÑA 2: DIAGRAMA DE GANTT DHTMLX (REDISEÑO PREMIUM) -->
                <div class="tab-pane fade" id="gantt" role="tabpanel" aria-labelledby="gantt-tab">
                    <div class="dash-card border-0 shadow-sm mb-0">
                        
                        <!-- Header y Toolbar integrados -->
                        <div class="p-3 p-md-4 border-bottom bg-white" style="border-radius: 12px 12px 0 0;">
                            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center">
                                <div class="mb-3 mb-xl-0">
                                    <h5 class="text-dark font-weight-bold mb-1"><i class="fa fa-calendar text-primary mr-2"></i> Cronograma de Ejecución Integrado</h5>
                                    <p class="text-muted mb-0 small">Pasa el cursor sobre las barras coloreadas para ver los <strong>detalles completos</strong>.</p>
                                </div>
                                
                                <!-- Controles y Leyenda en una barra compacta (Bordes y Márgenes Arreglados) -->
                                <div class="d-flex flex-column flex-md-row align-items-md-center">
                                    
                                    <!-- Leyenda Minimalista -->
                                    <div class="d-flex flex-wrap align-items-center bg-light px-3 py-2 rounded border mb-2 mb-md-0 mr-md-3" style="font-size: 0.75rem; gap: 6px;">
                                        <span class="font-weight-bold text-muted text-uppercase mr-1">Leyenda:</span>
                                        <span class="font-weight-bold mr-1" style="color: #f59e0b;"><i class="fa fa-circle mr-1"></i> Planificado</span>
                                        <span class="font-weight-bold mr-1" style="color: #10b981;"><i class="fa fa-circle mr-1"></i> Concluido</span>
                                        <span class="font-weight-bold" style="color: #ef4444;"><i class="fa fa-circle mr-1"></i> Cancelado</span>
                                    </div>
                                    
                                    <!-- Botones de Zoom y Fullscreen -->
                                    <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                        <div class="btn-group shadow-sm" role="group">
                                            <button type="button" class="btn btn-gantt-zoom font-weight-bold px-3" data-mode="Day">Día</button>
                                            <button type="button" class="btn btn-gantt-zoom font-weight-bold px-3" data-mode="Week">Semana</button>
                                            <button type="button" class="btn btn-gantt-zoom font-weight-bold px-3 active" data-mode="Month">Mes</button>
                                        </div>
                                        <button type="button" class="btn btn-primary font-weight-bold shadow-sm" id="btn_fullscreen_gantt">
                                            <i class="fa fa-expand mr-1"></i> Expandir
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CONTENEDOR GANTT -->
                        <div class="p-3 p-md-4 bg-light" style="border-radius: 0 0 12px 12px;">
                            <div class="gantt-container-custom" id="gantt_wrapper">
                                <!-- Botón Flotante para Salir de Pantalla Completa (Oculto por defecto) -->
                                <button class="btn btn-danger font-weight-bold shadow-lg" id="btn_close_fullscreen" style="position: absolute; top: 15px; right: 20px; z-index: 10000; display: none; border-radius: 30px; padding: 8px 20px; cursor: pointer;">
                                    <i class="fa fa-compress mr-2"></i> Cerrar Vista Expandida
                                </button>
                                
                                <div id="gantt_here" style="width: 100%; height: 100%;"></div>
                            </div>
                            
                            <!-- Estado Vacío -->
                            <div id="gantt_empty" class="text-center text-muted py-5 bg-white border rounded shadow-sm" style="display:none; height: 550px;">
                                <div class="d-flex flex-column justify-content-center align-items-center h-100">
                                    <i class="fa fa-calendar-times-o fa-4x mb-3" style="color: #cbd5e1;"></i>
                                    <h5 class="font-weight-bold text-dark">No hay fechas suficientes</h5>
                                    <p class="mb-0 text-muted">Para mostrar el diagrama, asegúrate de que las capacitaciones filtradas tengan fechas de inicio y fin registradas.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- PESTAÑA 3: MATRIZ SERVIR (NUEVA) -->
                <div class="tab-pane fade" id="servir" role="tabpanel" aria-labelledby="servir-tab">
                    <div class="dash-card border-0 shadow-sm">
                        <div class="card-body p-0"> 
                            <div class="p-3 p-md-4">
                                <div class="mb-3 mb-md-4 pb-3 border-bottom">
                                    <h5 class="text-dark font-weight-bold mb-1 h6-sm h5-md"><i class="fa fa-file-text-o text-info mr-2"></i> Reporte Matriz de Ejecución</h5>
                                    <p class="text-muted mb-0 small">Solo se muestran los temas en estado <strong>CONCLUIDO</strong>. Complete la ficha técnica de cada uno antes de generar el Excel oficial.</p>
                                </div>
                                
                                <div class="table-top-controls d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center mb-3">
                                    <div class="d-flex align-items-center justify-content-center justify-content-sm-start mb-2 mb-sm-0">
                                        <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                        <select id="servir_limit" class="form-control form-control-custom w-auto" style="padding: 0.25rem 2rem 0.25rem 0.75rem; height: 36px;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                        </select>
                                        <span class="ml-2 text-muted small font-weight-bold">registros concluidos</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-center">
                                        <button class="btn btn-success font-weight-bold shadow-sm px-3 px-md-4 w-100 w-sm-auto" id="btnExportarServir">
                                            <i class="fa fa-download mr-2"></i> Descargar Matriz de Ejecución
                                        </button>
                                    </div>
                                </div>

                                <div class="table-custom-wrapper mt-3">
                                    <table id="tema_data_servir" class="table table-custom">
                                        <thead>
                                            <tr>
                                                <th>Código PDP</th>
                                                <th>Tema / Capacitación Ejecutada</th>
                                                <th>Departamento</th>
                                                <th>Fecha Realizada</th>
                                                <th>Fase</th>
                                                <th class="text-info"><i class="fa fa-pencil-square-o mr-1"></i> Ficha SERVIR</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_tema_servir">
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    <i class="fa fa-spinner fa-spin mr-2"></i> Procesando capacitaciones concluidas...
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="custom-pagination-container">
                                    <div class="pagination-info" id="servir_pagination_info">
                                        Mostrando 0 al 0 de 0 registros
                                    </div>
                                    <div class="pagination-actions">
                                        <button id="btnServirPagePrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                        <span class="page-number-display" id="servir_page_indicator">Página 1</span>
                                        <button id="btnServirPageNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    
    <?php require_once("modalmantenimiento.php"); ?>
    <?php require_once("modalservir.php"); ?>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; 2026 Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    
    <!-- Librerías DHTMLX Gantt JS -->
    <script src="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.js"></script>
    <script src="https://cdn.dhtmlx.com/gantt/edge/locales/locale_es.js"></script>
    <!-- Plugin de Tooltips (Fichas al pasar el mouse) -->
    <script src="https://cdn.dhtmlx.com/gantt/edge/ext/dhtmlxgantt_tooltip.js"></script>

    <!-- Script principal de la vista -->
    <script type="text/javascript" src="adminmnttema.js?v=<?php echo filemtime('adminmnttema.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>