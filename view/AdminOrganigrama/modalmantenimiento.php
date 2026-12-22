<style>
    /* Radio personalizado superior e inferior del modal */
    .modal-custom-radius {
        border-radius: 16px;
    }

    /* Inputs estilizados consistentes */
    .form-control-modal {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        height: calc(2.25rem + 2px);
        transition: all 0.2s ease-in-out;
        font-size: 0.875rem;
        color: #334155;
    }

    .form-control-modal:focus {
        border-color: #005c97;
        box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1);
        outline: none;
    }

    /* Reajuste de etiquetas del formulario */
    .form-label-modal {
        font-weight: 600;
        color: #475569;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0 pd-y-20 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <!-- JS inyecta el título aquí -->
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="unidad_form" autocomplete="off">
                <div class="modal-body pd-x-25 pd-b-25 pd-t-10">
                    
                    <input type="hidden" name="uni_id" id="uni_id"/>

                    <div class="row">
                        <div class="col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Nombre de Unidad Orgánica / Depto: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal" id="uni_nom" type="text" name="uni_nom" placeholder="Ej: Unidad de Recursos Humanos, Dpto. de Cirugía, etc." required/>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 pd-20" style="border-radius: 0 0 16px 16px;">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold px-4 rounded-pill shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" name="action" value="add" class="btn btn-primary font-weight-bold px-4 rounded-pill shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Registro
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>