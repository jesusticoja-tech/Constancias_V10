<style>
    .modal-custom-radius { border-radius: 16px; overflow: hidden; }
    
    /* FORZAMOS UN MODAL SÚPER ANCHO PARA ESCRITORIO */
    @media (min-width: 992px) {
        .modal-xl-custom {
            max-width: 90% !important;
            width: 1100px !important;
        }
    }

    /* FORZAMOS AL SELECT2 A RESPETAR EL ANCHO DE SU CONTENEDOR */
    .select2-container {
        width: 100% !important;
    }
    
    .form-section-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #005c97;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0.5rem;
    }
    
    /* Inputs y Textareas con diseño unificado */
    .form-control-custom {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s ease-in-out;
    }
    input.form-control-custom, select.form-control-custom {
        height: 38px;
    }
    .form-control-custom:focus {
        border-color: #005c97;
        box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1);
        outline: none;
    }
    .textarea-custom { 
        min-height: 80px; 
        height: auto !important; 
    }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document"> 
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-light border-bottom-0 pd-y-20 pd-x-25">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0"></h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="pdp_form">
                <div class="modal-body pd-x-30 pd-y-25 bg-white">
                    <input type="hidden" name="pdp_id" id="pdp_id">
                    
                    <!-- BLOQUE 1: DATOS DEL BENEFICIARIO -->
                    <h6 class="form-section-title mt-0"><i class="fa fa-building mr-2"></i> Datos de la Unidad y Beneficiarios</h6>
                    <div class="row">
                        <div class="col-12 col-md-2 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Año: <span class="tx-danger">*</span></label>
                                <select class="form-control select2" name="anio" id="anio">
                                    <?php
                                        $currentYear = date("Y");
                                        for ($i = $currentYear + 1; $i >= $currentYear - 5; $i--) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" id="organo_unidad" name="organo_unidad">
                        <div class="col-12 col-md-4 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Departamento / Unidad Orgánica: <span class="tx-danger">*</span></label>
                                <select class="form-control select2 text-uppercase" id="pdp_dep_select" style="width: 100%;" data-placeholder="SELECCIONE DEPARTAMENTO / UNIDAD" required>
                                    <option value="">SELECCIONE DEPARTAMENTO / UNIDAD</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Servicio / Área:</label>
                                <select class="form-control select2 text-uppercase" id="pdp_serv_select" style="width: 100%;" data-placeholder="SELECCIONE SERVICIO (OPCIONAL)">
                                    <option value="">SELECCIONE PRIMERO UN DEPARTAMENTO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Puesto: <span class="tx-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="puesto" name="puesto" required placeholder="Ej. Médico Cirujano">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Cantidad Total: <span class="tx-danger">*</span></label>
                                <input type="number" class="form-control form-control-custom" id="cantidad_beneficiarios" name="cantidad_beneficiarios" min="1" required placeholder="N°">
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Nombres y Apellidos de los Beneficiarios:</label>
                                <textarea class="form-control form-control-custom textarea-custom" id="nombres_beneficiario" name="nombres_beneficiario" placeholder="Ingrese los nombres separados por coma..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 2: DATOS DE LA FORMACIÓN -->
                    <h6 class="form-section-title"><i class="fa fa-graduation-cap mr-2"></i> Acción de Formación</h6>
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Materia de la Acción de Formación: <span class="tx-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="materia_formacion" name="materia_formacion" required placeholder="Ej. Salud Ocupacional">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Nombre de la Acción de Formación: <span class="tx-danger">*</span></label>
                                <input type="text" class="form-control form-control-custom" id="nombre_formacion" name="nombre_formacion" required placeholder="Ej. Curso de RCP Avanzado">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Tipo de Capacitación:</label>
                                <select class="form-control select2" name="tipo_capacitacion" id="tipo_capacitacion" data-placeholder="Seleccione...">
                                    <!-- Agregamos un value vacío limpio para el placeholder -->
                                    <option value=""></option>
                                    <option value="Formación Laboral">Formación Laboral</option>
                                    <option value="Formación Profesional">Formación Profesional</option>
                                    <option value="Capacitación">Capacitación</option>
                                    <option value="Entrenamiento">Entrenamiento</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Tipo de Acción de Formación:</label>
                                <select class="form-control select2" name="tipo_accion_formacion" id="tipo_accion_formacion" data-placeholder="Seleccione...">
                                    <option value=""></option>
                                    <option value="Curso">Curso</option>
                                    <option value="Taller">Taller</option>
                                    <option value="Diplomado">Diplomado</option>
                                    <option value="Seminario">Seminario</option>
                                    <option value="Capacitación Interinstitucional">Capacitación Interinstitucional</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 3: DETALLES Y COSTOS -->
                    <h6 class="form-section-title"><i class="fa fa-line-chart mr-2"></i> Detalles y Presupuesto</h6>
                    <div class="row mb-2">
                        <div class="col-12 col-md-3 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Prioridad:</label>
                                <select class="form-control select2" name="prioridad" id="prioridad" data-placeholder="Seleccione...">
                                    <option value=""></option>
                                    <option value="Alta">Alta</option>
                                    <option value="Media">Media</option>
                                    <option value="Baja">Baja</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Nivel de Evaluación:</label>
                                <select class="form-control select2" name="nivel_evaluacion" id="nivel_evaluacion" data-placeholder="Seleccione...">
                                    <option value=""></option>
                                    <option value="Reacción">Reacción</option>
                                    <option value="Aprendizaje">Aprendizaje</option>
                                    <option value="Aplicación">Aplicación</option>
                                    <option value="Impacto">Impacto</option>
                                    <option value="Reacción y Aprendizaje (Solo Conocimientos)">Reacción y Aprendizaje (Solo Conocimientos)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Modalidad:</label>
                                <select class="form-control select2" name="modalidad" id="modalidad" data-placeholder="Seleccione...">
                                    <option value=""></option>
                                    <option value="Presencial">Presencial</option>
                                    <option value="Virtual">Virtual</option>
                                    <option value="Mixta">Mixta</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3 mb-3">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark small text-uppercase">Oportunidad:</label>
                                <input type="text" class="form-control form-control-custom" id="oportunidad" name="oportunidad" placeholder="Trimestre/Mes">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-success small text-uppercase">Costos Directos (S/):</label>
                                <input type="number" step="0.01" class="form-control form-control-custom" id="costos_directos" name="costos_directos" value="0.00">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-warning small text-uppercase">Costos Indirectos (S/):</label>
                                <input type="number" step="0.01" class="form-control form-control-custom" id="costos_indirectos" name="costos_indirectos" value="0.00">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 pd-20">
                    <button type="reset" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4 rounded-pill shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Registro
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>