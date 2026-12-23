<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Mi Perfil | Hospital SJL</title>

    <style>
        body { 
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .br-mainpanel { padding: 20px 0 50px 0; }

        /* Tarjeta de Perfil */
        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .dash-card-header {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
        }

        .dash-card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            letter-spacing: 0.3px;
        }

        /* Avatar Placeholder */
        .profile-avatar-wrapper {
            text-align: center;
            padding: 2rem 0 1rem 0;
        }
        
        .profile-avatar {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #005c97 0%, #363795 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 2.5rem;
            box-shadow: 0 8px 15px rgba(0, 92, 151, 0.2);
            margin-bottom: 1rem;
        }

        /* Inputs estilizados (Soft-fill) */
        .input-group-profile {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.2s ease-in-out;
            background-color: #f8fafc;
        }
        
        .input-group-profile .input-group-text {
            background: transparent;
            border: none;
            color: #64748b;
            padding-left: 15px;
            padding-right: 10px;
        }
        
        .input-group-profile .form-control {
            border: none;
            box-shadow: none;
            background: transparent;
            height: 45px;
            font-size: 0.9rem;
            color: #334155;
            font-weight: 500;
        }

        .input-group-profile:focus-within {
            border-color: #005c97;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.15);
        }

        .input-group-profile:focus-within .input-group-text {
            color: #005c97;
        }

        .form-control-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        /* Botón de Acción */
        .btn-update-profile {
            background: linear-gradient(to right, #005c97 0%, #007bb5 100%);
            color: #ffffff;
            border: none;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 10px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 92, 151, 0.2);
            transition: all 0.2s ease;
        }

        .btn-update-profile:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 92, 151, 0.3);
            background: linear-gradient(to right, #004b7c 0%, #005c97 100%);
            color: #ffffff;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-5">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
                <div>
                    <h3 class="text-dark font-weight-bold mb-1">Configuración de Cuenta</h3>
                    <p class="text-muted mb-0">Gestione su información personal y credenciales de acceso al sistema.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-6">
                    
                    <div class="dash-card" style="border-top: 4px solid #005c97 !important;">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-user-circle mr-2 text-primary"></i> Mi Perfil de Usuario</h6>
                        </div>

                        <div class="card-body px-4 px-md-5 pb-5">
                            
                            <div class="profile-avatar-wrapper">
                                <div class="profile-avatar">
                                    <i class="fa fa-user"></i>
                                </div>
                                <h5 class="font-weight-bold text-dark mb-0" id="display_name">Cargando...</h5>
                                <p class="text-muted small text-uppercase font-weight-bold letter-spacing-1">Administrador</p>
                            </div>

                            <hr class="mb-4 opacity-25">

                            <div class="row">
                                <div class="col-12 mb-4">
                                    <label class="form-control-label">Nombres y Apellidos Completos:</label>
                                    <div class="input-group input-group-profile">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-id-card-o"></i></span>
                                        </div>
                                        <input class="form-control" type="text" name="usu_nom" id="usu_nom" placeholder="Ingrese su nombre completo">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label class="form-control-label">Correo Electrónico:</label>
                                    <div class="input-group input-group-profile">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-envelope-o"></i></span>
                                        </div>
                                        <input class="form-control" type="email" name="usu_correo" id="usu_correo" placeholder="correo@hospitalsjl.gob.pe">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-control-label">Contraseña de Acceso:</label>
                                    <div class="input-group input-group-profile">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                        </div>
                                        <input class="form-control" type="password" name="usu_pass" id="usu_pass" placeholder="Dejar vacío para mantener la actual">
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="btn btn-update-profile" id="btnactualizar">
                                    <i class="fa fa-save mr-2"></i> Guardar Cambios
                                </button>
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
    
    <script type="text/javascript" src="usuperfil.js"></script>
    
    <script>
        $(document).ready(function(){
            // Retraso ligero para esperar que usuperfil.js cargue los datos por AJAX
            setTimeout(function(){
                let nombreActual = $('#usu_nom').val();
                if(nombreActual) {
                    $('#display_name').text(nombreActual);
                }
            }, 800);

            // Actualizar dinámicamente el Avatar al escribir
            $('#usu_nom').on('keyup', function() {
                let val = $(this).val();
                $('#display_name').text(val ? val : 'Usuario');
            });
        });
    </script>
</body>
</html>
<?php
  } else {
    /* Si no ha iniciado sesión se redirecciona a la ventana principal */
    header("Location:".Conectar::ruta()."view/404/");
  }
?>