// ==========================================
// VARIABLES GLOBALES Y DE PAGINACIÓN NATIVA
// ==========================================
let consultaDataLocal = [];     
let consultaDataFiltered = [];  
let currentPage = 1;
let currentLimit = 10;
let currentSortColumn = -1; 
let isAscending = true;
let fabricCanvasD = null;
let fabricCanvasP = null;

$(document).ready(function(){

    if (typeof fabric !== 'undefined') {
        fabric.Text.prototype.textBaseline = 'alphabetic';
        fabric.Textbox.prototype.textBaseline = 'alphabetic';
        fabric.Object.prototype.objectCaching = false;
        if ($('#canvasD').length) fabricCanvasD = new fabric.Canvas('canvasD', { width: 1123, height: 794, backgroundColor: '#ffffff' });
        if ($('#canvasP').length) fabricCanvasP = new fabric.Canvas('canvasP', { width: 1123, height: 794, backgroundColor: '#ffffff' });
    }

    $('[data-toggle="popover"]').popover();

    // Configurar el ordenamiento al hacer clic en las cabeceras principales
    configurarOrdenamientoCabeceras();

    // ==========================================
    // EVENTO PRINCIPAL DE CONSULTA
    // ==========================================
    $("#btnconsultar").click(function(){
        var pers_dni = $("#pers_dni").val().trim();
        
        if (pers_dni.length === 0){
            Swal.fire({
                title: 'Error!', text: 'Ingrese un DNI o carnet de extranjería válido', icon: 'error', confirmButtonText: 'Aceptar'
            });
        } else {
            $('#tbody_tema_data').html('<tr><td colspan="4" class="text-center text-muted py-5"><i class="fa fa-spinner fa-spin fa-3x mb-3 d-block opacity-50 text-primary"></i>Consultando la base de datos...</td></tr>');
            validarpersonalPorDni(pers_dni);
        }
    });

    $('#pers_dni').keypress(function(e){
        if(e.which == 13){ $('#btnconsultar').click(); }
    });

    // ==========================================
    // EVENTOS DE LA TABLA NATIVA
    // ==========================================
    
    // Buscador general (superior y ÚNICO)
    $('#custom_search').on('keyup', function() { aplicarFiltrosLocales(); });
    
    // Selector de cantidad de registros
    $('#custom_limit').change(function() { 
        currentLimit = parseInt($(this).val()); 
        currentPage = 1; 
        renderizarTabla(); 
    });

    // Controles de paginación
    $('#btnPagePrev').click(function() { 
        if (currentPage > 1) { currentPage--; renderizarTabla(); } 
    });
    $('#btnPageNext').click(function() { 
        let totalPages = Math.ceil(consultaDataFiltered.length / currentLimit) || 1;
        if (currentPage < totalPages) { currentPage++; renderizarTabla(); } 
    });

});

function resetearTablaConsulta(mensaje = 'Ingrese su DNI en la parte superior para consultar.') {
    consultaDataLocal = [];
    consultaDataFiltered = [];
    currentPage = 1;
    $('#tbody_tema_data').html(`<tr><td colspan="4" class="text-center text-muted py-5"><i class="fa fa-id-card-o fa-3x mb-3 d-block opacity-25 text-primary"></i><span class="font-weight-medium">${mensaje}</span></td></tr>`);
    actualizarControlesPaginacion(0);
}

function resetearPanelServidor() {
    $('#panel_info_servidor').html(`
        <p class="text-muted small mb-3">
            Para proteger su información personal, la consulta requiere validar su <strong>DNI</strong> junto con el <strong>correo electrónico</strong> registrado en Recursos Humanos.
        </p>
        <ul class="list-unstyled small text-secondary mb-0">
            <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Paso 1: Ingrese su número de DNI.</li>
            <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Paso 2: Confirme su correo institucional o personal registrado.</li>
            <li><i class="fa fa-check-circle text-success mr-2"></i> Paso 3: Descargue sus constancias o certificados en PDF.</li>
        </ul>
    `);
}

