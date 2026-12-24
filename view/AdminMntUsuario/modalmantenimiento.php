<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <!-- CABECERA DEL MODAL -->
            <div class="modal-header bg-white border-bottom-0">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0">
                    <!-- El JS inyectará el título dinámico aquí -->
                </h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- FORMULARIO DE MANTENIMIENTO -->
            <form method="post" id="usuario_form" autocomplete="off">
                <div class="modal-body">
                    
                    <!-- ID Oculto del Usuario -->
                    <input type="hidden" name="usu_id" id="usu_id"/>

                    <!-- SECCIÓN 1: IDENTIDAD Y ROL -->
                    <div class="form-section-title">
                        <i class="fa fa-id-card mr-2"></i> 1. Identidad y Nivel de Acceso
                    </div>
                    <div class="row row-sm">
                        <!-- Nombres -->
                        <div class="col-lg-7 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Apellidos y Nombres: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal" id="usu_nom" type="text" name="usu_nom" placeholder="Ej: Perez Garcia, Juan" required/>
                            </div>
                        </div>

                        <!-- Rol -->
                        <div class="col-lg-5 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Nivel de Acceso: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" style="width:100%" name="rol_id" id="rol_id" data-placeholder="Seleccione un rol" required>
                                    <option label="Seleccione"></option>
                                    <option value="1">Usuario Estándar</option>
                                    <option value="2">Administrador</option>
                                    <option value="3">Jefe de Departamento / Unidad</option>
                                </select>
                            </div>
                        </div>

                        <!-- Departamento / Unidad (visible para Jefe de Departamento) -->
                        <div class="col-12 mb-2" id="box_org_id" style="display: none;">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Departamento / Unidad Organizacional: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" style="width:100%" name="org_id" id="org_id" data-placeholder="Seleccione departamento o unidad">
                                    <option value="">Seleccione un departamento / unidad</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: CREDENCIALES -->
                    <div class="form-section-title">
                        <i class="fa fa-lock mr-2"></i> 2. Credenciales de Acceso
                    </div>
                    <div class="row row-sm mb-0">
                        <!-- Correo Electrónico -->
                        <div class="col-lg-6 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Correo Electrónico: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal" id="usu_correo" type="email" name="usu_correo" placeholder="correo@hospitalsjl.gob.pe" required/>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="col-lg-6 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Contraseña de acceso: <span class="tx-danger">*</span></label>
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
                <div class="modal-footer bg-light border-top-0">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" name="action" value="add" class="btn btn-primary font-weight-bold shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Usuario
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>