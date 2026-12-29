var canvas;
var currentSide = 'front'; 

// Variables globales para almacenar estado e imágenes
var jsonFront = null;
var jsonBack = null;
var bgFrontUrl = "";
var bgBackUrl = "";
var logoExtraUrl = ""; 
var vistoBuenoUrl = ""; 
var plant_id_global = null;
var hasUnsavedChanges = false;

// ===============================================
// 1. CORRECCIÓN GLOBAL DE CANVAS (FABRIC.JS HD FIX)
// ===============================================
fabric.Text.prototype.textBaseline = 'alphabetic';
fabric.Textbox.prototype.textBaseline = 'alphabetic';
fabric.Object.prototype.objectCaching = false;
fabric.devicePixelRatio = 2; 

// AÑADIR width: 1123, height: 794
if ($('#canvasD').length) fabricCanvasD = new fabric.Canvas('canvasD', { width: 1123, height: 794, backgroundColor: '#ffffff' });
if ($('#canvasP').length) fabricCanvasP = new fabric.Canvas('canvasP', { width: 1123, height: 794, backgroundColor: '#ffffff' });
    
// ===============================================
// 2. COMPRESIÓN OPTIMIZADA DE IMÁGENES (ALTA CALIDAD)
// ===============================================
function comprimirImagen(file, maxWidth, format, quality, callback) {
    var reader = new FileReader();
    reader.onload = function(e) {
        var img = new Image();
        img.onload = function() {
            var w = img.width;
            var h = img.height;
            if (w > maxWidth) {
                h = Math.round((h * maxWidth) / w);
                w = maxWidth;
            }
            var canvasTemp = document.createElement('canvas');
            canvasTemp.width = w;
            canvasTemp.height = h;
            var ctx = canvasTemp.getContext('2d');
            
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';

            if (format === 'image/jpeg') {
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);
            }

            ctx.drawImage(img, 0, 0, w, h);
            var compressedDataUrl = canvasTemp.toDataURL(format, quality);
            callback(compressedDataUrl);
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
}

$(document).ready(function() {
    canvas = new fabric.Canvas('canvas_editor', {
        width: 1123,  // <-- AÑADIR (Ancho exacto A4)
        height: 794,  // <-- AÑADIR (Alto exacto A4)
        backgroundColor: '#ffffff',
        preserveObjectStacking: true,
        enableRetinaScaling: true 
    });

    canvas.on('object:modified', function() { hasUnsavedChanges = true; });
    canvas.on('object:added', function() { hasUnsavedChanges = true; });
    canvas.on('object:removed', function() { hasUnsavedChanges = true; });
    $('#plant_nom, #plant_tipo').on('input change', function() { hasUnsavedChanges = true; });

    canvas.on('object:scaling', function(e) {
        var obj = e.target;
        if (obj.type === 'textbox') {
            var newWidth = obj.width * obj.scaleX;
            obj.set({ width: newWidth, scaleX: 1, scaleY: 1 });
        }
    });

    canvas.on('selection:created', activarInspector);
    canvas.on('selection:updated', activarInspector);
    canvas.on('selection:cleared', desactivarInspector);

    $('#btnOpenModalFondos').click(function() { $('#modalfile').modal('show'); });
    $('#btnOpenModalLogo').click(function() { $('#modalogo').modal('show'); });
    $('#btnOpenModalVisto').click(function() { $('#modalvisto').modal('show'); });

    $('#tem_img').on('change', function(e) {
        if(!e.target.files[0]) return;
        comprimirImagen(e.target.files[0], 2480, 'image/jpeg', 1.0, function(compressedUrl) {
            bgFrontUrl = compressedUrl; 
            $('#tem_img_preview').attr('src', bgFrontUrl).show();
            $('#tem_img_name').text(e.target.files[0].name).show();
            $('#dropzone_info_1').hide();
            $('#btn_clear_tem_img').fadeIn(); 
            hasUnsavedChanges = true;
        });
    });

    $('#btn_clear_tem_img').click(function() {
        limpiarUIModalFondo(1);
        if (currentSide === 'front') {
            canvas.setBackgroundImage(null, canvas.renderAll.bind(canvas));
            canvas.setBackgroundColor('#ffffff', canvas.renderAll.bind(canvas));
        }
        hasUnsavedChanges = true;
    });

    $('#tem_img2').on('change', function(e) {
        if(!e.target.files[0]) return;
        comprimirImagen(e.target.files[0], 2480, 'image/jpeg', 1.0, function(compressedUrl) {
            bgBackUrl = compressedUrl; 
            $('#tem_img2_preview').attr('src', bgBackUrl).show();
            $('#tem_img2_name').text(e.target.files[0].name).show();
            $('#dropzone_info_2').hide();
            $('#btn_clear_tem_img2').fadeIn(); 
            hasUnsavedChanges = true;
        });
    });

    $('#btn_clear_tem_img2').click(function() {
        limpiarUIModalFondo(2);
        if (currentSide === 'back') {
            canvas.setBackgroundImage(null, canvas.renderAll.bind(canvas));
            canvas.setBackgroundColor('#ffffff', canvas.renderAll.bind(canvas));
        }
        hasUnsavedChanges = true;
    });

    $('#file_logo_extra_modal').on('change', function(e) {
        if(!e.target.files[0]) return;
        comprimirImagen(e.target.files[0], 800, 'image/png', 1.0, function(compressedUrl) {
            logoExtraUrl = compressedUrl; 
            $('#logo_extra_preview').attr('src', logoExtraUrl).show();
            $('#logo_extra_name').text(e.target.files[0].name).show();
            $('#dropzone_info_logo').hide();
            $('#btn_clear_logo').fadeIn(); 
        });
    });

    $('#btn_clear_logo').click(function() {
        limpiarUIModalLogo();
        removerObjetoPorIdType('logo_extra');
        hasUnsavedChanges = true;
    });

    $('#file_visto_bueno_modal').on('change', function(e) {
        if(!e.target.files[0]) return;
        comprimirImagen(e.target.files[0], 800, 'image/png', 1.0, function(compressedUrl) {
            vistoBuenoUrl = compressedUrl; 
            $('#visto_bueno_preview').attr('src', vistoBuenoUrl).show();
            $('#visto_bueno_name').text(e.target.files[0].name).show();
            $('#dropzone_info_visto').hide();
            $('#btn_clear_visto').fadeIn(); 
        });
    });

    $('#btn_clear_visto').click(function() {
        limpiarUIModalVisto();
        removerObjetoPorIdType('visto_bueno');
        hasUnsavedChanges = true;
    });

    $('#btnAplicarFondosModal').click(function() { 
        $(this).blur();
        aplicarFondoActual(); 
        hasUnsavedChanges = true; 
        $('#modalfile').modal('hide');
    });

    $('#btnAplicarLogoModal').click(function() {
        $(this).blur();
        if (logoExtraUrl !== "") {
            removerObjetoPorIdType('logo_extra'); 
            fabric.Image.fromURL(logoExtraUrl, function(img) {
                if (!img) return;
                img.scaleToWidth(200); 
                img.set({ left: canvas.width - 250, top: 50, isExtraImage: true, idType: 'logo_extra' }); 
                canvas.add(img); 
                canvas.setActiveObject(img); 
                canvas.requestRenderAll();
                hasUnsavedChanges = true;
                $('#modalogo').modal('hide');
            });
        } else {
            Swal.fire('Atención', 'Primero seleccione una imagen para el logo.', 'warning');
        }
    });

    $('#btnAplicarVistoModal').click(function() {
        $(this).blur();
        if (vistoBuenoUrl !== "") {
            removerObjetoPorIdType('visto_bueno'); 
            fabric.Image.fromURL(vistoBuenoUrl, function(img) {
                if (!img) return;
                img.scaleToWidth(150); 
                img.set({ left: canvas.width / 2 - 75, top: canvas.height / 2, isExtraImage: true, idType: 'visto_bueno' }); 
                canvas.add(img); 
                canvas.setActiveObject(img); 
                canvas.requestRenderAll();
                hasUnsavedChanges = true;
                $('#modalvisto').modal('hide');
            });
        } else {
            Swal.fire('Atención', 'Primero seleccione una imagen de visto bueno.', 'warning');
        }
    });

    $(document).on('keydown', function(e) {
        if ((e.key === 'Delete' || e.key === 'Backspace')) {
            var activeObj = canvas.getActiveObject();
            if (activeObj && !activeObj.isEditing) {
                e.preventDefault();
                eliminarElemento();
            }
        }
    });

    $('#prop_size, #prop_color, #prop_font').on('input change', function() { hasUnsavedChanges = true; });
    
    $('#prop_size').on('input', function() {
        var active = canvas.getActiveObject();
        if (active && active.type === 'textbox') { 
            var val = parseInt($(this).val());
            if (active.isEditing && active.selectionStart !== active.selectionEnd) {
                active.setSelectionStyles({ fontSize: val });
            } else {
                active.set('fontSize', val); 
            }
            active.dirty = true; active.setCoords(); canvas.requestRenderAll(); 
        }
    });

    $('#prop_color').on('input', function() {
        var active = canvas.getActiveObject();
        if (active && active.type === 'textbox') { 
            var val = $(this).val();
            if (active.isEditing && active.selectionStart !== active.selectionEnd) {
                active.setSelectionStyles({ fill: val });
            } else {
                active.set('fill', val); 
            }
            active.dirty = true; canvas.requestRenderAll(); 
        }
    });

    $('#prop_font').on('change', function() {
        var active = canvas.getActiveObject();
        if (active && active.type === 'textbox') { 
            var val = $(this).val();
            if (active.isEditing && active.selectionStart !== active.selectionEnd) {
                active.setSelectionStyles({ fontFamily: val });
            } else {
                active.set('fontFamily', val); 
            }
            active.dirty = true; active.setCoords(); canvas.requestRenderAll(); 
        }
    });

    $('#btn_bold').click(function() {
        hasUnsavedChanges = true;
        var active = canvas.getActiveObject();
        if (active && active.type === 'textbox') {
            if (active.isEditing && active.selectionStart !== active.selectionEnd) {
                var currentStyle = active.getSelectionStyles()[0] || {};
                var isBold = (currentStyle.fontWeight === 'bold');
                active.setSelectionStyles({ fontWeight: isBold ? 'normal' : 'bold' });
            } else {
                active.set('fontWeight', active.fontWeight === 'bold' ? 'normal' : 'bold');
            }
            active.dirty = true; active.setCoords(); canvas.requestRenderAll();
        }
    });

    $('#btn_italic').click(function() {
        hasUnsavedChanges = true;
        var active = canvas.getActiveObject();
        if (active && active.type === 'textbox') {
            if (active.isEditing && active.selectionStart !== active.selectionEnd) {
                var currentStyle = active.getSelectionStyles()[0] || {};
                var isItalic = (currentStyle.fontStyle === 'italic');
                active.setSelectionStyles({ fontStyle: isItalic ? 'normal' : 'italic' });
            } else {
                active.set('fontStyle', active.fontStyle === 'italic' ? 'normal' : 'italic');
            }
            active.dirty = true; active.setCoords(); canvas.requestRenderAll();
        }
    });

    $('#btn_align_left').click(function() { setAlign('left'); hasUnsavedChanges = true; });
    $('#btn_align_center').click(function() { setAlign('center'); hasUnsavedChanges = true; });
    $('#btn_align_right').click(function() { setAlign('right'); hasUnsavedChanges = true; });
    $('#btn_align_justify').click(function() { setAlign('justify-left'); hasUnsavedChanges = true; });

    $('#btnGuardarPlantilla').click(function() { guardarPlantilla(); });

    // ========================================================
    // NUEVA LÓGICA DE CARGA: BUSCAR LA PLANTILLA MAESTRA POR TIPO
    // ========================================================
    $('#plant_tipo').on('change', function() {
        var tipo_doc_seleccionado = $(this).val();

        if (tipo_doc_seleccionado && tipo_doc_seleccionado !== "") {
            $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tipo_doc_seleccionado }, function(data) {
                if (data && data.trim() !== "" && data.trim() !== "null" && data.trim() !== "[]" && data.trim() !== "false") {
                    try {
                        var info = JSON.parse(data);
                        
                        plant_id_global = info.plant_id;
                        $('#plant_nom').val(info.plant_nom);
                        $('#plant_tipo').val(info.plant_tipo);

                        bgFrontUrl = info.bg_anverso || "";
                        bgBackUrl = info.bg_reverso || "";

                        var parseado = JSON.parse(info.plant_json);
                        jsonFront = parseado.front || parseado;
                        jsonBack = parseado.back || null;
                        logoExtraUrl = parseado.logoExtraUrl || "";
                        vistoBuenoUrl = parseado.vistoBuenoUrl || "";

                        if (bgFrontUrl !== "") {
                            $('#tem_img_preview').attr('src', bgFrontUrl).show();
                            $('#tem_img_name').text("Fondo_Anverso.jpg").show();
                            $('#dropzone_info_1').hide();
                            $('#btn_clear_tem_img').show();
                        } else {
                            limpiarUIModalFondo(1);
                        }

                        if (bgBackUrl !== "") {
                            $('#tem_img2_preview').attr('src', bgBackUrl).show();
                            $('#tem_img2_name').text("Fondo_Reverso.jpg").show();
                            $('#dropzone_info_2').hide();
                            $('#btn_clear_tem_img2').show();
                        } else {
                            limpiarUIModalFondo(2);
                        }

                        if (logoExtraUrl !== "") {
                            $('#logo_extra_preview').attr('src', logoExtraUrl).show();
                            $('#logo_extra_name').text("Logo_Flotante.png").show();
                            $('#dropzone_info_logo').hide();
                            $('#btn_clear_logo').show();
                        } else {
                            limpiarUIModalLogo();
                        }

                        if (vistoBuenoUrl !== "") {
                            $('#visto_bueno_preview').attr('src', vistoBuenoUrl).show();
                            $('#visto_bueno_name').text("Visto_Bueno.png").show();
                            $('#dropzone_info_visto').hide();
                            $('#btn_clear_visto').show();
                        } else {
                            limpiarUIModalVisto();
                        }

                        currentSide = 'front';
                        $('.face-switcher button').removeClass('active');
                        $('#btnFaceFront').addClass('active');

                        canvas.clear();
                        const finalizarCargaEditor = function() {
                            if (typeof fabric !== 'undefined' && fabric.util && typeof fabric.util.clearFabricFontCache === 'function') {
                                fabric.util.clearFabricFontCache();
                            }
                            if (jsonFront && Object.keys(jsonFront).length > 0) {
                                canvas.loadFromJSON(jsonFront, function() {
                                    canvas.getObjects().forEach(function(o) {
                                        if (o && o.type === 'textbox') {
                                            if (o.textAlign === 'justify') o.set('textAlign', 'justify-left');
                                            o.dirty = true; o.initDimensions(); o.setCoords();
                                        }
                                    });
                                    aplicarFondoActual();
                                    canvas.requestRenderAll();
                                    setTimeout(function(){ hasUnsavedChanges = false; }, 300);
                                });
                            } else {
                                aplicarFondoActual();
                                setTimeout(function(){ hasUnsavedChanges = false; }, 300);
                            }
                        };
                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(finalizarCargaEditor, finalizarCargaEditor);
                        } else {
                            finalizarCargaEditor();
                        }

                        Swal.fire({
                            toast: true, position: 'top-end', icon: 'success',
                            title: 'Plantilla Maestra Cargada',
                            text: 'Se ha restaurado el diseño universal para ' + tipo_doc_seleccionado,
                            showConfirmButton: false, timer: 3500
                        });

                    } catch(e) {
                        console.error("Error cargando plantilla: ", e);
                    }
                } else {
                    resetearTodoEnLimpio();
                    $('#plant_tipo').val(tipo_doc_seleccionado); // Mantener el selector
                }
            });
        } else {
            resetearTodoEnLimpio();
        }
    });

    // Cargar por defecto la maestra de "Certificado" al entrar
    setTimeout(function(){ $('#plant_tipo').trigger('change'); }, 500);

    $(document).on('click', 'a[href]', function(e) {
        var targetHref = $(this).attr('href');
        var targetBlank = $(this).attr('target');
        
        if (!targetHref || targetHref === '#' || targetHref.indexOf('javascript:') === 0 || targetBlank === '_blank') return;
        if ($(this).data('toggle') === 'modal' || $(this).data('toggle') === 'tab') return;

        if (hasUnsavedChanges) {
            e.preventDefault(); 
            Swal.fire({
                title: 'Cambios sin guardar',
                text: 'Has modificado la plantilla. ¿Deseas guardarla antes de salir?',
                icon: 'warning',
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: '<i class="fa fa-save"></i> Guardar y salir',
                denyButtonText: '<i class="fa fa-sign-out"></i> Salir sin guardar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#10b981',
                denyButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    guardarPlantilla(targetHref);
                } else if (result.isDenied) {
                    hasUnsavedChanges = false;
                    window.location.href = targetHref;
                }
            });
        }
    });

    window.addEventListener('beforeunload', function (e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

});

