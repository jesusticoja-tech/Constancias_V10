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
    
    <!-- MODAL FIRMA DIGITAL DEL JEFE -->
    <div id="modalFirmarJefe" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg modal-custom-radius">
                <div class="modal-header bg-white border-bottom-0">
                    <h5 class="modal-title tx-uppercase tx-bold text-primary mb-0">
                        <i class="fa fa-pencil mr-2"></i> Firmar Digitalmente
                    </h5>
                    <button type="button" class="close text-muted" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="firma_sol_id">
                    <div class="form-section-title">
                        <i class="fa fa-pencil-square-o mr-2"></i> 1. Registro de Firma Digital
                    </div>
                    <p class="small text-muted mb-2">Curso: <strong id="firma_curso_nombre" class="text-dark"></strong></p>
                    <label class="form-control-label form-label-modal">Dibuje su firma digital aquí: <span class="tx-danger">*</span></label>
                    <div class="border rounded bg-white text-center p-1 mb-2" style="border: 2px dashed #cbd5e1 !important;">
                        <canvas id="sigPadCanvas" width="440" height="170" style="touch-action: none; width: 100%; max-width: 440px; height: auto; display: block; margin: 0 auto; cursor: crosshair;"></canvas>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted">Use el mouse o el dedo en pantallas táctiles.</small>
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="limpiarSignaturePad()">
                            <i class="fa fa-eraser mr-1"></i> Limpiar
                        </button>
                    </div>
                    <div class="form-section-title">
                        <i class="fa fa-commenting-o mr-2"></i> 2. Observación (Opcional)
                    </div>
                    <label class="form-control-label form-label-modal">Observación / Comentario:</label>
                    <input type="text" id="firma_observacion" class="form-control form-control-modal" placeholder="Ej. Conforme / Aprobado por Jefatura">
                </div>
                <div class="modal-footer bg-light border-top-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-warning font-weight-bold shadow-sm" onclick="enviarRespuestaFirma('OBSERVADO')">
                        <i class="fa fa-exclamation-circle mr-2"></i> Observar
                    </button>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <button type="button" class="btn btn-outline-danger font-weight-bold shadow-sm" data-dismiss="modal">
                            <i class="fa fa-times mr-2"></i> Cancelar
                        </button>
                        <button type="button" class="btn btn-primary font-weight-bold shadow-sm" onclick="enviarRespuestaFirma('FIRMADO')">
                            <i class="fa fa-check mr-2"></i> Confirmar Firma
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display: none; visibility: hidden; position: absolute; left: -9999px;">
        <canvas id="canvasD" width="1100" height="800"></canvas>
        <canvas id="canvasP" width="1100" height="800"></canvas>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script type="text/javascript" src="usujefe.js?v=<?php echo filemtime('usujefe.js'); ?>"></script>
    
  </body>
</html>
<?php
  } else {
    /* Si no ha iniciado sesión, se redirecciona al login */
    header("Location:".Conectar::ruta()."index.php");
  }
?>