function mostrarResumenServidor(persona, totalDocs) {
    $('#panel_info_servidor').html(`
        <div class="alert alert-success py-2 px-3 small mb-3">
            <i class="fa fa-check-circle mr-1"></i> Identidad verificada correctamente.
        </div>
        <div class="p-3 rounded bg-light border text-center">
            <span class="small text-muted d-block">Documentos Encontrados</span>
            <strong class="h3 text-primary font-weight-bold mb-0">${totalDocs}</strong>
        </div>
    `);
}

function enmascararCorreo(correo) {
    const partes = String(correo).split('@');
    if (partes.length !== 2) return '***';
    const user = partes[0];
    const vis = user.length > 2 ? user.substring(0, 2) : user.substring(0, 1);
    return vis + '***@' + partes[1];
}

// ==========================================
// FUNCIÓN DE CONSULTA SEGURA POR DNI + CORREO + OTP
// ==========================================
function validarpersonalPorDni(pers_dni) {
    $.post("../../controller/consulta.php?op=buscar_dni", { pers_dni: pers_dni }, function (res) {
        if (res && res.error) {
            Swal.fire({
                title: '¡Atención!', text: res.mensaje || 'No se pudo validar el documento ingresado.', icon: 'warning', confirmButtonText: 'Entendido'
            });
            $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias');
            resetearPanelServidor();
            resetearTablaConsulta();
            return;
        }

        if (!res || !res.encontrado) {
            Swal.fire({
                title: 'DNI no encontrado', text: 'Usted no se encuentra registrado en el sistema.', icon: 'warning', confirmButtonText: 'Entendido'
            });
            $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias');
            resetearPanelServidor();
            resetearTablaConsulta();
            return;
        }

        if (!res.tiene_correo) {
            Swal.fire({
                title: 'Correo no registrado',
                text: 'No posee ningún correo electrónico registrado en su ficha. Por favor, solicite a la Unidad de Recursos Humanos ingresar su correo para poder validar su identidad y consultar sus constancias.',
                icon: 'warning',
                confirmButtonText: 'Entendido'
            });
            $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias');
            resetearPanelServidor();
            resetearTablaConsulta('Debe solicitar a Recursos Humanos registrar su correo electrónico.');
            return;
        }

        const nombreSeguro = $('<div>').text(res.pers_nom).html();
        Swal.fire({
            title: 'Paso 1: Validar Correo Electrónico',
            html: `Se encontró a <strong>${nombreSeguro}</strong>.<br><span class="small text-muted">Ingrese su correo registrado (pista: <b>${res.correo_pista}</b>) para enviarle una contraseña temporal:</span>`,
            input: 'email',
            inputPlaceholder: 'correo@ejemplo.com',
            showCancelButton: true,
            confirmButtonColor: '#005c97',
            confirmButtonText: 'Enviar Contraseña Temporal',
            cancelButtonText: 'Cancelar',
            showLoaderOnConfirm: true,
            preConfirm: async (correo) => {
                if (!correo || !correo.trim()) {
                    Swal.showValidationMessage('Ingrese su correo electrónico.');
                    return false;
                }
                try {
                    const formData = new URLSearchParams();
                    formData.append('pers_dni', pers_dni);
                    formData.append('correo', correo.trim());
                    const resp = await fetch('../../controller/consulta.php?op=enviar_codigo_acceso', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: formData.toString()
                    });
                    const parsed = await resp.json();
                    if (!parsed.ok) {
                        Swal.showValidationMessage(parsed.mensaje || 'No se pudo validar el correo.');
                        return false;
                    }
                    return parsed;
                } catch (err) {
                    Swal.showValidationMessage('Error de conexión con el servidor.');
                    return false;
                }
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((step1) => {
            if (!step1.isConfirmed || !step1.value) {
                $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias');
                resetearPanelServidor();
                resetearTablaConsulta();
                return;
            }

            let infoEnvio = step1.value;

            Swal.fire({
                title: 'Paso 2: Ingrese la Clave Enviada a su Correo',
                html: `<div class="alert alert-info py-2 mb-2 small text-left"><i class="fa fa-envelope-o mr-1"></i> ${infoEnvio.mensaje}</div>`,
                input: 'text',
                inputPlaceholder: 'Ingrese los 6 dígitos recibidos',
                inputAttributes: {
                    maxlength: 6,
                    inputmode: 'numeric',
                    autocomplete: 'one-time-code'
                },
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Acceder a mis Documentos',
                cancelButtonText: 'Cancelar',
                showLoaderOnConfirm: true,
                preConfirm: async (codigo) => {
                    if (!codigo || !codigo.trim()) {
                        Swal.showValidationMessage('Ingrese la clave enviada a su correo electrónico.');
                        return false;
                    }
                    try {
                        const formData = new URLSearchParams();
                        formData.append('pers_dni', pers_dni);
                        formData.append('codigo', codigo.trim());
                        const resp = await fetch('../../controller/consulta.php?op=validar_codigo_acceso', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: formData.toString()
                        });
                        const parsed = await resp.json();
                        if (!parsed.ok) {
                            Swal.showValidationMessage(parsed.mensaje || 'Clave incorrecta o expirada.');
                            return false;
                        }
                        return parsed;
                    } catch (err) {
                        Swal.showValidationMessage('Error de conexión al validar la clave.');
                        return false;
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((step2) => {
                if (step2.isConfirmed && step2.value && step2.value.ok) {
                    $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias de: <span class="text-dark">' + nombreSeguro + '</span>');
                    $('#custom_search').val('');
                    window._personaActualConsulta = Object.assign({}, res, {
                        pers_unidad_organica: step2.value.pers_unidad_organica || res.pers_unidad_organica || '',
                        pers_condicion: step2.value.pers_condicion || res.pers_condicion || ''
                    });
                    cargarTablaConstancias(res.pers_id);
                } else {
                    $("#lbldatos").html('<i class="fa fa-list-alt mr-2"></i> Listado de Constancias');
                    resetearPanelServidor();
                    resetearTablaConsulta();
                }
            });
        });
    }, 'json').fail(function(jqXHR, textStatus) {
        Swal.fire({
            title: 'Error de conexión', text: 'Error en la consulta al servidor: ' + textStatus, icon: 'error', confirmButtonText: 'Aceptar'
        });
        $('#tbody_tema_data').html('<tr><td colspan="4" class="text-center text-danger py-5">Error de conexión.</td></tr>');
        actualizarControlesPaginacion(0);
    });
}

function cargarTablaConstancias(pers_id) {
    let tip_doc_context = $('#context_tip_doc').val() || 'Constancia';

    $.ajax({
        url: "../../controller/personal.php?op=listar_tema",
        type: "post",
        data: { pers_id: pers_id, tip_doc: tip_doc_context },
        dataType: "json",
        success: function(response) {
            consultaDataLocal = (response && response.aaData) ? response.aaData : [];
            if (window._personaActualConsulta) {
                mostrarResumenServidor(window._personaActualConsulta, consultaDataLocal.length);
            }
            if (consultaDataLocal.length > 0) {
                aplicarFiltrosLocales();
            } else {
                consultaDataFiltered = [];
                currentPage = 1;
                $('#tbody_tema_data').html('<tr><td colspan="4" class="text-center text-muted py-5"><i class="fa fa-folder-open-o fa-3x mb-3 d-block opacity-50 text-primary"></i>Aún no cuenta con constancias registradas.</td></tr>');
                actualizarControlesPaginacion(0);
            }
        },
        error: function() {
            consultaDataLocal = [];
            consultaDataFiltered = [];
            currentPage = 1;
            $('#tbody_tema_data').html('<tr><td colspan="4" class="text-center text-danger py-5"><i class="fa fa-exclamation-triangle fa-3x mb-3 d-block opacity-50"></i>Error al obtener los datos de la tabla.</td></tr>');
            actualizarControlesPaginacion(0);
        }
    });
}

// ==========================================
// ORDENAMIENTO EN CABECERAS PRINCIPALES
// ==========================================
function configurarOrdenamientoCabeceras() {
    let theadRow = $('#tema_data_custom thead tr');

    theadRow.find('th').each(function() {
        let th = $(this);
        let index = th.data('colindex');

        // Solo aplicamos ordenamiento si la columna tiene el data-colindex
        if (index !== undefined) {
            th.on('click', function() {
                if (currentSortColumn === index) {
                    isAscending = !isAscending;
                } else {
                    currentSortColumn = index;
                    isAscending = true;
                }
                
                // Resetear todos los íconos
                theadRow.find('th[data-colindex] i.fa-sort, th[data-colindex] i.fa-sort-asc, th[data-colindex] i.fa-sort-desc').remove();
                theadRow.find('th[data-colindex]').append(' <i class="fa fa-sort text-muted ml-1 opacity-50"></i>');

                // Poner ícono activo
                th.find('i').remove();
                let icon = isAscending ? ' <i class="fa fa-sort-asc text-primary ml-1"></i>' : ' <i class="fa fa-sort-desc text-primary ml-1"></i>';
                th.append(icon);

                aplicarFiltrosLocales(); 
            });
        }
    });
}

function limpiarTextoHTML(htmlContent) {
    let tmp = document.createElement("DIV");
    tmp.innerHTML = htmlContent || "";
    return (tmp.textContent || tmp.innerText || "").toLowerCase().trim();
}

function aplicarFiltrosLocales() {
    let fGeneral = ($('#custom_search').val() || "").trim().toLowerCase();
    
    // Ahora solo validamos cruzando la fila con el buscador general único
    consultaDataFiltered = consultaDataLocal.filter(row => {
        let rowFullText = row.map(cell => limpiarTextoHTML(cell)).join(" "); 
        return fGeneral === "" || rowFullText.includes(fGeneral);
    });

    if (currentSortColumn !== -1) {
        consultaDataFiltered.sort((a, b) => {
            let valA = limpiarTextoHTML(a[currentSortColumn]);
            let valB = limpiarTextoHTML(b[currentSortColumn]);

            if (!isNaN(valA) && !isNaN(valB)) {
                return isAscending ? parseFloat(valA) - parseFloat(valB) : parseFloat(valB) - parseFloat(valA);
            }
            
            if (valA < valB) return isAscending ? -1 : 1;
            if (valA > valB) return isAscending ? 1 : -1;
            return 0;
        });
    }

    currentPage = 1; 
    renderizarTabla();
}

// ==========================================
// RENDERIZADO DE LA TABLA NATIVA
// ==========================================
function renderizarTabla() {
    let tbody = $('#tbody_tema_data');
    tbody.empty();

    if (consultaDataFiltered.length === 0) {
        tbody.append('<tr><td colspan="4" class="text-center text-muted py-5"><i class="fa fa-search-minus fa-3x mb-3 d-block opacity-50 text-secondary"></i>No se encontraron coincidencias.</td></tr>');
        actualizarControlesPaginacion(0);
        return;
    }

    let startIndex = (currentPage - 1) * currentLimit;
    let endIndex = startIndex + currentLimit;
    let paginatedData = consultaDataFiltered.slice(startIndex, endIndex);

    paginatedData.forEach(row => {
        let tr = $('<tr>');
        
        tr.append(`<td><div class="font-weight-bold text-dark" style="white-space: normal; min-width: 200px;">${row[0] || ''}</div></td>`); 
        tr.append(`<td>${row[1] || ''}</td>`); 
        tr.append(`<td class="text-center font-weight-bold text-secondary">${row[2] || ''}</td>`); 
        tr.append(`<td class="text-center">${row[3] || ''}</td>`); 

        tbody.append(tr);
    });

    actualizarControlesPaginacion(consultaDataFiltered.length);
}

function actualizarControlesPaginacion(totalRecords) {
    let totalPages = Math.ceil(totalRecords / currentLimit) || 1;

    $('#custom_page_indicator').text(`Página ${currentPage} de ${totalPages}`);
    
    let startRec = totalRecords === 0 ? 0 : ((currentPage - 1) * currentLimit) + 1;
    let endRec = Math.min(currentPage * currentLimit, totalRecords);
    
    if(totalRecords === 0) {
        $('#custom_pagination_info').text(`Esperando consulta...`);
    } else {
        $('#custom_pagination_info').text(`Mostrando ${startRec} al ${endRec} de ${totalRecords} registros`);
    }

    $('#btnPagePrev').prop('disabled', currentPage === 1);
    $('#btnPageNext').prop('disabled', currentPage === totalPages || totalRecords === 0);
}

// ==========================================
// FUNCIÓN PARA ABRIR LA CONSTANCIA (RENDERIZADO PDF)
// ==========================================
window.constancia = function(temd_id, tipoDoc){
    abrirModalVisor(temd_id, tipoDoc);
};
window.certificado = function(temd_id, tipoDoc){
    abrirModalVisor(temd_id, tipoDoc || 'Certificado');
};

function obtenerPlantillaMaestra(tipoDoc) {
    const ordenTipos = [];
    const principal = tipoDoc && tipoDoc.toLowerCase().includes('certific') ? 'Certificado' : 'Constancia';
    ordenTipos.push(principal);
    ordenTipos.push(principal === 'Constancia' ? 'Certificado' : 'Constancia');

    const consultarTipo = (tipo) => {
        return $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tipo })
            .then(data => {
                if (data && data.trim() !== "" && data.trim() !== "null" && data.trim() !== "[]" && data.trim() !== "false") {
                    try {
                        const parsed = JSON.parse(data);
                        if (parsed && parsed.plant_id) return parsed;
                    } catch (e) {}
                }
                return null;
            });
    };

    return consultarTipo(ordenTipos[0]).then(res => res || consultarTipo(ordenTipos[1]));
}

function generarPDFDesdeJSON(jsonGenerado, plantillaData, temd_id) {
    $.post("../../controller/consulta.php?op=registrar_descarga", {
        temd_id: temd_id,
        origen: "CONSULTA_PUBLICA"
    });
    const jsonFront = jsonGenerado.front || jsonGenerado;
    const jsonBack = jsonGenerado.back || null;
    const bgFrontUrl = plantillaData.bg_anverso || jsonGenerado.bgFrontUrl || "";
    const bgBackUrl = plantillaData.bg_reverso || jsonGenerado.bgBackUrl || "";

    esperarFuentesPlantilla(function() {
        fabricCanvasD.clear();
        fabricCanvasD.loadFromJSON(jsonFront, function() {
            ajustarTextosResponsivosCanvas(fabricCanvasD, jsonFront);
            aplicarFondoCanvas(fabricCanvasD, bgFrontUrl, function() {
                estamparQRValidezCanvas(fabricCanvasD, jsonGenerado, function() {
                    const imgDataAnverso = fabricCanvasD.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                    const abrirODescargar = (doc) => {
                        const win = window.open(doc.output('bloburl'), '_blank');
                        if (!win) {
                            doc.save(`Constancia_${temd_id}.pdf`);
                        }
                    };

                    if (jsonBack && Object.keys(jsonBack).length > 0) {
                        fabricCanvasP.clear();
                        fabricCanvasP.loadFromJSON(jsonBack, function() {
                            ajustarTextosResponsivosCanvas(fabricCanvasP, jsonBack);
                            aplicarFondoCanvas(fabricCanvasP, bgBackUrl, function() {
                                const imgDataReverso = fabricCanvasP.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                                const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                                doc.addImage(imgDataAnverso, 'JPEG', 0, 0, 297, 210);
                                doc.addPage();
                                doc.addImage(imgDataReverso, 'JPEG', 0, 0, 297, 210);
                                abrirODescargar(doc);
                            });
                        });
                    } else {
                        const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                        doc.addImage(imgDataAnverso, 'JPEG', 0, 0, 297, 210);
                        abrirODescargar(doc);
                    }
                });
            });
        });
    });
}

function abrirModalVisor(temd_id, tipoDoc) {
    Swal.fire({
        title: 'Abrir Documento Digital',
        text: 'Está a punto de visualizar su constancia oficial. ¿Desea continuar?',
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#005c97',
        confirmButtonText: '<i class="fa fa-external-link mr-1"></i> Sí, visualizar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (!result.isConfirmed) return;

        if (!fabricCanvasD || typeof jsPDF === 'undefined') {
            Swal.fire('Error', 'No se cargaron las librerías para generar el PDF.', 'error');
            return;
        }

        Swal.fire({
            title: 'Generando Documento...',
            text: 'Verificando versión firmada digitalmente y diseño oficial...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        // 1. Si existe un PDF firmado criptográficamente con Firma Perú (PAdES / DNIe), entregar ese archivo exacto
        $.post("../../controller/firmaperu.php?op=verificar_firmado_temd", { temd_id: temd_id }, function(fpRes) {
            let fp = typeof fpRes === 'string' ? JSON.parse(fpRes) : fpRes;
            if (fp && fp.ok && fp.tiene_firmado && fp.url) {
                $.post("../../controller/consulta.php?op=registrar_descarga", { temd_id: temd_id, origen: "CONSULTA_PUBLICA" });
                Swal.close();
                window.open(fp.url, '_blank');
                return;
            }

            // 2. Caso contrario, generar dinámicamente desde la plantilla maestra
            obtenerPlantillaMaestra(tipoDoc).then(plantilla => {
                if (!plantilla) {
                    Swal.fire('Sin Diseño Disponible', 'Aún no hay una plantilla maestra configurada para emitir el documento.', 'warning');
                    return;
                }

                $.ajax({
                    url: "../../controller/plantilla.php?op=generar_json_impresion",
                    type: "POST",
                    data: { temd_id: temd_id, plant_id: plantilla.plant_id },
                    dataType: "text",
                    success: function(data) {
                        Swal.close();
                        if (!data || data.trim() === "") {
                            Swal.fire('Error', 'El servidor devolvió una respuesta vacía.', 'error');
                            return;
                        }
                        try {
                            const jsonGenerado = (typeof data === 'object') ? data : JSON.parse(data);
                            if (jsonGenerado.error) {
                                Swal.fire('Atención', jsonGenerado.error, 'warning');
                                return;
                            }
                            generarPDFDesdeJSON(jsonGenerado, plantilla, temd_id);
                        } catch (e) {
                            console.error('Error parseando JSON de impresión:', data);
                            Swal.fire('Error', 'No se pudo procesar el documento solicitado.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error de conexión', 'No se pudo comunicar con el servidor.', 'error');
                    }
                });
            }).catch(() => {
                Swal.fire('Error de conexión', 'No se pudo obtener la plantilla de impresión.', 'error');
            });
        }).fail(() => {
            obtenerPlantillaMaestra(tipoDoc).then(plantilla => {
                if (!plantilla) {
                    Swal.fire('Sin Diseño Disponible', 'Aún no hay una plantilla maestra configurada para emitir el documento.', 'warning');
                    return;
                }
                $.post("../../controller/plantilla.php?op=generar_json_impresion", { temd_id: temd_id, plant_id: plantilla.plant_id }, function(data) {
                    Swal.close();
                    const jsonGenerado = (typeof data === 'object') ? data : JSON.parse(data);
                    if (jsonGenerado.error) { Swal.fire('Atención', jsonGenerado.error, 'warning'); return; }
                    generarPDFDesdeJSON(jsonGenerado, plantilla, temd_id);
                });
            });
        });
    });
}