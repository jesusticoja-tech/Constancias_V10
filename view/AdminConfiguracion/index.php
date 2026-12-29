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
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 pb-2 border-bottom" style="gap: 8px;">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-cogs text-primary mr-2"></i> Configuración Institucional, Correo y Firma Perú</h4>
                    <small class="text-muted">Parámetros generales del sistema e integración oficial con Firma Perú (DNIe / PAdES).</small>
                </div>
                <a href="../AdminMntUsuario/?open_smtp=1" class="btn btn-ui-soft btn-sm px-3 font-weight-bold">
                    <i class="fa fa-envelope mr-1"></i> Configurar SMTP
                </a>
            </div>

            <div class="row">
                <!-- COLUMNA 1: CONFIGURACIÓN INSTITUCIONAL -->
                <div class="col-12 col-xl-5 mb-4">
                    <div class="dash-card h-100 mb-0">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-building-o mr-2"></i> Datos Institucionales</h6>
                        </div>
                        <div class="card-body p-4">
                            <form id="form_inst_cfg">
                                <div class="form-group">
                                    <label class="small font-weight-bold text-uppercase text-muted">Nombre de la Institución</label>
                                    <input type="text" id="cfg_inst" name="institucion" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold text-uppercase text-muted">Unidad Responsable</label>
                                    <input type="text" id="cfg_uni" name="unidad" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold text-uppercase text-muted">Texto Legal de Pie de Constancia</label>
                                    <input type="text" id="cfg_pie" name="pie_constancia" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold text-uppercase text-muted">Vigencia de Código Temporal OTP (minutos)</label>
                                    <input type="number" id="cfg_otp" name="otp_minutos" class="form-control" min="5" max="60" value="10">
                                </div>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                    <i class="fa fa-save mr-1"></i> Guardar Configuración
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA 2: INTEGRACIÓN FIRMA PERÚ (PCM — DNIe / PAdES) -->
                <div class="col-12 col-xl-7 mb-4">
                    <div class="dash-card h-100 mb-0">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title"><i class="fa fa-id-card mr-2"></i> Integración Firma Perú (DNIe / Ley N° 27269)</h6>
                            <span id="fp_badge_status" class="badge badge-secondary">Verificando...</span>
                        </div>
                        <div class="card-body p-4">

                            <!-- BLOQUE 1: IMPORTAR fwAuthorization.json DIRECTAMENTE -->
                            <div class="p-3 rounded mb-4" style="background:#f8fafc; border:1px solid #e2e8f0;">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 10px;">
                                    <div>
                                        <strong class="text-dark small text-uppercase d-block">
                                            <i class="fa fa-upload text-primary mr-1"></i> 1. Cargar archivo <code>fwAuthorization.json</code> (PCM)
                                        </strong>
                                        <small class="text-muted">Cuando la OTI / PCM le entregue las credenciales, suba el archivo JSON aquí para activar las firmas con DNIe.</small>
                                    </div>
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        <label class="btn btn-primary btn-sm mb-0" style="cursor:pointer;">
                                            <i class="fa fa-file-code-o mr-1"></i> Subir JSON
                                            <input type="file" id="input_fw_json" accept=".json,application/json" style="display:none;">
                                        </label>
                                        <button type="button" class="btn btn-ui-secondary btn-sm" onclick="probarConexionFirmaPeru()">
                                            <i class="fa fa-plug mr-1"></i> Probar Conexión
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- BLOQUE 2: PARÁMETROS Y SELLO VISUAL -->
                            <form id="form_firmaperu_cfg">
                                <div class="row">
                                    <div class="col-12 col-md-6 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Client ID (PCM)</label>
                                        <input type="text" id="fp_client_id" name="client_id" class="form-control" placeholder="Se llena al subir fwAuthorization.json">
                                    </div>
                                    <div class="col-12 col-md-6 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Client Secret (PCM)</label>
                                        <input type="password" id="fp_client_secret" name="client_secret" class="form-control" placeholder="•••••••• (dejar vacío para conservar)">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-8 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">URL de Token PCM</label>
                                        <input type="url" id="fp_token_url" name="token_url" class="form-control" value="https://apps.firmaperu.gob.pe/admin/api/security/generate-token">
                                    </div>
                                    <div class="col-6 col-md-2 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Puerto Local</label>
                                        <input type="number" id="fp_local_port" name="local_port" class="form-control" value="48596">
                                    </div>
                                    <div class="col-6 col-md-2 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Nivel PAdES</label>
                                        <select id="fp_signature_level" name="signature_level" class="form-control">
                                            <option value="B">B</option>
                                            <option value="T">T</option>
                                            <option value="LTA">LTA</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Motivo por Defecto</label>
                                        <input type="text" id="fp_default_reason" name="default_reason" class="form-control" value="Soy el autor del documento">
                                    </div>
                                    <div class="col-12 col-md-6 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Correo de Contacto</label>
                                        <input type="email" id="fp_contact_info" name="contact_info" class="form-control" value="capacitacion@hospitalsjl.gob.pe">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6 col-md-3 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Jefe X (px)</label>
                                        <input type="number" id="fp_pos_x_jefe" name="pos_x_jefe" class="form-control" value="510">
                                    </div>
                                    <div class="col-6 col-md-3 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Jefe Y (px)</label>
                                        <input type="number" id="fp_pos_y_jefe" name="pos_y_jefe" class="form-control" value="475">
                                    </div>
                                    <div class="col-6 col-md-3 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Director X (px)</label>
                                        <input type="number" id="fp_pos_x_dir" name="pos_x_director" class="form-control" value="140">
                                    </div>
                                    <div class="col-6 col-md-3 form-group">
                                        <label class="small font-weight-bold text-uppercase text-muted">Director Y (px)</label>
                                        <input type="number" id="fp_pos_y_dir" name="pos_y_director" class="form-control" value="475">
                                    </div>
                                </div>

                                <!-- SELLO GRÁFICO PNG -->
                                <div class="p-3 rounded mb-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center" style="background:#f8fafc; border:1px solid #e2e8f0; gap:10px;">
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        <img id="fp_sello_preview" src="../../public/img/hsjl.png" alt="Sello Firma Perú" style="height: 44px; max-width: 110px; object-fit: contain; background:#fff; border:1px solid #e2e8f0; border-radius:6px; padding:4px;">
                                        <div>
                                            <strong class="small text-dark d-block">Sello Gráfico Institucional (PNG)</strong>
                                            <small class="text-muted">Imagen que aparece junto a la glosa digital MINSA / HSJL.</small>
                                        </div>
                                    </div>
                                    <label class="btn btn-ui-secondary btn-sm mb-0" style="cursor:pointer;">
                                        <i class="fa fa-image mr-1"></i> Cambiar PNG
                                        <input type="file" id="input_sello_png" accept="image/png" style="display:none;">
                                    </label>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="fp_visible_pos" name="visible_position" value="1">
                                        <label class="custom-control-label small text-muted font-weight-bold" for="fp_visible_pos">Permitir al firmante elegir posición visual en Firma Perú</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                        <i class="fa fa-save mr-1"></i> Guardar Firma Perú
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script>
    function cargarConfigFirmaPeru() {
        $.post('../../controller/firmaperu.php?op=obtener_config', function(r) {
            if (!r || !r.ok || !r.data) return;
            let d = r.data;
            if (r.configurado) {
                $('#fp_badge_status').attr('class', 'badge badge-success').html('<i class="fa fa-check-circle mr-1"></i> Credenciales Activas');
            } else {
                $('#fp_badge_status').attr('class', 'badge badge-warning').html('<i class="fa fa-clock-o mr-1"></i> Pendiente de fwAuthorization.json');
            }
            $('#fp_client_id').val(d.client_id || '');
            $('#fp_client_secret').val('').attr('placeholder', d.has_client_secret ? '•••••••• (guardado — dejar vacío para conservar)' : 'Pegar client_secret o subir JSON');
            $('#fp_token_url').val(d.token_url || 'https://apps.firmaperu.gob.pe/admin/api/security/generate-token');
            $('#fp_local_port').val(d.local_port || 48596);
            $('#fp_signature_level').val(d.signature_level || 'B');
            $('#fp_default_reason').val(d.default_reason || 'Soy el autor del documento');
            $('#fp_contact_info').val(d.contact_info || '');
            $('#fp_pos_x_jefe').val(d.pos_x_jefe || 510);
            $('#fp_pos_y_jefe').val(d.pos_y_jefe || 475);
            $('#fp_pos_x_dir').val(d.pos_x_director || 140);
            $('#fp_pos_y_dir').val(d.pos_y_director || 475);
            $('#fp_visible_pos').prop('checked', !!d.visible_position);
            if (d.stamp_image_url) $('#fp_sello_preview').attr('src', d.stamp_image_url);
        }, 'json');
    }

    function probarConexionFirmaPeru() {
        Swal.fire({ title: 'Probando conexión con PCM...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
        $.post('../../controller/firmaperu.php?op=probar_conexion', function(r) {
            Swal.fire(r.ok ? '¡Conexión Exitosa!' : 'No se pudo conectar', r.mensaje || '', r.ok ? 'success' : 'warning');
        }, 'json').fail(function() {
            Swal.fire('Error', 'Error de comunicación con el servidor.', 'error');
        });
    }

    $(document).ready(function() {
        $.post('../../controller/configuracion.php?op=obtener', function(r) {
            if (r.ok && r.data) {
                $('#cfg_inst').val(r.data.institucion);
                $('#cfg_uni').val(r.data.unidad);
                $('#cfg_pie').val(r.data.pie_constancia);
                $('#cfg_otp').val(r.data.otp_minutos);
            }
        }, 'json');

        cargarConfigFirmaPeru();

        $('#form_inst_cfg').on('submit', function(e) {
            e.preventDefault();
            $.post('../../controller/configuracion.php?op=guardar', $(this).serialize(), function(r) {
                Swal.fire(r.ok ? '¡Guardado!' : 'Error', r.mensaje || '', r.ok ? 'success' : 'error');
            }, 'json');
        });

        $('#form_firmaperu_cfg').on('submit', function(e) {
            e.preventDefault();
            let payload = $(this).serializeArray();
            payload.push({ name: 'enabled', value: '1' });
            if (!$('#fp_visible_pos').is(':checked')) {
                payload.push({ name: 'visible_position', value: '0' });
            }
            $.post('../../controller/firmaperu.php?op=guardar_config', payload, function(r) {
                Swal.fire(r.ok ? '¡Guardado!' : 'Error', r.mensaje || '', r.ok ? 'success' : 'error');
                cargarConfigFirmaPeru();
            }, 'json');
        });

        $('#input_fw_json').on('change', function() {
            let file = this.files[0];
            if (!file) return;
            let fd = new FormData();
            fd.append('fw_json', file);
            Swal.fire({ title: 'Importando fwAuthorization.json...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            $.ajax({
                url: '../../controller/firmaperu.php?op=importar_fw_json',
                type: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(r) {
                    Swal.fire(r.ok ? '¡Activado!' : 'Error', r.mensaje || '', r.ok ? 'success' : 'error');
                    cargarConfigFirmaPeru();
                },
                error: function() { Swal.fire('Error', 'No se pudo subir el archivo JSON.', 'error'); }
            });
            this.value = '';
        });

        $('#input_sello_png').on('change', function() {
            let file = this.files[0];
            if (!file) return;
            let fd = new FormData();
            fd.append('sello_png', file);
            $.ajax({
                url: '../../controller/firmaperu.php?op=subir_sello',
                type: 'POST',
                data: fd,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(r) {
                    Swal.fire(r.ok ? '¡Sello actualizado!' : 'Error', r.mensaje || '', r.ok ? 'success' : 'error');
                    if (r.ok && r.stamp_image_url) $('#fp_sello_preview').attr('src', r.stamp_image_url);
                },
                error: function() { Swal.fire('Error', 'No se pudo subir la imagen PNG.', 'error'); }
            });
            this.value = '';
        });
    });
    </script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
