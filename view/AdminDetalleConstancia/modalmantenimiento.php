<style>
    .modal-custom-radius { border-radius: 16px; overflow: hidden; }
    .table-checkbox { width: 1.15rem; height: 1.15rem; cursor: pointer; accent-color: #005c97; transition: all 0.2s ease; margin: 0; vertical-align: middle; }
    .table-checkbox:hover { transform: scale(1.1); }

    .table-wrapper-scroll {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        max-height: 400px;
        overflow-y: auto;
        overflow-x: auto;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.02);
        background-color: #ffffff;
    }
    .table-wrapper-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
    .table-wrapper-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
    .table-wrapper-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }

    .table-wrapper-scroll th {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #475569;
        letter-spacing: 0.5px;
        position: sticky;
        top: 0;
        background-color: #f8fafc;
        z-index: 5;
        padding: 13px 14px;
        box-shadow: inset 0 -2px 0 #cbd5e1;
        border: none !important;
        white-space: nowrap;
    }
    .table-wrapper-scroll td {
        padding: 11px 14px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }

    .modal-search-group { border: 1px solid #cbd5e1; border-radius: 8px; transition: all 0.2s ease-in-out; background: #ffffff; }
    .modal-search-group .input-group-text { background: transparent; border: none; color: #64748b; padding-left: 1rem; }
    .modal-search-group .form-control { border: none; box-shadow: none; background: transparent; font-size: 0.85rem; height: 38px; padding-left: 0.4rem; }
    .modal-search-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.15); }

    .modal-role-select {
        border: 1px solid #93c5fd;
        color: #0369a1;
        font-weight: 700;
        border-radius: 8px;
        height: 38px;
        font-size: 0.85rem;
        background-color: #f0f9ff;
        cursor: pointer;
    }
    .modal-role-select:focus { background-color: #ffffff; border-color: #005c97; outline: none; }

    .select2-container--default .select2-selection--multiple {
        border: 1px solid #93c5fd;
        border-radius: 8px;
        min-height: 38px;
        background-color: #ffffff;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #005c97;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: #ffffff; margin-right: 6px; font-weight: bold; }

    .btn-modal-action { background: linear-gradient(to right, #005c97 0%, #007bb5 100%); color: #ffffff; border: none; transition: all 0.25s ease; }
    .btn-modal-action:hover { transform: translateY(-1px); box-shadow: 0 6px 15px rgba(0, 92, 151, 0.28); color: #ffffff; }
    .btn-modal-success { background: linear-gradient(to right, #10b981 0%, #059669 100%); color: #ffffff; border: none; transition: all 0.25s ease; }
    .btn-modal-success:hover { transform: translateY(-1px); box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3); color: #ffffff; }

    .bulk-paste-panel { background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 15px; display: none; }

    .custom-tabs-modal .nav-link { color: #64748b; font-weight: 700; border: none; border-bottom: 3px solid transparent; padding: 10px 16px; text-transform: uppercase; font-size: 0.8rem; }
    .custom-tabs-modal .nav-link.active { color: #005c97; border-bottom: 3px solid #005c97; background: transparent; }
    .custom-tabs-modal .nav-link.tab-excel.active { color: #10b981; border-bottom: 3px solid #10b981; }
</style>

<div id="modalmantenimiento" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl-custom" role="document">
        <div class="modal-content border-0 shadow-lg modal-custom-radius">
            
            <!-- CABECERA DEL MODAL -->
            <div class="modal-header bg-white border-bottom-0 pd-y-15 pd-x-25 pb-0 d-block">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                            <i class="fa fa-user-plus mr-2"></i> Gestionar Integrantes (Constancias y Certificados)
                        </h5>
                        <small class="text-muted">Seleccione participantes manualmente, pegue DNIs o cruce notas desde Excel.</small>
                    </div>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <ul class="nav nav-tabs custom-tabs-modal" id="modalEmisionTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-registro" data-toggle="tab" href="#content-registro" role="tab">
                            <i class="fa fa-users mr-1"></i> 1. Seleccionar Personal / Pegar DNIs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tab-excel" id="tab-evaluacion" data-toggle="tab" href="#content-evaluacion" role="tab">
                            <i class="fa fa-file-excel-o mr-1"></i> 2. Evaluar Aptos por Excel (Certificados)
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CUERPO DEL MODAL -->
            <div class="modal-body pd-x-25 pd-b-20 pd-t-15">
                <div class="tab-content" id="modalEmisionTabContent">

                    <!-- PESTAÑA 1: INCORPORAR PERSONAL -->
                    <div class="tab-pane fade show active" id="content-registro" role="tabpanel">
                        <div class="row row-sm mb-3 align-items-center">
                            <div class="col-12 col-lg-7 mb-2 mb-lg-0 d-flex flex-wrap" style="gap: 8px;">
                                <div class="input-group modal-search-group flex-grow-1" style="min-width: 220px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    </div>
                                    <input type="text" id="search_personal" class="form-control" placeholder="Buscar apellidos, nombres o DNI...">
                                </div>
                                <button type="button" id="btnToggleBulkPaste" class="btn btn-outline-success font-weight-bold" style="border-radius: 8px; white-space: nowrap;">
                                    <i class="fa fa-magic mr-1"></i> Pegar DNIs
                                </button>
                                <button type="button" id="btnExportarModalPersonal" class="btn btn-outline-secondary font-weight-bold" style="border-radius: 8px; white-space: nowrap;">
                                    <i class="fa fa-download mr-1"></i> Exportar
                                </button>
                            </div>
                            
                            <div class="col-12 col-lg-5">
                                <select id="modal_tip_part" class="form-control modal-role-select w-100">
                                    <option value="Asistente">Función: PARTICIPANTE (Asistente)</option>
                                    <option value="Ponente">Función: PONENTE (Expositor)</option>
                                    <option value="Comité Organizador">Función: COMITÉ ORGANIZADOR</option>
                                </select>
                            </div>
                        </div>

                        <div class="row row-sm mb-3">
                            <div class="col-12">
                                <div class="p-3 rounded" style="background-color: #f0f9ff; border: 1px solid #bae6fd;">
                                    <label class="font-weight-bold text-info small mb-2"><i class="fa fa-calendar-check-o mr-1"></i> Fechas de Asistencia (Opcional):</label>
                                    <select id="modal_fechas_asistencia" class="form-control w-100" multiple="multiple"></select>
                                    <small class="text-muted mt-2 d-block" style="line-height: 1.3;">
                                        <i class="fa fa-lightbulb-o text-warning mr-1"></i> Escriba la fecha (ej. 01/12/2026) y presione <b>Enter</b>. Si lo deja vacío se registrará como "Todas las sesiones".
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div id="panel_bulk_paste" class="bulk-paste-panel mb-3">
                            <label class="font-weight-bold text-success small mb-2">
                                <i class="fa fa-magic mr-1"></i> Pegue la lista de DNIs o Nombres (uno por línea):
                            </label>
                            <textarea id="txt_bulk_dnis" class="form-control mb-2" rows="3" placeholder="Ejemplo:&#10;48081301&#10;ARCE RAMOS MARIA"></textarea>
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                                <span class="small text-muted" id="lbl_bulk_count">0 registros detectados</span>
                                <div>
                                    <button type="button" class="btn btn-sm btn-light border font-weight-bold mr-1" id="btnCancelBulk">Cancelar</button>
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold shadow-sm" id="btnProcessBulk">
                                        Buscar y Marcar <i class="fa fa-check ml-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-wrapper-scroll">
                            <table id="personal_data_custom" class="table table-hover mb-0 w-100" style="min-width: 760px;">
                                <thead>
                                    <tr>
                                        <th class="text-center align-middle" style="width: 45px;">
                                            <input type="checkbox" id="select-all" class="table-checkbox" title="Seleccionar Todos">
                                        </th>
                                        <th class="align-middle">Nombres y Apellidos</th>
                                        <th class="align-middle">DNI</th>
                                        <th class="align-middle">Unidad Orgánica</th>
                                        <th class="align-middle">Condición Laboral</th>
                                        <th class="align-middle">Grupo Ocupacional</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_personal_data">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="fa fa-spinner fa-spin fa-2x mb-3 d-block text-primary"></i> 
                                            Cargando base de datos de servidores públicos...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- PESTAÑA 2: EVALUACIÓN MULTI-EXCEL PARA CERTIFICACIÓN -->
                    <div class="tab-pane fade" id="content-evaluacion" role="tabpanel">
                        <div class="p-3 rounded mb-3 bg-light border" style="border-left: 4px solid #10b981 !important;">
                            <div class="row align-items-center">
                                <div class="col-12 col-md-4 mb-2 mb-md-0">
                                    <label class="font-weight-bold small text-primary text-uppercase mb-1 d-block"><i class="fa fa-calendar mr-1"></i> Total Sesiones Programadas</label>
                                    <div class="form-control bg-white font-weight-bold d-flex align-items-center text-dark" id="lbl_total_sesiones" style="height: 38px;">
                                        1 Sesión
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 mb-2 mb-md-0">
                                    <label class="font-weight-bold small text-dark text-uppercase mb-1 d-block"><i class="fa fa-percent mr-1 text-warning"></i> Asistencia Mínima</label>
                                    <select id="config_asistencia" class="form-control" style="height: 38px;">
                                        <option value="0">Sin exigencia (0%)</option>
                                        <option value="70" selected>Aprobatoria (70%)</option>
                                        <option value="100">Perfecta (100%)</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4 d-flex justify-content-around pt-2 pt-md-0">
                                    <div>
                                        <label class="font-weight-bold small text-dark text-uppercase mb-1 d-block">Pre-Test</label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="config_pretest" checked>
                                            <label class="custom-control-label font-weight-bold text-secondary" for="config_pretest">Exigir</label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="font-weight-bold small text-dark text-uppercase mb-1 d-block">Post-Test</label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="config_posttest" checked>
                                            <label class="custom-control-label font-weight-bold text-secondary" for="config_posttest">Nota ≥ 14</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label class="font-weight-bold small text-dark"><i class="fa fa-users text-primary mr-1"></i> Excel Asistencias</label>
                                <input type="file" id="file_asist" class="form-control-file border p-2 rounded bg-white w-100" accept=".xlsx, .xls, .csv">
                                <small class="text-muted d-block mt-1">Columnas: <b>DNI</b> | <b>ASISTENCIA</b></small>
                            </div>
                            <div id="box_file_pre" class="col-12 col-md-4 mb-2 mb-md-0">
                                <label class="font-weight-bold small text-dark"><i class="fa fa-file-text-o text-info mr-1"></i> Excel Pre-Test</label>
                                <input type="file" id="file_pre" class="form-control-file border p-2 rounded bg-white w-100" accept=".xlsx, .xls, .csv">
                                <small class="text-muted d-block mt-1">Columnas: <b>DNI</b> | <b>NOTA</b> o <b>PRE</b></small>
                            </div>
                            <div id="box_file_post" class="col-12 col-md-4">
                                <label class="font-weight-bold small text-dark"><i class="fa fa-check-square-o text-success mr-1"></i> Excel Post-Test</label>
                                <input type="file" id="file_post" class="form-control-file border p-2 rounded bg-white w-100" accept=".xlsx, .xls, .csv">
                                <small class="text-muted d-block mt-1">Columnas: <b>DNI</b> | <b>NOTA</b> o <b>POST</b></small>
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-block font-weight-bold mb-3 bg-white" id="btn_procesar_cruce" style="border-width: 2px;">
                            <i class="fa fa-cogs mr-2"></i> Procesar Archivos y Cruzar Datos
                        </button>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-weight-bold text-primary small text-uppercase">Resultados del Cruce</span>
                            <span class="badge badge-success px-2 py-1" id="lbl_aptos_count">0 Aptos detectados</span>
                        </div>

                        <div class="table-wrapper-scroll">
                            <table class="table table-hover w-100 mb-0" id="tabla_evaluacion_preview" style="min-width: 680px;">
                                <thead>
                                    <tr>
                                        <th>DNI</th>
                                        <th>Participante</th>
                                        <th class="text-center">Asist.</th>
                                        <th class="text-center" id="col_pre">Pre</th>
                                        <th class="text-center" id="col_post">Post</th>
                                        <th class="text-center">Condición</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_evaluacion">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fa fa-inbox fa-2x mb-2 d-block opacity-50"></i> Cargue los archivos Excel y presione "Procesar".
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <!-- PIE DEL MODAL -->
            <div class="modal-footer bg-light border-top-0 pd-20">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill" data-dismiss="modal">
                    <i class="fa fa-times mr-2"></i> Cancelar
                </button>
                <button type="button" id="btn_modal_insertar" onclick="registrardetalle()" class="btn btn-modal-action font-weight-bold px-4 rounded-pill shadow-sm">
                    <i class="fa fa-check-circle mr-2"></i> Confirmar Inserción
                </button>
                <button type="button" id="btn_seleccionar_aptos" class="btn btn-modal-success font-weight-bold px-4 rounded-pill shadow-sm" style="display: none;" disabled>
                    <i class="fa fa-check-square-o mr-2"></i> Marcar Aptos para Insertar
                </button>
            </div>
            
        </div>
    </div>
</div>
