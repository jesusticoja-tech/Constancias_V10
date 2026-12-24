<style>
    @media (min-width: 992px) {
        .modal-xl-custom {
            max-width: 95% !important;
            width: 1200px !important;
        }
    }
    .textarea-custom { min-height: 80px; resize: vertical; }
</style>

<div id="modalServir" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document"> 
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <i class="fa fa-file-excel-o mr-2"></i> Completar Ficha SERVIR
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="form_servir">
                <div class="modal-body bg-white">
                    <input type="hidden" name="tem_id" id="servir_tem_id">
                    
                    <div class="alert alert-info mt-2 mb-4" role="alert" style="border-left: 4px solid #0dcaf0; background-color: #f0fdfa;">
                        <i class="fa fa-info-circle mr-2"></i><strong>Nota:</strong> Solo complete los campos exigidos por la matriz SERVIR que no se capturaron en la planificación original.
                    </div>

                    <!-- 1. TIEMPOS Y MODIFICACIONES -->
                    <h6 class="form-section-title mt-0"><i class="fa fa-clock-o mr-2"></i>1. Tiempos y Modificación al PDP</h6>
                    <div class="row">
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Horas fuera de jornada (Cronológicas):</label>
                            <input type="number" class="form-control form-control-custom" id="servir_horas_fuera" name="horas_fuera_jornada" min="0" value="0">
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">¿Modificación al PDP?</label>
                            <select class="form-control form-control-custom" id="servir_modificacion" name="modificacion_pdp">
                                <option value="NO">NO</option>
                                <option value="SÍ">SÍ</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">N° Informe ORH o Acta de Comité:</label>
                            <input type="text" class="form-control form-control-custom" id="servir_nro_acta" name="nro_informe_acta" placeholder="Ej: INFORME N°001-2025...">
                        </div>
                    </div>

                    <!-- 2. PROVEEDOR Y FINANCIAMIENTO -->
                    <h6 class="form-section-title"><i class="fa fa-building mr-2"></i>2. Proveedor y Financiamiento</h6>
                    <div class="row">
                        <div class="col-12 col-md-3 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Sector Proveedor:</label>
                            <select class="form-control form-control-custom" id="servir_prov_sector" name="prov_sector">
                                <option value="">Seleccione...</option>
                                <option value="PÚBLICO">PÚBLICO</option>
                                <option value="PRIVADO">PRIVADO</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">RUC Proveedor:</label>
                            <input type="text" class="form-control form-control-custom" id="servir_prov_ruc" name="prov_ruc" maxlength="15" placeholder="Ej: 20512311122">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Nombre Proveedor:</label>
                            <input type="text" class="form-control form-control-custom" id="servir_prov_nombre" name="prov_nombre" placeholder="Razón social de la institución">
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Financiamiento Exclusivo Entidad:</label>
                            <select class="form-control form-control-custom" id="servir_fin_exclusivo" name="financiamiento_exclusivo">
                                <option value="SÍ">SÍ</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Monto Cofinanciado (S/):</label>
                            <input type="number" step="0.01" class="form-control form-control-custom" id="servir_monto_cofinanciado" name="monto_cofinanciado" value="0.00">
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase">Entidad que Cofinanció:</label>
                            <input type="text" class="form-control form-control-custom" id="servir_entidad_cofinancia" name="cofinanciamiento_entidad" placeholder="Dejar vacío si no aplica">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top-0">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary font-weight-bold shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Ficha
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>