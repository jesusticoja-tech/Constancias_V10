<style>
    .modal-custom-radius { border-radius: 16px; }
    .upload-zone-wrapper { position: relative; border: 2px dashed #cbd5e1; border-radius: 14px; padding: 20px; text-align: center; background-color: #f8fafc; transition: all 0.25s ease-in-out; cursor: pointer; min-height: 220px; display: flex; flex-direction: column; justify-content: center; align-items: center; overflow: hidden; }
    .upload-zone-wrapper:hover { border-color: #005c97; background-color: #f0f7ff; box-shadow: 0 4px 12px rgba(0, 92, 151, 0.08); }
    .upload-zone-wrapper input[type="file"] { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 10; }
    .upload-icon-custom { font-size: 3rem; color: #94a3b8; margin-bottom: 10px; transition: all 0.2s ease; }
    .upload-zone-wrapper:hover .upload-icon-custom { color: #005c97; transform: translateY(-3px); }
    .preview-container-integrated { width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 5; }
    .preview-img-custom { max-height: 130px; width: auto; object-fit: contain; border-radius: 6px; box-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.12); border: 1px solid #cbd5e1; background: white; transition: transform 0.2s ease; }
    .upload-zone-wrapper:hover .preview-img-custom { transform: scale(1.03); }
    .badge-file-status { font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 20px; margin-top: 10px; max-width: 90%; }
</style>

<div id="modalfile" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0"><i class="fa fa-cloud-upload mr-2"></i> Cargar Plantillas de Fondo</h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body bg-white">
                <div class="form-section-title">
                    <i class="fa fa-file-image-o mr-2"></i> 1. Membretes de Fondo (Anverso y Reverso)
                </div>
                <p class="text-muted mb-3 small">Arrastre o haga clic para subir los membretes. Puede quitar la imagen si se equivoca.</p>
                
                <div class="row">
                    <!-- ANVERSO -->
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="card border-0 bg-transparent h-100">
                            <div class="card-body p-0 d-flex flex-column">
                                <h6 class="text-dark font-weight-bold mb-2 text-center small text-uppercase letter-spacing-05"><i class="fa fa-file-image-o text-primary mr-1"></i> Anverso (Frontal)</h6>
                                <div class="upload-zone-wrapper">
                                    <div class="dropzone-placeholder-info text-center" id="dropzone_info_1">
                                        <i class="fa fa-picture-o upload-icon-custom"></i>
                                        <h6 class="text-dark font-weight-bold mb-1 tx-14">Subir frontal</h6>
                                        <p class="small text-muted mb-0">JPG o PNG</p>
                                    </div>
                                    <div class="preview-container-integrated">
                                        <img id="tem_img_preview" src="" class="img-fluid preview-img-custom" style="display: none;"/>
                                        <span id="tem_img_name" class="badge badge-primary badge-file-status text-truncate" style="display: none;"></span>
                                    </div>
                                    <input type="file" id="tem_img" accept="image/jpeg, image/png"/>
                                </div>
                                <!-- BOTÓN QUITAR ANVERSO -->
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2 font-weight-bold" id="btn_clear_tem_img" style="display:none;"><i class="fa fa-trash mr-1"></i> Quitar Imagen</button>
                            </div>
                        </div>
                    </div>

                    <!-- REVERSO -->
                    <div class="col-md-6">
                        <div class="card border-0 bg-transparent h-100">
                            <div class="card-body p-0 d-flex flex-column">
                                <h6 class="text-dark font-weight-bold mb-2 text-center small text-uppercase letter-spacing-05"><i class="fa fa-file-text-o text-info mr-1"></i> Reverso (Posterior)</h6>
                                <div class="upload-zone-wrapper">
                                    <div class="dropzone-placeholder-info text-center" id="dropzone_info_2">
                                        <i class="fa fa-picture-o upload-icon-custom"></i>
                                        <h6 class="text-dark font-weight-bold mb-1 tx-14">Subir posterior</h6>
                                        <p class="small text-muted mb-0">JPG o PNG</p>
                                    </div>
                                    <div class="preview-container-integrated">
                                        <img id="tem_img2_preview" src="" class="img-fluid preview-img-custom" style="display: none;"/>
                                        <span id="tem_img2_name" class="badge badge-primary badge-file-status text-truncate" style="display: none;"></span>
                                    </div>
                                    <input type="file" id="tem_img2" accept="image/jpeg, image/png"/>
                                </div>
                                <!-- BOTÓN QUITAR REVERSO -->
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2 font-weight-bold" id="btn_clear_tem_img2" style="display:none;"><i class="fa fa-trash mr-1"></i> Quitar Imagen</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal"><i class="fa fa-times mr-2"></i> Cancelar</button>
                <button type="button" class="btn btn-primary font-weight-bold shadow-sm" data-dismiss="modal" id="btnAplicarFondosModal"><i class="fa fa-check mr-2"></i> Aplicar Fondos</button>
            </div>
            
        </div>
    </div>
</div>