function removerObjetoPorIdType(type) {
    var objects = canvas.getObjects();
    for (var i = objects.length - 1; i >= 0; i--) {
        if (objects[i] && objects[i].idType === type) {
            canvas.remove(objects[i]);
        }
    }
    canvas.discardActiveObject();
    canvas.requestRenderAll();
}

function limpiarUIModalFondo(num) {
    if (num === 1) {
        $('#tem_img').val(''); 
        bgFrontUrl = "";
        $('#tem_img_preview').hide().attr('src', '');
        $('#tem_img_name').text('').hide();
        $('#dropzone_info_1').show();
        $('#btn_clear_tem_img').hide();
    } else {
        $('#tem_img2').val(''); 
        bgBackUrl = "";
        $('#tem_img2_preview').hide().attr('src', '');
        $('#tem_img2_name').text('').hide();
        $('#dropzone_info_2').show();
        $('#btn_clear_tem_img2').hide();
    }
}

function limpiarUIModalLogo() {
    $('#file_logo_extra_modal').val(''); 
    logoExtraUrl = "";
    $('#logo_extra_preview').hide().attr('src', '');
    $('#logo_extra_name').text('').hide();
    $('#dropzone_info_logo').show();
    $('#btn_clear_logo').hide();
}

function limpiarUIModalVisto() {
    $('#file_visto_bueno_modal').val(''); 
    vistoBuenoUrl = "";
    $('#visto_bueno_preview').hide().attr('src', '');
    $('#visto_bueno_name').text('').hide();
    $('#dropzone_info_visto').show();
    $('#btn_clear_visto').hide();
}

