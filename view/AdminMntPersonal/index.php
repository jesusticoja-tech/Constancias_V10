<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Personal | Hospital SJL</title>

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

        /* TABLA SCROLL Y FIJA */
        .table-wrapper-scroll { border: 1px solid #e2e8f0; border-radius: 10px; max-height: 75vh; overflow-y: auto; overflow-x: auto; box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); background-color: #ffffff; }
        .table-wrapper-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .table-wrapper-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .table-wrapper-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }
        
        .table-custom { margin-bottom: 0; white-space: nowrap; background-color: #ffffff; border-collapse: separate; border-spacing: 0; }
        .table-custom thead th { position: sticky; top: 0; z-index: 10; background-color: #f8fafc; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; padding: 14px 15px; border-bottom: 2px solid #cbd5e1; border-top: none; }
        .table-custom tbody td { padding: 12px 15px; vertical-align: middle; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .table-custom tbody tr:hover td { background-color: #f0f7ff !important; transition: background-color 0.15s ease; }
        
        @media (min-width: 992px) {
            .table-custom th:last-child, .table-custom td:last-child { position: sticky; right: 0; background-color: #ffffff; border-left: 2px solid #e2e8f0; z-index: 5; }
            .table-custom th:last-child { z-index: 11; background-color: #f8fafc; }
        }

        /* Controles Inferiores de Paginación */
        .custom-pagination-container { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-top: 1rem; margin-top: 0.5rem; gap: 10px; }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #005c97; padding: 6px 14px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; border-color: #005c97; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; }
        .page-number-display { display: inline-block; padding: 6px 12px; font-size: 0.85rem; font-weight: 700; color: #1e293b; }

        @media (max-width: 767.98px) {
            .modal-dialog { margin: 0.5rem; max-width: calc(100% - 1rem) !important; }
            .modal-content, .modal-body { width: 100% !important; overflow-x: hidden !important; }
            .modal-body { padding: 1rem !important; }
            .form-control { max-width: 100% !important; width: 100% !important; }
            .select2-container, .select2-container .select2-selection--single, .select2-container--default .select2-selection--single .select2-selection__rendered {
                max-width: 100% !important; width: 100% !important; white-space: normal !important; word-wrap: break-word !important;
            }
        }
        .modal-dialog-scrollable .modal-content { max-height: calc(100vh - 1rem); }

        /* ESTILOS PARA TABS PREMIUM */
        .nav-tabs-premium { border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; }
        .nav-tabs-premium .nav-item { margin-bottom: -2px; }
        .nav-tabs-premium .nav-link { border: none; color: #64748b; font-weight: 600; padding: 12px 20px; font-size: 0.95rem; transition: all 0.2s; border-bottom: 3px solid transparent; background: transparent; }
        .nav-tabs-premium .nav-link:hover { color: #005c97; border-color: rgba(0, 92, 151, 0.3); }
        .nav-tabs-premium .nav-link.active { color: #005c97; border-bottom: 3px solid #005c97; background: transparent; }

        /* MINI DASHBOARD WIDGETS */
        .widget-card { border-radius: 10px; padding: 20px; border: 1px solid #e2e8f0; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); margin-bottom: 15px; position: relative; overflow: hidden; }
        .widget-card::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; border-radius: 10px 0 0 10px; }
        .widget-primary::before { background-color: #3b82f6; }
        .widget-success::before { background-color: #10b981; }
        .widget-warning::before { background-color: #f59e0b; }
        
        .widget-title { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 5px; }
        .widget-value { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0; }
        .widget-icon { position: absolute; right: -10px; bottom: -15px; font-size: 4rem; opacity: 0.05; }

        /* UNIFORMIDAD TOTAL DE SELECT2 EN MODAL */
        #modalmantenimiento .select2-container--default .select2-selection--single {
            height: 40px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 6px !important;
            background-color: #ffffff !important;
            display: flex;
            align-items: center;
        }
        #modalmantenimiento .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #334155 !important;
            font-size: 0.85rem !important;
            padding-left: 12px !important;
            padding-right: 28px !important;
            line-height: 38px !important;
        }
        #modalmantenimiento .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
            right: 6px !important;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 d-flex flex-column">
        <div class="container-fluid px-xl-5 flex-grow-1 mb-5">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1">Directorio del Personal</h3>
                    <p class="text-muted mb-0">Registro y Gestión de Recursos Humanos del Hospital SJL.</p>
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
                        <div class="row align-items-center mb-3">
                            <!-- 1. Búsqueda General (Ocupa 4 columnas) -->
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Búsqueda General:</label>
                                <input type="text" id="custom_search" class="form-control form-control-custom" placeholder="DNI, Nombres, Apellidos...">
                            </div>

                            <!-- Filtro Unidad Orgánica con la lista oficial -->
                            <div class="col-12 col-md-8 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase"><i class="fa fa-sitemap mr-1"></i> Unidad Orgánica:</label>
                                <select id="filtro_unidad_organica" class="form-control form-control-custom" style="border-color: #005c97;">
                                    <option value="">Todas las Unidades Orgánicas</option>
                                    <option value="DEPARTAMENTO DE ANESTESIOLOGIA Y CENTRO QUIRURGICO">DEPARTAMENTO DE ANESTESIOLOGIA Y CENTRO QUIRURGICO</option>
                                    <option value="DEPARTAMENTO DE APOYO AL DIAGNOSTICO">DEPARTAMENTO DE APOYO AL DIAGNOSTICO</option>
                                    <option value="DEPARTAMENTO DE APOYO AL TRATAMIENTO">DEPARTAMENTO DE APOYO AL TRATAMIENTO</option>
                                    <option value="DEPARTAMENTO DE CIRUGIA">DEPARTAMENTO DE CIRUGIA</option>
                                    <option value="DEPARTAMENTO DE EMERGENCIA Y CUIDADOS CRITICOS">DEPARTAMENTO DE EMERGENCIA Y CUIDADOS CRITICOS</option>
                                    <option value="DEPARTAMENTO DE ENFERMERIA">DEPARTAMENTO DE ENFERMERIA</option>
                                    <option value="DEPARTAMENTO DE FARMACIA">DEPARTAMENTO DE FARMACIA</option>
                                    <option value="DEPARTAMENTO DE GINECO-OBSTETRICIA">DEPARTAMENTO DE GINECO-OBSTETRICIA</option>
                                    <option value="DEPARTAMENTO DE MEDICINA">DEPARTAMENTO DE MEDICINA</option>
                                    <option value="DEPARTAMENTO DE PEDIATRIA">DEPARTAMENTO DE PEDIATRIA</option>
                                    <option value="DIRECCION EJECUTIVA">DIRECCION EJECUTIVA</option>
                                    <option value="OFICINA DE ADMINISTRACION">OFICINA DE ADMINISTRACION</option>
                                    <option value="OFICINA DE PLANEAMIENTO ESTRATEGICO">OFICINA DE PLANEAMIENTO ESTRATEGICO</option>
                                    <option value="SERVICIO DE ODONTOESTOMATOLOGIA">SERVICIO DE ODONTOESTOMATOLOGIA</option>
                                    <option value="UNIDAD DE APOYO A LA DOCENCIA E INVESTIGACION">UNIDAD DE APOYO A LA DOCENCIA E INVESTIGACION</option>
                                    <option value="UNIDAD DE ECONOMIA">UNIDAD DE ECONOMIA</option>
                                    <option value="UNIDAD DE EPIDEMIOLOGIA Y SALUD AMBIENTAL">UNIDAD DE EPIDEMIOLOGIA Y SALUD AMBIENTAL</option>
                                    <option value="UNIDAD DE ESTADISTICA E INFORMATICA">UNIDAD DE ESTADISTICA E INFORMATICA</option>
                                    <option value="UNIDAD DE GESTION DE LA CALIDAD">UNIDAD DE GESTION DE LA CALIDAD</option>
                                    <option value="UNIDAD DE LOGISTICA">UNIDAD DE LOGISTICA</option>
                                    <option value="UNIDAD DE RECURSOS HUMANOS">UNIDAD DE RECURSOS HUMANOS</option>
                                    <option value="UNIDAD DE SEGUROS">UNIDAD DE SEGUROS</option>
                                    <option value="UNIDAD DE SERVICIOS GENERALES Y MANTENIMIENTO">UNIDAD DE SERVICIOS GENERALES Y MANTENIMIENTO</option>
                                </select>
                            </div>
                        </div>

                        <div class="row align-items-center">
                            <!-- 2. Régimen Laboral -->
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Régimen Laboral:</label>
                                <select id="filtro_regimen" class="form-control form-control-custom">
                                    <option value="">Todos los regímenes</option>
                                    <option value="1057">D. Leg. N° 1057 (CAS)</option>
                                    <option value="276">D. Leg. Nº 276</option>
                                    <option value="asistenciales">Asistenciales</option>
                                    <option value="carreras especiales">Carreras Especiales</option>
                                </select>
                            </div>

                            <!-- 3. Condición Laboral -->
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Condición Laboral:</label>
                                <select id="filtro_condicion" class="form-control form-control-custom">
                                    <option value="">Todas las condiciones</option>
                                    <option value="nombrado">Nombrado</option>
                                    <option value="indeterminado">Contratado a plazo indeterminado</option>
                                    <option value="determinado">Contratado a plazo determinado</option>
                                    <option value="plazo fijo">Contratado a plazo fijo</option>
                                </select>
                            </div>
                            
                            <!-- 4. Grupo Ocupacional -->
                            <div class="col-12 col-md-4">
                                <label class="font-weight-bold text-dark small text-uppercase">Grupo Ocupacional:</label>
                                <select id="filtro_grupo" class="form-control form-control-custom">
                                    <option value="">Todos los grupos</option>
                                    <option value="profesionales de la salud">Profesionales de la Salud</option>
                                    <option value="profesionales">Profesionales Administrativos</option>
                                    <option value="tecnicos">Técnicos</option>
                                    <option value="auxiliares">Auxiliares</option>
                                    <option value="funcionarios y directivos">Funcionarios y Directivos</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABS (PESTAÑAS) -->
            <ul class="nav nav-tabs nav-tabs-premium" id="personalTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="matriz-tab" data-toggle="tab" href="#matriz" role="tab" aria-controls="matriz" aria-selected="true">
                        <i class="fa fa-users mr-2"></i> Directorio Detallado
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="resumen-tab" data-toggle="tab" href="#resumen" role="tab" aria-controls="resumen" aria-selected="false">
                        <i class="fa fa-pie-chart mr-2"></i> Dashboard Institucional
                    </a>
                </li>
            </ul>

            <!-- CONTENIDO DE LOS TABS -->
            <div class="tab-content" id="personalTabContent">

                <!-- TABS 1: TABLA ORIGINAL DETALLADA -->
                <div class="tab-pane fade show active" id="matriz" role="tabpanel" aria-labelledby="matriz-tab">
                    <section>
                        <div class="dash-card border-top-0">
                            <div class="dash-card-header bg-white py-3">
                                <h6 class="dash-card-title text-dark"><i class="fa fa-list-alt mr-2" style="color: #10b981;"></i> Listado Completo de Servidores Públicos</h6>
                            </div>
                            
                            <div class="card-body p-4 bg-white"> 
                                
                                <!-- CONTROLES SUPERIORES -->
                                <div class="row align-items-center mb-4">
                                    <!-- Izquierda: Selector de Paginación -->
                                    <div class="col-12 col-md-auto mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                            <select id="custom_limit" class="form-control form-control-custom" style="width: 80px;">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                            <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Derecha: Botones de Acción -->
                                    <div class="col-12 col-md d-flex flex-wrap justify-content-md-end justify-content-center align-items-center gap-2">
                                        <button class="btn btn-outline-info font-weight-bold shadow-sm rounded-pill px-3 mr-2 mb-2 mb-sm-0" data-toggle="modal" data-target="#modalcarga">
                                            <i class="fa fa-upload mr-2"></i> Importar Masivo
                                        </button>
                                        <button class="btn btn-outline-success font-weight-bold shadow-sm rounded-pill px-3 mr-2 mb-2 mb-sm-0" id="btnExportarExcel">
                                            <i class="fa fa-file-excel-o mr-2"></i> Exportar Excel
                                        </button>
                                        <button class="btn btn-primary font-weight-bold shadow-sm rounded-pill px-4 mb-2 mb-sm-0" id="add_button" onclick="nuevo()">
                                            <i class="fa fa-user-plus mr-2"></i> Nuevo Registro
                                        </button>
                                    </div>
                                </div>

                                <!-- CONTENEDOR DE LA TABLA -->
                                <div class="table-wrapper-scroll">
                                    <table id="personal_data_custom" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Dni</th>
                                                <th>Nombres y Apellidos</th>
                                                <th>Sexo</th>
                                                <th>F. Nacimiento</th>
                                                <th>Correo</th>
                                                <th>Unidad Orgánica</th>
                                                <th>Régimen Laboral</th>
                                                <th>Condición Laboral</th>
                                                <th>Grupo Ocupacional</th>
                                                <th>Cargo Funcional</th>
                                                <th class="text-center text-warning"><i class="fa fa-star mr-1"></i> Rol Directivo</th>
                                                <th class="text-center text-primary"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_personal_data">
                                            <tr>
                                                <td colspan="13" class="text-center text-muted py-4">
                                                    <i class="fa fa-spinner fa-spin mr-2"></i> Cargando directorio de personal...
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
                    </section>
                </div>

                <!-- TABS 2: DASHBOARD CON GRÁFICOS (RESUMEN) -->
                <div class="tab-pane fade" id="resumen" role="tabpanel" aria-labelledby="resumen-tab">
                    
                    <!-- 1. FILA DE KPIs PRINCIPALES -->
                    <section class="row mb-3">
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-primary h-100 shadow-sm" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Total de Trabajadores</div>
                                        <div class="widget-value text-primary font-weight-bold my-1" id="kpi_total_personal">0</div>
                                        <small class="text-muted">Padrón según filtros</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(37,99,235,0.12);color:#2563eb;">
                                        <i class="fa fa-users fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-success h-100 shadow-sm" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Profesionales de Salud</div>
                                        <div class="widget-value text-success font-weight-bold my-1" id="kpi_prof_salud">0</div>
                                        <small class="text-success font-weight-bold" id="kpi_prof_salud_pct">0% del total</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(16,185,129,0.12);color:#10b981;">
                                        <i class="fa fa-user-md fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card widget-warning h-100 shadow-sm" style="border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Personal CAS (1057)</div>
                                        <div class="widget-value text-warning font-weight-bold my-1" id="kpi_personal_cas">0</div>
                                        <small class="text-warning font-weight-bold" id="kpi_personal_cas_pct">0% del total</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(245,158,11,0.14);color:#d97706;">
                                        <i class="fa fa-file-text-o fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3">
                            <div class="widget-card h-100 shadow-sm" style="border-left: 4px solid #8b5cf6; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="widget-title text-uppercase small font-weight-bold text-muted mb-0">Paridad de Género</div>
                                    <i class="fa fa-venus-mars" style="color:#8b5cf6;"></i>
                                </div>
                                <div class="mt-2 pt-1">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="small font-weight-bold text-dark"><i class="fa fa-female text-danger"></i> <span id="kpi_cnt_mujeres">0</span></span>
                                        <span class="small font-weight-bold text-dark"><i class="fa fa-male text-info"></i> <span id="kpi_cnt_hombres">0</span></span>
                                    </div>
                                    <div class="progress" style="height: 12px; border-radius: 6px;">
                                        <div id="kpi_barra_mujeres" class="progress-bar bg-danger" role="progressbar" style="width: 0%;">0%</div>
                                        <div id="kpi_barra_hombres" class="progress-bar bg-info" role="progressbar" style="width: 0%;">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 1B. SEGUNDA FILA DE KPIs DETALLADOS -->
                    <section class="row mb-4">
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm" style="border-left: 4px solid #0d9488; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Personal Nombrado</div>
                                        <div class="widget-value font-weight-bold my-1" style="color:#0d9488;" id="kpi_personal_nombrado">0</div>
                                        <small class="text-muted">Condición estable</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(13,148,136,0.12);color:#0d9488;">
                                        <i class="fa fa-shield fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm" style="border-left: 4px solid #0284c7; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Indeterminados / Fijos</div>
                                        <div class="widget-value font-weight-bold my-1" style="color:#0284c7;" id="kpi_personal_indet_fijo">0</div>
                                        <small class="text-muted">Plazo indet. y fijo</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(2,132,199,0.12);color:#0284c7;">
                                        <i class="fa fa-id-card-o fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="widget-card h-100 shadow-sm" style="border-left: 4px solid #db2777; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Unidades Orgánicas</div>
                                        <div class="widget-value font-weight-bold my-1" style="color:#db2777;" id="kpi_unidades_activas">0</div>
                                        <small class="text-muted">Áreas con personal activo</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(219,39,119,0.12);color:#db2777;">
                                        <i class="fa fa-sitemap fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="widget-card h-100 shadow-sm" style="border-left: 4px solid #475569; border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="widget-title text-uppercase small font-weight-bold text-muted">Cargos Registrados</div>
                                        <div class="widget-value font-weight-bold my-1" style="color:#334155;" id="kpi_cargos_unicos">0</div>
                                        <small class="text-muted">Especialidades / puestos</small>
                                    </div>
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:44px;height:44px;background:rgba(71,85,105,0.12);color:#475569;">
                                        <i class="fa fa-briefcase fa-lg"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. FILA DE GRÁFICOS -->
                    <section class="row mb-4">
                        <div class="col-12 col-xl-5 mb-4 mb-xl-0">
                            <div class="dash-card border-top-0 h-100">
                                <div class="dash-card-header bg-white">
                                    <h6 class="dash-card-title text-dark"><i class="fa fa-pie-chart mr-2 text-primary"></i> Distribución por Régimen Laboral</h6>
                                </div>
                                <div class="card-body p-4 bg-white d-flex align-items-center justify-content-center">
                                    <div style="position: relative; height: 280px; width: 100%;">
                                        <canvas id="chartRegimen"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7">
                            <div class="dash-card border-top-0 h-100">
                                <div class="dash-card-header bg-white">
                                    <h6 class="dash-card-title text-dark"><i class="fa fa-bar-chart mr-2 text-success"></i> Distribución por Grupo Ocupacional</h6>
                                </div>
                                <div class="card-body p-4 bg-white">
                                    <div style="position: relative; height: 280px; width: 100%;">
                                        <canvas id="chartGrupo"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 3. FILA DE TABLA RESUMEN -->
                    <section class="row">
                        <div class="col-12">
                            <div class="dash-card border-top-0">
                                <div class="dash-card-header bg-white">
                                    <h6 class="dash-card-title text-dark"><i class="fa fa-building mr-2 text-info"></i> Resumen de Ejecución por Unidad Orgánica</h6>
                                    <button type="button" class="btn btn-outline-success btn-sm font-weight-bold" onclick="exportarResumenOrganicoCSV()">
                                        <i class="fa fa-file-excel-o mr-1"></i> Exportar Resumen
                                    </button>
                                </div>
                                <div class="card-body p-0 bg-white">
                                    <div class="table-wrapper-scroll" style="max-height: 400px; border: none; border-radius: 0;">
                                        
                                        <!-- ============================================== -->
                                        <!-- AQUÍ ESTÁN LAS NUEVAS COLUMNAS DE LA TABLA     -->
                                        <!-- ============================================== -->
                                        <table class="table table-custom w-100 m-0" id="tabla_resumen_organico">
                                            <thead>
                                                <tr>
                                                    <th>Órgano / Unidad Funcional</th>
                                                    <th class="text-center text-primary">Total Personal</th>
                                                    <th class="text-center">Nombrado</th>
                                                    <th class="text-center">A Plazo Indeterminado</th>
                                                    <th class="text-center">A Plazo Determinado</th>
                                                    <th class="text-center">A Plazo Fijo</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_resumen_unidades">
                                                <!-- Llenado dinámicamente por JS -->
                                            </tbody>
                                        </table>
                                        <!-- ============================================== -->
                                        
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- AÑADIR CHART.JS -->
    
    <script type="text/javascript" src="adminmntpersonal.js?v=<?php echo filemtime('adminmntpersonal.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>