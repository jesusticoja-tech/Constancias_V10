<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#005c97">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="description" content="Consulta de Constancias - Hospital SJL">
    <meta name="author" content="Hospital San Juan de Lurigancho">
    <title>Consulta de Constancias | Hospital SJL</title>

    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
    <link rel="stylesheet" href="../../public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/responsive-global.css'); ?>">
    <link rel="stylesheet" href="../../public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/hsjl-ui.css'); ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #005c97 0%, #363795 100%);
            padding: calc(2.25rem + env(safe-area-inset-top, 0px)) 1rem 3.5rem 1rem;
        }
        
        @media (min-width: 768px) {
            .hero-section { padding: calc(3.5rem + env(safe-area-inset-top, 0px)) 0 5.5rem 0; }
        }
        
        .search-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-top: -40px; 
            padding: 1.5rem;
            position: relative;
            z-index: 10;
        }

        @media (min-width: 768px) {
            .search-card { margin-top: -60px; padding: 2.5rem; }
        }

        .img-certificado {
            border: 5px solid #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border-radius: 10px;
            transition: transform 0.3s ease;
            max-width: 100%;
            height: auto;
        }
        
        .img-certificado:hover { transform: scale(1.02); }

        .table-card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: none;
            background: #fff;
        }

        /* ==========================================
           TABLA NATIVA PREMIUM Y LIMPIA
           ========================================== */
        .table-custom-wrapper {
            width: 100%;
            max-height: 500px;
            overflow-x: auto;
            overflow-y: auto;
            border: 1px solid #eef2f6;
            border-radius: 10px;
        }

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
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            padding: 16px 20px;
            border-bottom: 2px solid #e2e8f0;
            border-top: none;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.2s;
        }

        .table-custom thead th:hover {
            background-color: #f1f5f9;
        }

        .table-custom tbody td {
            padding: 14px 20px;
            vertical-align: middle;
            font-size: 0.875rem;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tbody tr:hover td {
            background-color: #f8fafc !important;
        }

        /* Buscador General Estilizado */
        .search-input-group { 
            border: 1.5px solid #e2e8f0; 
            border-radius: 8px; 
            transition: all 0.2s ease; 
            background: #fff; 
            padding: 2px 4px;
        }
        .search-input-group .input-group-text { background: transparent; border: none; color: #64748b; font-size: 1rem; }
        .search-input-group .form-control { border: none; box-shadow: none; background: transparent; font-size: 0.9rem; font-weight: 500;}
        .search-input-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 4px rgba(0, 92, 151, 0.1); }

        /* Controles de Paginación */
        .custom-pagination-container { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-top: 1.25rem; margin-top: 0.5rem; }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #005c97; padding: 6px 16px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; margin-left: 5px; cursor: pointer; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; border-color: #005c97; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; }
        .page-number-display { display: inline-block; padding: 6px 14px; font-size: 0.85rem; font-weight: 700; color: #1e293b; }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 hsjl-public">

    <section class="hero-section text-white text-center position-relative">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-center align-items-center mb-3 mb-md-4">
                <div class="bg-white rounded-circle p-2 shadow-sm mr-md-3 mb-3 mb-md-0 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                    <img src="../../public/img/logo.png" alt="Logo Hospital" style="width: 50px; height: 50px; object-fit: contain;">
                </div>
                <h1 class="h3 h2-md font-weight-bold mb-0">Hospital San Juan de Lurigancho</h1>
            </div>
            <p class="lead mb-0 text-light px-3">Sistema de Verificación y Consulta de Constancias Digitales</p>
        </div>
    </section>

    <section class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="search-card">
                    <h5 class="text-center text-dark font-weight-bold mb-3 mb-md-4">Ingrese su DNI para consultar</h5>
                    <!-- Contexto oculto -->
                    <input type="hidden" id="context_tip_doc" value="Constancia">
                    <div class="input-group input-group-lg shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-right-0 border-0"><i class="fa fa-id-card-o text-muted"></i></span>
                        </div>
                        <input type="text" id="pers_dni" name="pers_dni" inputmode="numeric" autocomplete="off" class="form-control border-left-0 border-0 bg-light" placeholder="Digite su número de documento" maxlength="12">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-3 px-md-4 font-weight-bold border-0" id="btnconsultar">
                                <i class="fa fa-search mr-1 mr-md-2"></i> <span class="d-none d-sm-inline">Consultar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-4 py-md-5 flex-grow-1">
        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0 order-2 order-lg-1 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px; border-top: 4px solid #005c97 !important;">
                    <div class="card-body p-4">
                        <h6 class="text-primary text-uppercase font-weight-bold mb-3">
                            <i class="fa fa-shield mr-2"></i> Verificación de Identidad
                        </h6>
                        <div id="panel_info_servidor">
                            <p class="text-muted small mb-3">
                                Para proteger su información personal, la consulta requiere validar su <strong>DNI</strong> junto con el <strong>correo electrónico</strong> registrado en Recursos Humanos.
                            </p>
                            <ul class="list-unstyled small text-secondary mb-0">
                                <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Paso 1: Ingrese su número de DNI.</li>
                                <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Paso 2: Confirme su correo institucional o personal registrado.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> Paso 3: Descargue sus constancias o certificados en PDF.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <button class="btn btn-outline-primary btn-block shadow-sm rounded-pill font-weight-bold" data-toggle="modal" data-target="#infoModal">
                    <i class="fa fa-info-circle mr-2"></i> ¿Necesitas ayuda?
                </button>
            </div>
            
            <div class="col-lg-8 order-1 order-lg-2">
                <div class="card table-card h-100 p-2">
                    <div class="card-header bg-white border-bottom-0 pt-3 pb-2 px-3 px-md-4">
                        <h5 class="text-primary font-weight-bold mb-1" id="lbldatos">
                            <i class="fa fa-list-alt mr-2"></i> Listado de Constancias
                        </h5>
                        <p class="text-muted small mb-0">Resultados emitidos por el Equipo de Gestión de la Capacitación y Rendimiento (URH).</p>
                    </div>
                    
                    <div class="card-body px-3 px-md-4 pt-3 pb-4">
                        
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                            <div class="d-flex align-items-center mb-3 mb-md-0">
                                <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                <select id="custom_limit" class="form-control form-control-sm border-secondary w-auto" style="border-radius: 6px; font-weight: 500;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                </select>
                                <span class="ml-2 text-muted small font-weight-bold">registros</span>
                            </div>
                            
                            <div class="d-flex align-items-center justify-content-md-end w-100" style="max-width: 350px;">
                                <div class="input-group search-input-group w-100">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    </div>
                                    <!-- Buscador Principal y Único -->
                                    <input type="text" id="custom_search" class="form-control shadow-none" placeholder="Buscar por tema, tipo o año...">
                                </div>
                            </div>
                        </div>

                        <div class="table-custom-wrapper shadow-sm">
                            <table id="tema_data_custom" class="table table-custom table-sticky-actions w-100">
                                <thead>
                                    <tr>
                                        <!-- Se agregan data-colindex para que el JS sepa qué columna ordenar al dar clic -->
                                        <th data-colindex="0">Tema <i class="fa fa-sort text-muted ml-1 opacity-50"></i></th>
                                        <th data-colindex="1">Tipo <i class="fa fa-sort text-muted ml-1 opacity-50"></i></th>
                                        <th data-colindex="2" class="text-center">Año <i class="fa fa-sort text-muted ml-1 opacity-50"></i></th>
                                        <th class="text-center text-primary" style="cursor: default;"><i class="fa fa-download mr-1"></i> Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_tema_data">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="fa fa-id-card-o fa-3x mb-3 d-block opacity-25 text-primary"></i>
                                            <span class="font-weight-medium">Ingrese su DNI en la parte superior para consultar.</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="custom-pagination-container">
                            <div class="pagination-info" id="custom_pagination_info">Esperando consulta...</div>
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
    </section>

    <!-- Modal de Ayuda -->
    <div class="modal fade" id="infoModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="infoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0" id="infoModalLabel">
                        <i class="fa fa-info-circle mr-2"></i> Guía de Consulta
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-dark">
                    <div class="form-section-title">
                        <i class="fa fa-list-ol mr-2"></i> 1. Pasos para Consultar y Descargar
                    </div>
                    <ol class="pl-3 mb-3 small text-secondary">
                        <li class="mb-2">Ingrese su número de <strong>DNI</strong> (8 dígitos) o <strong>Carnet de Extranjería</strong> y presione <strong>Consultar</strong>.</li>
                        <li class="mb-2">Valide su correo electrónico registrado e ingrese el código temporal enviado a su bandeja.</li>
                        <li class="mb-2">Verifique sus capacitaciones registradas y utilice el buscador para filtrar por tema, tipo o año.</li>
                        <li class="mb-0">Haga clic en <strong>Ver PDF</strong> en la columna de acción para visualizar o descargar su documento digital.</li>
                    </ol>
                    <div class="form-section-title">
                        <i class="fa fa-building-o mr-2"></i> 2. Soporte Institucional
                    </div>
                    <div class="alert alert-light border mb-0 small text-muted">
                        <i class="fa fa-info-circle mr-1 text-primary"></i> Si no figura en el sistema o detecta algún dato incorrecto, comuníquese con el <strong>Equipo de Gestión de la Capacitación y Rendimiento (URH)</strong>.
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-primary font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-check mr-2"></i> Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div style="display: none; visibility: hidden; position: absolute; left: -9999px;">
        <canvas id="canvasD" width="1123" height="794"></canvas>
        <canvas id="canvasP" width="1123" height="794"></canvas>
    </div>

    <footer class="bg-white border-top py-3 mt-auto w-100">
        <div class="container text-center">
            <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
            <span class="mx-2 text-muted">|</span>
            <a href="../../index.php" class="small font-weight-bold text-primary">Acceso al Sistema</a>
        </div>
    </footer>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script type="text/javascript" src="../../public/js/pdf-canvas-helper.js?v=<?php echo filemtime('../../public/js/pdf-canvas-helper.js'); ?>"></script>
    <script type="text/javascript" src="consulta.js?v=<?php echo filemtime('consulta.js'); ?>"></script>
</body>
</html>