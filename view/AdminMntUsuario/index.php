<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Usuarios del Sistema | Hospital SJL</title>

    <!-- Estilos UI/UX del Dashboard para Tabla Personalizada Premium -->
    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .br-mainpanel { padding: 20px 0 50px 0; }

        /* Estilos generales de tarjetas */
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

        /* --- ESTILOS DE LA TABLA NATIVA PREMIUM --- */
        .table-custom-wrapper {
            width: 100%;
            max-height: 600px; /* Altura máxima con scroll vertical interno */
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
        }

        /* Sticky Header (Cabecera fija arriba) */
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
            padding: 14px 15px;
            border-bottom: 2px solid #cbd5e1;
            border-top: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .table-custom tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            font-size: 0.85rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Sticky Action Column (Columna Acciones fija a la derecha) */
        .table-custom th:last-child, 
        .table-custom td:last-child {
            position: sticky;
            right: 0;
            background-color: #ffffff;
            border-left: 2px solid #e2e8f0;
            z-index: 5;
        }
        .table-custom th:last-child {
            z-index: 11;
            background-color: #f8fafc;
        }

        /* Hover sincronizado incluyendo la columna sticky */
        .table-custom tbody tr:hover td {
            background-color: #f0f7ff !important;
            transition: background-color 0.15s ease;
        }

        /* Controles Superiores de la Tabla */
        .table-top-controls {
            background-color: #ffffff;
            padding-bottom: 1rem;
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
        .form-control-custom { border: 1px solid #cbd5e1; border-radius: 6px; padding: 0.25rem 0.5rem; transition: all 0.2s; }
        .form-control-custom:focus { border-color: #005c97; outline: none;}

        /* Controles Inferiores de Paginación */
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

        /* Corrección Responsive para Modales */
        @media (max-width: 767.98px) {
            .modal-dialog { margin: 0.5rem; max-width: calc(100% - 1rem) !important; }
            .modal-content, .modal-body { width: 100% !important; overflow-x: hidden !important; }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-5">
            
            <!-- Encabezado Principal -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1">Usuarios del Sistema</h3>
                    <p class="text-muted mb-0">Gestión de cuentas y accesos al panel administrativo.</p>
                </div>
            </div>

            <!-- Listado Principal Customizado -->
            <section>
                <div class="dash-card border-top-0" style="border-top: 4px solid #0284c7 !important;">
                    <div class="dash-card-header bg-white py-3">
                        <h6 class="dash-card-title text-dark"><i class="fa fa-users mr-2" style="color: #0284c7;"></i> Directorio de Usuarios</h6>
                        <div class="d-flex flex-wrap" style="gap: 8px;">
                            <button type="button" class="btn btn-outline-info font-weight-bold shadow-sm rounded-pill px-3" onclick="abrirModalSmtp()">
                                <i class="fa fa-envelope mr-1"></i> Configurar Correo (SMTP)
                            </button>
                            <button class="btn btn-primary font-weight-bold shadow-sm rounded-pill px-4" id="add_button" onclick="nuevo()">
                                <i class="fa fa-user-plus mr-2"></i> Añadir Nuevo Usuario
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body p-0"> 
                        <div class="p-4">
                            
                            <!-- Barra de Controles Superiores Dinámicos -->
                            <div class="table-top-controls d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div class="d-flex align-items-center mb-3 mb-md-0">
                                    <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                    <select id="custom_limit" class="form-control form-control-sm form-control-custom w-auto">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                    </select>
                                    <span class="ml-2 text-muted small font-weight-bold">registros</span>
                                </div>
                                
                                <div class="d-flex align-items-center flex-grow-1 justify-content-md-center mx-md-4 mb-3 mb-md-0">
                                    <div class="input-group input-group-sm search-input-group w-100" style="max-width: 400px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-search"></i></span>
                                        </div>
                                        <input type="text" id="custom_search" class="form-control shadow-none" placeholder="Buscar usuario por correo, nombre o rol...">
                                    </div>
                                </div>

                                <div class="mb-3 mb-md-0">
                                    <button class="btn btn-outline-secondary btn-sm font-weight-bold shadow-sm px-3" id="btnExportarExcel" style="border-radius: 6px;">
                                        <i class="fa fa-file-excel-o mr-2"></i> Exportar
                                    </button>
                                </div>
                            </div>

                            <!-- Wrapper de Tabla NATIVA -->
                            <div class="table-custom-wrapper">
                                <table id="usuario_data_custom" class="table table-custom table-sticky-actions w-100">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 5%;">ID</th>
                                            <th style="width: 25%;">Apellidos y Nombres</th>
                                            <th style="width: 10%;">Rol</th>
                                            <!-- NUEVA COLUMNA DE DEPARTAMENTO -->
                                            <th style="width: 20%;">Departamento</th>
                                            <th style="width: 15%;">Correo Electrónico</th>
                                            <th style="width: 15%;">Contraseña</th>
                                            <th class="text-center text-primary" style="width: 10%;"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_usuario_data">
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="fa fa-spinner fa-spin mr-2"></i> Cargando usuarios...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Controles Inferiores / Paginación Nativa -->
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
   
    <?php require_once("modalmantenimiento.php"); ?>

    <!-- MODAL CONFIGURACIÓN SMTP -->
    <div id="modalSmtp" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-envelope mr-2"></i> Configuración de Correo (SMTP)
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-section-title">
                        <i class="fa fa-toggle-on mr-2"></i> 1. Estado del Servicio y Proveedor Rápido
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="smtp_enabled">
                            <label class="custom-control-label font-weight-bold text-dark" for="smtp_enabled">Activar envío real de correos (Constancias, Certificados y OTP)</label>
                        </div>
                        <span id="smtp_status_badge" class="badge badge-secondary px-3 py-1">INACTIVO</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
                        <small class="text-muted font-weight-bold text-uppercase mr-1">Configuración rápida:</small>
                        <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="aplicarPresetSmtp('gmail')">
                            <i class="fa fa-google mr-1"></i> Gmail (587 TLS)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-info font-weight-bold" onclick="aplicarPresetSmtp('outlook')">
                            <i class="fa fa-windows mr-1"></i> Outlook / Office 365 (587 TLS)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="aplicarPresetSmtp('gmail_ssl')">
                            <i class="fa fa-lock mr-1"></i> Gmail (465 SSL)
                        </button>
                    </div>

                    <div class="form-section-title">
                        <i class="fa fa-server mr-2"></i> 2. Servidor y Credenciales SMTP
                    </div>
                    <div class="row row-sm">
                        <div class="col-md-5 col-12 mb-2">
                            <label class="form-control-label form-label-modal">Servidor SMTP: <span class="tx-danger">*</span></label>
                            <input type="text" id="smtp_host" class="form-control form-control-modal" placeholder="smtp.gmail.com o smtp.office365.com">
                        </div>
                        <div class="col-md-3 col-12 mb-2">
                            <label class="form-control-label form-label-modal">Puerto: <span class="tx-danger">*</span></label>
                            <input type="number" id="smtp_port" class="form-control form-control-modal" value="587">
                        </div>
                        <div class="col-md-4 col-12 mb-2">
                            <label class="form-control-label form-label-modal">Seguridad:</label>
                            <select id="smtp_secure" class="form-control form-control-modal">
                                <option value="tls">TLS (Puerto 587 - Recomendado)</option>
                                <option value="ssl">SSL (Puerto 465)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row row-sm">
                        <div class="col-md-6 col-12 mb-2">
                            <label class="form-control-label form-label-modal">Correo Remitente: <span class="tx-danger">*</span></label>
                            <input type="email" id="smtp_user" class="form-control form-control-modal" placeholder="capacitacion@hospitalsjl.gob.pe o @gmail.com">
                        </div>
                        <div class="col-md-6 col-12 mb-2">
                            <label class="form-control-label form-label-modal">Contraseña de Aplicación: <span class="tx-danger">*</span></label>
                            <input type="password" id="smtp_pass" class="form-control form-control-modal" placeholder="Clave de 16 caracteres (sin espacios)">
                            <small id="smtp_pass_hint" class="text-muted d-block mt-1"></small>
                        </div>
                        <div class="col-12 mb-1">
                            <label class="form-control-label form-label-modal">Nombre Institucional del Remitente:</label>
                            <input type="text" id="smtp_from_name" class="form-control form-control-modal" value="Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL">
                        </div>
                    </div>

                    <div class="form-section-title">
                        <i class="fa fa-paper-plane mr-2"></i> 3. Probar Conexión y Formato Institucional
                    </div>
                    <div class="row row-sm align-items-end mb-2">
                        <div class="col-md-8 col-12 mb-2 mb-md-0">
                            <label class="form-control-label form-label-modal">Correo de Destino para Prueba (Opcional):</label>
                            <input type="email" id="smtp_test_email" class="form-control form-control-modal" placeholder="Si lo deja vacío se enviará al mismo correo remitente">
                        </div>
                        <div class="col-md-4 col-12">
                            <button type="button" class="btn btn-outline-primary btn-block font-weight-bold" style="height: 38px; border-radius: 6px;" onclick="probarConfigSmtp()">
                                <i class="fa fa-send mr-1"></i> Probar Envío
                            </button>
                        </div>
                    </div>
                    <div class="alert alert-light border small text-muted mb-0 py-2">
                        <i class="fa fa-info-circle text-primary mr-1"></i>
                        <strong>Gmail:</strong> active la Verificación en 2 pasos en su cuenta Google y genere una <em>Contraseña de aplicación</em> (16 caracteres).
                        <strong>Outlook / Office 365:</strong> habilite <em>Authenticated SMTP</em> o use una contraseña de aplicación de Microsoft.
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-primary font-weight-bold shadow-sm" onclick="guardarConfigSmtp()">
                        <i class="fa fa-save mr-2"></i> Guardar Configuración
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; 2026 Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    
    <!-- Lógica JavaScript -->
    <script type="text/javascript" src="adminmntusuario.js?v=<?php echo filemtime('adminmntusuario.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/jszip.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/xlsx.js"></script>

</body>
</html>

<?php
  } else {
    /* Si no ha iniciado sesión se redirecciona a la ventana principal */
    header("Location:".Conectar::ruta()."view/404/");
  }
?>