function resetearTodoEnLimpio() {
    plant_id_global = null;
    $('#plant_nom').val('');
    limpiarUIModalFondo(1);
    limpiarUIModalFondo(2);
    limpiarUIModalLogo();
    limpiarUIModalVisto();
    cargarPresetHSJL();
    setTimeout(function(){ hasUnsavedChanges = false; }, 300);
}

// ===============================================
// GUARDADO BLINDADO DE PLANTILLA MAESTRA
// ===============================================
function guardarPlantilla(redirectUrl = null) {
    var nom = $('#plant_nom').val().trim();
    var tipo = $('#plant_tipo').val();
    var usuario_id = $('#usu_idx').val() || 1; 

    if (nom === "") {
        Swal.fire('Atención', 'Ingrese un nombre para la plantilla maestra.', 'warning');
        return false;
    }

    if (currentSide === 'front') {
        jsonFront = canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType']);
        jsonFront.width = canvas.width;
        jsonFront.height = canvas.height;
    }
    if (currentSide === 'back') {
        jsonBack = canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType']);
        jsonBack.width = canvas.width;
        jsonBack.height = canvas.height;
    }
    if (jsonFront && typeof jsonFront === 'object') {
        jsonFront.width = jsonFront.width || canvas.width;
        jsonFront.height = jsonFront.height || canvas.height;
    }
    if (jsonBack && typeof jsonBack === 'object') {
        jsonBack.width = jsonBack.width || canvas.width;
        jsonBack.height = jsonBack.height || canvas.height;
    }

    var packageData = {
        front: jsonFront,
        back: jsonBack,
        logoExtraUrl: logoExtraUrl,
        vistoBuenoUrl: vistoBuenoUrl
    };

    var finalJsonData = JSON.stringify(packageData);

    Swal.fire({
        title: 'Guardando Plantilla Maestra...',
        text: 'Por favor, espere mientras se procesan los datos en el servidor...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    $.ajax({
        url: "../../controller/plantilla.php?op=guardaryeditar",
        type: "POST",
        data: {
            plant_id: plant_id_global || "", 
            tem_id: 0, // <--- AL SER 0, SE VUELVE UNIVERSAL Y NO DEPENDE DE NINGÚN CURSO
            plant_nom: nom, 
            plant_tipo: tipo, 
            bg_anverso: bgFrontUrl || "",
            bg_reverso: bgBackUrl || "",
            plant_json: finalJsonData,
            usu_crea: usuario_id 
        },
        success: function(data) {
            if (!data || data.trim() === "" || data.toLowerCase().includes('error') || data.toLowerCase().includes('notice') || data.toLowerCase().includes('warning')) {
                Swal.fire('Error Interno', 'La base de datos rechazó la solicitud.', 'error');
                return;
            }

            hasUnsavedChanges = false; 
            Swal.fire({
                title: '¡Plantilla Guardada!',
                text: 'Se ha registrado tu diseño maestro universal exitosamente.',
                icon: 'success', 
                confirmButtonColor: '#10b981'
            }).then(() => {
                if(data && !isNaN(parseInt(data.trim()))) {
                    plant_id_global = parseInt(data.trim());
                }
                if (redirectUrl) window.location.href = redirectUrl;
            });
        },
        error: function(xhr, status, error) {
            Swal.fire('Falla de Conexión', 'Ocurrió un problema de red al intentar comunicarse con el servidor.', 'error');
        }
    });
}

