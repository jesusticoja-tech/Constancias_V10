<?php
  /* Llamando Cadena de Conexion */
  require_once("config/conexion.php");

  if(isset($_POST["enviar"]) and $_POST["enviar"]=="si"){
    require_once("models/Usuario.php");
    /* Inicializando Clase */
    $usuario = new Usuario();
    $usuario->login();
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1e293b">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="description" content="Sistema de Gestión de Capacitaciones - Hospital SJL">
    <meta name="author" content="Hospital San Juan de Lurigancho">
    <title>Acceso al Sistema | Hospital SJL</title>
    
    <!-- Librerías base -->
    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/bracket.css">
    <link rel="stylesheet" href="public/lib/spinkit/spinkit.css">
    <link rel="stylesheet" href="public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/public/css/responsive-global.css'); ?>">
    <link rel="stylesheet" href="public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/public/css/hsjl-ui.css'); ?>">

    <!-- Estilos Formales e Institucionales -->
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #1e293b; /* Fondo Slate sobrio */
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: calc(16px + env(safe-area-inset-top, 0px)) calc(16px + env(safe-area-inset-right, 0px)) calc(16px + env(safe-area-inset-bottom, 0px)) calc(16px + env(safe-area-inset-left, 0px));
        }

        /* Tarjeta Sobria Institucional */
        .login-card {
            background: #ffffff;
            border-radius: 8px;
            border-top: 4px solid #005c97;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 400px;
            padding: clamp(1.4rem, 5vw, 2.25rem) clamp(1.15rem, 5vw, 2rem);
            position: relative;
        }

        /* Header e Identidad */
        .login-brand {
            text-align: center;
            margin-bottom: 1.75rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .login-brand img {
            max-height: 75px;
            width: auto;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        .login-brand h5 {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.2rem;
            font-size: 1.15rem;
            letter-spacing: -0.2px;
        }

        .login-brand span {
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            display: block;
        }

        /* Formulario Estándar Corporativo */
        .form-label-custom {
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-group-formal {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }

        .input-group-formal .input-group-text {
            background-color: #f8fafc;
            border: none;
            color: #64748b;
            padding: 0 14px;
            font-size: 0.95rem;
            border-right: 1px solid #e2e8f0;
        }

        .input-group-formal .form-control {
            border: none;
            box-shadow: none;
            height: 42px;
            font-size: 0.9rem;
            color: #1e293b;
            padding: 0 12px;
            font-weight: 500;
        }

        .input-group-formal .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 400;
        }

        .input-group-formal:focus-within {
            border-color: #005c97;
            box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1);
        }

        /* Botón Sólido Formal */
        .btn-formal {
            background-color: #005c97;
            color: #ffffff;
            border: none;
            height: 44px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-radius: 6px;
            transition: background-color 0.2s ease;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .btn-formal:hover:not(:disabled) {
            background-color: #004b7c;
            color: #ffffff;
        }

        /* Alertas Formales */
        .alert-formal {
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 500;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            margin-bottom: 1.25rem;
            background-color: #fef2f2;
            color: #991b1b;
        }

        /* Capa de Carga */
        .loading-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.92);
            z-index: 100;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            border-radius: 8px;
        }

        /* Footer */
        .login-footer {
            font-size: 0.72rem;
            color: #64748b;
            text-align: center;
            margin-top: 2rem;
            border-top: 1px solid #f1f5f9;
            padding-top: 1.25rem;
            line-height: 1.5;
        }
    </style>
