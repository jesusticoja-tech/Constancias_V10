<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    
    <!-- LIBRERÍA APEXCHARTS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <title>Dashboard Gerencial PDP | Hospital SJL</title>

    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            overflow-x: hidden;
        }

        .br-mainpanel { padding: 12px 0 40px 0; }
        @media (min-width: 768px) { .br-mainpanel { padding: 18px 0 40px 0; } }

        /* Tarjetas Premium Optimizadas */
        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .dash-card:hover { box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08); transform: translateY(-2px); }
        .dash-card-header {
            padding: 0.75rem 1.1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dash-card-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0;
        }
        .dash-card-body { padding: 0.95rem 1.1rem; flex-grow: 1; }

        /* Estilos Panel de Filtros Compacto */
        .filter-panel { background: #ffffff; border-radius: 10px; border-top: 3px solid #005c97; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(15,23,42,0.03); padding: 0.85rem 1.1rem; margin-bottom: 1rem; }
        .filter-label { font-size: 0.68rem; font-weight: 700; color: #005c97; text-transform: uppercase; margin-bottom: 0.25rem; display: flex; align-items: center; letter-spacing: 0.3px; }
        .filter-label i { margin-right: 5px; }
        .form-control-custom { border: 1px solid #cbd5e1; border-radius: 6px; padding: 0.3rem 0.7rem; color: #334155; font-weight: 600; font-size: 0.84rem; width: 100%; height: 36px; }
        .form-control-custom:focus { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); outline: none; }

        /* KPIs Compactos y Ejecutivos */
        .kpi-wrapper { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .kpi-info { display: flex; flex-direction: column; min-width: 0; }
        .kpi-label { font-size: 0.69rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.35px; margin-bottom: 3px; }
        .kpi-value { font-size: 1.55rem; font-weight: 800; color: #0f172a; line-height: 1.05; font-variant-numeric: tabular-nums; }
        .kpi-value-sm { font-size: 1.4rem; }
        .kpi-subtext { font-size: 0.72rem; font-weight: 600; margin-top: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .kpi-icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; color: white; box-shadow: 0 3px 6px rgba(0,0,0,0.08); }
        .kpi-icon-sm { width: 38px; height: 38px; font-size: 1.05rem; }

        .bg-gradient-primary { background: linear-gradient(135deg, #005c97 0%, #363795 100%); }
        .bg-gradient-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .bg-gradient-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .bg-gradient-info { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }

        /* Contenedores ApexCharts */
        .apex-chart-container { width: 100%; }

        @media print {
            /* 1. Configuración de página y colores exactos */
            @page {
                size: A4 portrait;
                margin: 1cm;
            }
            body { 
                background-color: #ffffff; 
            }
            
            /* Forzar al navegador a imprimir fondos y degradados */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* 2. Ocultar el menú, botones y filtros */
            .br-header, .br-sideleft, .filter-panel, button, footer { display: none !important; }
            .br-mainpanel { margin-left: 0 !important; padding: 0 !important; }
            
            /* 3. FORZAR LA GRILLA PARA EL PDF */
            .row {
                display: flex !important;
                flex-wrap: wrap !important;
                margin-bottom: 10px !important;
            }
            /* Bloques de 4 (KPIs) */
            .col-12.col-sm-6.col-xl-3 {
                flex: 0 0 25% !important;
                max-width: 25% !important;
                padding-right: 7px !important; padding-left: 7px !important;
            }
            /* Bloques de 3 */
            .col-12.col-md-4, .col-12.col-xl-4, .col-12.col-lg-4 {
                flex: 0 0 33.333333% !important;
                max-width: 33.333333% !important;
                padding-right: 7px !important; padding-left: 7px !important;
            }
            /* Bloques de 2 (Líneas de tiempo y Documentos) */
            .col-12.col-md-6, .col-12.col-xl-6, .col-12.col-xl-5, .col-12.col-xl-7 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                padding-right: 7px !important; padding-left: 7px !important;
            }
            /* Tarjeta de evolución 8/4 */
            .col-12.col-xl-8 {
                flex: 0 0 66.666667% !important;
                max-width: 66.666667% !important;
                padding-right: 7px !important; padding-left: 7px !important;
            }
            .col-12 {
                padding-right: 7px !important; padding-left: 7px !important;
            }

            /* 4. Optimización de Tarjetas */
            .dash-card { 
                box-shadow: none !important; 
                border: 1px solid #cbd5e1 !important; 
                break-inside: avoid; 
                page-break-inside: avoid; 
                margin-bottom: 5px !important; 
            }
            .dash-card-header { padding: 0.5rem 1rem !important; }
            .dash-card-body { padding: 0.5rem 1rem !important; }
            
            .kpi-value { font-size: 1.5rem !important; }
            .kpi-icon { width: 40px !important; height: 40px !important; font-size: 1.2rem !important; }
            
            h3 { font-size: 1.2rem !important; margin-top: 0 !important; }
            p.text-muted { font-size: 0.8rem !important; }
            .mb-4 { margin-bottom: 10px !important; }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-2 px-sm-3 px-xl-5">
            
            <!-- CABECERA CON BOTONES (COMPACTA) -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom mt-1 mt-sm-0">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0">Dashboard Analítico Global (PDP)</h4>
                    <small class="text-muted">Indicadores de impacto, presupuesto y ejecución en tiempo real.</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                    <button id="btnExportarPersonal" class="btn btn-success btn-sm font-weight-bold rounded-pill shadow-sm px-3">
                        <i class="fa fa-file-excel-o mr-1"></i> Exportar Brechas de Personal
                    </button>
                    <button class="btn btn-outline-danger btn-sm font-weight-bold rounded-pill shadow-sm px-3" onclick="window.print()">
                        <i class="fa fa-file-pdf-o mr-1"></i> Exportar PDF
                    </button>
                    <button class="btn btn-primary btn-sm font-weight-bold rounded-pill shadow-sm px-3" onclick="recargarDashboard()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar Datos
                    </button>
                </div>
            </div>

            <!-- PANEL DE FILTROS TEMPORALES Y DE CONDICIÓN -->
            <div class="filter-panel">
                <div class="row align-items-end">
                    <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                        <label class="filter-label"><i class="fa fa-calendar"></i> Año de Gestión:</label>
                        <select id="filtro_anio" class="form-control form-control-custom text-center" style="border: 2px solid #005c97; color: #005c97;">
                            <option value="TODOS">Histórico Global</option>
                            <?php
                                $currentYear = date("Y");
                                for ($i = $currentYear + 1; $i >= 2020; $i--) {
                                    $selected = ($i == $currentYear) ? "selected" : "";
                                    echo "<option value='$i' $selected>Gestión $i</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3 mb-3 mb-lg-0">
                        <label class="filter-label"><i class="fa fa-pie-chart"></i> Semestre:</label>
                        <select id="filtro_semestre" class="form-control form-control-custom">
                            <option value="TODOS" selected>Todo el Año</option>
                            <option value="1">I Semestre (Ene - Jun)</option>
                            <option value="2">II Semestre (Jul - Dic)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3 mb-3 mb-md-0">
                        <label class="filter-label"><i class="fa fa-clock-o"></i> Mes Específico:</label>
                        <select id="filtro_mes" class="form-control form-control-custom">
                            <option value="TODOS" selected>Todos los Meses</option>
                            <option value="1">Enero</option>
                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <label class="filter-label"><i class="fa fa-id-badge"></i> Condición Laboral:</label>
                        <select id="filtro_condicion" class="form-control form-control-custom">
                            <option value="TODOS" selected>Todas las Condiciones</option>
                            <option value="Nombrado">Nombrado</option>
                            <option value="Contratado a plazo determinado">Contrato a Plazo Determinado</option>
                            <option value="Contratado a plazo indeterminado">Contrato a Plazo Indeterminado</option>
                            <option value="Contratado a Plazo Fijo">Contratado a Plazo Fijo</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- FILA 1: KPIs GLOBALES (4 Columnas Compactas) -->
            <div class="row mb-3">
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="dash-card" style="border-left: 3px solid #2563eb;">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Cursos Planificados</span>
                                    <span class="kpi-value text-dark" id="kpi_total_cursos">0</span>
                                </div>
                                <div class="kpi-icon bg-gradient-primary"><i class="fa fa-book"></i></div>
                            </div>
                            <div class="kpi-subtext text-primary" id="kpi_sub_cursos"><i class="fa fa-bar-chart mr-1"></i> Aprobados en PDP</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
                    <div class="dash-card" style="border-left: 3px solid #10b981;">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Cursos Ejecutados</span>
                                    <span class="kpi-value text-success" id="kpi_ejecutados">0</span>
                                </div>
                                <div class="kpi-icon bg-gradient-success"><i class="fa fa-check-circle"></i></div>
                            </div>
                            <div class="kpi-subtext text-success" id="kpi_sub_ejecutados"><i class="fa fa-line-chart mr-1"></i> 0% de Avance Físico</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
                    <div class="dash-card" style="border-left: 3px solid #f59e0b;">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Cursos Pendientes</span>
                                    <span class="kpi-value text-warning" id="kpi_pendientes">0</span>
                                </div>
                                <div class="kpi-icon bg-gradient-warning"><i class="fa fa-clock-o"></i></div>
                            </div>
                            <div class="kpi-subtext text-warning" id="kpi_sub_pendientes"><i class="fa fa-hourglass-half mr-1"></i> Por ejecutar / En proceso</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="dash-card" style="border-left: 3px solid #0ea5e9;">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Asistencias Totales</span>
                                    <span class="kpi-value text-info" id="kpi_participantes">0</span>
                                </div>
                                <div class="kpi-icon bg-gradient-info"><i class="fa fa-users"></i></div>
                            </div>
                            <div class="kpi-subtext text-info" id="kpi_sub_participantes"><i class="fa fa-building-o mr-1"></i> Registros de asistencias</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 1B: KPIs COMPLEMENTARIOS (HORAS, PARTICIPANTES ÚNICOS, PRESUPUESTO) -->
            <div class="row mb-3">
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <div class="dash-card">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Horas Ejecutadas</span>
                                    <span class="kpi-value kpi-value-sm text-primary" id="kpi_horas_ejecutadas">0 hrs</span>
                                </div>
                                <div class="kpi-icon kpi-icon-sm bg-gradient-primary"><i class="fa fa-graduation-cap"></i></div>
                            </div>
                            <div class="kpi-subtext text-muted" id="kpi_sub_horas"><i class="fa fa-calendar-check-o mr-1"></i> De 0 hrs programadas</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <div class="dash-card">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Participantes Únicos</span>
                                    <span class="kpi-value kpi-value-sm text-success" id="kpi_participantes_unicos">0</span>
                                </div>
                                <div class="kpi-icon kpi-icon-sm bg-gradient-success"><i class="fa fa-user-plus"></i></div>
                            </div>
                            <div class="kpi-subtext text-muted" id="kpi_sub_unicos"><i class="fa fa-id-card-o mr-1"></i> Trabajadores distintos capacitados</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="dash-card">
                        <div class="dash-card-body py-2 px-3">
                            <div class="kpi-wrapper">
                                <div class="kpi-info">
                                    <span class="kpi-label">Inversión Ejecutada</span>
                                    <span class="kpi-value kpi-value-sm text-warning" id="kpi_presupuesto">S/ 0.00</span>
                                </div>
                                <div class="kpi-icon kpi-icon-sm bg-gradient-warning"><i class="fa fa-money"></i></div>
                            </div>
                            <div class="kpi-subtext text-muted" id="kpi_sub_presupuesto"><i class="fa fa-calculator mr-1"></i> Pendiente: S/ 0.00</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 2: MEDIDORES DE CUMPLIMIENTO (COMPACTOS) -->
            <div class="row mb-3">
                <div class="col-12 col-xl-4 mb-3 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block py-2">
                            <h6 class="dash-card-title text-primary"><i class="fa fa-users mr-1"></i> Cobertura de Personal</h6>
                            <small class="text-muted" style="font-size:0.72rem;">Trabajadores capacitados al menos 1 vez</small>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center py-2 px-3">
                            <div id="gaugePersonal" class="w-100 d-flex justify-content-center" style="min-height: 150px;"></div>
                            <div class="d-flex justify-content-center align-items-center w-100 mt-1 py-1 px-2 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="text-right pr-3 border-right w-50">
                                    <h5 class="mb-0 font-weight-bold text-primary" id="lbl_gauge_pers_val">0</h5>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Capacitados</small>
                                </div>
                                <div class="text-left pl-3 w-50">
                                    <h5 class="mb-0 text-dark font-weight-bold" id="lbl_gauge_pers_max">0</h5>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Activos</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4 mb-3 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block py-2">
                            <h6 class="dash-card-title text-success"><i class="fa fa-check-circle mr-1"></i> Ejecución del PDP</h6>
                            <small class="text-muted" style="font-size:0.72rem;">Cursos finalizados vs. programados</small>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center py-2 px-3">
                            <div id="gaugeCursos" class="w-100 d-flex justify-content-center" style="min-height: 150px;"></div>
                            <div class="d-flex justify-content-center align-items-center w-100 mt-1 py-1 px-2 rounded" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="text-right pr-3 border-right w-50">
                                    <h5 class="mb-0 font-weight-bold text-success" id="lbl_gauge_curso_val">0</h5>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Ejecutados</small>
                                </div>
                                <div class="text-left pl-3 w-50">
                                    <h5 class="mb-0 text-dark font-weight-bold" id="lbl_gauge_curso_max">0</h5>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Planificados</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block py-2">
                            <h6 class="dash-card-title text-warning"><i class="fa fa-money mr-1"></i> Inversión Ejecutada</h6>
                            <small class="text-muted" style="font-size:0.72rem;">Ejecución vs. Pendiente por ejecutar</small>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center py-2 px-3">
                            <div id="gaugeInversion" class="w-100 d-flex justify-content-center" style="min-height: 150px;"></div>
                            <div class="d-flex justify-content-center align-items-center w-100 mt-1 py-1 px-2 rounded" style="background-color: #fdfae6; border: 1px solid #fde68a;">
                                <div class="text-right pr-3 border-right w-50" style="border-color: #fde68a !important;">
                                    <h6 class="mb-0 font-weight-bold text-warning" id="lbl_gauge_inv_val">S/ 0</h6>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Ejecutado</small>
                                </div>
                                <div class="text-left pl-3 w-50">
                                    <h6 class="mb-0 text-dark font-weight-bold" id="lbl_gauge_inv_max">S/ 0</h6>
                                    <small class="text-muted font-weight-bold text-uppercase" style="font-size: 0.6rem;">Pendiente</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 3: LÍNEAS DE TIEMPO (ASISTENCIAS Y CURSOS PROGRAMADOS) -->
            <div class="row mb-4">
                <!-- Asistencias (ACTUALIZADO CON SELECT) -->
                <div class="col-12 col-xl-6 mb-4 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center">
                            <h6 class="dash-card-title mb-0"><i class="fa fa-line-chart mr-2 text-info"></i> Evolución de Asistencias por Mes</h6>
                            <select id="filtro_tipo_asistencia" class="form-control form-control-sm" style="width: 180px; font-weight: bold; border-color: #0dcaf0; color: #005c97; height: auto;">
                                <option value="total">Asistencias Totales</option>
                                <option value="unicas">Asistencias Únicas</option>
                            </select>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartAsistenciasMes" class="apex-chart-container" style="min-height: 320px;"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Cursos Programados -->
                <div class="col-12 col-xl-6">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-area-chart mr-2 text-warning"></i> Cursos Programados por Mes</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartCursosMes" class="apex-chart-container" style="min-height: 320px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 4: CONDICIÓN LABORAL Y MODALIDAD -->
            <div class="row mb-4">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-id-badge mr-2 text-success"></i> Asistentes por Condición Laboral (Brecha)</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartCondicion" class="apex-chart-container" style="min-height: 350px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-desktop mr-2 text-info"></i> Cursos por Modalidad</h6>
                        </div>
                        <div class="dash-card-body d-flex align-items-center justify-content-center">
                            <div id="chartModalidad" class="apex-chart-container" style="min-height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 4B: GRUPO OCUPACIONAL (BRECHA) -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-stethoscope mr-2 text-primary"></i> Cobertura por Grupo Ocupacional (Capacitados vs. No Capacitados)</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartGrupoOcupacional" class="apex-chart-container" style="min-height: 340px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 4C: TIPO DE ACCIÓN FORMATIVA Y PRIORIDAD PDP -->
            <div class="row mb-4">
                <div class="col-12 col-xl-6 mb-4 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-tags mr-2 text-primary"></i> Cursos por Tipo de Acción Formativa</h6>
                        </div>
                        <div class="dash-card-body d-flex align-items-center justify-content-center">
                            <div id="chartTipoAccion" class="apex-chart-container" style="min-height: 300px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-flag mr-2 text-danger"></i> Distribución por Prioridad (PDP)</h6>
                        </div>
                        <div class="dash-card-body d-flex align-items-center justify-content-center">
                            <div id="chartPrioridad" class="apex-chart-container" style="min-height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 4D: DISTRIBUCIÓN POR GÉNERO Y NIVELES DE EVALUACIÓN SERVIR -->
            <div class="row mb-4">
                <div class="col-12 col-xl-5 mb-4 mb-xl-0">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-venus-mars mr-2 text-info"></i> Participantes Capacitados por Género</h6>
                        </div>
                        <div class="dash-card-body d-flex align-items-center justify-content-center">
                            <div id="chartSexo" class="apex-chart-container" style="min-height: 300px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-7">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-check-square-o mr-2 text-success"></i> Niveles de Evaluación Aplicados (SERVIR)</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartEvaluaciones" class="apex-chart-container" style="min-height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 4E: TOP 5 CAPACITACIONES CON MAYOR PARTICIPACIÓN -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-trophy mr-2 text-warning"></i> Top 5 Capacitaciones con Mayor Participación</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartTopTemas" class="apex-chart-container" style="min-height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 5: METAS FÍSICAS (SERVIR) -->
            <div class="row mb-4">
                <div class="col-12 mb-2">
                    <h5 class="text-dark font-weight-bold mb-0"><i class="fa fa-bullseye text-danger mr-2"></i> Programación de Meta Física</h5>
                    <small class="text-muted">Indicadores calculados sobre el total del personal activo del hospital.</small>
                </div>
                
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block">
                            <h6 class="dash-card-title text-primary" style="font-size: 0.75rem;">Personal capacitado (Mín. 6 Hrs)</h6>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center pt-0">
                            <div id="chartMeta1" class="apex-chart-container" style="min-height: 200px;"></div>
                            <div class="text-center mt-2 w-100">
                                <small class="text-muted d-block">Valor Esperado: <strong>40%</strong></small>
                                <span class="badge badge-light border mt-1" id="lbl_meta1_frac">0 / 0 Trabajadores</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block">
                            <h6 class="dash-card-title text-info" style="font-size: 0.75rem;">Capacitados por Competencia (Mín. 1 Crédito)</h6>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center pt-0">
                            <div id="chartMeta2" class="apex-chart-container" style="min-height: 200px;"></div>
                            <div class="text-center mt-2 w-100">
                                <small class="text-muted d-block">Valor Esperado: <strong>20%</strong></small>
                                <span class="badge badge-light border mt-1" id="lbl_meta2_frac">0 / 0 Trabajadores</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="dash-card">
                        <div class="dash-card-header text-center d-block">
                            <h6 class="dash-card-title text-warning" style="font-size: 0.75rem;">Personal con Pasantías</h6>
                        </div>
                        <div class="dash-card-body d-flex flex-column align-items-center justify-content-center pt-0">
                            <div id="chartMeta3" class="apex-chart-container" style="min-height: 200px;"></div>
                            <div class="text-center mt-2 w-100">
                                <small class="text-muted d-block">Valor Esperado: <strong>2%</strong></small>
                                <span class="badge badge-light border mt-1" id="lbl_meta3_frac">0 / 0 Trabajadores</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 6: GRÁFICO BRECHA POR DEPARTAMENTO HORIZONTAL -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title text-primary"><i class="fa fa-bar-chart mr-2"></i> Brecha de Capacitación por Departamento (Capacitados vs. No Capacitados)</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartTimeline" class="apex-chart-container" style="min-height: 480px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 7: EMISIÓN DE DOCUMENTOS (CONSTANCIAS Y CERTIFICADOS) -->
            <div class="row mb-4">
                <div class="col-12 col-md-6 mb-4 mb-md-0">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title text-info"><i class="fa fa-file-text-o mr-2"></i> Emisión de Constancias</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartConstancias" class="apex-chart-container" style="min-height: 280px;"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title text-primary"><i class="fa fa-certificate mr-2"></i> Emisión de Certificados</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartCertificados" class="apex-chart-container" style="min-height: 280px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 8: GRÁFICO FINANCIERO Y DEPARTAMENTOS -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-building mr-2 text-warning"></i> Top 10 Departamentos con Mayor Inversión</h6>
                        </div>
                        <div class="dash-card-body">
                            <div id="chartDepartamentos" class="apex-chart-container" style="min-height: 400px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA 8B: TABLA RESUMEN DE CUMPLIMIENTO POR DEPARTAMENTO -->
            <div class="row">
                <div class="col-12">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-table mr-2 text-primary"></i> Resumen de Cumplimiento y Cobertura por Departamento</h6>
                        </div>
                        <div class="dash-card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm align-middle mb-0" id="tabla_resumen_departamentos">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Departamento / Unidad</th>
                                            <th class="text-center">Personal Activo</th>
                                            <th class="text-center">Capacitados</th>
                                            <th style="min-width: 160px;">Cobertura (%)</th>
                                            <th class="text-center">Cursos (Ejec. / Plan.)</th>
                                            <th class="text-right">Inversión Ejecutada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Cargando resumen...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; 2026 Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    
    <script type="text/javascript" src="dashboard.js?v=<?php echo filemtime('dashboard.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>