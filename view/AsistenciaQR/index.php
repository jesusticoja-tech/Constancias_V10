<?php
require_once("../../config/conexion.php");
$tem_id = (int)($_GET["t"] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Registro de Asistencia en Vivo | Hospital SJL</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/css/bracket.css" rel="stylesheet">
    <link href="../../public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/responsive-global.css'); ?>" rel="stylesheet">
    <link href="../../public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/hsjl-ui.css'); ?>" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0f172a 0%, #005c97 100%); min-height: 100vh; min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: calc(16px + env(safe-area-inset-top, 0px)) calc(14px + env(safe-area-inset-right, 0px)) calc(16px + env(safe-area-inset-bottom, 0px)) calc(14px + env(safe-area-inset-left, 0px)); }
        .qr-card { background: #fff; border-radius: 14px; max-width: 460px; width: 100%; padding: clamp(18px, 5vw, 28px); box-shadow: 0 20px 45px rgba(0,0,0,0.28); }
    </style>
</head>
<body class="qr-hero-page hsjl-public">
    <div class="qr-card">
        <div class="text-center mb-3">
            <img src="../../public/img/logo.png" alt="HSJL" style="max-height: 55px;" class="mb-2">
            <h5 class="font-weight-bold text-dark mb-1">Registro de Asistencia en Vivo</h5>
            <small class="text-muted" id="curso_titulo">Cargando capacitación...</small>
        </div>

        <form id="form_asist_qr">
            <input type="hidden" id="tem_id" value="<?php echo $tem_id; ?>">
            <div class="form-group">
                <label class="small font-weight-bold text-uppercase text-muted">Número de DNI</label>
                <input type="text" id="dni_asist" inputmode="numeric" autocomplete="off" class="form-control form-control-lg text-center font-weight-bold" maxlength="12" placeholder="Ingrese su DNI" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold">
                <i class="fa fa-check-circle mr-1"></i> Marcar Asistencia Hoy (<?php echo date('d/m/Y'); ?>)
            </button>
        </form>
        <div id="asist_msg" class="mt-3" style="display:none;"></div>
    </div>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script>
        $(document).ready(function() {
            var temId = $('#tem_id').val();
            if (parseInt(temId, 10) > 0) {
                $.post('../../controller/asistencia_qr.php?op=info_curso', { tem_id: temId }, function(r) {
                    if (r.ok && r.curso) {
                        $('#curso_titulo').html('<strong>' + r.curso.tem_nom + '</strong><br>' + (r.curso.organo_unidad || ''));
                        if (r.abierto === false) {
                            $('#form_asist_qr button[type="submit"]').prop('disabled', true).text('Registro Cerrado');
                            $('#asist_msg').html('<div class="alert alert-warning mb-0 small font-weight-bold">El registro de asistencia por QR para esta sesión está cerrado.</div>').show();
                        }
                    } else {
                        $('#curso_titulo').text('Capacitación no disponible.');
                    }
                }, 'json');
            }
            $('#form_asist_qr').on('submit', function(e) {
                e.preventDefault();
                $.post('../../controller/asistencia_qr.php?op=registrar_asistencia', {
                    tem_id: temId,
                    dni: $('#dni_asist').val().trim()
                }, function(r) {
                    var cls = r.ok ? 'alert-success' : 'alert-danger';
                    $('#asist_msg').html('<div class="alert ' + cls + ' mb-0 small font-weight-bold">' + (r.mensaje || '') + '</div>').show();
                    if (r.ok) $('#dni_asist').val('');
                }, 'json');
            });
        });
    </script>
</body>
</html>