</head>
<body class="login-page">

    <div class="login-card">
        
        <!-- Indicator de Carga -->
        <div id="loading_overlay" class="loading-overlay">
            <div class="sk-circle">
                <div class="sk-circle1 sk-child"></div>
                <div class="sk-circle2 sk-child"></div>
                <div class="sk-circle3 sk-child"></div>
                <div class="sk-circle4 sk-child"></div>
                <div class="sk-circle5 sk-child"></div>
                <div class="sk-circle6 sk-child"></div>
                <div class="sk-circle7 sk-child"></div>
                <div class="sk-circle8 sk-child"></div>
                <div class="sk-circle9 sk-child"></div>
                <div class="sk-circle10 sk-child"></div>
                <div class="sk-circle11 sk-child"></div>
                <div class="sk-circle12 sk-child"></div>
            </div>
            <span class="text-dark small font-weight-bold mt-3 text-uppercase" style="letter-spacing: 0.5px;">Autenticando...</span>
        </div>

        <!-- Identidad Institucional -->
        <div class="login-brand">
            <img src="public/img/logo.png" alt="Hospital San Juan de Lurigancho">
            <h5>Acceso al Sistema</h5>
            <span>CertiWeb &bull; Equipo de Capacitación</span>
        </div>

        <!-- Alertas del Sistema -->
        <?php if (isset($_GET["m"])): ?>
            <div class="alert alert-formal alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle mr-1"></i>
                <span><?php
                    if ($_GET["m"] == "1") echo "Credenciales incorrectas. Verifique usuario y contraseña.";
                    elseif ($_GET["m"] == "3") echo "Demasiados intentos fallidos. Espere unos minutos antes de reintentar.";
                    else echo "Por favor, complete todos los campos obligatorios.";
                ?></span>
                <button type="button" class="close text-dark opacity-50" data-dismiss="alert" aria-label="Close" style="padding: 6px 10px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <!-- Formulario de Acceso -->
        <form action="" method="post" id="login_form">
            
            <div class="form-group mb-3">
                <label class="form-label-custom">Correo Institucional</label>
                <div class="input-group input-group-formal">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                    </div>
                    <input type="email" name="usu_correo" class="form-control" placeholder="usuario@hospitalsjl.gob.pe" required autocomplete="username">
                </div>
            </div>
            
            <div class="form-group mb-4">
                <label class="form-label-custom">Contraseña</label>
                <div class="input-group input-group-formal">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    </div>
                    <input type="password" name="usu_pass" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                </div>
            </div>
            
            <input type="hidden" name="enviar" value="si">
            <button type="submit" id="btn_submit" class="btn btn-formal btn-block">
                Ingresar al Sistema
            </button>
            <div class="text-center mt-3">
                <a href="#" data-toggle="modal" data-target="#modalRecuperar" class="small font-weight-bold text-primary">
                    <i class="fa fa-key mr-1"></i> ¿Olvidaste tu contraseña?
                </a>
            </div>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <p class="small text-muted mb-2">¿Buscas descargar tus constancias o certificados?</p>
            <a href="view/Consulta/" class="btn btn-outline-primary btn-block font-weight-bold" style="border-radius: 6px; font-size: 0.84rem; padding: 10px 12px;">
                <i class="fa fa-certificate mr-1"></i> Consulta de Constancias por DNI
            </a>
        </div>
        
        <div class="login-footer">
            <strong>Hospital San Juan de Lurigancho</strong><br>
            Unidad de Recursos Humanos &copy; <?php echo date("Y"); ?>
        </div>
    </div>

    <!-- Modal Recuperar Contraseña -->
    <div class="modal fade" id="modalRecuperar" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-unlock-alt mr-2"></i> Recuperar Contraseña
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="rec_paso_1">
                        <div class="form-section-title">
                            <i class="fa fa-envelope mr-2"></i> 1. Validación de Correo Institucional
                        </div>
                        <p class="small text-muted mb-3">Ingrese su correo institucional registrado para recibir un código temporal de recuperación.</p>
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Correo Institucional: <span class="tx-danger">*</span></label>
                            <input type="email" id="rec_correo" class="form-control form-control-modal" placeholder="usuario@hospitalsjl.gob.pe">
                        </div>
                    </div>
                    <div id="rec_paso_2" style="display:none;">
                        <div class="form-section-title">
                            <i class="fa fa-shield mr-2"></i> 2. Verificación y Nueva Contraseña
                        </div>
                        <div id="rec_msg_box" class="alert alert-info small py-2 mb-3"></div>
                        <div class="form-group mb-3">
                            <label class="form-control-label form-label-modal">Código de 6 Dígitos: <span class="tx-danger">*</span></label>
                            <input type="text" id="rec_codigo" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" class="form-control form-control-modal text-center font-weight-bold" maxlength="6" placeholder="000000">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Nueva Contraseña (mín. 6 caracteres): <span class="tx-danger">*</span></label>
                            <input type="password" id="rec_nueva_pass" class="form-control form-control-modal" placeholder="Ingrese su nueva contraseña">
                        </div>
                    </div>
                    <div id="rec_error" class="alert alert-danger small py-2 mt-3 mb-0" style="display:none;"></div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="button" id="btn_rec_enviar" class="btn btn-primary font-weight-bold shadow-sm" onclick="solicitarCodigoRecuperacion()">
                        <i class="fa fa-paper-plane mr-2"></i> Enviar Código
                    </button>
                    <button type="button" id="btn_rec_confirmar" class="btn btn-primary font-weight-bold shadow-sm" style="display:none;" onclick="confirmarRestablecerClave()">
                        <i class="fa fa-save mr-2"></i> Restablecer Contraseña
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="public/lib/jquery/jquery.js"></script>
    <script src="public/lib/popper.js/popper.js"></script>
    <script src="public/lib/bootstrap/bootstrap.js"></script>

    <script>    
    $(document).ready(function() {
        $('#login_form').submit(function() {
            $('#loading_overlay').css('display', 'flex');
            $('#btn_submit').prop('disabled', true);
        });
    });

    function solicitarCodigoRecuperacion() {
        $('#rec_error').hide();
        var correo = $('#rec_correo').val().trim();
        $.post('controller/recuperar.php?op=solicitar', { correo: correo }, function(res) {
            if (res.ok) {
                var msg = res.mensaje || 'Código enviado.';
                if (res.codigo_local) msg += ' <strong>Código local: ' + res.codigo_local + '</strong>';
                $('#rec_msg_box').html(msg);
                $('#rec_paso_1').hide();
                $('#rec_paso_2').show();
                $('#btn_rec_enviar').hide();
                $('#btn_rec_confirmar').show();
            } else {
                $('#rec_error').text(res.mensaje || 'Error al solicitar código.').show();
            }
        }, 'json').fail(function() {
            $('#rec_error').text('Error de conexión con el servidor.').show();
        });
    }

    function confirmarRestablecerClave() {
        $('#rec_error').hide();
        $.post('controller/recuperar.php?op=restablecer', {
            correo: $('#rec_correo').val().trim(),
            codigo: $('#rec_codigo').val().trim(),
            nueva_pass: $('#rec_nueva_pass').val()
        }, function(res) {
            if (res.ok) {
                alert(res.mensaje);
                $('#modalRecuperar').modal('hide');
                $('#rec_paso_2').hide();
                $('#rec_paso_1').show();
                $('#btn_rec_confirmar').hide();
                $('#btn_rec_enviar').show();
            } else {
                $('#rec_error').text(res.mensaje || 'No se pudo restablecer.').show();
            }
        }, 'json').fail(function() {
            $('#rec_error').text('Error de conexión con el servidor.').show();
        });
    }

    $('#modalRecuperar').on('hidden.bs.modal', function() {
        $('#rec_error').hide();
        $('#rec_paso_2').hide();
        $('#rec_paso_1').show();
        $('#btn_rec_confirmar').hide();
        $('#btn_rec_enviar').show();
    });
    </script>
</body>
</html>