<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && (int)($_SESSION["rol_id"] ?? 0) === 2){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Resultados de Encuestas | Hospital SJL</title>
</head>
<body class="d-flex flex-column min-vh-100" style="background:#f4f7f9;">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 pb-2 border-bottom" style="gap: 8px;">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-star text-warning mr-2"></i> Evaluación de Satisfacción (Nivel Reacción PDP)</h4>
                    <small class="text-muted">Métricas de satisfacción de participantes por capacitación.</small>
                </div>
                <button class="btn btn-primary btn-sm rounded-pill px-3 font-weight-bold" onclick="cargarEncuestas()"><i class="fa fa-refresh mr-1"></i> Actualizar</button>
            </div>

            <div class="row mb-3">
                <div class="col-6 col-md-3 mb-2"><div class="hsjl-card p-3" style="border-left:4px solid #2563eb;"><small class="text-muted font-weight-bold">RESPUESTAS</small><h3 class="mb-0 font-weight-bold text-primary" id="enc_k_total">0</h3></div></div>
                <div class="col-6 col-md-3 mb-2"><div class="hsjl-card p-3" style="border-left:4px solid #10b981;"><small class="text-muted font-weight-bold">PROMEDIO GENERAL</small><h3 class="mb-0 font-weight-bold text-success" id="enc_k_gen">0 / 5</h3></div></div>
                <div class="col-6 col-md-3"><div class="hsjl-card p-3" style="border-left:4px solid #0ea5e9;"><small class="text-muted font-weight-bold">UTILIDAD PRÁCTICA</small><h3 class="mb-0 font-weight-bold text-info" id="enc_k_util">0 / 5</h3></div></div>
                <div class="col-6 col-md-3"><div class="hsjl-card p-3" style="border-left:4px solid #f59e0b;"><small class="text-muted font-weight-bold">CALIDAD PONENTE</small><h3 class="mb-0 font-weight-bold text-warning" id="enc_k_pon">0 / 5</h3></div></div>
            </div>

            <div class="dash-card">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-dark">
                        <i class="fa fa-list-alt mr-2 text-primary"></i> Listado de Evaluaciones de Satisfacción
                    </h6>
                    <button class="btn btn-primary btn-sm font-weight-bold shadow-sm px-3" onclick="cargarEncuestas()">
                        <i class="fa fa-refresh mr-1"></i> Actualizar
                    </button>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll">
                        <table class="table table-custom w-100">
                            <thead>
                                <tr><th>Fecha</th><th>Capacitación</th><th>DNI</th><th class="text-center">Calif.</th><th class="text-center">Utilidad</th><th class="text-center">Ponente</th><th>Comentario</th></tr>
                            </thead>
                            <tbody id="tbody_encuestas"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script>
    $(document).ready(function() { cargarEncuestas(); });
    function cargarEncuestas() {
        $.post('../../controller/encuesta.php?op=resumen_admin', function(res) {
            if (!res.ok) return;
            let k = res.kpis || {};
            $('#enc_k_total').text(k.total || 0);
            $('#enc_k_gen').text((k.prom_general || 0) + ' / 5');
            $('#enc_k_util').text((k.prom_utilidad || 0) + ' / 5');
            $('#enc_k_pon').text((k.prom_ponente || 0) + ' / 5');

            let tb = '';
            (res.data || []).forEach(r => {
                tb += `<tr>
                    <td>${r.fech_crea}</td>
                    <td class="font-weight-bold">${r.curso || '---'}</td>
                    <td>${r.pers_dni || 'Anónimo'}</td>
                    <td class="text-center"><span class="badge badge-success">${r.calificacion}/5</span></td>
                    <td class="text-center"><span class="badge badge-info">${r.utilidad}/5</span></td>
                    <td class="text-center"><span class="badge badge-warning">${r.ponente}/5</span></td>
                    <td>${$('<div>').text(r.comentario || '---').html()}</td>
                </tr>`;
            });
            if (!tb) tb = '<tr><td colspan="7" class="text-center text-muted py-4">Aún no hay evaluaciones registradas.</td></tr>';
            $('#tbody_encuestas').html(tb);
        }, 'json');
    }
    </script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
