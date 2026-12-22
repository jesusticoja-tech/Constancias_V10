<style>
    .modal-custom-radius { border-radius: 16px; }

    .form-section-title {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #005c97;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 5px;
    }

    .form-section-title i { font-size: 1rem; color: #10b981; }

    .form-control-modal {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.4rem 0.75rem;
        font-size: 0.85rem;
        color: #334155;
        background-color: #f1f5f9;
    }

    .form-label-modal {
        font-weight: 700;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        margin-bottom: 4px;
        letter-spacing: 0.3px;
    }
    
    .row-sm { margin-bottom: 15px; }

    .audit-json-box {
        background: #0f172a;
        color: #e2e8f0;
        padding: 12px 14px;
        border-radius: 8px;
        font-family: Consolas, Monaco, monospace;
        font-size: 0.8rem;
        max-height: 180px;
        overflow-y: auto;
        white-space: pre-wrap;
        word-break: break-word;
        margin-bottom: 0;
    }
</style>

<div id="modalreporte" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0" style="font-size: 1.1rem; letter-spacing: 0.5px;">Detalle del Evento</h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-x-25 pd-b-20 pd-t-0">
                
                <div class="form-section-title mt-2">
                    <i class="fa fa-info-circle mr-2"></i> 1. Información General del Evento
                </div>
                <div class="row row-sm">
                    <div class="col-md-4 col-12 mb-2">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Módulo de Origen:</label>
                            <input class="form-control form-control-modal font-weight-bold text-primary" id="det_modulo" type="text" readonly/>
                        </div>
                    </div>
                    <div class="col-md-4 col-12 mb-2">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Fecha y Hora:</label>
                            <input class="form-control form-control-modal text-dark" id="det_fecha" type="text" readonly/>
                        </div>
                    </div>
                    <div class="col-md-4 col-12 mb-2">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Nivel / Acción:</label>
                            <input class="form-control form-control-modal font-weight-bold" id="det_tipo" type="text" readonly/>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE SOLO PARA AUDITORÍA (USUARIO E IP) -->
                <div class="row row-sm" id="row_auditoria_meta" style="display: none;">
                    <div class="col-md-6 col-12 mb-2">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Usuario Responsable:</label>
                            <input class="form-control form-control-modal font-weight-bold text-dark" id="det_usuario" type="text" readonly/>
                        </div>
                    </div>
                    <div class="col-md-6 col-12 mb-2">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Dirección IP / Origen:</label>
                            <input class="form-control form-control-modal text-dark" id="det_ip" type="text" readonly/>
                        </div>
                    </div>
                </div>

                <div class="form-section-title mt-3">
                    <i class="fa fa-file-text-o mr-2"></i> 2. Descripción Detallada
                </div>
                <div class="row row-sm mb-2">
                    <div class="col-12">
                        <div class="form-group mb-0">
                            <label class="form-control-label form-label-modal">Detalle Reportado:</label>
                            <textarea class="form-control form-control-modal text-dark" id="det_mensaje" rows="3" style="height: auto; resize: none; background-color: #fff;" readonly></textarea>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE DATOS TÉCNICOS (JSON) -->
                <div id="bloque_datos_tecnicos" style="display: none;">
                    <div class="form-section-title mt-3">
                        <i class="fa fa-code mr-2"></i> 3. Datos Técnicos Registrados
                    </div>
                    <pre class="audit-json-box" id="det_json"></pre>
                </div>

            </div>

            <div class="modal-footer bg-light border-top-0 pd-y-15 pd-x-25 d-flex justify-content-between" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill shadow-sm" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cerrar Ventana
                </button>
                
                <a id="btn_resolver_incidencia" href="#" class="btn btn-primary font-weight-bold px-4 rounded-pill shadow-sm" style="display: none;">
                    Ir a Resolver Problema <i class="fa fa-arrow-right ml-2"></i>
                </a>
            </div>

        </div>
    </div>
</div>