function switchCanvasSide(targetSide) {
    if (currentSide === targetSide) return;

    if (currentSide === 'front') {
        jsonFront = canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType']);
        jsonFront.width = canvas.width;
        jsonFront.height = canvas.height;
    } else {
        jsonBack = canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType']);
        jsonBack.width = canvas.width;
        jsonBack.height = canvas.height;
    }

    currentSide = targetSide;
    $('.face-switcher button').removeClass('active');
    
    if(targetSide === 'front') {
        $('#btnFaceFront').addClass('active');
        $('#panel_config_anverso').fadeIn(200);
        $('#panel_config_reverso').hide();
        $('#panel_vars_anverso').fadeIn(200);
        $('#panel_vars_reverso').hide();
        $('#panel_firmas_anverso').fadeIn(200);
        $('#panel_firmas_reverso').hide();
    } else {
        $('#btnFaceBack').addClass('active');
        $('#panel_config_anverso').hide();
        $('#panel_config_reverso').fadeIn(200);
        $('#panel_vars_anverso').hide();
        $('#panel_vars_reverso').fadeIn(200);
        $('#panel_firmas_anverso').hide();
        $('#panel_firmas_reverso').fadeIn(200);
    }

    canvas.clear();
    var jsonToLoad = (targetSide === 'front') ? jsonFront : jsonBack;

    if (jsonToLoad && Object.keys(jsonToLoad).length > 0) {
        canvas.loadFromJSON(jsonToLoad, function() {
            aplicarFondoActual(); 
        });
    } else {
        aplicarFondoActual();
    }
    desactivarInspector();
}

