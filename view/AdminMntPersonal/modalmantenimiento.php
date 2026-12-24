<style>
    /* Mensajes de validación en tiempo real */
    #dni-message {
        font-size: 0.75rem;
        margin-top: 4px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0" style="font-size: 1.1rem; letter-spacing: 0.5px;"></h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="personal_form" autocomplete="off">
                <div class="modal-body pd-x-25 pd-b-20 pd-t-0">
                    
                    <input type="hidden" name="pers_id" id="pers_id"/>

                    <!-- SECCIÓN 1: IDENTIFICACIÓN -->
                    <div class="form-section-title mt-2">
                        <i class="fa fa-id-card mr-2"></i> 1. Identificación Oficial
                    </div>
                    <div class="row row-sm">
                        <div class="col-md-4 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Dni / Documento: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal font-weight-bold text-primary" id="pers_dni" type="text" name="pers_dni" placeholder="Ej: 12345678" maxlength="15" required/>
                                <div id="dni-message"></div>
                            </div>
                        </div>
                        <div class="col-md-8 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Nombres y Apellidos Completos: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal text-uppercase" id="pers_nom" type="text" name="pers_nom" placeholder="Nombres, Apellidos" required/>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: ESTRUCTURA LABORAL -->
                    <div class="form-section-title mt-3">
                        <i class="fa fa-sitemap mr-2"></i> 2. Ubicación Estructural y Condición Laboral
                    </div>
                    <div class="row row-sm">
                        <input type="hidden" id="pers_unidad_organica" name="pers_unidad_organica">
                        <div class="col-md-6 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Departamento / Unidad Orgánica: <span class="tx-danger">*</span></label>
                                <select class="form-control select2 text-uppercase" id="pers_dep_select" style="width: 100%;" data-placeholder="SELECCIONE DEPARTAMENTO / UNIDAD" required>
                                    <option value="">SELECCIONE DEPARTAMENTO / UNIDAD</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Servicio / Área:</label>
                                <select class="form-control select2 text-uppercase" id="pers_serv_select" style="width: 100%;" data-placeholder="SELECCIONE SERVICIO (OPCIONAL)">
                                    <option value="">SELECCIONE PRIMERO UN DEPARTAMENTO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Régimen Laboral: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" name="pers_regimen" id="pers_regimen" style="width: 100%;" data-placeholder="Seleccione Régimen" required>
                                    <option value="">Seleccione Régimen</option>
                                    <option value="D. Leg. 1057 CAS">D. Leg. 1057 CAS</option>
                                    <option value="D. Leg. N° 276">D. Leg. N° 276</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 mb-2 mb-md-0">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Condición Laboral: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" name="pers_condicion" id="pers_condicion" style="width: 100%;" data-placeholder="Seleccione Condición" required>
                                    <option value="">Seleccione Condición</option>
                                    <option value="Nombrado">Nombrado</option>
                                    <option value="Contratado a plazo indeterminado">CAS Indeterminado</option>
                                    <option value="Contratado a plazo fijo">CAS Determinado / Fijo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 mb-2 mb-md-0">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Grupo Ocupacional: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" name="pers_grupo" id="pers_grupo" style="width: 100%;" data-placeholder="Seleccione Grupo" required>
                                    <option value="">Seleccione Grupo</option>
                                    <option value="Profesionales de la Salud">Profesionales de la Salud</option>
                                    <option value="Profesionales">Profesionales Administrativos</option>
                                    <option value="Tecnicos">Técnicos</option>
                                    <option value="Auxiliares">Auxiliares</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Cargo Funcional: <span class="tx-danger">*</span></label>
                                <input class="form-control form-control-modal text-uppercase" id="pers_cargo" type="text" name="pers_cargo" placeholder="Ej: Médico / Técnico" required/>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: DEMOGRÁFICOS Y CONTACTO -->
                    <div class="form-section-title mt-3">
                        <i class="fa fa-address-book mr-2"></i> 3. Información Demográfica y Contacto
                    </div>
                    <div class="row row-sm mb-0">
                        <div class="col-md-3 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Sexo:</label>
                                <select class="form-control select2" style="width:100%" name="pers_sex" id="pers_sex" data-placeholder="Seleccione">
                                    <option label="Seleccione"></option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Fecha Nacimiento:</label>
                                <input class="form-control form-control-modal" id="pers_nac" type="date" name="pers_nac"/>
                            </div>
                        </div>
                        <div class="col-md-5 col-12 mb-2">
                            <div class="form-group mb-0">
                                <label class="form-control-label form-label-modal">Correo Electrónico:</label>
                                <input class="form-control form-control-modal" id="pers_correo" type="email" name="pers_correo" placeholder="ejemplo@hospitalsjl.gob.pe"/>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" name="action" value="add" class="btn btn-primary font-weight-bold shadow-sm" id="btnGuardarRegistro">
                        <i class="fa fa-save mr-2"></i> Guardar Registro
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>