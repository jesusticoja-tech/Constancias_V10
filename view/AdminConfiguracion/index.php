<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && (int)($_SESSION["rol_id"] ?? 0) === 2){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Configuración Institucional | Hospital SJL</title>
</head>
<body class="d-flex flex-column min-vh-100" style="background:#f4f7f9;">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 pb-2 border-bottom" style="gap: 8px;">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-cogs text-primary mr-2"></i> Configuración Institucional y Correo</h4>
                    <small class="text-muted">Parámetros generales persistidos en base de datos.</small>
                </div>
                <a href="../AdminMntUsuario/?open_smtp=1" class="btn btn-info btn-sm rounded-pill px-3 font-weight-bold">
                    <i class="fa fa-envelope mr-1"></i> Configurar SMTP
                </a>
            </div>

            <div class="hsjl-card p-4" style="max-width: 720px;">
                <form id="form_inst_cfg">
                    <div class="form-group">
                        <label class="small font-weight-bold text-uppercase">Nombre de la Institución</label>
                        <input type="text" id="cfg_inst" name="institucion" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-uppercase">Unidad Responsable</label>
                        <input type="text" id="cfg_uni" name="unidad" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-uppercase">Texto Legal de Pie de Constancia</label>
                        <input type="text" id="cfg_pie" name="pie_constancia" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-uppercase">Vigencia de Código Temporal OTP (minutos)</label>
                        <input type="number" id="cfg_otp" name="otp_minutos" class="form-control" min="5" max="60" value="10">
                    </div>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="fa fa-save mr-1"></i> Guardar Configuración</button>
                </form>
            </div>
        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script>
    $(document).ready(function() {
        $.post('../../controller/configuracion.php?op=obtener', function(r) {
            if (r.ok && r.data) {
                $('#cfg_inst').val(r.data.institucion);
                $('#cfg_uni').val(r.data.unidad);
                $('#cfg_pie').val(r.data.pie_constancia);
                $('#cfg_otp').val(r.data.otp_minutos);
            }
        }, 'json');

        $('#form_inst_cfg').on('submit', function(e) {
            e.preventDefault();
            $.post('../../controller/configuracion.php?op=guardar', $(this).serialize(), function(r) {
                Swal.fire(r.ok ? '¡Guardado!' : 'Error', r.mensaje || '', r.ok ? 'success' : 'error');
            }, 'json');
        });
    });
    </script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