function aplicarFondoActual() {
    var bgToApply = (currentSide === 'front') ? bgFrontUrl : bgBackUrl;
    if(bgToApply && bgToApply !== "") {
        fabric.Image.fromURL(bgToApply, function(img) {
            if (!img || !img.width) return;
            img.set({ scaleX: canvas.width / img.width, scaleY: canvas.height / img.height, originX: 'left', originY: 'top' });
            canvas.setBackgroundImage(img, canvas.renderAll.bind(canvas));
        });
    } else {
        canvas.setBackgroundImage(null, canvas.renderAll.bind(canvas));
        canvas.setBackgroundColor('#ffffff', canvas.renderAll.bind(canvas));
    }
}

// ===============================================
// ACTUALIZACIÓN DEL DISEÑO PREDEFINIDO
// ===============================================
function cargarPresetHSJL() {
    if(currentSide !== 'front') { switchCanvasSide('front'); }

    canvas.clear();
    canvas.setBackgroundColor('#ffffff', canvas.renderAll.bind(canvas));

    var txtTitulo = new fabric.Textbox('CONSTANCIA', { left: canvas.width / 2, top: 90, width: 800, fontSize: 44, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#ff0000', textAlign: 'center', originX: 'center', isVariable: false });
    var txtSub = new fabric.Textbox('O T O R G A D O  A :', { left: canvas.width / 2, top: 150, width: 800, fontSize: 13, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#000000', textAlign: 'center', originX: 'center', isVariable: false });
    
    var txtNombre = new fabric.Textbox('{{PARTICIPANTE}}', { left: canvas.width / 2, top: 185, width: 850, fontSize: 28, fontFamily: 'Montserrat', fontWeight: 'bold', fontStyle: 'italic', fill: '#3b5998', textAlign: 'center', originX: 'center', isVariable: false });
    var line = new fabric.Line([100, 230, 900, 230], { stroke: '#000000', strokeWidth: 2, originX: 'left', isVariable: false });
    
    var txtIntro = new fabric.Textbox('En mérito a su participación en calidad de {{ROL}}\nEn el Programa de:', { left: canvas.width / 2, top: 245, width: 800, fontSize: 14, fontFamily: 'Roboto', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center', isVariable: false });
    var txtCurso = new fabric.Textbox('“{{CURSO}}”', { left: canvas.width / 2, top: 290, width: 850, fontSize: 16, fontFamily: 'Montserrat', fontWeight: 'bold', fontStyle: 'italic', fill: '#005c97', textAlign: 'center', originX: 'center', isVariable: false });
    
    // ETIQUETAS EXACTAS PARA EL REEMPLAZO EN EL BACKEND
    var textoParrafo = 'Organizado por {{DEPTO_ORGANI}}, en coordinación con el Equipo de Gestión de la capacitación y rendimiento de la Unidad de Recursos Humanos, desarrollado en modalidad {{MODALIDAD}}, {{PRON_DIAS}} {{F_EJECUCION}}, con una duración de {{DURACION}} horas cronológicas.';
    var txtParrafo = new fabric.Textbox(textoParrafo, { left: canvas.width / 2, top: 340, width: 840, fontSize: 14, fontFamily: 'Roboto', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center', lineHeight: 1.35, isVariable: false, variableField: 'texto_organizacion' });
    
    var txtFecha = new fabric.Textbox('San Juan de Lurigancho, {{FECHA_EMISION}}', { left: 900, top: 430, width: 400, fontSize: 13, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#000000', textAlign: 'right', originX: 'right', isVariable: false });

    canvas.add(txtTitulo, txtSub, txtNombre, line, txtIntro, txtCurso, txtParrafo, txtFecha);
    insertarBloqueFirmas(2); 
    canvas.requestRenderAll();

    jsonFront = canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType']);
}

// Botón libre del inspector
function insertarParrafoOrganizacion() {
    switchTab('tab-style');
    var texto = 'Organizado por {{DEPTO_ORGANI}}, en coordinación con el Equipo de Gestión de la capacitación y rendimiento de la Unidad de Recursos Humanos, desarrollado en modalidad {{MODALIDAD}}, {{PRON_DIAS}} {{F_EJECUCION}}, con una duración de {{DURACION}} horas cronológicas.';
    var txt = new fabric.Textbox(texto, { left: canvas.width / 2, top: 330, width: 840, fontSize: 14, fontFamily: 'Roboto', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center', lineHeight: 1.35, isVariable: false, variableField: 'texto_organizacion' });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function switchTab(tabId) {
    $('.sidebar-tab-btn').removeClass('active');
    $('.sidebar-content > div').hide();
    $(`button[onclick="switchTab('${tabId}')"]`).addClass('active');
    $(`#${tabId}`).show();
}

function insertarTexto(textoDefecto, fontSize, color, font, esCentrado) {
    switchTab('tab-style');
    var txt = new fabric.Textbox(textoDefecto, { left: canvas.width / 2, top: canvas.height / 2 - 20, width: 500, fontSize: fontSize, fontFamily: font, fontWeight: 'bold', fill: color, textAlign: esCentrado ? 'center' : 'left', originX: esCentrado ? 'center' : 'left', isVariable: false });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarVariable(campo, textoDefecto, fontSize, color, esCentrado, esBold, esItalic) {
    switchTab('tab-style');
    var smartTagMap = {
        'nombres_beneficiario': '{{PARTICIPANTE}}',
        'nombre_formacion': '{{CURSO}}',
        'fecha_emision': '{{FECHA_EMISION}}',
        'codigo_registro': '{{REGISTRO}}',
        'creditos': 'N° Créditos: {{CREDITOS}}\nN° Horas: {{DURACION}} Horas',
        'datos_auspicio': 'Ausp: {{AUSPICIO}}\nCréditos: {{CREDITOS}}'
    };
    var tagFinal = smartTagMap[campo] || textoDefecto;
    
    var txt = new fabric.Textbox(tagFinal, { left: canvas.width / 2, top: canvas.height / 2 - 20, width: 500, fontSize: fontSize, fontFamily: 'Montserrat', fontWeight: esBold ? 'bold' : 'normal', fontStyle: esItalic ? 'italic' : 'normal', fill: color, textAlign: esCentrado ? 'center' : 'left', originX: esCentrado ? 'center' : 'left', isVariable: false });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarTextoMerito() {
    switchTab('tab-style');
    var txt = new fabric.Textbox('En mérito a su participación en calidad de {{ROL}}', { left: canvas.width / 2, top: 245, width: 800, fontSize: 14, fontFamily: 'Roboto', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center', isVariable: false });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarTextoPrograma() {
    switchTab('tab-style');
    var txt = new fabric.Textbox('En el Programa de:\n“{{CURSO}}”', { left: canvas.width / 2, top: 265, width: 800, fontSize: 14, fontFamily: 'Roboto', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center', isVariable: false });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

// Eliminada función duplicada: se mantiene la versión principal insertarParrafoOrganizacion() con {{DEPTO_ORGANI}} y {{F_EJECUCION}}.

function insertarDatosAuspicio() {
    switchTab('tab-style');
    var txt = new fabric.Textbox('Ausp. Acad: {{AUSPICIO}}\nN° Créditos: {{CREDITOS}}', { left: 100, top: 430, width: 300, fontSize: 11, fontFamily: 'Montserrat', fontStyle: 'italic', fontWeight: 'bold', fill: '#000000', textAlign: 'left', originX: 'left', isVariable: false });
    canvas.add(txt); canvas.setActiveObject(txt); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarTablaModulos() {
    switchTab('tab-style');
    var textoReserva = "TABLA DE MÓDULOS (Generación Automática)\n----------------------------------------------------------------------\n1.   PROCESO DEL CUIDADO DE ENFERMERÍA EN HOSPITALIZACIÓN\n2.   CONSULTORIO DE LACTANCIA MATERNA\n3.   CUIDADO CENTRADO EN LA FAMILIA\n----------------------------------------------------------------------\n* Redimensione esta caja para definir el tamaño de la tabla final.";
    var txtTabla = new fabric.Textbox(textoReserva, { left: canvas.width / 2, top: canvas.height / 2, width: 650, fontSize: 12, fontFamily: 'Roboto', fill: '#334155', textAlign: 'left', originX: 'center', lineHeight: 1.5, backgroundColor: '#f1f5f9', isVariable: true, variableField: 'tabla_modulos' });
    canvas.add(txtTabla); canvas.setActiveObject(txtTabla); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarLineaDecorativa() {
    var line = new fabric.Line([150, canvas.height / 2, 850, canvas.height / 2], { stroke: '#1e293b', strokeWidth: 2, originX: 'left', isVariable: false });
    canvas.add(line); canvas.setActiveObject(line); canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarBloqueFirmas(cantidad) {
    canvas.getObjects().forEach(obj => { if (obj.isSignature) canvas.remove(obj); });
    var topPos = 560;
    var firmasData = [
        { nombre: 'M.C. OFELIA ROSAURA AGUIRRE ROMERO', cargo: 'Directora Ejecutiva\nHospital San Juan de Lurigancho' },
        { nombre: 'LIC. DAVID JULIO RAMOS RAMOS', cargo: 'Jefe de la Unidad de Recursos Humanos\nHospital San Juan de Lurigancho' },
        { nombre: 'MG. ALEJANDRO ARROYO MEDINA', cargo: 'Jefe del Departamento de Enfermería\nHospital San Juan de Lurigancho' }
    ];

    var posicionesX = [];
    if (cantidad === 3) posicionesX = [180, 500, 820]; 
    else if (cantidad === 2) posicionesX = [300, 700];
    else if (cantidad === 1) posicionesX = [500];

    posicionesX.forEach((posX, idx) => {
        var lineFirma = new fabric.Line([posX - 125, topPos, posX + 125, topPos], { stroke: '#000000', strokeWidth: 1.5, isSignature: true });
        var txtNombreFirma = new fabric.Textbox(firmasData[idx].nombre, { left: posX, top: topPos + 5, width: 250, fontSize: 10, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#000000', textAlign: 'center', originX: 'center', isSignature: true });
        var txtCargoFirma = new fabric.Textbox(firmasData[idx].cargo, { left: posX, top: topPos + 18, width: 250, fontSize: 10, fontFamily: 'Montserrat', fontWeight: 'normal', fill: '#000000', textAlign: 'center', originX: 'center', isSignature: true });
        canvas.add(lineFirma, txtNombreFirma, txtCargoFirma);
    });
    canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function activarInspector() {
    var active = canvas.getActiveObject();
    if (active && active.type === 'textbox') {
        $('#inspector_element').css({'opacity': '1', 'pointer-events': 'auto'});
        $('#prop_size').val(active.fontSize);
        $('#prop_color').val(active.fill);
        $('#prop_font').val(active.fontFamily);
    }
}

function desactivarInspector() { $('#inspector_element').css({'opacity': '0.4', 'pointer-events': 'none'}); }

function setAlign(align) {
    var active = canvas.getActiveObject();
    if (active && active.type === 'textbox') { active.set('textAlign', align); active.dirty = true; active.setCoords(); canvas.requestRenderAll(); hasUnsavedChanges = true;}
}
function centrarElemento() {
    var active = canvas.getActiveObject();
    if (active) { active.viewportCenterH(); active.dirty = true; active.setCoords(); canvas.requestRenderAll(); hasUnsavedChanges = true;}
}
function traerAlFrente() {
    var active = canvas.getActiveObject();
    if (active) { canvas.bringToFront(active); canvas.requestRenderAll(); hasUnsavedChanges = true;}
}
function enviarAlFondo() {
    var active = canvas.getActiveObject();
    if (active) { canvas.sendToBack(active); canvas.requestRenderAll(); hasUnsavedChanges = true;}
}
function eliminarElemento() {
    var activeObject = canvas.getActiveObject();
    if (activeObject) { 
        if (activeObject.type === 'activeSelection') {
            activeObject.forEachObject(function(obj) {
                if (obj.idType === 'logo_extra') limpiarUIModalLogo();
                if (obj.idType === 'visto_bueno') limpiarUIModalVisto();
                canvas.remove(obj);
            });
        } else {
            if (activeObject.idType === 'logo_extra') limpiarUIModalLogo();
            if (activeObject.idType === 'visto_bueno') limpiarUIModalVisto();
            canvas.remove(activeObject); 
        }
        canvas.discardActiveObject(); 
        canvas.requestRenderAll(); 
        hasUnsavedChanges = true;
    }
}

function limpiarLienzo() {
    Swal.fire({ 
        title: '¿Limpiar lienzo?', 
        text: 'Se eliminarán todos los elementos e imágenes del lienzo.', 
        icon: 'warning', 
        showCancelButton: true, 
        confirmButtonText: 'Sí, limpiar', 
        confirmButtonColor: '#ef4444'
    }).then((r) => { 
        if (r.isConfirmed) { 
            canvas.clear(); 
            canvas.setBackgroundImage(null, canvas.renderAll.bind(canvas));
            canvas.setBackgroundColor('#ffffff', canvas.renderAll.bind(canvas)); 
            if (currentSide === 'front') bgFrontUrl = "";
            if (currentSide === 'back') bgBackUrl = "";
            limpiarUIModalLogo();
            limpiarUIModalVisto();
            hasUnsavedChanges = true;
        } 
    });
}

function duplicarElemento() {
    var activeObject = canvas.getActiveObject();
    if (!activeObject) {
        Swal.fire({ icon: 'info', title: 'Atención', text: 'Primero seleccione un objeto del lienzo para duplicarlo.'});
        return;
    }
    activeObject.clone(function(cloned) {
        canvas.discardActiveObject();
        cloned.set({ left: cloned.left + 20, top: cloned.top + 20, evented: true });
        if (cloned.type === 'activeSelection') {
            cloned.canvas = canvas;
            cloned.forEachObject(function(obj) { canvas.add(obj); });
            cloned.setCoords();
        } else {
            canvas.add(cloned);
        }
        canvas.setActiveObject(cloned);
        canvas.requestRenderAll();
        hasUnsavedChanges = true;
    });
}

// =========================================================================
// HERRAMIENTAS AVANZADAS DEL ESTUDIO DE PLANTILLAS
// =========================================================================
let editorZoomLevel = 1;
let canvasUndoStack = [];
let isRestoringUndo = false;

$(document).ready(function() {
    if (typeof canvas !== 'undefined' && canvas) {
        const pushUndoState = () => {
            if (isRestoringUndo) return;
            try {
                canvasUndoStack.push(JSON.stringify(canvas.toJSON(['isVariable', 'variableField', 'isSignature', 'isExtraImage', 'idType'])));
                if (canvasUndoStack.length > 25) canvasUndoStack.shift();
            } catch (e) {}
        };
        canvas.on('object:modified', pushUndoState);
        canvas.on('object:added', pushUndoState);
        canvas.on('object:removed', pushUndoState);

        canvas.on('selection:created', syncExtraInspector);
        canvas.on('selection:updated', syncExtraInspector);
    }

    $('#btn_underline').on('click', function() {
        let obj = canvas.getActiveObject();
        if (!obj) return;
        obj.set('underline', !obj.underline);
        $(this).toggleClass('active', !!obj.underline);
        canvas.requestRenderAll();
        hasUnsavedChanges = true;
    });

    $('#btn_uppercase').on('click', function() {
        let obj = canvas.getActiveObject();
        if (!obj || typeof obj.text !== 'string') return;
        let isUpper = obj.text === obj.text.toUpperCase();
        obj.set('text', isUpper ? obj.text.toLowerCase() : obj.text.toUpperCase());
        canvas.requestRenderAll();
        hasUnsavedChanges = true;
    });

    $('#prop_lineheight').on('change input', function() {
        let obj = canvas.getActiveObject();
        if (!obj) return;
        obj.set('lineHeight', parseFloat($(this).val()) || 1.2);
        canvas.requestRenderAll();
        hasUnsavedChanges = true;
    });

    $('#prop_opacity').on('change input', function() {
        let obj = canvas.getActiveObject();
        if (!obj) return;
        let op = Math.max(0.1, Math.min(1, (parseFloat($(this).val()) || 100) / 100));
        obj.set('opacity', op);
        canvas.requestRenderAll();
        hasUnsavedChanges = true;
    });
});

function syncExtraInspector() {
    let obj = canvas.getActiveObject();
    if (!obj) return;
    $('#btn_underline').toggleClass('active', !!obj.underline);
    $('#prop_lineheight').val(obj.lineHeight || 1.2);
    $('#prop_opacity').val(Math.round((obj.opacity !== undefined ? obj.opacity : 1) * 100));
    let locked = !!obj.lockMovementX;
    $('#btn_lock_obj').html(locked ? '<i class="fa fa-unlock mr-1"></i> Desbloquear Posición' : '<i class="fa fa-lock mr-1"></i> Bloquear Posición');
}

function undoCanvas() {
    if (canvasUndoStack.length < 2) {
        Swal.fire({ icon: 'info', title: 'Sin cambios previos', text: 'No hay acciones anteriores para deshacer.', timer: 1400, showConfirmButton: false });
        return;
    }
    canvasUndoStack.pop();
    let prev = canvasUndoStack[canvasUndoStack.length - 1];
    isRestoringUndo = true;
    canvas.loadFromJSON(prev, function() {
        aplicarFondoActual();
        canvas.requestRenderAll();
        isRestoringUndo = false;
    });
}

function centrarVerticalmente() {
    let obj = canvas.getActiveObject();
    if (!obj) return;
    obj.set('top', canvas.height / 2);
    if (obj.originY !== 'center') obj.set('top', (canvas.height - obj.getScaledHeight()) / 2);
    obj.setCoords();
    canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function ajustarZoom(delta) {
    if (delta === 0) editorZoomLevel = 1;
    else editorZoomLevel = Math.max(0.5, Math.min(1.5, parseFloat((editorZoomLevel + delta).toFixed(2))));
    $('.canvas-wrapper-outer').css('transform', `scale(${editorZoomLevel})`);
    $('#lbl_zoom_canvas').text(Math.round(editorZoomLevel * 100) + '%');
}

function toggleGridCanvas() {
    $('.canvas-wrapper-outer').toggleClass('no-grid');
}

function toggleBloquearObjeto() {
    let obj = canvas.getActiveObject();
    if (!obj) return;
    let lock = !obj.lockMovementX;
    obj.set({
        lockMovementX: lock,
        lockMovementY: lock,
        lockScalingX: lock,
        lockScalingY: lock,
        lockRotation: lock
    });
    syncExtraInspector();
    canvas.requestRenderAll();
}

function insertarCajaDecorativa() {
    switchTab('tab-style');
    let rect = new fabric.Rect({
        left: canvas.width / 2,
        top: canvas.height / 2,
        originX: 'center',
        originY: 'center',
        width: 300,
        height: 120,
        fill: 'transparent',
        stroke: '#005c97',
        strokeWidth: 2
    });
    canvas.add(rect);
    canvas.setActiveObject(rect);
    canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function insertarCuadroRegistroOficial() {
    switchTab('tab-style');
    let baseX = canvas.width - 330;
    let baseY = canvas.height - 190;

    let boxOuter = new fabric.Rect({ left: baseX, top: baseY, width: 260, height: 130, fill: '#ffffff', stroke: '#334155', strokeWidth: 1.5 });
    let headerBg = new fabric.Rect({ left: baseX, top: baseY, width: 260, height: 30, fill: '#e2e8f0', stroke: '#334155', strokeWidth: 1.5 });
    let divider = new fabric.Line([baseX + 130, baseY, baseX + 130, baseY + 130], { stroke: '#334155', strokeWidth: 1.5 });
    let lblReg = new fabric.Textbox('N° REGISTRO', { left: baseX + 65, top: baseY + 8, width: 120, fontSize: 11, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#0f172a', textAlign: 'center', originX: 'center' });
    let lblSello = new fabric.Textbox('SELLO', { left: baseX + 195, top: baseY + 8, width: 120, fontSize: 11, fontFamily: 'Montserrat', fontWeight: 'bold', fill: '#0f172a', textAlign: 'center', originX: 'center' });
    let valReg = new fabric.Textbox('{{REGISTRO}}', { left: baseX + 65, top: baseY + 62, width: 120, fontSize: 13, fontFamily: 'Montserrat', fontWeight: 'bold', fontStyle: 'italic', fill: '#000000', textAlign: 'center', originX: 'center' });

    canvas.add(boxOuter, headerBg, divider, lblReg, lblSello, valReg);
    canvas.setActiveObject(valReg);
    canvas.requestRenderAll();
    hasUnsavedChanges = true;
}

function previsualizarPlantillaPDF() {
    if (typeof jsPDF === 'undefined') {
        Swal.fire('Error', 'Librería jsPDF no cargada.', 'error');
        return;
    }
    canvas.discardActiveObject();
    canvas.renderAll();
    let imgData = canvas.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.0 });
    let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
    doc.addImage(imgData, 'JPEG', 0, 0, 297, 210);
    window.open(doc.output('bloburl'), '_blank');
}

function exportarDisenoJSON() {
    if (typeof canvas === 'undefined' || !canvas) return;
    var nom = ($('#plant_nom').val() || 'Plantilla_HSJL').replace(/[^A-Za-z0-9_-]/g, '_');
    var dataStr = JSON.stringify(canvas.toJSON(['width', 'height']), null, 2);
    var blob = new Blob([dataStr], { type: 'application/json;charset=utf-8;' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = nom + '.json';
    a.click();
}
