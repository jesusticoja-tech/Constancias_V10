<style>
    .modal-custom-radius { border-radius: 16px; }
    
    /* FORZAMOS UN MODAL SÚPER ANCHO PARA ESCRITORIO */
    @media (min-width: 992px) {
        .modal-xl-custom {
            max-width: 95% !important;
            width: 1200px !important;
        }
    }

    /* FORZAMOS AL SELECT2 A RESPETAR EL ANCHO DE SU CONTENEDOR */
    .select2-container { width: 100% !important; }
    
    .form-section-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #005c97;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1.2rem;
        margin-top: 1.5rem;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0.5rem;
    }
    
    .form-control-custom {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        color: #334155;
    }
    .form-control-custom:focus {
        border-color: #005c97;
        box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1);
        outline: none;
    }
    .textarea-custom { min-height: 80px; resize: vertical; }

    /* ESTILOS DE LAS PESTAÑAS (TABS) PREMIUM */
    .nav-tabs-custom {
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .nav-tabs-custom .nav-item { margin-bottom: -2px; }
    .nav-tabs-custom .nav-link {
        border: none;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 1rem 1.5rem;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }
    .nav-tabs-custom .nav-link:hover { color: #005c97; }
    .nav-tabs-custom .nav-link.active {
        color: #005c97;
        background: transparent;
        border-bottom: 3px solid #005c97;
    }

    /* ESTILO CHECKBOX EVALUACIONES */
    .eval-checkbox-group {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .eval-checkbox-group:hover { border-color: #cbd5e1; background: #f1f5f9; }
    .eval-checkbox-group input[type="checkbox"] {
        width: 18px; height: 18px; margin-right: 10px; cursor: pointer;
    }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document"> 
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <div class="modal-header bg-light border-bottom-0 pd-y-20 pd-x-25" style="border-radius: 16px 16px 0 0;">
                <h5 id="lbltitulo" class="modal-title tx-uppercase tx-bold text-primary mb-0"><i class="fa fa-edit mr-2"></i> Completar Formatos de Capacitación</h5>
                <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" id="tema_form">
                <div class="modal-body pd-x-30 pd-y-20 bg-white">
                    <input type="hidden" name="tem_id" id="tem_id">
                    
                    <!-- NAVEGACIÓN DE PESTAÑAS -->
                    <ul class="nav nav-tabs nav-tabs-custom" id="capacitacionTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="f1-tab" data-toggle="tab" href="#f1" role="tab" aria-controls="f1" aria-selected="true">
                                <i class="fa fa-file-text-o mr-2"></i> Formato 1: Planificación
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success" id="f2-tab" data-toggle="tab" href="#f2" role="tab" aria-controls="f2" aria-selected="false">
                                <i class="fa fa-check-square-o mr-2"></i> Formato 2: Ejecución y Cierre
                            </a>
                        </li>
                    </ul>

                    <!-- CONTENIDO DE LAS PESTAÑAS -->
                    <div class="tab-content" id="capacitacionTabsContent">
                        
                        <!-- ==========================================
                             PESTAÑA 1: PLANIFICACIÓN (FORMATO 1)
                             ========================================== -->
                        <div class="tab-pane fade show active" id="f1" role="tabpanel" aria-labelledby="f1-tab">
                            
                            <!-- 1. DATOS GENERALES -->
                            <h6 class="form-section-title mt-0"><i class="fa fa-book mr-2"></i>1. Datos Generales</h6>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Nombre de la Acción de Capacitación: <span class="tx-danger">*</span></label>
                                    <input type="text" class="form-control form-control-custom bg-light text-muted" id="tem_nom" name="tem_nom" readonly required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Unidad Orgánica:</label>
                                    <input type="text" class="form-control form-control-custom bg-light text-muted" id="unidad_organica" name="unidad_organica" readonly>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Materia de Acción (Temas de SERVIR):</label>
                                    <input type="text" class="form-control form-control-custom bg-light text-muted" id="materia_servir" name="materia_servir" readonly>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Público Objetivo (Beneficiario):</label>
                                    <input type="text" class="form-control form-control-custom bg-light text-muted" id="publico_objetivo" name="publico_objetivo" readonly>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Puesto / Profesión Dirigido:</label>
                                    <input type="text" class="form-control form-control-custom bg-light text-muted" id="puesto_dirigido" name="puesto_dirigido" readonly>
                                </div>
                            </div>

                            <!-- 2. CLASIFICACIÓN -->
                            <h6 class="form-section-title"><i class="fa fa-tags mr-2"></i>2. Clasificación de la Capacitación</h6>
                            <div class="row">
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Tipo de Capacitación:</label>
                                    <select class="form-control select2" name="tipo_capacitacion" id="tipo_capacitacion">
                                        <option value="">Seleccione</option>
                                        <option value="Formación Laboral">Formación Laboral</option>
                                        <option value="Formación Profesional">Formación Profesional</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Tipo de Acción:</label>
                                    <select class="form-control select2" name="tipo_accion" id="tipo_accion">
                                        <option value="">Seleccione</option>
                                        <option value="Curso">Curso</option>
                                        <option value="Taller">Taller</option>
                                        <option value="Curso-Taller">Curso-Taller</option>
                                        <option value="Seminario">Seminario</option>
                                        <option value="Diplomado">Diplomado</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Modalidad:</label>
                                    <select class="form-control select2" name="modalidad" id="modalidad">
                                        <option value="">Seleccione</option>
                                        <option value="Presencial">Presencial</option>
                                        <option value="Virtual">Virtual</option>
                                        <option value="Semi Presencial">Semi Presencial</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Prioridad:</label>
                                    <select class="form-control select2" name="prioridad" id="prioridad">
                                        <option value="">Seleccione</option>
                                        <option value="Alta">Alta</option>
                                        <option value="Media">Media</option>
                                        <option value="Baja">Baja</option>
                                    </select>
                                </div>
                            </div>

                            <!-- 3. LOGÍSTICA Y TIEMPOS -->
                            <h6 class="form-section-title"><i class="fa fa-calendar mr-2"></i>3. Cronograma y Logística</h6>
                            <div class="row">
                                
                                <!-- CRONOGRAMA DINÁMICO -->
                                <div class="col-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="font-weight-bold text-dark small text-uppercase mb-0">Programación de Sesiones <span class="tx-danger">*</span></label>
                                        <button type="button" class="btn btn-sm btn-success font-weight-bold rounded-pill shadow-sm py-1 px-3" onclick="agregarFilaSesion()">
                                            <i class="fa fa-plus mr-1"></i> Añadir Sesión
                                        </button>
                                    </div>
                                    
                                    <div class="table-responsive border rounded-lg">
                                        <table class="table table-borderless table-sm m-0" id="tabla_sesiones">
                                            <thead class="bg-light text-center border-bottom">
                                                <tr>
                                                    <th class="font-weight-bold text-muted small py-2" style="width: 35%;">FECHA EXACTA</th>
                                                    <th class="font-weight-bold text-muted small py-2" style="width: 25%;">HORA INICIO</th>
                                                    <th class="font-weight-bold text-muted small py-2" style="width: 25%;">HORA FIN</th>
                                                    <th class="font-weight-bold text-muted small py-2" style="width: 15%;">ACCIÓN</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_sesiones">
                                                <!-- Las filas se inyectarán aquí con JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-2 text-muted" style="font-size: 0.75rem;">
                                        <i class="fa fa-magic text-warning mr-1"></i> El sistema calculará automáticamente las horas totales, el rango de fechas y preparará el texto para el certificado.
                                    </div>

                                    <!-- CAMPOS OCULTOS (Mantienen viva la compatibilidad con tu BD) -->
                                    <input type="hidden" id="fecha_inicio" name="fecha_inicio">
                                    <input type="hidden" id="fecha_fin" name="fecha_fin">
                                    <input type="hidden" id="hora_inicio" name="hora_inicio">
                                    <input type="hidden" id="hora_fin" name="hora_fin">
                                    <input type="hidden" id="tem_ds" name="tem_ds"> <!-- Guarda el texto combinado de fechas -->
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Total Horas Autocalculado:</label>
                                    <input type="number" step="0.5" class="form-control form-control-custom bg-light font-weight-bold text-primary" id="duracion_horas" name="duracion_horas" placeholder="0.00" readonly>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Asistentes Planificados:</label>
                                    <input type="number" class="form-control form-control-custom" id="asistentes_planificados" name="asistentes_planificados" placeholder="Cantidad esperada">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Presupuesto Total (S/):</label>
                                    <input type="number" step="0.01" class="form-control form-control-custom bg-light text-muted" id="presupuesto_total" name="presupuesto_total" placeholder="0.00" readonly>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Lugar de Ejecución:</label>
                                    <input type="text" class="form-control form-control-custom" id="lugar_ejecucion" name="lugar_ejecucion" placeholder="Auditorio, Plataforma Zoom, etc.">
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Ente Ejecutor / Cooperantes:</label>
                                    <input type="text" class="form-control form-control-custom" id="ente_ejecutor" name="ente_ejecutor" placeholder="Colegio Médico, MINSA, Interno, etc.">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Req. Logísticos (Ponente, Materiales, Refrigerios):</label>
                                    <textarea class="form-control form-control-custom textarea-custom" id="req_logistica" name="req_logistica" placeholder="Especifique cantidades y detalles..."></textarea>
                                </div>
                            </div>

                            <!-- 4. NIVELES DE EVALUACIÓN -->
                            <h6 class="form-section-title"><i class="fa fa-bar-chart mr-2"></i>4. Niveles de Evaluación Planificados</h6>
                            <div class="row mb-2">
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="eval-checkbox-group">
                                        <input type="checkbox" id="eval_reaccion" name="eval_reaccion" value="1">
                                        <span class="font-weight-bold text-dark small">1. REACCIÓN<br><small class="text-muted font-weight-normal">Encuesta Satisfacción</small></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="eval-checkbox-group">
                                        <input type="checkbox" id="eval_aprendizaje" name="eval_aprendizaje" value="1">
                                        <span class="font-weight-bold text-dark small">2. APRENDIZAJE<br><small class="text-muted font-weight-normal">Pre y Post Test</small></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="eval-checkbox-group">
                                        <input type="checkbox" id="eval_aplicacion" name="eval_aplicacion" value="1">
                                        <span class="font-weight-bold text-dark small">3. APLICACIÓN<br><small class="text-muted font-weight-normal">Plan de Acción / Propuesta</small></span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-3 mb-3">
                                    <label class="eval-checkbox-group">
                                        <input type="checkbox" id="eval_impacto" name="eval_impacto" value="1">
                                        <span class="font-weight-bold text-dark small">4. IMPACTO<br><small class="text-muted font-weight-normal">Indicadores de Gestión</small></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- ==========================================
                             PESTAÑA 2: EJECUCIÓN (FORMATO 2)
                             ========================================== -->
                        <div class="tab-pane fade" id="f2" role="tabpanel" aria-labelledby="f2-tab">
                            
                            <div class="alert alert-success mt-2 mb-4" role="alert">
                                <i class="fa fa-info-circle mr-2"></i><strong>Nota:</strong> Complete esta sección únicamente cuando la capacitación haya finalizado.
                            </div>

                            <h6 class="form-section-title mt-0"><i class="fa fa-flag-checkered mr-2"></i>Estado y Resultados Finales</h6>
                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-success small text-uppercase">Cambiar Fase / Estado: <span class="tx-danger">*</span></label>
                                    <select class="form-control select2" name="fase_estado" id="fase_estado" required>
                                        <option value="PLANIFICADO">En Planificación (Pendiente)</option>
                                        <option value="CONCLUIDO">Concluido (Ejecutado)</option>
                                        <option value="CANCELADO">Cancelado</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-8 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Nombre del Ponente Principal:</label>
                                    <input type="text" class="form-control form-control-custom" id="ponente_nombre" name="ponente_nombre" placeholder="Nombre completo del ponente">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">DNI / RUC del Ponente:</label>
                                    <input type="text" class="form-control form-control-custom" id="ponente_doc" name="ponente_doc" placeholder="Documento de identidad">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Total Asistentes Reales:</label>
                                    <input type="number" class="form-control form-control-custom" id="asistentes_reales" name="asistentes_reales" placeholder="Cantidad final">
                                </div>
                            </div>

                            <h6 class="form-section-title"><i class="fa fa-pencil-square-o mr-2"></i>Conclusiones del Evento</h6>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Resultados Esperados Obtenidos:</label>
                                    <textarea class="form-control form-control-custom textarea-custom" id="resultados_esperados" name="resultados_esperados" placeholder="Detalle los resultados alcanzados tras la capacitación..."></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Conclusiones:</label>
                                    <textarea class="form-control form-control-custom textarea-custom" id="conclusiones" name="conclusiones" placeholder="Escriba las conclusiones generales del evento..."></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="font-weight-bold text-dark small text-uppercase">Recomendaciones / Observaciones:</label>
                                    <textarea class="form-control form-control-custom textarea-custom" id="recomendaciones" name="recomendaciones" placeholder="Puntos de mejora o incidencias ocurridas..."></textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer bg-light border-top-0 pd-20" style="border-radius: 0 0 16px 16px;">
                    <button type="reset" class="btn btn-outline-danger font-weight-bold px-4 rounded-pill" data-dismiss="modal">
                        <i class="fa fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary font-weight-bold px-5 rounded-pill shadow-sm">
                        <i class="fa fa-save mr-2"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>