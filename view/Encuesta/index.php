<?php
require_once("../../config/conexion.php");
$tem_id = (int)($_GET["t"] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#005c97">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Encuesta de Satisfacción | Hospital SJL</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/css/bracket.css" rel="stylesheet">
    <link href="../../public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/responsive-global.css'); ?>" rel="stylesheet">
    <link href="../../public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/hsjl-ui.css'); ?>" rel="stylesheet">
    <style>
        body { background: #f4f7f9; min-height: 100vh; min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: calc(16px + env(safe-area-inset-top, 0px)) calc(14px + env(safe-area-inset-right, 0px)) calc(16px + env(safe-area-inset-bottom, 0px)) calc(14px + env(safe-area-inset-left, 0px)); }
        .enc-card { background: #fff; border-radius: 12px; max-width: 540px; width: 100%; padding: clamp(18px, 5vw, 28px); box-shadow: 0 10px 30px rgba(15,23,42,0.08); border: 1px solid #e2e8f0; border-top: 3px solid #005c97; }
    </style>
</head>
<body class="hsjl-public">
    <div class="enc-card">
        <div class="text-center mb-3">
            <img src="../../public/img/logo.png" alt="HSJL" style="max-height: 50px;" class="mb-2">
            <h5 class="font-weight-bold text-dark mb-1">Evaluación de Satisfacción (Nivel Reacción)</h5>
            <small class="text-muted" id="enc_curso">Capacitación Institucional</small>
        </div>

        <form id="form_encuesta">
            <input type="hidden" id="enc_tem_id" value="<?php echo $tem_id; ?>">
            <div class="form-group">
                <label class="small font-weight-bold">DNI (Opcional)</label>
                <input type="text" id="enc_dni" inputmode="numeric" autocomplete="off" class="form-control" maxlength="12" placeholder="Su DNI">
            </div>
            <div class="row">
                <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                    <label class="small font-weight-bold">Calificación (1-5)</label>
                    <select id="enc_calif" class="form-control">
                        <option value="5">5 - Excelente</option><option value="4">4 - Bueno</option><option value="3">3 - Regular</option><option value="2">2 - Bajo</option><option value="1">1 - Deficiente</option>
                    </select>
                </div>
                <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                    <label class="small font-weight-bold">Utilidad (1-5)</label>
                    <select id="enc_util" class="form-control">
                        <option value="5">5 - Muy útil</option><option value="4">4 - Útil</option><option value="3">3 - Regular</option><option value="2">2 - Poco útil</option><option value="1">1 - Nada útil</option>
                    </select>
                </div>
                <div class="col-12 col-sm-4">
                    <label class="small font-weight-bold">Ponente (1-5)</label>
                    <select id="enc_pon" class="form-control">
                        <option value="5">5 - Excelente</option><option value="4">4 - Bueno</option><option value="3">3 - Regular</option><option value="2">2 - Bajo</option><option value="1">1 - Deficiente</option>
                    </select>
                </div>
            </div>
            <div class="form-group mt-3">
                <label class="small font-weight-bold">Comentarios / Sugerencias</label>
                <textarea id="enc_com" class="form-control" rows="3" placeholder="¿Qué mejorarías de esta capacitación?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block font-weight-bold">Enviar Evaluación</button>
        </form>
        <div id="enc_msg" class="mt-3" style="display:none;"></div>
    </div>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script>
    $(document).ready(function() {
        var temId = $('#enc_tem_id').val();
        if (parseInt(temId, 10) > 0) {
            $.post('../../controller/asistencia_qr.php?op=info_curso', { tem_id: temId }, function(r) {
                if (r.ok && r.curso) $('#enc_curso').text(r.curso.tem_nom);
            }, 'json');
        }
        $('#form_encuesta').on('submit', function(e) {
            e.preventDefault();
            $.post('../../controller/encuesta.php?op=guardar', {
                tem_id: temId,
                dni: $('#enc_dni').val(),
                calificacion: $('#enc_calif').val(),
                utilidad: $('#enc_util').val(),
                ponente: $('#enc_pon').val(),
                comentario: $('#enc_com').val()
            }, function(r) {
                var cls = r.ok ? 'alert-success' : 'alert-danger';
                $('#enc_msg').html('<div class="alert ' + cls + ' mb-0 small font-weight-bold">' + (r.mensaje || '') + '</div>').show();
                if (r.ok) $('#form_encuesta')[0].reset();
            }, 'json');
        });
    });
    </script>
</body>
</html>
