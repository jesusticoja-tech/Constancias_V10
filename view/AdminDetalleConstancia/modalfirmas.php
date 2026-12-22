<style>
    .timeline-vertical {
        position: relative;
        padding-left: 28px;
        margin-top: 10px;
    }
    .timeline-vertical::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 6px;
        bottom: 6px;
        width: 3px;
        background: #cbd5e1;
        border-radius: 2px;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .timeline-dot {
        position: absolute;
        left: -25px;
        top: 14px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 2px #005c97;
        background: #005c97;
    }
    .timeline-dot.dot-success { background: #10b981; box-shadow: 0 0 0 2px #10b981; }
    .timeline-dot.dot-warning { background: #f59e0b; box-shadow: 0 0 0 2px #f59e0b; }
    .firma-thumb {
        max-height: 44px;
        max-width: 120px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: #ffffff;
        padding: 2px;
    }
</style>

<div id="modalFirmas" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">

            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25 pb-0 d-block">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                            <i class="fa fa-pencil-square-o mr-2"></i> Solicitudes de Firma Digital y Línea de Tiempo
                        </h5>
                        <small class="text-muted">Envíe solicitudes a uno o varios Jefes de Departamento y monitoree el avance del proceso.</small>
                    </div>
                    <button type="button" class="close text-muted" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <ul class="nav nav-tabs custom-tabs-modal" id="firmasTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-nueva-firma" data-toggle="tab" href="#panel-nueva-firma" role="tab">
                            <i class="fa fa-paper-plane mr-1"></i> 1. Solicitar Firma a Jefes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-timeline-firma" data-toggle="tab" href="#panel-timeline-firma" role="tab">
                            <i class="fa fa-history mr-1"></i> 2. Estado y Línea de Tiempo (Solo Admin)
                        </a>
                    </li>
                </ul>
            </div>

            <div class="modal-body pd-x-25 pd-b-20 pd-t-15">
                <div class="tab-content">

                    <!-- TAB 1: SOLICITAR FIRMAS -->
                    <div class="tab-pane fade show active" id="panel-nueva-firma" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label class="font-weight-bold small text-uppercase text-dark">Tipo de Documento:</label>
                                <select id="firma_tipo_doc" class="form-control form-control-custom">
                                    <option value="CONSTANCIA">CONSTANCIA</option>
                                    <option value="CERTIFICADO">CERTIFICADO</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="font-weight-bold small text-uppercase text-dark">Mensaje / Instrucción para los Jefes (Opcional):</label>
                                <input type="text" id="obs_solicitud_firma" class="form-control form-control-custom" placeholder="Ej. Por favor revisar y firmar las constancias del curso concluido.">
                            </div>
                        </div>

                        <label class="font-weight-bold small text-uppercase text-primary mb-2">
                            <i class="fa fa-users mr-1"></i> Seleccione uno o más Jefes de Departamento / Unidad Orgánica:
                        </label>
                        <div class="table-wrapper-scroll" style="max-height: 300px;">
                            <table class="table table-hover table-sm mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 45px;"><input type="checkbox" id="chk_all_jefes" class="table-checkbox"></th>
                                        <th>Departamento / Unidad</th>
                                        <th>Jefe Responsable</th>
                                        <th>Correo</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_jefes_firma">
                                    <tr><td colspan="4" class="text-center text-muted py-4">Cargando jefes...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: ESTADO Y LÍNEA DE TIEMPO (SOLO ADMIN) -->
                    <div class="tab-pane fade" id="panel-timeline-firma" role="tabpanel">
                        <h6 class="font-weight-bold text-dark text-uppercase small mb-2">
                            <i class="fa fa-list-alt text-primary mr-1"></i> Solicitudes Enviadas para este Programa
                        </h6>
                        <div class="table-wrapper-scroll mb-4" style="max-height: 220px;">
                            <table class="table table-sm table-hover mb-0 w-100" style="min-width: 720px;">
                                <thead>
                                    <tr>
                                        <th>Departamento</th>
                                        <th>Jefe</th>
                                        <th class="text-center">Documento</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Firma Digital</th>
                                        <th>Fecha Respuesta</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_estado_firmas">
                                    <tr><td colspan="6" class="text-center text-muted py-3">Sin solicitudes registradas.</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="font-weight-bold text-primary text-uppercase small mb-2">
                            <i class="fa fa-clock-o mr-1"></i> Línea de Tiempo del Proceso
                        </h6>
                        <div id="timeline_firmas_container" class="timeline-vertical">
                            <p class="text-muted small">No hay eventos registrados aún.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 pd-20">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cerrar
                </button>
                <button type="button" id="btnEnviarSolicitudesFirma" onclick="enviarSolicitudesFirma()" class="btn btn-modal-action font-weight-bold px-4 rounded-pill shadow-sm">
                    <i class="fa fa-paper-plane mr-2"></i> Enviar Solicitud(es) de Firma
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL MONITOR DE DESCARGAS (SOLO ADMINISTRADOR) -->
<div id="modalMonitorDescargas" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            <div class="modal-header bg-white border-bottom pd-y-15 pd-x-25">
                <div>
                    <h5 class="modal-title tx-uppercase tx-bold text-info mb-0">
                        <i class="fa fa-download mr-2"></i> Monitor de Descargas del Personal
                    </h5>
                    <small class="text-muted">Verifique qué participantes ya accedieron y descargaron su constancia o certificado.</small>
                </div>
                <button type="button" class="close text-muted" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body pd-x-25 pd-y-20">
                <div class="row mb-3 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-muted font-weight-bold d-block text-uppercase">Total</small>
                            <strong class="h4 text-dark mb-0" id="mon_total">0</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-success font-weight-bold d-block text-uppercase">Ya Descargaron</small>
                            <strong class="h4 text-success mb-0" id="mon_descargados">0</strong>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-warning font-weight-bold d-block text-uppercase">Pendientes</small>
                            <strong class="h4 text-warning mb-0" id="mon_pendientes">0</strong>
                        </div>
                    </div>
                </div>
                <div class="table-wrapper-scroll" style="max-height: 380px;">
                    <table class="table table-hover table-sm mb-0 w-100" style="min-width: 760px;">
                        <thead>
                            <tr>
                                <th>Participante</th>
                                <th>DNI</th>
                                <th>Correo</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Descargas</th>
                                <th>Última Descarga / IP</th>
                            </tr>
                        </thead>
                        <tbody id="tbody_monitor_descargas">
                            <tr><td colspan="6" class="text-center text-muted py-4">Cargando datos...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
