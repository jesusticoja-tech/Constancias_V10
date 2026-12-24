<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <!-- JS inyecta el título aquí -->
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="unidad_form" autocomplete="off">
                <div class="modal-body">
                    
                    <input type="hidden" name="uni_id" id="uni_id"/>

                    <div class="form-section-title">
                        <i class="fa fa-sitemap mr-2"></i> 1. Datos de la Unidad Orgánica
                    </div>
                    <div class="row row-sm mb-0">
                        <div class="col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Nombre de Unidad Orgánica / Depto: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal" id="uni_nom" type="text" name="uni_nom" placeholder="Ej: Unidad de Recursos Humanos, Dpto. de Cirugía, etc." required/>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" name="action" value="add" class="btn btn-primary font-weight-bold shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Registro
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>