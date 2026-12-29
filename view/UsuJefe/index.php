<?php
  /* Llamamos al archivo de conexion.php */
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Panel de Jefatura | Hospital SJL</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Estilos UI/UX Personalizados Premium -->
    <style>
        body { background-color: #f4f7f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        .br-mainpanel { padding: 20px 0 0 0; }
        
        .dash-card { 
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
            margin-bottom: 1.5rem; 
            overflow: hidden; 
        }
        
        .dash-card-header { 
            padding: 1.25rem 1.5rem; 
            border-bottom: 1px solid #f1f5f9; 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: space-between; 
            align-items: center; 
            gap: 10px; 
            background-color: #ffffff;
        }
        
        .dash-card-title { 
            font-size: 1.05rem; 
            font-weight: 800; 
            color: #1e293b;
            letter-spacing: -0.2px; 
            margin: 0; 
        }

        /* Contenedor con scroll vertical e interno Premium */
        .table-wrapper-scroll { 
            border: 1px solid #e2e8f0; 
            border-radius: 10px; 
            max-height: 65vh;
            overflow-y: auto; 
            overflow-x: auto; 
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.02); 
            background-color: #ffffff; 
        }
        .table-wrapper-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
        .table-wrapper-scroll::-webkit-scrollbar-track { background: #f8fafc; border-radius: 10px; }
        .table-wrapper-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; border: 2px solid #f8fafc; }
        
        /* Cabecera pegajosa (Sticky Header) */
        .table-wrapper-scroll th { 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            font-weight: 800; 
            color: #475569; 
            letter-spacing: 0.5px; 
            position: sticky; 
            top: 0; 
            background-color: #f8fafc; 
            z-index: 10; 
            padding: 14px 15px; 
            box-shadow: inset 0 -2px 0 #cbd5e1; 
            border: none !important; 
            white-space: nowrap;
        }
        
        .table-wrapper-scroll td { 
            padding: 12px 15px; 
            vertical-align: middle; 
            font-size: 0.85rem; 
            color: #334155; 
            border-bottom: 1px solid #f1f5f9; 
            white-space: nowrap; 
        }

        .table-custom tbody tr:hover td { background-color: #f0f7ff !important; transition: background-color 0.15s ease; }

        /* Controles de Búsqueda y Paginación */
        .search-input-group { border: 1px solid #cbd5e1; border-radius: 6px; transition: all 0.2s ease-in-out; background: #ffffff; display: flex; align-items: center; height: 38px; }
        .search-input-group .input-group-text { background: transparent; border: none; color: #64748b; padding-left: 1.25rem; padding-right: 0.5rem; }
        .search-input-group .form-control { border: none; box-shadow: none; background: transparent; font-size: 0.85rem; height: 100%; padding-left: 0; }
        .search-input-group:focus-within { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.15); }

        .form-control-custom { border: 1px solid #cbd5e1; border-radius: 6px; padding: 0.375rem 0.75rem; transition: all 0.2s; height: 38px; }
        .form-control-custom:focus { border-color: #005c97; box-shadow: 0 0 0 3px rgba(0, 92, 151, 0.1); outline: none; }

        .custom-pagination-container { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding-top: 1rem; margin-top: 0.5rem; gap: 10px; }
        .pagination-info { font-size: 0.85rem; color: #64748b; font-weight: 600; }
        .pagination-actions button { background-color: #ffffff; border: 1px solid #cbd5e1; color: #005c97; padding: 6px 14px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; margin-left: 5px; cursor: pointer; }
        .pagination-actions button:hover:not(:disabled) { background-color: #005c97; color: #ffffff; border-color: #005c97; }
        .pagination-actions button:disabled { color: #94a3b8; background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; }
        .page-number-display { display: inline-block; padding: 6px 12px; font-size: 0.85rem; font-weight: 700; color: #1e293b; }

        /* Modal firma en lote + Spinner de carga */
        .modal-xl-firma { max-width: 980px; }
        .fp-spinner-overlay {
            position: absolute;
            inset: 0;
            z-index: 1060;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(2px);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
        }
        .fp-spinner-overlay.active { display: flex; }
        .fp-spinner-ring {
            width: 56px;
            height: 56px;
            border: 4px solid #e2e8f0;
            border-top-color: #005c97;
            border-radius: 50%;
            animation: fpSpin 0.85s linear infinite;
            margin-bottom: 1rem;
        }
        @keyframes fpSpin { to { transform: rotate(360deg); } }
        .fp-progress-wrap {
            width: 100%;
            max-width: 420px;
            background: #e2e8f0;
            border-radius: 999px;
            height: 10px;
            overflow: hidden;
            margin: 12px 0 8px 0;
        }
        .fp-progress-bar {
            height: 100%;
            width: 0%;
            background: #005c97;
            border-radius: 999px;
            transition: width 0.25s ease;
        }
        .lote-participantes-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            max-height: 230px;
            overflow-y: auto;
            background: #ffffff;
        }
        .lote-participantes-box table th {
            position: sticky;
            top: 0;
            background: #f8fafc;
            z-index: 5;
            font-size: 0.72rem;
            text-transform: uppercase;
            color: #475569;
            padding: 8px 10px;
            border-bottom: 1px solid #cbd5e1 !important;
        }
        .lote-participantes-box table td {
            padding: 7px 10px;
            font-size: 0.8rem;
            vertical-align: middle;
        }

        @media (max-width: 575.98px) {
            .dash-card-header { flex-direction: column; align-items: flex-start !important; }
            .custom-pagination-container { justify-content: center; text-align: center; }
            .search-input-group { max-width: 100% !important; }
        }
    </style>
  </head>

  <body class="d-flex flex-column min-vh-100">
    
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>
    
    <div class="br-mainpanel flex-grow-1 d-flex flex-column">
      <div class="container-fluid px-xl-5 flex-grow-1 mb-5">
      
        <!-- Título del Módulo -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3 mt-4 mt-sm-0">
            <div>
                <h3 class="text-dark font-weight-bold mb-1">Portal de Jefatura — Firmas y Autorizaciones</h3>
                <p class="text-muted mb-0">Revise, visualice y firme digitalmente las solicitudes enviadas por el Equipo de Capacitación.</p>
            </div>
        </div>

        <!-- NUEVA SECCIÓN: BANDEJA DE SOLICITUDES DE FIRMA DIGITAL -->
        <section class="mb-4">
            <div class="dash-card" style="border-top: 4px solid #10b981 !important;">
                <div class="dash-card-header">
                    <h6 class="dash-card-title text-success">
                        <i class="fa fa-pencil-square-o mr-2"></i> Solicitudes de Firma Digital Recibidas
                    </h6>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <span class="badge badge-warning px-3 py-2" id="badge_pendientes_jefe">0 Pendientes</span>
                        <button type="button" class="btn btn-outline-success btn-sm rounded-pill font-weight-bold" onclick="cargarSolicitudesFirmaJefe()">
                            <i class="fa fa-refresh mr-1"></i> Actualizar
                        </button>
                    </div>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll">
                        <table class="table table-custom table-sticky-actions w-100" style="min-width: 760px;">
                            <thead>
                                <tr>
                                    <th>Capacitación / Programa</th>
                                    <th class="text-center">Documento</th>
                                    <th>Solicitante</th>
                                    <th class="text-center">Participantes</th>
                                    <th class="text-center">Estado</th>
                                    <th>Fecha</th>
                                    <th class="text-center text-primary col-acciones"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_solicitudes_jefe">
                                <tr><td colspan="7" class="text-center text-muted py-4"><i class="fa fa-spinner fa-spin mr-2"></i> Cargando solicitudes...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="dash-card" style="border-top: 4px solid #005c97 !important;">
                
                <div class="dash-card-header">
                    <h6 class="dash-card-title">
                        <i class="fa fa-folder-open text-primary mr-2"></i> Programas de Capacitación
                    </h6>
                    <span class="badge badge-info px-3 py-2" style="font-size: 0.85rem;">
                        <?php echo isset($_SESSION["usu_unidad"]) ? $_SESSION["usu_unidad"] : "Departamento"; ?>
                    </span>
                </div>
                
                <div class="card-body p-4">
                    
                    <!-- Controles Superiores: Mostrar X y Buscador -->
                    <div class="row align-items-center mb-4">
                        <div class="col-12 col-md-auto mb-3 mb-md-0 d-flex justify-content-center justify-content-md-start">
                            <div class="d-flex align-items-center">
                                <span class="mr-2 text-muted small font-weight-bold">Mostrar</span>
                                <select id="custom_limit" class="form-control form-control-custom" style="width: 80px;">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                                <span class="ml-2 text-muted small font-weight-bold">registros</span>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md d-flex justify-content-md-end">
                            <div class="input-group search-input-group w-100" style="max-width: 300px;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                </div>
                                <input type="text" id="custom_search" class="form-control" placeholder="Buscar capacitación...">
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Datos Nativa -->
                    <div class="table-wrapper-scroll">
                        <table id="cursos_jefe_table" class="table table-custom table-sticky-actions w-100 mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">ID</th>
                                    <th style="width: 40%;">Programa de Capacitación</th>
                                    <th style="width: 15%;">Fecha Ejecución</th>
                                    <th style="width: 15%;">Modalidad</th>
                                    <th class="text-center" style="width: 15%;">Estado / Firma</th>
                                    <th class="text-center text-primary" style="width: 10%;"><i class="fa fa-cogs mr-1"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cursos_jefe">
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fa fa-spinner fa-spin fa-2x mb-3 d-block text-primary"></i> 
                                        Cargando interfaz...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación Personalizada -->
                    <div class="custom-pagination-container">
                        <div class="pagination-info" id="custom_pagination_info">
                            Mostrando 0 al 0 de 0 registros
                        </div>
                        <div class="pagination-actions">
                            <button id="btnPagePrev" disabled><i class="fa fa-chevron-left mr-1"></i> Anterior</button>
                            <span class="page-number-display" id="custom_page_indicator">Página 1</span>
                            <button id="btnPageNext" disabled>Siguiente <i class="fa fa-chevron-right ml-1"></i></button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

      </div>
      
      <!-- Footer corporativo -->
      <footer class="bg-white border-top py-3 mt-auto text-center w-100">
          <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
      </footer>
      
    </div>
    
    <!-- MODAL FIRMA DIGITAL EN LOTE DEL JEFE (FIRMA PERÚ DNIe + LISTA COMPLETA DE PARTICIPANTES + SPINNER) -->
    <div id="modalFirmarJefe" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-xl-firma" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius position-relative">

                <!-- OVERLAY SPINNER DE CARGA Y PROGRESO DE FIRMA -->
                <div id="fp_spinner_overlay" class="fp-spinner-overlay" aria-live="polite">
                    <div class="fp-spinner-ring"></div>
                    <h5 id="fp_spinner_title" class="font-weight-bold text-dark mb-1">Preparando firma digital...</h5>
                    <p id="fp_spinner_sub" class="text-muted small mb-0">Generando las constancias de todos los participantes del programa.</p>
                    <div class="fp-progress-wrap">
                        <div id="fp_progress_bar" class="fp-progress-bar"></div>
                    </div>
                    <small id="fp_spinner_pct" class="font-weight-bold text-primary">0%</small>
                    <div id="fp_spinner_hint" class="mt-3 p-2 px-3 rounded small text-muted" style="display:none; background:#f8fafc; border:1px solid #e2e8f0; max-width:460px;">
                        <i class="fa fa-id-card text-primary mr-1"></i>
                        Seleccione su certificado del <strong>DNIe</strong> e ingrese su <strong>PIN</strong> en la ventana de <strong>Firma Perú</strong>. No cierre esta ventana hasta finalizar.
                    </div>
                </div>

                <div class="modal-header bg-white border-bottom-0 pb-0 d-block">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                                <i class="fa fa-shield mr-2"></i> Firmar Lote de Documentos Digitalmente
                            </h5>
                            <small class="text-muted">Revise la lista completa de participantes y firme <strong>una sola vez</strong> para autorizar a todos.</small>
                        </div>
                        <button type="button" id="btnCerrarModalFirmaX" class="close text-muted" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <ul class="nav nav-tabs custom-tabs-modal" id="jefeFirmaTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-dnie" data-toggle="tab" href="#pane-dnie" role="tab">
                                <i class="fa fa-id-card mr-1"></i> Firma Perú (DNIe / Firma Única en Lote)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-manual" data-toggle="tab" href="#pane-manual" role="tab">
                                <i class="fa fa-pencil mr-1"></i> Rúbrica Gráfica / Observar
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="firma_sol_id">
                    <input type="hidden" id="firma_sample_temd_id">
                    <input type="hidden" id="firma_tipo_doc_sel">
                    <input type="hidden" id="firma_usu_nom_actual" value="<?php echo htmlspecialchars($_SESSION['usu_nom'] ?? 'Jefatura HSJL', ENT_QUOTES, 'UTF-8'); ?>">

                    <!-- RESUMEN DEL LOTE -->
                    <div class="p-2 px-3 rounded mb-3 d-flex flex-wrap justify-content-between align-items-center" style="background:#f8fafc; border:1px solid #e2e8f0; gap:8px;">
                        <div class="small text-muted">
                            Capacitación: <strong id="firma_curso_nombre" class="text-dark">---</strong>
                        </div>
                        <div class="d-flex flex-wrap align-items-center" style="gap:6px;">
                            <span id="badge_lote_count" class="badge badge-primary px-2 py-1"><i class="fa fa-users mr-1"></i> 0 participantes</span>
                            <span id="badge_lote_modo" class="badge badge-light border text-dark px-2 py-1">Verificando modo...</span>
                            <span id="badge_estado_firmaperu" class="badge badge-secondary px-2 py-1">Verificando Firma Perú...</span>
                        </div>
                    </div>

                    <!-- LISTA COMPLETA DE ASISTENTES / PARTICIPANTES INCLUIDOS EN LA FIRMA -->
                    <div class="mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:8px;">
                            <span class="small font-weight-bold text-uppercase text-dark">
                                <i class="fa fa-list-ul text-primary mr-1"></i> Lista de Participantes incluidos en esta firma única
                            </span>
                            <input type="text" id="buscar_part_lote" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Filtrar por DNI o nombre...">
                        </div>
                        <div class="lote-participantes-box">
                            <table class="table table-sm table-hover mb-0 w-100" id="tabla_participantes_lote">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 42px;">N°</th>
                                        <th style="width: 95px;">DNI</th>
                                        <th>Nombres y Apellidos</th>
                                        <th>Unidad Orgánica</th>
                                        <th class="text-center" style="width: 100px;">Rol</th>
                                        <th class="text-center" style="width: 78px;">Vista</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_participantes_lote">
                                    <tr><td colspan="6" class="text-center text-muted py-3"><i class="fa fa-spinner fa-spin mr-1"></i> Cargando participantes...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-content">
                        <!-- PESTAÑA 1: FIRMA PERÚ (DNIe / PAdES EN LOTE) -->
                        <div class="tab-pane fade show active" id="pane-dnie" role="tabpanel">
                            <div id="alerta_falta_fwjson" class="alert alert-warning small mb-3" style="display:none;">
                                <i class="fa fa-info-circle mr-1"></i>
                                <strong>Pendiente de credenciales PCM:</strong> El Administrador aún no ha cargado el archivo <code>fwAuthorization.json</code> en <em>Configuración Institucional → Firma Perú (DNIe)</em>.
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-4 form-group mb-2">
                                    <label class="form-label-modal">Cargo en el Sello (Glosa):</label>
                                    <input type="text" id="fp_cargo" class="form-control form-control-modal" placeholder="Ej. Jefe(a) de Unidad">
                                </div>
                                <div class="col-12 col-md-4 form-group mb-2">
                                    <label class="form-label-modal">Motivo de Firma:</label>
                                    <select id="fp_motivo" class="form-control form-control-modal">
                                        <option value="Soy el autor del documento">Soy el autor del documento</option>
                                        <option value="Doy V° B°">Doy V° B°</option>
                                        <option value="En señal de conformidad">En señal de conformidad</option>
                                    </select>
                                </div>
                                <div class="col-8 col-md-3 form-group mb-2">
                                    <label class="form-label-modal">Ubicación de Firma:</label>
                                    <select id="fp_ubicacion" class="form-control form-control-modal">
                                        <option value="JEFE">Derecha (Jefatura / RRHH)</option>
                                        <option value="DIRECTOR">Izquierda (Dirección Ejecutiva)</option>
                                    </select>
                                </div>
                                <div class="col-4 col-md-1 form-group mb-2">
                                    <label class="form-label-modal">Pág.:</label>
                                    <input type="number" id="fp_pagina" class="form-control form-control-modal px-2" min="1" max="5" value="1">
                                </div>
                            </div>

                            <div class="p-3 rounded mt-2 d-flex flex-column flex-md-row align-items-center justify-content-between" style="background:#f8fafc; border:1px solid #e2e8f0; gap:14px;">
                                <div class="small text-muted" style="flex:1;">
                                    <strong class="text-dark d-block mb-1"><i class="fa fa-check-square-o text-primary mr-1"></i> Vista previa del sello a estampar encima de la línea de firma:</strong>
                                    Se estampará automáticamente sobre la línea seleccionada (<strong id="lbl_ubicacion_sello_prev">Firma Derecha — Jefatura / RRHH</strong>) en los documentos de <strong>todos los participantes</strong>. Puede usar <strong>Firmar Todos (Prueba Piloto)</strong> para validar el diseño ahora mismo o <strong>Firmar con DNIe</strong> con Firma Perú (puerto <code>48596</code>).
                                </div>
                                <div class="bg-white border rounded p-2 text-center shadow-sm" style="flex-shrink:0;">
                                    <img id="fp_preview_sello_img" alt="Vista previa del sello digital MINSA/HSJL" style="max-width: 265px; height: auto; display: block;">
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 2: RÚBRICA GRÁFICA / OBSERVAR -->
                        <div class="tab-pane fade" id="pane-manual" role="tabpanel">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <label class="form-control-label form-label-modal">Dibuje su rúbrica gráfica (respaldo):</label>
                                    <div class="border rounded bg-white text-center p-1 mb-2" style="border: 2px dashed #cbd5e1 !important;">
                                        <canvas id="sigPadCanvas" width="440" height="140" style="touch-action: none; width: 100%; max-width: 440px; height: auto; display: block; margin: 0 auto; cursor: crosshair;"></canvas>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Use el mouse o pantalla táctil.</small>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="limpiarSignaturePad()">
                                            <i class="fa fa-eraser mr-1"></i> Limpiar
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-control-label form-label-modal">Observación / Motivo de Rechazo:</label>
                                    <textarea id="firma_observacion" rows="5" class="form-control form-control-modal" placeholder="Ej. Corregir fecha de ejecución o nombre de algún asistente..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 d-flex justify-content-between">
                    <button type="button" id="btnObservarFirma" class="btn btn-outline-warning font-weight-bold" onclick="enviarRespuestaFirma('OBSERVADO')">
                        <i class="fa fa-exclamation-circle mr-1"></i> Observar
                    </button>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <button type="button" id="btnCancelarModalFirma" class="btn btn-outline-secondary font-weight-bold" data-dismiss="modal">
                            <i class="fa fa-times mr-1"></i> Cancelar
                        </button>
                        <button type="button" id="btnConfirmarFirmaManual" class="btn btn-primary font-weight-bold" style="display:none;" onclick="enviarRespuestaFirma('FIRMADO')">
                            <i class="fa fa-check mr-1"></i> Confirmar Rúbrica para Todos
                        </button>
                        <button type="button" id="btnFirmarPilotoLote" class="btn btn-outline-primary font-weight-bold" onclick="firmarLotePruebaPiloto()">
                            <i class="fa fa-certificate mr-1"></i> <span id="lblBtnFirmaPiloto">Firmar Todos (Prueba Piloto)</span>
                        </button>
                        <button type="button" id="btnIniciarFirmaPeru" class="btn btn-primary font-weight-bold" onclick="iniciarFirmaPeruDNIe()">
                            <i class="fa fa-id-card mr-1"></i> <span id="lblBtnFirmaPeru">Firmar Todos con DNIe (1 sola firma)</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor requerido por el Cliente Web oficial de Firma Perú (PCM) -->
    <div id="addComponent" style="display: none;"></div>

    <div style="display: none; visibility: hidden; position: absolute; left: -9999px;">
        <canvas id="canvasD" width="1123" height="794"></canvas>
        <canvas id="canvasP" width="1123" height="794"></canvas>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // jQuery 3.6.0 aislado exclusivamente para el Cliente Web oficial de Firma Perú (PCM),
        // manteniendo intacto jQuery 2.1.4 de la plantilla para Bootstrap, DataTables y Select2.
        var jqFirmaPeru = (typeof jQuery !== 'undefined' && jQuery.fn && /^3\./.test(jQuery.fn.jquery))
            ? jQuery.noConflict(true)
            : window.jQuery;
    </script>
    <script src="https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script type="text/javascript" src="../../public/js/pdf-canvas-helper.js?v=<?php echo filemtime('../../public/js/pdf-canvas-helper.js'); ?>"></script>
    <script type="text/javascript" src="usujefe.js?v=<?php echo filemtime('usujefe.js'); ?>"></script>
    
  </body>
</html>
<?php
  } else {
    /* Si no ha iniciado sesión, se redirecciona al login */
    header("Location:".Conectar::ruta()."index.php");
  }
?>