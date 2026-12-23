<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Error 404 - Página no encontrada | Hospital SJL</title>

    <!-- Estilos Premium para la página de error -->
    <style>
        body {
            background-color: #f4f7f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            overflow-y: auto;
            padding: calc(16px + env(safe-area-inset-top, 0px)) 16px calc(16px + env(safe-area-inset-bottom, 0px));
            position: relative;
        }

        /* Elementos decorativos de fondo */
        body::before {
            content: '';
            position: absolute;
            top: -10%;
            left: -5%;
            width: 40vw;
            height: 40vw;
            background: radial-gradient(circle, rgba(0,92,151,0.05) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }
        
        body::after {
            content: '';
            position: absolute;
            bottom: -10%;
            right: -5%;
            width: 30vw;
            height: 30vw;
            background: radial-gradient(circle, rgba(54,55,149,0.05) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }

        /* Tarjeta Central 404 */
        .error-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
            padding: clamp(1.75rem, 6vw, 4rem) clamp(1.25rem, 5vw, 3rem);
            max-width: 550px;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 10;
            border-top: 6px solid #005c97;
        }

        /* Texto 404 con degradado */
        .error-code {
            font-size: clamp(4.2rem, 18vw, 8rem);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #005c97 0%, #363795 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -3px;
        }

        .error-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 1rem;
        }

        .error-description {
            font-size: 1rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Caja de contacto integrada */
        .contact-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 2rem;
            display: inline-block;
            text-align: left;
        }

        .contact-box p {
            margin: 0;
            font-size: 0.85rem;
            color: #475569;
        }
        
        .contact-box i {
            color: #005c97;
            font-size: 1.2rem;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* Botón de retorno premium */
        .btn-return {
            background: linear-gradient(to right, #005c97 0%, #007bb5 100%);
            color: #ffffff;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            padding: 12px 35px;
            border-radius: 50px;
            box-shadow: 0 8px 20px rgba(0, 92, 151, 0.25);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .btn-return:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 92, 151, 0.35);
            color: #ffffff;
        }

        .btn-return i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>

    <div class="error-card">
        
        <div class="error-code">404</div>
        <h2 class="error-title">¡Ups! Página no encontrada</h2>
        
        <p class="error-description">
            Parece que te has perdido en el sistema. La ruta que intentas buscar no existe, ha sido movida o no tienes los permisos necesarios para acceder a ella.
        </p>

        <div class="contact-box">
            <p class="font-weight-bold mb-1"><i class="fa fa-life-ring"></i> ¿Necesitas ayuda técnica?</p>
            <p><i class="fa fa-envelope-o" style="color: #64748b; font-size: 1rem;"></i> capacitacionhsjlrrhh@gmail.com</p>
        </div>

        <div>
            <!-- Cambié el enlace para asegurarnos de que cierre sesión de forma segura o regrese al portal base -->
            <a href="../../index.php" class="btn-return">
                <i class="fa fa-home"></i> Volver al Inicio Seguro
            </a>
        </div>
        
    </div>

    <?php require_once("../html/MainJs.php"); ?>

</body>
</html>