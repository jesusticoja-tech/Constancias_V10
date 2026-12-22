<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"])){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Diseñador de Certificados HSJL | Hospital SJL</title>

    <!-- Fabric.js para Canvas Drag & Drop -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>

    <!-- Fuentes Oficiales e Institucionales ampliadas -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; overflow-x: hidden; }
        .br-mainpanel { padding: 15px 0 40px 0; }
        
        .gap-2 { gap: 0.5rem !important; }
        .gap-3 { gap: 1rem !important; }

        .workspace-container { display: flex; flex-direction: column; gap: 20px; align-items: stretch; }
        .designer-sidebar { width: 100%; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05); flex-shrink: 0; overflow: hidden; }

        @media (min-width: 992px) {
            .workspace-container { flex-direction: row; align-items: flex-start; }
            .designer-sidebar { width: 380px; } 
        }
        @media (min-width: 1200px) {
            .designer-sidebar { width: 420px; }
        }

        .sidebar-tabs { display: flex; background: #f8fafc; border-bottom: 1px solid #e2e8f0; overflow-x: auto; }
        .sidebar-tab-btn { flex: 1; min-width: 80px; padding: 14px 6px; border: none; background: none; font-size: 0.75rem; font-weight: 700; color: #64748b; cursor: pointer; transition: all 0.2s; text-transform: uppercase; white-space: nowrap; }
        .sidebar-tab-btn.active { color: #005c97; background: #ffffff; border-bottom: 3px solid #005c97; }

        .sidebar-content { padding: 20px; max-height: calc(100vh - 180px); overflow-y: auto; }

        .designer-canvas-area { flex-grow: 1; width: 100%; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 15px; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; min-height: 500px; overflow: hidden; }
        .canvas-scroll-container { width: 100%; overflow-x: auto; overflow-y: hidden; display: flex; justify-content: flex-start; padding-bottom: 15px; }
        @media (min-width: 1200px) { .canvas-scroll-container { justify-content: center; } }

        .canvas-wrapper-outer { border: 2px dashed #cbd5e1; border-radius: 10px; padding: 15px; background-color: #f8fafc; background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 16px 16px; box-shadow: inset 0 2px 6px rgba(0,0,0,0.04); min-width: fit-content; transition: transform 0.2s ease; transform-origin: top center; }
        .canvas-wrapper-outer.no-grid { background-image: none; }
        .studio-toolbar { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 10px; }

        .btn-variable { background-color: #f0f7ff; border: 1px solid #b9e0ff; color: #005c97; font-weight: 600; font-size: 0.8rem; padding: 8px 12px; border-radius: 6px; transition: all 0.2s; text-align: left; width: 100%; margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; }
        .btn-variable:hover { background-color: #005c97; color: #ffffff; border-color: #005c97; }

        .section-title { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px; }
        .prop-control { margin-bottom: 12px; }
        .prop-control label { font-size: 0.78rem; font-weight: 600; color: #475569; margin-bottom: 4px; display: block; }
        .select2-container .select2-selection--single { height: 38px !important; border: 1px solid #cbd5e1 !important; border-radius: 6px !important; display: flex; align-items: center; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px !important; font-size: 0.85rem; padding-left: 12px; color: #334155; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px !important; }
        
        /* Ajuste: ya no es "cascade" sino "config-box" */
        .filter-box-config { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 20px; }

        .face-switcher { background-color: #e2e8f0; border-radius: 30px; padding: 4px; display: flex; width: 100%; max-width: 400px; margin: 0 auto 15px auto; }
        .face-switcher button { flex: 1; border: none; background: transparent; padding: 8px 10px; border-radius: 25px; font-weight: 700; font-size: 0.8rem; color: #475569; transition: all 0.3s; white-space: nowrap; }
        .face-switcher button.active { background: #005c97; color: white; box-shadow: 0 4px 6px rgba(0,92,151,0.2); }
        .canvas-toolbar-btn { white-space: nowrap; flex: 1; text-align: center; justify-content: center; }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1">
        <div class="container-fluid px-xl-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 border-bottom pb-2 mt-2 gap-3">
                <div class="mb-2 mb-md-0">
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-paint-brush text-primary mr-2"></i>Diseñador de Plantillas Maestras</h4>
                    <p class="text-muted small mb-0 d-none d-sm-block">Cree y configure los diseños universales para los documentos institucionales.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">
                    <button class="btn btn-sm btn-outline-primary font-weight-bold shadow-sm" onclick="previsualizarPlantillaPDF()">
                        <i class="fa fa-file-pdf-o mr-1"></i> Vista Previa PDF
                    </button>
                    <button class="btn btn-sm btn-outline-info font-weight-bold shadow-sm" onclick="exportarDisenoJSON()">
                        <i class="fa fa-code mr-1"></i> <span class="d-none d-sm-inline">Exportar</span> Diseño JSON
                    </button>
                    <a href="../AdminMntTema/" class="btn btn-sm btn-outline-secondary font-weight-bold"><i class="fa fa-arrow-left mr-1"></i> Volver</a>
                    <button class="btn btn-sm btn-success font-weight-bold px-3 shadow-sm" id="btnGuardarPlantilla"><i class="fa fa-save mr-1"></i> Guardar <span class="d-none d-sm-inline">Plantilla Doble</span></button>
                </div>
            </div>

            <div class="workspace-container">
                
                <div class="designer-sidebar">
                    <div class="sidebar-tabs">
                        <button class="sidebar-tab-btn active" onclick="switchTab('tab-config')"><i class="fa fa-cogs d-block mb-1"></i> Molde</button>
                        <button class="sidebar-tab-btn" onclick="switchTab('tab-vars')"><i class="fa fa-plus-circle d-block mb-1"></i> Campos</button>
                        <button class="sidebar-tab-btn" onclick="switchTab('tab-firmas')"><i class="fa fa-pencil-square-o d-block mb-1"></i> Firmas</button>
                        <button class="sidebar-tab-btn" onclick="switchTab('tab-style')"><i class="fa fa-sliders d-block mb-1"></i> Estilos</button>
                    </div>

                    <div class="sidebar-content">
                        
                        <!-- PESTAÑA 1: CONFIGURACIÓN BASE -->
                        <div id="tab-config">
                            <div id="panel_config_anverso">
                                <div class="section-title"><i class="fa fa-file-text-o mr-1"></i> 1. Datos de la Plantilla</div>
                                <div class="filter-box-config">
                                    <div class="prop-control">
                                        <label class="text-primary">Nombre de la Plantilla *</label>
                                        <input type="text" id="plant_nom" class="form-control form-control-sm" placeholder="Ej: Certificado Oficial 2026">
                                    </div>
                                    <div class="prop-control mb-0">
                                        <label class="text-primary">Tipo de Documento *</label>
                                        <select id="plant_tipo" class="form-control form-control-sm">
                                            <option value="Constancia">Constancia</option>
                                            <option value="Certificado" selected>Certificado</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="section-title mt-4"><i class="fa fa-image mr-1"></i> 2. Fondos Base (Membretes)</div>
                                <button type="button" class="btn btn-outline-primary btn-block font-weight-bold py-2 shadow-sm mb-3" data-toggle="modal" data-target="#modalfile">
                                    <i class="fa fa-cloud-upload mr-2"></i> Fondos (Anverso / Reverso)
                                </button>

                                <div class="section-title mt-4"><i class="fa fa-star mr-1"></i> 3. Logos de Convenio / Extra</div>
                                <button type="button" class="btn btn-outline-warning btn-block font-weight-bold py-2 shadow-sm" data-toggle="modal" data-target="#modalogo">
                                    <i class="fa fa-plus-circle mr-2"></i> Insertar Logo Flotante
                                </button>
                            </div>

                            <div id="panel_config_reverso" style="display: none;">
                                <div class="alert alert-light border text-center mt-3">
                                    <i class="fa fa-info-circle text-muted d-block mb-2" style="font-size: 24px;"></i>
                                    <span class="small text-muted">La configuración general se define en la Cara 1: ANVERSO.</span>
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 2: VARIABLES Y TEXTOS HSJL -->
                        <div id="tab-vars" style="display: none;">
                            
                            <!-- BLOQUE DINÁMICO: SOLO VISIBLE EN ANVERSO -->
                            <div id="panel_vars_anverso">
                                <div class="section-title"><i class="fa fa-id-card-o mr-1"></i> Textos Separados (Anverso)</div>
                                <button class="btn-variable" onclick="insertarTexto('CERTIFICADO', 44, '#ff0000', 'Montserrat', true)">
                                    <span><i class="fa fa-font mr-2"></i> Título Documento</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarTexto('O T O R G A D O   A :', 13, '#000000', 'Montserrat', true)">
                                    <span><i class="fa fa-text-width mr-2"></i> Subtítulo "OTORGADO A"</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarVariable('nombres_beneficiario', 'SONIA LUZ VILCHEZ RAFAEL', 28, '#3b5998', true, true, true)">
                                    <span><i class="fa fa-user-circle mr-2"></i> Nombre Beneficiario</span> <i class="fa fa-plus"></i>
                                </button>
                                
                                <div class="section-title mt-4"><i class="fa fa-paragraph mr-1"></i> Bloques Estructurales</div>
                                <button class="btn-variable" onclick="insertarTextoMerito()">
                                    <span><i class="fa fa-quote-left mr-2"></i> Intro: "En mérito a..."</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarTextoPrograma()">
                                    <span><i class="fa fa-quote-right mr-2"></i> Intro: "En el Programa de"</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarVariable('nombre_formacion', '“ASISTENCIA E INTERVENCION TEMPRANA DEL PREMATURO DE ALTO RIESGO”', 16, '#005c97', true, true, true)">
                                    <span><i class="fa fa-graduation-cap mr-2"></i> Nombre del Curso</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarParrafoOrganizacion()">
                                    <span><i class="fa fa-align-justify mr-2"></i> Párrafo Narrativo</span> <i class="fa fa-plus"></i>
                                </button>
                                
                                <div class="section-title mt-4"><i class="fa fa-info-circle mr-1"></i> Datos Adicionales</div>
                                <button class="btn-variable" onclick="insertarDatosAuspicio()">
                                    <span><i class="fa fa-star mr-2"></i> Auspicio / Créditos</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarVariable('fecha_emision', 'San Juan de Lurigancho, 01 de julio de 2026.', 13, '#000000', false, true, false)">
                                    <span><i class="fa fa-calendar mr-2"></i> Pie de Fecha</span> <i class="fa fa-plus"></i>
                                </button>

                                <!-- NUEVO: TEXTO LIBRE Y FORMAS ANVERSO -->
                                <div class="section-title mt-4"><i class="fa fa-pencil-square-o mr-1"></i> Elementos Libres y Formas</div>
                                <button class="btn-variable" style="background-color: #f8fafc; border-color: #cbd5e1; color: #475569;" onclick="insertarTexto('Haga doble clic para editar...', 14, '#000000', 'Roboto', true)">
                                    <span><i class="fa fa-font mr-2"></i> Texto Personalizado</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" style="background-color: #f8fafc; border-color: #cbd5e1; color: #475569;" onclick="insertarCajaDecorativa()">
                                    <span><i class="fa fa-square-o mr-2"></i> Recuadro / Marco</span> <i class="fa fa-plus"></i>
                                </button>
                            </div>

                            <!-- BLOQUE DINÁMICO: SOLO VISIBLE EN REVERSO -->
                            <div id="panel_vars_reverso" style="display: none;">
                                <div class="section-title"><i class="fa fa-refresh mr-1"></i> Datos del Reverso (Posterior)</div>
                                <button class="btn-variable" onclick="insertarVariable('nombre_formacion', '“ASISTENCIA E INTERVENCION TEMPRANA DEL PREMATURO DE ALTO RIESGO”', 16, '#005c97', true, true, true)">
                                    <span><i class="fa fa-graduation-cap mr-2"></i> Nombre del Curso</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarVariable('codigo_registro', '{{REGISTRO}}', 16, '#000000', true, true, false)">
                                    <span><i class="fa fa-barcode mr-2"></i> Código de Registro ({{REGISTRO}})</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable border-success" style="background-color: #ecfdf5; color: #065f46;" onclick="insertarCuadroRegistroOficial()">
                                    <span><i class="fa fa-table mr-2"></i> Caja N° Registro + Sello</span> <i class="fa fa-plus"></i>
                                </button>
                                <button class="btn-variable" onclick="insertarVariable('creditos', 'N° Créditos: {{CREDITOS}}\nN° Horas: {{DURACION}} Horas', 12, '#000000', false, true, true)">
                                    <span><i class="fa fa-star mr-2"></i> Créditos y Horas</span> <i class="fa fa-plus"></i>
                                </button>

                                <div class="section-title mt-4"><i class="fa fa-table mr-1"></i> Cuadro de Módulos</div>
                                <p class="text-muted small mb-2">Esta caja reservará el espacio exacto donde el sistema generará automáticamente la tabla con bordes al emitir el documento.</p>
                                <button class="btn-variable border-primary" style="background-color: #e0f2fe;" onclick="insertarTablaModulos()">
                                    <span><i class="fa fa-table mr-2 text-primary"></i> <strong class="text-primary">Insertar Caja de Tabla</strong></span> <i class="fa fa-plus text-primary"></i>
                                </button>

                                <!-- NUEVO: TEXTO LIBRE REVERSO -->
                                <div class="section-title mt-4"><i class="fa fa-pencil-square-o mr-1"></i> Elementos Libres</div>
                                <button class="btn-variable" style="background-color: #f8fafc; border-color: #cbd5e1; color: #475569;" onclick="insertarTexto('Haga doble clic para editar...', 14, '#000000', 'Roboto', true)">
                                    <span><i class="fa fa-font mr-2"></i> Texto Personalizado</span> <i class="fa fa-plus"></i>
                                </button>
                            </div>

                        </div>

                        <!-- PESTAÑA 3: BLOQUE DE FIRMAS Y LÍNEAS DE SEPARACIÓN -->
                        <div id="tab-firmas" style="display: none;">
                            <div id="panel_firmas_anverso">
                                <div class="section-title"><i class="fa fa-minus mr-1"></i> Separadores Visuales</div>
                                <button class="btn-variable" onclick="insertarLineaDecorativa()">
                                    <span><i class="fa fa-window-minimize mr-2"></i> Línea Subrayado de Nombre</span> <i class="fa fa-plus"></i>
                                </button>

                                <div class="section-title mt-3"><i class="fa fa-pencil-square-o mr-1"></i> Estructura de Firmas Inferiores</div>
                                <button class="btn btn-outline-primary btn-block mb-2 font-weight-bold" onclick="insertarBloqueFirmas(3)"><i class="fa fa-users mr-1"></i> Insertar 3 Firmas</button>
                                <button class="btn btn-outline-secondary btn-block mb-2 font-weight-bold" onclick="insertarBloqueFirmas(2)"><i class="fa fa-user-times mr-1"></i> Insertar 2 Firmas</button>
                                <button class="btn btn-outline-secondary btn-block font-weight-bold" onclick="insertarBloqueFirmas(1)"><i class="fa fa-user mr-1"></i> Insertar 1 Firma Única</button>
                            </div>

                            <div id="panel_firmas_reverso" style="display: none;">
                                <div class="section-title"><i class="fa fa-star mr-1"></i> Elementos Extra</div>
                                <p class="text-muted small mb-3">Las firmas institucionales generalmente se configuran en el Anverso. Puede insertar imágenes adicionales, como sellos de visto bueno del coordinador, aquí.</p>
                                <button type="button" class="btn btn-outline-warning btn-block font-weight-bold py-2 shadow-sm" data-toggle="modal" data-target="#modalvisto">
                                    <i class="fa fa-plus-circle mr-2"></i> Insertar Visto Bueno / Firma
                                </button>
                            </div>
                        </div>

                        <!-- PESTAÑA 4: INSPECTOR Y ESTILOS -->
                        <div id="tab-style" style="display: none;">
                            <div id="inspector_element" style="opacity: 0.4; pointer-events: none;">
                                
                                <div class="section-title"><i class="fa fa-font mr-1"></i> Fuente y Color</div>
                                <div class="prop-control">
                                    <label>Tipografía</label>
                                    <select id="prop_font" class="form-control form-control-sm">
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Roboto">Roboto</option>
                                        <option value="Arial">Arial</option>
                                        <option value="Times New Roman">Times New Roman</option>
                                        <option value="Playfair Display">Playfair Display</option>
                                        <option value="Tinos">Tinos</option>
                                        <option value="Cinzel">Cinzel</option>
                                        <option value="Great Vibes">Great Vibes</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-6 prop-control">
                                        <label>Tamaño (px)</label>
                                        <input type="number" id="prop_size" class="form-control form-control-sm" value="20">
                                    </div>
                                    <div class="col-6 prop-control">
                                        <label>Color</label>
                                        <input type="color" id="prop_color" class="form-control form-control-sm w-100" value="#000000">
                                    </div>
                                </div>

                                <div class="section-title mt-3"><i class="fa fa-align-center mr-1"></i> Formato y Espaciado</div>
                                <div class="d-flex gap-1 mb-2">
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_bold" title="Negrita"><i class="fa fa-bold"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_italic" title="Cursiva"><i class="fa fa-italic"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_underline" title="Subrayado"><i class="fa fa-underline"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_uppercase" title="Convertir a Mayúsculas">AA</button>
                                </div>
                                <div class="d-flex gap-1 mb-3">
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_align_left" title="Alinear a la izquierda"><i class="fa fa-align-left"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_align_center" title="Centrar"><i class="fa fa-align-center"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_align_right" title="Alinear a la derecha"><i class="fa fa-align-right"></i></button>
                                    <button class="btn btn-outline-dark flex-grow-1" id="btn_align_justify" title="Justificar texto"><i class="fa fa-align-justify"></i></button>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 prop-control mb-0">
                                        <label>Interlineado</label>
                                        <input type="number" step="0.1" min="0.8" max="2.5" id="prop_lineheight" class="form-control form-control-sm" value="1.2">
                                    </div>
                                    <div class="col-6 prop-control mb-0">
                                        <label>Opacidad (%)</label>
                                        <input type="number" step="10" min="10" max="100" id="prop_opacity" class="form-control form-control-sm" value="100">
                                    </div>
                                </div>

                                <div class="section-title mt-3"><i class="fa fa-clone mr-1"></i> Acciones del Objeto</div>
                                <div class="d-flex gap-2 mb-2">
                                    <button class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="traerAlFrente()"><i class="fa fa-level-up"></i> Al frente</button>
                                    <button class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="enviarAlFondo()"><i class="fa fa-level-down"></i> Al fondo</button>
                                </div>
                                <button class="btn btn-sm btn-outline-info btn-block mb-2 font-weight-bold" id="btn_lock_obj" onclick="toggleBloquearObjeto()">
                                    <i class="fa fa-lock mr-1"></i> Bloquear / Desbloquear Posición
                                </button>
                                <button class="btn btn-outline-danger btn-block mt-2 font-weight-bold" onclick="eliminarElemento()"><i class="fa fa-trash"></i> Eliminar Selección</button>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- ÁREA DE TRABAJO DEL LIENZO -->
                <div class="designer-canvas-area">
                    
                    <div class="face-switcher w-100 text-center mb-3">
                        <button id="btnFaceFront" class="active" onclick="switchCanvasSide('front')">
                            <i class="fa fa-file-image-o mr-1"></i> Cara 1: ANVERSO
                        </button>
                        <button id="btnFaceBack" onclick="switchCanvasSide('back')">
                            <i class="fa fa-file-text-o mr-1"></i> Cara 2: REVERSO
                        </button>
                    </div>

                    <div class="studio-toolbar d-flex flex-column flex-lg-row justify-content-between align-items-center w-100 mb-3 gap-2">
                        <span class="text-muted small d-none d-xl-block"><i class="fa fa-mouse-pointer text-primary mr-1"></i> Doble clic para editar texto</span>
                        <div class="d-flex flex-wrap w-100 w-lg-auto gap-2 justify-content-center">
                            <button class="btn btn-sm btn-outline-secondary" onclick="undoCanvas()" title="Deshacer"><i class="fa fa-undo"></i></button>
                            <button class="btn btn-sm btn-outline-primary canvas-toolbar-btn" onclick="duplicarElemento()">
                                <i class="fa fa-copy mr-1"></i> Duplicar
                            </button>
                            <button class="btn btn-sm btn-outline-secondary canvas-toolbar-btn" onclick="centrarElemento()" title="Centrar Horizontal"><i class="fa fa-arrows-h mr-1"></i> Centrar H</button>
                            <button class="btn btn-sm btn-outline-secondary canvas-toolbar-btn" onclick="centrarVerticalmente()" title="Centrar Vertical"><i class="fa fa-arrows-v mr-1"></i> Centrar V</button>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="ajustarZoom(-0.1)" title="Alejar"><i class="fa fa-search-minus"></i></button>
                                <button type="button" class="btn btn-outline-secondary font-weight-bold" id="lbl_zoom_canvas" onclick="ajustarZoom(0)">100%</button>
                                <button type="button" class="btn btn-outline-secondary" onclick="ajustarZoom(0.1)" title="Acercar"><i class="fa fa-search-plus"></i></button>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary" onclick="toggleGridCanvas()" title="Mostrar/Ocultar Cuadrícula"><i class="fa fa-th"></i></button>
                            <button class="btn btn-sm btn-outline-danger canvas-toolbar-btn" onclick="limpiarLienzo()"><i class="fa fa-eraser mr-1"></i> Limpiar</button>
                        </div>
                    </div>

                    <div class="canvas-scroll-container">
                        <div class="canvas-wrapper-outer">
                            <canvas id="canvas_editor" width="1000" height="707"></canvas>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Modales -->
    <?php require_once("modalfile.php"); ?>
    <?php require_once("modalogo.php"); ?> 
    <?php require_once("modalvisto.php"); ?> 

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho.</small>
    </footer>

    <?php require_once("../html/MainJs.php"); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script type="text/javascript" src="adminmntplantilla.js?v=<?php echo filemtime('adminmntplantilla.js'); ?>"></script>
</body>
</html>
<?php
  } else {
    header("Location:".Conectar::ruta()."view/404/");
  }
?>