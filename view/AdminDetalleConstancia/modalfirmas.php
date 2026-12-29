<style>
    .timeline-vertical {
        position: relative;
        padding-left: 28px;
        margin-top: 10px;
    }
    .timeline-vertical::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 6px;
        bottom: 6px;
        width: 3px;
        background: #cbd5e1;
        border-radius: 2px;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .timeline-dot {
        position: absolute;
        left: -25px;
        top: 14px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 2px #005c97;
        background: #005c97;
    }
    .timeline-dot.dot-success { background: #10b981; box-shadow: 0 0 0 2px #10b981; }
    .timeline-dot.dot-warning { background: #f59e0b; box-shadow: 0 0 0 2px #f59e0b; }
    .firma-thumb {
        max-height: 44px;
        max-width: 120px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: #ffffff;
        padding: 2px;
    }
</style>

<div id="modalFirmas" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">

            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25 pb-0 d-block">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                            <i class="fa fa-pencil-square-o mr-2"></i> Solicitudes de Firma Digital y Línea de Tiempo
                        </h5>
                        <small class="text-muted">Envíe solicitudes a uno o varios Jefes de Departamento y monitoree el avance del proceso.</small>
                    </div>
                    <button type="button" class="close text-muted" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <ul class="nav nav-tabs custom-tabs-modal" id="firmasTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-nueva-firma" data-toggle="tab" href="#panel-nueva-firma" role="tab">
                            <i class="fa fa-paper-plane mr-1"></i> 1. Solicitar Firma a Jefes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-timeline-firma" data-toggle="tab" href="#panel-timeline-firma" role="tab">
                            <i class="fa fa-history mr-1"></i> 2. Estado y Línea de Tiempo (Solo Admin)
                        </a>
                    </li>
                </ul>
            </div>

            <div class="modal-body pd-x-25 pd-b-20 pd-t-15">
                <div class="tab-content">

                    <!-- TAB 1: SOLICITAR FIRMAS -->
                    <div class="tab-pane fade show active" id="panel-nueva-firma" role="tabpanel">
                        <div id="banner_lote_firma_admin" class="p-3 rounded mb-3 d-flex flex-wrap justify-content-between align-items-center" style="background:#f8fafc; border:1px solid #cbd5e1; border-left: 4px solid #005c97; gap:10px;">
                            <div>
                                <div class="font-weight-bold text-dark small text-uppercase">
                                    <i class="fa fa-users text-primary mr-1"></i> Envío en Lote (Todos los Participantes del Programa)
                                </div>
                                <small class="text-muted" id="lbl_detalle_lote_firma">El Jefe recibirá la lista completa de asistentes y firmará una sola vez para todos.</small>
                            </div>
                            <span id="badge_total_lote_admin" class="badge badge-primary px-3 py-2">0 participantes</span>
                        </div>

                        <div class="form-section-title">
                            <i class="fa fa-file-text-o mr-2"></i> 1. Configuración de la Solicitud en Lote
                        </div>
                        <div class="row row-sm">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label class="form-control-label form-label-modal">Tipo de Documento:</label>
                                <select id="firma_tipo_doc" class="form-control form-control-modal">
                                    <option value="CONSTANCIA">CONSTANCIA</option>
                                    <option value="CERTIFICADO">CERTIFICADO</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="form-control-label form-label-modal">Mensaje / Instrucción para los Jefes (Opcional):</label>
                                <input type="text" id="obs_solicitud_firma" class="form-control form-control-modal" placeholder="Ej. Por favor revisar y firmar las constancias del curso concluido.">
                            </div>
                        </div>

                        <div class="form-section-title">
                            <i class="fa fa-users mr-2"></i> 2. Jefes de Departamento / Unidad Orgánica
                        </div>
                        <div class="table-wrapper-scroll" style="max-height: 300px;">
                            <table class="table table-custom w-100">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 45px;"><input type="checkbox" id="chk_all_jefes" class="table-checkbox"></th>
                                        <th>Departamento / Unidad</th>
                                        <th>Jefe Responsable</th>
                                        <th>Correo</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_jefes_firma">
                                    <tr><td colspan="4" class="text-center text-muted py-4">Cargando jefes...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: ESTADO Y LÍNEA DE TIEMPO (SOLO ADMIN) -->
                    <div class="tab-pane fade" id="panel-timeline-firma" role="tabpanel">
                        <div class="form-section-title">
                            <i class="fa fa-list-alt mr-2"></i> 1. Solicitudes Enviadas para este Programa
                        </div>
                        <div class="table-wrapper-scroll mb-4" style="max-height: 220px;">
                            <table class="table table-custom w-100" style="min-width: 720px;">
                                <thead>
                                    <tr>
                                        <th>Departamento</th>
                                        <th>Jefe</th>
                                        <th class="text-center">Documento</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Firma Digital</th>
                                        <th>Fecha Respuesta</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_estado_firmas">
                                    <tr><td colspan="6" class="text-center text-muted py-3">Sin solicitudes registradas.</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-section-title">
                            <i class="fa fa-clock-o mr-2"></i> 2. Línea de Tiempo del Proceso
                        </div>
                        <div id="timeline_firmas_container" class="timeline-vertical">
                            <p class="text-muted small">No hay eventos registrados aún.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cancelar
                </button>
                <button type="button" id="btnEnviarSolicitudesFirma" onclick="enviarSolicitudesFirma()" class="btn btn-primary font-weight-bold shadow-sm">
                    <i class="fa fa-paper-plane mr-2"></i> Enviar Solicitud(es) de Firma
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL REPORTE DE PENDIENTES DE EMISIÓN (SOLO ADMINISTRADOR) -->
<div id="modalReportePendientes" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25 pb-0 d-block">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                            <i class="fa fa-clipboard mr-2"></i> Reporte de Pendientes de Emisión
                        </h5>
                        <small class="text-muted">Mapeo de constancias y certificados pendientes en capacitaciones concluidas.</small>
                    </div>
                    <button type="button" class="close text-muted" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <ul class="nav nav-tabs custom-tabs-modal" id="pendientesTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-pend-programas" data-toggle="tab" href="#panel-pend-programas" role="tab">
                            <i class="fa fa-list-alt mr-1"></i> 1. Por Capacitación (<span id="badge_cnt_prog_pend">0</span>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-pend-detalle" data-toggle="tab" href="#panel-pend-detalle" role="tab">
                            <i class="fa fa-users mr-1"></i> 2. Detalle por Participante (<span id="badge_cnt_pers_pend">0</span>)
                        </a>
                    </li>
                </ul>
            </div>

            <div class="modal-body pd-x-25 pd-y-20">
                <!-- KPIs RESUMEN -->
                <div class="row mb-3 text-center">
                    <div class="col-6 col-md-3 mb-2 mb-md-0">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-muted font-weight-bold d-block text-uppercase">Cursos con Pendientes</small>
                            <strong class="h4 text-dark mb-0" id="rep_pend_programas">0</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2 mb-md-0">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-primary font-weight-bold d-block text-uppercase">Constancias Pendientes</small>
                            <strong class="h4 text-primary mb-0" id="rep_pend_constancias">0</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-info font-weight-bold d-block text-uppercase">Certificados Pendientes</small>
                            <strong class="h4 text-info mb-0" id="rep_pend_certificados">0</strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 rounded bg-light border">
                            <small class="text-danger font-weight-bold d-block text-uppercase">Cursos Sin Integrantes</small>
                            <strong class="h4 text-danger mb-0" id="rep_pend_sin_int">0</strong>
                        </div>
                    </div>
                </div>

                <!-- FILTROS Y EXPORTACIÓN -->
                <div class="row align-items-end mb-3">
                    <div class="col-6 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Año</label>
                        <select id="rep_filtro_anio" class="form-control form-control-sm">
                            <option value="TODOS">Todos</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Documento</label>
                        <select id="rep_filtro_tipo" class="form-control form-control-sm">
                            <option value="TODOS">Todos</option>
                            <option value="Constancia">Constancia</option>
                            <option value="Certificado">Certificado</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Estado</label>
                        <select id="rep_filtro_estado" class="form-control form-control-sm">
                            <option value="PENDIENTES" selected>Solo Pendientes (Todo)</option>
                            <option value="SIN_INTEGRANTES">Sin Integrantes Cargados</option>
                            <option value="PENDIENTE_EMISION">Con Integrantes por Emitir</option>
                            <option value="COMPLETO">Emitidos Completos</option>
                            <option value="TODOS">Ver Todos</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Buscar</label>
                        <input type="text" id="rep_filtro_buscar" class="form-control form-control-sm" placeholder="Curso, unidad, nombre o DNI...">
                    </div>
                    <div class="col-12 col-md-2 d-flex" style="gap: 6px;">
                        <button type="button" class="btn btn-success btn-sm font-weight-bold flex-fill" onclick="exportarReportePendientesCSV()" title="Exportar reporte actual a CSV/Excel">
                            <i class="fa fa-file-excel-o mr-1"></i> CSV
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold" onclick="cargarReportePendientes()" title="Actualizar reporte">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                </div>

                <!-- CONTENIDO DE PESTAÑAS -->
                <div class="tab-content">
                    <!-- TAB 1: POR CAPACITACIÓN -->
                    <div class="tab-pane fade show active" id="panel-pend-programas" role="tabpanel">
                        <div class="table-wrapper-scroll" style="max-height: 360px;">
                            <table class="table table-custom table-sticky-actions w-100" style="min-width: 860px;">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 60px;">Año</th>
                                        <th>Capacitación / Unidad Orgánica</th>
                                        <th class="text-center">Documento</th>
                                        <th class="text-center">Concluyó</th>
                                        <th class="text-center">Integrantes</th>
                                        <th class="text-center">Emitidos / Pend.</th>
                                        <th class="text-center">Firma</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pendientes_programas">
                                    <tr><td colspan="9" class="text-center text-muted py-4">Cargando reporte...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: DETALLE POR PARTICIPANTE -->
                    <div class="tab-pane fade" id="panel-pend-detalle" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted" id="lbl_filtro_curso_det">Mostrando todos los participantes con documento pendiente.</small>
                            <button type="button" id="btn_limpiar_filtro_curso_det" class="btn btn-link btn-sm p-0" style="display: none;" onclick="limpiarFiltroCursoDetalle()">
                                <i class="fa fa-times mr-1"></i> Ver todos los cursos
                            </button>
                        </div>
                        <div class="table-wrapper-scroll" style="max-height: 340px;">
                            <table class="table table-custom table-sticky-actions w-100" style="min-width: 820px;">
                                <thead>
                                    <tr>
                                        <th>Participante</th>
                                        <th>DNI</th>
                                        <th>Rol</th>
                                        <th>Capacitación / Unidad</th>
                                        <th class="text-center">Documento</th>
                                        <th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pendientes_detalle">
                                    <tr><td colspan="6" class="text-center text-muted py-4">Sin pendientes.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
