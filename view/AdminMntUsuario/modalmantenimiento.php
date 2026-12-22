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
        margin-bottom: 6px;
        letter-spacing: 0.3px;
        display: block;
    }

    /* Ajuste para el Select2 dentro del modal */
    .select2-container--default .select2-selection--single {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        height: calc(2.25rem + 2px);
        padding: 0.375rem 0.75rem;
    }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <!-- CABECERA DEL MODAL -->
            <div class="modal-header bg-white border-bottom-0 pd-y-20 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <!-- El JS inyectará el título dinámico aquí -->
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- FORMULARIO DE MANTENIMIENTO -->
            <form method="post" id="usuario_form" autocomplete="off">
                <div class="modal-body pd-x-25 pd-b-25 pd-t-10">
                    
                    <!-- ID Oculto del Usuario -->
                    <input type="hidden" name="usu_id" id="usu_id"/>

                    <div class="row row-sm">
                        <!-- Nombres -->
                        <div class="col-lg-7 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Apellidos y Nombres: <span class="text-danger">*</span></label>
                                <input class="form-control form-control-modal" id="usu_nom" type="text" name="usu_nom" placeholder="Ej: Perez Garcia, Juan" required/>
                            </div>
                        </div>

                        <!-- Rol -->
                        <div class="col-lg-5 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Nivel de Acceso: <span class="text-danger">*</span></label>
                                <select class="form-control select2" style="width:100%" name="rol_id" id="rol_id" data-placeholder="Seleccione un rol" required>
                                    <option label="Seleccione"></option>
                                    <option value="1">Usuario Estándar</option>
                                    <option value="2">Administrador</option>
                                    <option value="3">Jefe de Departamento / Unidad</option>
                                </select>
                            </div>
                        </div>

                        <!-- Departamento / Unidad (visible para Jefe de Departamento) -->
                        <div class="col-12 mb-3" id="box_org_id" style="display: none;">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Departamento / Unidad Organizacional: <span class="text-danger">*</span></label>
                                <select class="form-control select2" style="width:100%" name="org_id" id="org_id" data-placeholder="Seleccione departamento o unidad">
                                    <option value="">Seleccione un departamento / unidad</option>
                                </select>
                            </div>
                        </div>

                        <!-- Correo Electrónico -->
                        <div class="col-lg-6 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Correo Electrónico: <span class="text-danger">*</span></label>
                                <input class="form-control form-control-modal" id="usu_correo" type="email" name="usu_correo" placeholder="correo@hospitalsjl.gob.pe" required/>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="col-lg-6 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Contraseña de acceso: <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input class="form-control form-control-modal border-right-0" id="usu_pass" type="text" name="usu_pass" placeholder="Asigne una contraseña segura" required/>
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-white border-left-0 text-muted" style="border-radius: 0 6px 6px 0; border: 1px solid #cbd5e1;">
                                            <i class="fa fa-key"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- PIE DEL MODAL (ACCIONES) -->
                <div class="modal-footer bg-light border-top-0 pd-20" style="border-radius: 0 0 16px 16px;">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold px-4 rounded-pill shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" name="action" value="add" class="btn btn-primary font-weight-bold px-4 rounded-pill shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Usuario
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>