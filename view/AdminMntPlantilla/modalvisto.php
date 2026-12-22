<div id="modalvisto" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-light border-bottom-0 pd-y-20 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 class="modal-title tx-uppercase tx-bold text-warning mb-0"><i class="fa fa-pencil-square-o mr-2"></i>Insertar Firma y Visto Bueno</h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body pd-x-30 pd-b-30 pd-t-20 bg-white">
                <p class="text-muted text-center mb-4 small">Sube la firma o visto bueno del coordinador en formato PNG (fondo transparente). Una vez insertado, podrás moverlo y cambiar su tamaño libremente dentro del lienzo.</p>
                
                <div class="card border-0 bg-transparent">
                    <div class="card-body p-0 d-flex flex-column">
                        <div class="upload-zone-wrapper" style="min-height: 180px;">
                            <div class="dropzone-placeholder-info text-center" id="dropzone_info_visto">
                                <i class="fa fa-pencil upload-icon-custom"></i>
                                <h6 class="text-dark font-weight-bold mb-1 tx-14">Subir Firma / Visto Bueno</h6>
                                <p class="small text-muted mb-0">Solo imagen PNG transparente</p>
                            </div>
                            <div class="preview-container-integrated">
                                <img id="visto_bueno_preview" src="" class="img-fluid preview-img-custom" style="display: none; background: transparent; box-shadow: none; border: none; max-height: 100px;"/>
                                <span id="visto_bueno_name" class="badge badge-warning badge-file-status text-truncate" style="display: none; color: #fff;"></span>
                            </div>
                            <input type="file" id="file_visto_bueno_modal" accept="image/png"/>
                        </div>
                        <!-- BOTÓN QUITAR FIRMA -->
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 font-weight-bold" id="btn_clear_visto" style="display:none;"><i class="fa fa-trash mr-1"></i> Quitar Firma</button>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 pd-20" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill shadow-sm" data-dismiss="modal"><i class="fa fa-times mr-2"></i> Cancelar</button>
                <button type="button" class="btn btn-warning font-weight-bold px-4 rounded-pill shadow-sm text-white" data-dismiss="modal" id="btnAplicarVistoModal"><i class="fa fa-plus-circle mr-2"></i> Insertar al Lienzo</button>
            </div>
            
        </div>
    </div>
</div>