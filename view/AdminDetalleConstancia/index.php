<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Emisión de Constancias y Certificados | Hospital SJL</title>

    <!-- Fabric.js para renderizar la plantilla JSON en segundo plano -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <!-- SheetJS para lectura de Excel en el navegador (Evaluación / Certificación) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <!-- QRious para generar códigos QR PNG nítidos -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; overflow-x: hidden; color: #334155; }
        .br-mainpanel { padding: 20px 0 0 0; }
        
        .dash-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); margin-bottom: 1.5rem; overflow: hidden; }
        .dash-card-header { padding: 0.95rem 1.4rem; border-bottom: 1px solid #f1f5f9; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; }
        .dash-card-title { font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.45px; margin: 0; color: #0f172a; display: inline-flex; align-items: center; }

        /* Badge de paso uniforme (Institucional) */
        .step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background-color: #e8f2fa;
            color: #005c97;
            font-size: 0.8rem;
            font-weight: 800;
            margin-right: 10px;
            flex-shrink: 0;
        }

        /* Botones UI coherentes (solo primario institucional, neutro y peligro sutil) */
        .btn-ui-primary {
            background-color: #005c97;
            border: 1px solid #005c97;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 8px;
            transition: all 0.18s ease;
        }
        .btn-ui-primary:hover:not(:disabled) {
            background-color: #004878;
            border-color: #004878;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 92, 151, 0.18);
        }
        .btn-ui-primary:disabled { opacity: 0.55; cursor: not-allowed; }

        .btn-ui-soft {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #005c97;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 8px;
            transition: all 0.18s ease;
        }
        .btn-ui-soft:hover:not(:disabled) {
            background-color: #005c97;
            border-color: #005c97;
            color: #ffffff;
        }
        .btn-ui-soft:disabled {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-ui-secondary {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 8px;
            transition: all 0.18s ease;
        }
        .btn-ui-secondary:hover:not(:disabled) {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }
        .btn-ui-secondary i { color: #005c97; }

        .btn-ui-danger-ghost {
            background-color: #ffffff;
            border: 1px solid #fecaca;
            color: #dc2626;
            font-weight: 600;
            font-size: 0.8rem;
            border-radius: 8px;
            transition: all 0.18s ease;
        }
        .btn-ui-danger-ghost:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .badge-year-pill {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 6px;
        }
        
        .filter-label { font-weight: 700; color: #475569; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.35px; margin-bottom: 0.35rem; display: block; }
        .form-control-custom { border: 1px solid #cbd5e1; border-radius: 8px; padding: 0.375rem 0.75rem; transition: all 0.2s; height: 38px; font-size: 0.85rem; color: #1e293b; }
        .form-control-custom:focus { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); outline: none; }
        
        .select2-container { width: 100% !important; max-width: 100%; }
        .select2-container--default .select2-selection--single { border: 1px solid #cbd5e1; border-radius: 8px; height: 40px !important; display: flex; align-items: center; position: relative; background-color: #ffffff; transition: border-color 0.2s, box-shadow 0.2s; }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); }
        .select2-container--default .select2-selection--single .select2-selection__rendered { display: block !important; width: 100%; padding-left: 12px; padding-right: 44px !important; color: #1e293b; font-size: 0.85rem; white-space: nowrap !important; overflow: hidden !important; text-overflow: ellipsis !important; line-height: 38px !important; }
        .select2-container--default .select2-selection--single .select2-selection__clear { position: absolute; right: 26px; top: 50%; transform: translateY(-50%); margin: 0 !important; color: #94a3b8; font-size: 1rem; font-weight: 700; z-index: 2; padding: 0 4px; }
        .select2-container--default .select2-selection--single .select2-selection__clear:hover { color: #dc2626; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px !important; right: 6px !important; }
        .select2-dropdown { max-width: 95vw !important; border-color: #cbd5e1; border-radius: 8px; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); }

        #select2-year_id-container { font-weight: 700 !important; color: #0f172a !important; }
        #select2-tem_id-container { font-weight: 600 !important; color: #005c97 !important; }

        /* ==========================================================
           WIDGETS UNIFORMES DE FICHA TÉCNICA (SIN ARCOÍRIS)
           ========================================================== */
        .widget-new {
            background: #ffffff;
            border-radius: 10px;
            padding: 15px 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .widget-new:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .widget-new .title { font-size: 0.68rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px; z-index: 2; letter-spacing: 0.45px; line-height: 1.25; }
        
        .widget-new .value { 
            font-size: 0.98rem; 
            font-weight: 700; 
            line-height: 1.35; 
            margin-bottom: 6px; 
            z-index: 2; 
            white-space: normal; 
            word-break: break-word;
            display: block; 
            width: 100%; 
            color: #0f172a;
        }
        .widget-new.widget-highlight .value { color: #005c97; }

        .widget-new .subtitle { font-size: 0.66rem; color: #64748b; z-index: 2; font-weight: 700; text-transform: uppercase; letter-spacing: 0.35px; }
        
        .widget-new .sub-value { 
            font-size: 0.84rem; 
            color: #334155; 
            font-weight: 600; 
            z-index: 2; 
            white-space: normal; 
            word-break: break-word;
            display: block; 
            width: 100%; 
        }
        
        .widget-new .bg-icon { 
            position: absolute; 
            right: 12px; 
            bottom: -8px; 
            font-size: 3.4rem; 
            color: #64748b; 
            z-index: 1; 
            opacity: 0.05;
            pointer-events: none;
        }

        .text-truncate-wrapper { min-width: 0; flex: 1; }

        /* BANNER HERO PRINCIPAL */
        .ficha-hero-banner { background: linear-gradient(135deg, #0f172a 0%, #005c97 100%); border-radius: 10px; color: #ffffff; padding: 1.2rem 1.4rem; position: relative; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 92, 151, 0.14); }
        .ficha-hero-banner::after { content: ''; position: absolute; right: -20px; bottom: -20px; width: 140px; height: 140px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; pointer-events: none; }
        .ficha-badge-pill { background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.24); color: #ffffff; font-weight: 600; font-size: 0.76rem; padding: 5px 12px; border-radius: 20px; letter-spacing: 0.25px; }

        /* TABS SECUNDARIOS (Participantes, Ponentes, Comité) */
        .nav-tabs-secondary {
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 0;
        }
        .nav-tabs-secondary .nav-item { margin-bottom: -1px; }
        .nav-tabs-secondary .nav-link {
            border: none;
            color: #64748b;
            font-weight: 600;
            padding: 11px 18px;
            font-size: 0.88rem;
            transition: all 0.18s;
            border-bottom: 2.5px solid transparent;
            background: transparent;
            cursor: pointer;
        }
        .nav-tabs-secondary .nav-link i { color: #94a3b8; transition: color 0.18s; }
        .nav-tabs-secondary .nav-link:hover {
            color: #005c97;
            border-color: rgba(0, 92, 151, 0.25);
        }
        .nav-tabs-secondary .nav-link:hover i,
        .nav-tabs-secondary .nav-link.active i {
            color: #005c97;
        }
        .nav-tabs-secondary .nav-link.active {
            color: #005c97;
            border-bottom: 2.5px solid #005c97;
            background: transparent;
        }

        /* TABLAS Y EXTRAS */
        .table-wrapper-scroll { border: 1px solid #e2e8f0; border-radius: 10px; max-height: 75vh; overflow-y: auto; overflow-x: auto; background-color: #ffffff; }
        .table-wrapper-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .table-wrapper-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .table-wrapper-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }
        
        .table-custom { margin-bottom: 0; white-space: nowrap; background-color: #ffffff; border-collapse: separate; border-spacing: 0; }
        .table-custom thead th { position: sticky; top: 0; z-index: 10; background-color: #f8fafc; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 0.72rem; letter-spacing: 0.35px; padding: 13px 15px; border-bottom: 1px solid #e2e8f0; border-top: none; }
        .table-custom tbody td { padding: 11px 15px; vertical-align: middle; font-size: 0.84rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .table-custom tbody tr:hover td { background-color: #f8fafc !important; }

        /* Armonizar badges y botones dentro de las tablas */
        .table-custom .badge-info,
        .table-custom .badge-primary,
        .table-custom .badge-success,
        .table-custom .badge-warning {
            background-color: #eff6ff !important;
            color: #005c97 !important;
            border: 1px solid #bfdbfe !important;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }
        .table-custom .btn-outline-info {
            color: #005c97;
            border-color: #cbd5e1;
            background-color: #ffffff;
        }
        .table-custom .btn-outline-info:hover {
            background-color: #005c97;
            border-color: #005c97;
            color: #ffffff;
        }
        .table-custom .btn-outline-primary {
            color: #005c97;
            border-color: #bfdbfe;
            background-color: #eff6ff;
        }
        .table-custom .btn-outline-primary:hover {
            background-color: #005c97;
            border-color: #005c97;
            color: #ffffff;
        }
        .table-custom .btn-outline-danger {
            color: #dc2626;
            border-color: #fecaca;
            background-color: #ffffff;
        }
        .table-custom .btn-outline-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }
        
        @media (min-width: 992px) {
            .table-custom th:last-child, .table-custom td:last-child { position: sticky; right: 0; background-color: #ffffff; border-left: 1px solid #e2e8f0; z-index: 5; }
            .table-custom th:last-child { z-index: 11; background-color: #f8fafc; }
        }

        .search-input-group { border: 1px solid #cbd5e1; border-radius: 8px; transition: all 0.2s ease-in-out; background: #ffffff; display: flex; align-items: center; height: 38px; }
        .search-input-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); }
        .search-input-group .input-group-text { background: transparent; border: none; color: #94a3b8; padding-left: 0.9rem; padding-right: 0.45rem; }
        .search-input-group .form-control { border: none; box-shadow: none; background: transparent; font-size: 0.84rem; height: 100%; padding-left: 0; color: #1e293b; }
        
        .custom-pagination-container { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-top: 1rem; margin-top: 0.5rem; gap: 10px; }
        .pagination-info { font-size: 0.83rem; color: #64748b; font-weight: 500; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 6px 14px; border-radius: 7px; font-size: 0.83rem; font-weight: 600; transition: all 0.18s; margin-left: 5px; cursor: pointer; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; border-color: #005c97; color: #ffffff; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; border-color: #e2e8f0; cursor: not-allowed; }
        .page-number-display { font-size: 0.83rem; color: #475569; font-weight: 600; margin: 0 8px; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <input type="hidden" id="context_tip_doc" value="Constancia">

    <div class="br-mainpanel flex-grow-1 d-flex flex-column">
        <div class="container-fluid px-xl-5 flex-grow-1 mb-5">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="font-weight-bold mb-1" style="color: #0f172a;">Emisión de Constancias y Certificados</h3>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Seleccione una capacitación concluida, gestione sus integrantes o evalúe notas por Excel y emita documentos en PDF.</p>
                </div>
                <?php if ((int)$_SESSION["rol_id"] === 2) { ?>
                <div class="mt-3 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                    <button type="button" id="btnReportePendientes" class="btn btn-ui-secondary px-3 py-2" onclick="abrirReportePendientes()">
                        <i class="fa fa-clipboard mr-1"></i> Pendientes de Emisión
                    </button>
                    <button type="button" id="btnSolicitarFirma" class="btn btn-ui-soft px-3 py-2" onclick="abrirModalFirmas()" disabled>
                        <i class="fa fa-pencil-square-o mr-1"></i> Firmas Digitales y Línea de Tiempo
                    </button>
                    <button type="button" id="btnPublicarConsulta" class="btn btn-ui-primary px-3 py-2" onclick="togglePublicacionConsulta()" disabled>
                        <i class="fa fa-globe mr-1"></i> Publicar en Consulta Externa
                    </button>
                </div>
                <?php } ?>
            </div>
            
            <!-- SECCIÓN 1: SELECCIONAR CAPACITACIÓN -->
            <section>
                <div class="dash-card" style="border-top: 3px solid #005c97;">
                    <div class="dash-card-header bg-white">
                        <h6 class="dash-card-title"><span class="step-badge">1</span> Seleccionar Capacitación</h6>
                    </div>
                    <div class="card-body p-4" style="background-color: #fafbfc;">
                        <div class="row align-items-end">
                            <div class="col-12 col-md-3 col-xl-2 mb-3 mb-xl-0">
                                <label class="filter-label"><i class="fa fa-calendar mr-1 text-muted"></i> Año de Ejecución <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="year_id" id="year_id" data-placeholder="Seleccione el año">
                                    <option label="Seleccione"></option>
                                    <?php
                                        $currentYear = date("Y");
                                        for ($i = $currentYear; $i >= $currentYear - 10; $i--) { echo "<option value='$i'>$i</option>"; }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-4 col-xl-3 mb-3 mb-xl-0">
                                <label class="filter-label">Departamento <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="dep_id" id="dep_id" data-placeholder="Seleccione departamento">
                                    <option label="Seleccione"></option>
                                </select>
                            </div>
                            <div class="col-12 col-md-5 col-xl-5 mb-3 mb-xl-0">
                                <label class="filter-label"><i class="fa fa-check-circle mr-1" style="color: #005c97;"></i> Programa Concluido <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="tem_id" id="tem_id" data-placeholder="Seleccione una capacitación">
                                    <option label="Seleccione"></option>
                                </select>
                            </div>
                            <div class="col-12 col-xl-2 mt-3 mt-xl-0">
                                <button class="btn btn-ui-primary btn-block" id="add_button" onclick="nuevo()" style="height: 40px;">
                                    <i class="fa fa-user-plus mr-1"></i> Añadir Integrante
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN 2: FICHA TÉCNICA DEL PROGRAMA -->
            <section>
                <div class="dash-card">
                    <div class="dash-card-header bg-white">
                        <h6 class="dash-card-title"><span class="step-badge">2</span> Ficha Técnica del Programa</h6>
                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                            <span id="tem_year_badge" class="badge-year-pill">Gestión <span id="tem_year">---</span></span>
                            <button type="button" id="btnToggleFicha" class="btn btn-ui-secondary btn-sm px-3" data-toggle="collapse" data-target="#bodyFichaTecnica" aria-expanded="true">
                                <i class="fa fa-chevron-up mr-1"></i> Ocultar Ficha
                            </button>
                        </div>
                    </div>
                    
                    <div id="bodyFichaTecnica" class="collapse show">
                    <div class="card-body p-3 p-md-4">
                        <div class="ficha-hero-banner mb-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center" style="gap: 10px;">
                                <div class="pr-md-3">
                                    <span class="text-white-50 text-uppercase font-weight-bold" style="font-size: 0.7rem; letter-spacing: 1px;">
                                        <i class="fa fa-bookmark mr-1"></i> Capacitación Seleccionada
                                    </span>
                                    <h4 class="text-white font-weight-bold mb-0 mt-1" id="tem_nom" style="font-size: 1.1rem; line-height: 1.4;">---</h4>
                                </div>
                                <div class="d-flex flex-wrap mt-2 mt-md-0" style="gap: 8px;">
                                    <span class="ficha-badge-pill"><i class="fa fa-file-text-o mr-1"></i> <span id="tip_doc">---</span></span>
                                    <span class="ficha-badge-pill"><i class="fa fa-graduation-cap mr-1"></i> <span id="tem_tip">---</span></span>
                                </div>
                            </div>
                        </div>

                        <div class="row row-sm">
                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <div class="widget-new widget-highlight h-100">
                                    <div class="title">Modalidad de Estudio</div>
                                    <div class="value" id="tem_modal" title="Modalidad">---</div>
                                    <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                                        <div class="text-truncate-wrapper pr-2">
                                            <div class="subtitle">Horas Totales</div>
                                            <div class="sub-value" id="tem_hrs" title="Horas">---</div>
                                        </div>
                                        <div class="text-right text-truncate-wrapper pl-2">
                                            <div class="subtitle">Académicas</div>
                                            <div class="sub-value" id="hrs_aca" title="Académicas">---</div>
                                        </div>
                                    </div>
                                    <i class="fa fa-laptop bg-icon"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <div class="widget-new h-100">
                                    <div class="title">Unidad Organiza</div>
                                    <div class="value" id="uni_id" title="Unidad Organiza">---</div>
                                    <div class="mt-2 pt-2 border-top">
                                        <div class="subtitle">Días de Ejecución</div>
                                        <div class="sub-value" id="tem_ds" title="Días">---</div>
                                    </div>
                                    <i class="fa fa-building-o bg-icon"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <div class="widget-new h-100">
                                    <div class="title">Auspicio Académico</div>
                                    <div class="value" id="ausp_acad" title="Auspicio">---</div>
                                    <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                                        <div class="text-truncate-wrapper pr-2">
                                            <div class="subtitle">Créditos</div>
                                            <div class="sub-value" id="cred_cant" title="Créditos">---</div>
                                        </div>
                                        <div class="text-right text-truncate-wrapper pl-2" style="max-width: 65%;">
                                            <div class="subtitle">Emisión</div>
                                            <div class="sub-value" id="tem_ems" title="Fecha de Emisión">---</div>
                                        </div>
                                    </div>
                                    <i class="fa fa-university bg-icon"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 mb-3 mb-lg-0">
                                <div class="widget-new h-100">
                                    <div class="title">Director de la Institución</div>
                                    <div class="value" id="dir_id" title="Director">---</div>
                                    <div class="mt-2 pt-2 border-top">
                                        <div class="subtitle">Firma Principal</div>
                                    </div>
                                    <i class="fa fa-user-tie bg-icon"></i>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 col-lg-6">
                                <div class="widget-new h-100">
                                    <div class="title">Jefe de Recursos Humanos</div>
                                    <div class="value" id="cord_id" title="Jefe URH">---</div>
                                    <div class="mt-2 pt-2 border-top">
                                        <div class="subtitle">Firma de Validación</div>
                                    </div>
                                    <i class="fa fa-users bg-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </section>

            <!-- ========================================================
                 SECCIÓN 3: BASES DE DATOS ORGANIZADAS POR PESTAÑAS 
                 ======================================================== -->
            <section>
                <!-- Navegación de Pestañas (Tabs) -->
                <ul class="nav nav-tabs nav-tabs-secondary mb-0" id="basesTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="participantes-tab" data-toggle="tab" href="#participantes" role="tab" aria-controls="participantes" aria-selected="true">
                            <i class="fa fa-users mr-2"></i> Base de Participantes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="ponentes-tab" data-toggle="tab" href="#ponentes" role="tab" aria-controls="ponentes" aria-selected="false">
                            <i class="fa fa-microphone mr-2"></i> Base de Ponentes / Expositores
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="comite-tab" data-toggle="tab" href="#comite" role="tab" aria-controls="comite" aria-selected="false">
                            <i class="fa fa-sitemap mr-2"></i> Base de Comité Organizador
                        </a>
                    </li>
                </ul>

                <!-- Contenido de las Pestañas -->
                <div class="tab-content bg-white" style="border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 12px 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);" id="basesTabContent">
                    
                    <!-- PESTAÑA 1: PARTICIPANTES -->
                    <div class="tab-pane fade show active p-0" id="participantes" role="tabpanel" aria-labelledby="participantes-tab">
                        <div class="dash-card border-0 mb-0" style="box-shadow: none;">
                            <div class="dash-card-header bg-white py-3 border-bottom">
                                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                    <h6 class="dash-card-title"><span class="step-badge">3</span> Listado de Participantes</h6>
                                    <span id="badge_estado_firma_curso" class="badge badge-light border text-muted px-2 py-1" style="display:none; font-size:0.74rem;"></span>
                                    <span id="badge_estado_publicacion_curso" class="badge badge-light border text-muted px-2 py-1" style="display:none; font-size:0.74rem;"></span>
                                </div>
                                <button type="button" class="btn btn-ui-danger-ghost btn-sm px-3" onclick="eliminarTodosLosParticipantes();">
                                    <i class="fa fa-trash mr-1"></i> Vaciar Registros
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <div class="row align-items-center mb-4">
                                    <div class="col-12 col-md-auto mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                            <select id="custom_limit" class="form-control form-control-custom" style="width: 78px;">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                            </select>
                                            <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md d-flex flex-wrap justify-content-md-end align-items-center" style="gap: 8px;">
                                        <div class="input-group search-input-group w-100" style="max-width: 280px;">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                                            <input type="text" id="custom_search" class="form-control" placeholder="Buscar participante...">
                                        </div>
                                        <button class="btn btn-ui-primary px-3" id="btnExportarPDFMasivo_Part" style="height: 38px;">
                                            <i class="fa fa-file-pdf-o mr-1"></i> Consolidado PDF
                                        </button>
                                        <button class="btn btn-ui-secondary px-3" id="btnExportarExcel" style="height: 38px;">
                                            <i class="fa fa-file-excel-o mr-1"></i> Exportar
                                        </button>
                                        <button class="btn btn-ui-soft px-3" id="btnEnviarCorreosMasivo" onclick="enviarCorreosMasivos(detDataFiltered, 'Participantes')" style="height: 38px;">
                                            <i class="fa fa-envelope mr-1"></i> Enviar por Correo
                                        </button>
                                    </div>
                                </div>
                                <div class="table-wrapper-scroll">
                                    <table id="detalle_data" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th>Tema</th>
                                                <th>Participación</th>
                                                <th>Tipo</th>
                                                <th>Emisión</th>
                                                <th>Nombres y Apellidos</th>
                                                <th>Unidad</th>
                                                <th>DNI</th>
                                                <th>Condición Laboral</th>
                                                <th>Fechas de Asistencia</th>
                                                <th class="text-center" style="color: #005c97;"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_detalle_data">
                                            <tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-2"></i> Seleccione una capacitación.</td></tr>
                                        </tbody>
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
                    </div>

                    <!-- PESTAÑA 2: PONENTES -->
                    <div class="tab-pane fade p-0" id="ponentes" role="tabpanel" aria-labelledby="ponentes-tab">
                        <div class="dash-card border-0 mb-0" style="box-shadow: none;">
                            <div class="dash-card-header bg-white py-3 border-bottom">
                                <h6 class="dash-card-title"><span class="step-badge">3</span> Listado de Ponentes / Expositores</h6>
                                <button type="button" class="btn btn-ui-danger-ghost btn-sm px-3" onclick="eliminarTodosLosParticipantes();">
                                    <i class="fa fa-trash mr-1"></i> Vaciar Registros
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <div class="row align-items-center mb-4">
                                    <div class="col-12 col-md-auto mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                            <select id="custom_limit_pon" class="form-control form-control-custom" style="width: 78px;">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                            </select>
                                            <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md d-flex flex-wrap justify-content-md-end align-items-center" style="gap: 8px;">
                                        <div class="input-group search-input-group w-100" style="max-width: 280px;">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                                            <input type="text" id="custom_search_pon" class="form-control" placeholder="Buscar ponente...">
                                        </div>
                                        <button class="btn btn-ui-primary px-3" id="btnExportarPDFMasivo_Pon" style="height: 38px;">
                                            <i class="fa fa-file-pdf-o mr-1"></i> Consolidado PDF
                                        </button>
                                        <button class="btn btn-ui-secondary px-3" id="btnExportarExcelPon" style="height: 38px;">
                                            <i class="fa fa-file-excel-o mr-1"></i> Exportar
                                        </button>
                                    </div>
                                </div>
                                <div class="table-wrapper-scroll">
                                    <table id="detalle_data_ponentes" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th>Tema</th>
                                                <th>Participación</th>
                                                <th>Tipo</th>
                                                <th>Emisión</th>
                                                <th>Nombres y Apellidos</th>
                                                <th>Unidad</th>
                                                <th>DNI</th>
                                                <th>Condición Laboral</th>
                                                <th>Fechas de Asistencia</th>
                                                <th class="text-center" style="color: #005c97;"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_detalle_data_ponentes">
                                            <tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-2"></i> Seleccione una capacitación.</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="custom-pagination-container">
                                    <div class="pagination-info" id="custom_pagination_info_pon">Mostrando 0 al 0 de 0 registros</div>
                                    <div class="pagination-actions">
                                        <button id="btnPagePrevPon" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                        <span class="page-number-display" id="custom_page_indicator_pon">Página 1</span>
                                        <button id="btnPageNextPon" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PESTAÑA 3: COMITÉ -->
                    <div class="tab-pane fade p-0" id="comite" role="tabpanel" aria-labelledby="comite-tab">
                        <div class="dash-card border-0 mb-0" style="box-shadow: none;">
                            <div class="dash-card-header bg-white py-3 border-bottom">
                                <h6 class="dash-card-title"><span class="step-badge">3</span> Listado del Comité Organizador</h6>
                                <button type="button" class="btn btn-ui-danger-ghost btn-sm px-3" onclick="eliminarTodosLosParticipantes();">
                                    <i class="fa fa-trash mr-1"></i> Vaciar Registros
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <div class="row align-items-center mb-4">
                                    <div class="col-12 col-md-auto mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                                        <div class="d-flex align-items-center">
                                            <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                            <select id="custom_limit_com" class="form-control form-control-custom" style="width: 78px;">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                            </select>
                                            <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md d-flex flex-wrap justify-content-md-end align-items-center" style="gap: 8px;">
                                        <div class="input-group search-input-group w-100" style="max-width: 280px;">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                                            <input type="text" id="custom_search_com" class="form-control" placeholder="Buscar comité...">
                                        </div>
                                        <button class="btn btn-ui-primary px-3" id="btnExportarPDFMasivo_Com" style="height: 38px;">
                                            <i class="fa fa-file-pdf-o mr-1"></i> Consolidado PDF
                                        </button>
                                        <button class="btn btn-ui-secondary px-3" id="btnExportarExcelCom" style="height: 38px;">
                                            <i class="fa fa-file-excel-o mr-1"></i> Exportar
                                        </button>
                                    </div>
                                </div>
                                <div class="table-wrapper-scroll">
                                    <table id="detalle_data_comite" class="table table-custom w-100">
                                        <thead>
                                            <tr>
                                                <th>Tema</th>
                                                <th>Participación</th>
                                                <th>Tipo</th>
                                                <th>Emisión</th>
                                                <th>Nombres y Apellidos</th>
                                                <th>Unidad</th>
                                                <th>DNI</th>
                                                <th>Condición Laboral</th>
                                                <th>Fechas de Asistencia</th>
                                                <th class="text-center" style="color: #005c97;"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_detalle_data_comite">
                                            <tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-info-circle mr-2"></i> Seleccione una capacitación.</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="custom-pagination-container">
                                    <div class="pagination-info" id="custom_pagination_info_com">Mostrando 0 al 0 de 0 registros</div>
                                    <div class="pagination-actions">
                                        <button id="btnPagePrevCom" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                                        <span class="page-number-display" id="custom_page_indicator_com">Página 1</span>
                                        <button id="btnPageNextCom" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
        
        <footer class="bg-white border-top py-3 mt-auto text-center w-100">
            <small class="text-muted font-weight-bold">&copy; 2026 Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
        </footer>
    </div>

    <div style="display: none; visibility: hidden; position: absolute; left: -9999px;">
        <canvas id="canvasD" width="1123" height="794"></canvas>
        <canvas id="canvasP" width="1123" height="794"></canvas>
    </div>

    <?php require_once("modalmantenimiento.php"); ?>
    <?php if ((int)$_SESSION["rol_id"] === 2) { require_once("modalfirmas.php"); } ?>
    <?php require_once("../html/MainJs.php"); ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.5.0/js/dataTables.select.min.js"></script>
    
    <script type="text/javascript" src="../../public/js/pdf-canvas-helper.js?v=<?php echo filemtime('../../public/js/pdf-canvas-helper.js'); ?>"></script>
    <script type="text/javascript" src="admindetalleconstancia.js?v=<?php echo filemtime('admindetalleconstancia.js'); ?>"></script>

</body>
</html>

<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>