// =========================================================================
// PORTAL DEL USUARIO ESTÁNDAR - HOSPITAL SJL
// =========================================================================

let chartUsuMes = null;
let chartUsuMod = null;
let calendarObj = null;
let misCursosData = [];
let fabricCanvasD = null;
let fabricCanvasP = null;

$(document).ready(function() {
    if (typeof fabric !== 'undefined') {
        fabric.Text.prototype.textBaseline = 'alphabetic';
        fabric.Textbox.prototype.textBaseline = 'alphabetic';
        if ($('#canvasD').length) fabricCanvasD = new fabric.Canvas('canvasD', { backgroundColor: '#ffffff' });
        if ($('#canvasP').length) fabricCanvasP = new fabric.Canvas('canvasP', { backgroundColor: '#ffffff' });
    }

    cargarPortalUsuario();

    $('#buscar_mis_cursos').on('keyup change', function() {
        renderMisCursos();
    });
});

function cargarPortalUsuario() {
    $.post("../../controller/usuportal.php?op=get_dashboard_usuario", function(data) {
        try {
            let res = typeof data === 'string' ? JSON.parse(data) : data;
            if (res.error) {
                console.error(res.error);
                return;
            }

            if (!res.personal) {
                $('#alerta_sin_vinculo').show();
            } else {
                $('#alerta_sin_vinculo').hide();
            }

            // 1. KPIs
            $('#kpi_usu_cursos').text(res.kpis.total_cursos || 0);
            $('#kpi_usu_horas').text((res.kpis.total_horas || 0) + ' hrs');
            $('#kpi_usu_docs').text(res.kpis.constancias_disponibles || 0);
            $('#kpi_usu_programados').text(res.kpis.proximas_programadas || 0);

            // 2. Gráficos
            renderGraficoMes(res.charts.por_mes);
            renderGraficoModalidad(res.charts.por_modalidad);

            // 3. Tablas
            misCursosData = Array.isArray(res.mis_cursos) ? res.mis_cursos : [];
            renderMisCursos();
            renderProgramadas(res.programadas || []);

            // 4. Calendario
            renderCalendario(res.calendario || []);
        } catch (e) {
            console.error("Error procesando portal:", e);
        }
    });
}

function renderGraficoMes(data) {
    let meses = data && data.meses ? data.meses : [];
    let valores = data && data.valores ? data.valores.map(v => parseInt(v) || 0) : [];

    let options = {
        series: [{ name: 'Capacitaciones', data: valores }],
        chart: { type: 'area', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#005c97'],
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { enabled: true },
        xaxis: { categories: meses, labels: { style: { colors: '#64748b' } } },
        yaxis: { labels: { formatter: val => Math.round(val) } },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } }
    };

    if (chartUsuMes) chartUsuMes.destroy();
    chartUsuMes = new ApexCharts(document.querySelector("#chartUsuMes"), options);
    chartUsuMes.render();
}

function renderGraficoModalidad(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let valores = data && data.valores ? data.valores.map(v => parseInt(v) || 0) : [];

    if (chartUsuMod) { chartUsuMod.destroy(); chartUsuMod = null; }
    if (valores.length === 0 || valores.every(v => v === 0)) {
        $('#chartUsuModalidad').html('<div class="text-center text-muted py-5"><i class="fa fa-info-circle mr-1"></i> Sin participaciones registradas</div>');
        return;
    }
    $('#chartUsuModalidad').empty();

    let options = {
        series: valores,
        labels: categorias,
        chart: { type: 'donut', height: 280, fontFamily: 'inherit' },
        colors: ['#005c97', '#10b981', '#f59e0b', '#0ea5e9'],
        legend: { position: 'bottom' }
    };

    chartUsuMod = new ApexCharts(document.querySelector("#chartUsuModalidad"), options);
    chartUsuMod.render();
}

function renderMisCursos() {
    let q = ($('#buscar_mis_cursos').val() || '').toLowerCase().trim();
    let filtrados = misCursosData.filter(c => {
        if (!q) return true;
        return (c.tem_nom || '').toLowerCase().includes(q) || (c.tip_part || '').toLowerCase().includes(q);
    });

    let $tbody = $('#tabla_mis_cursos tbody');
    if (filtrados.length === 0) {
        $tbody.html('<tr><td colspan="7" class="text-center text-muted py-4">No se encontraron capacitaciones participadas.</td></tr>');
        return;
    }

    let html = '';
    filtrados.forEach(c => {
        let concluido = String(c.fase_estado || '').toUpperCase() === 'CONCLUIDO';
        let badgeEst = concluido
            ? '<span class="badge badge-success">Concluido</span>'
            : '<span class="badge badge-warning">En Proceso</span>';
        let btnDoc = concluido
            ? `<button class="btn btn-outline-danger btn-sm font-weight-bold" onclick="descargarDocumento(${parseInt(c.temd_id)}, '${escapeHtml(c.tipo_doc)}')"><i class="fa fa-file-pdf-o mr-1"></i> ${escapeHtml(c.tipo_doc)}</button>`
            : '<span class="text-muted small">Pendiente</span>';

        html += `
            <tr>
                <td class="font-weight-bold text-dark">${escapeHtml(c.tem_nom)}</td>
                <td class="text-center"><span class="badge badge-light border">${escapeHtml(c.tip_part)}</span></td>
                <td class="text-center">${escapeHtml(c.modalidad)}</td>
                <td class="text-center">${parseFloat(c.duracion_horas) || 0} hrs</td>
                <td class="text-center">${escapeHtml(c.anio)}</td>
                <td class="text-center">${badgeEst}</td>
                <td class="text-center">${btnDoc}</td>
            </tr>
        `;
    });
    $tbody.html(html);
}

function renderProgramadas(lista) {
    $('#badge_programadas_count').text(`${lista.length} Programadas`);
    let $tbody = $('#tabla_programadas tbody');
    if (lista.length === 0) {
        $tbody.html('<tr><td colspan="6" class="text-center text-muted py-4">No hay capacitaciones programadas pendientes por el momento.</td></tr>');
        return;
    }

    let html = '';
    lista.forEach(t => {
        let fIni = (t.fecha_inicio && t.fecha_inicio !== '0000-00-00') ? t.fecha_inicio : 'Por confirmar';
        html += `
            <tr>
                <td class="font-weight-bold text-dark">${escapeHtml(t.tem_nom)}</td>
                <td>${escapeHtml(t.unidad_organica)}</td>
                <td class="text-center"><span class="badge badge-info">${escapeHtml(t.modalidad)}</span></td>
                <td class="text-center">${escapeHtml(fIni)}</td>
                <td class="text-center">${parseFloat(t.duracion_horas) || 0} hrs</td>
                <td>${escapeHtml(t.lugar_ejecucion)}</td>
            </tr>
        `;
    });
    $tbody.html(html);
}

function renderCalendario(eventos) {
    let calendarEl = document.getElementById('calendar_programacion');
    if (!calendarEl || typeof FullCalendar === 'undefined') return;

    if (calendarObj) {
        calendarObj.destroy();
    }

    let esMovil = window.innerWidth < 768;
    calendarObj = new FullCalendar.Calendar(calendarEl, {
        initialView: esMovil ? 'listMonth' : 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        contentHeight: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: esMovil ? 'listMonth,dayGridMonth' : 'dayGridMonth,listMonth'
        },
        events: eventos,
        eventClick: function(info) {
            let p = info.event.extendedProps || {};
            $('#ev_titulo').text(info.event.title);
            $('#ev_estado').text(p.estado || '-');
            $('#ev_unidad').text(p.unidad || '-');
            $('#ev_modalidad').text(p.modalidad || '-');
            $('#ev_fechas').text((p.fecha_inicio || '-') + (p.fecha_fin && p.fecha_fin !== p.fecha_inicio ? ' al ' + p.fecha_fin : ''));
            $('#ev_horario').text(p.horario || 'Por definir');
            $('#ev_horas').text((p.horas || 0) + ' horas');
            $('#ev_lugar').text(p.lugar || 'Por definir');
            $('#modalEventoCalendario').modal('show');
        }
    });
    calendarObj.render();
}

// =========================================================================
// GENERACIÓN DE PDF DEL USUARIO (USA EL MISMO MOTOR RESPONSIVO)
// =========================================================================
function descargarDocumento(temd_id, tipoDoc) {
    if (!fabricCanvasD || typeof jsPDF === 'undefined') {
        Swal.fire('Error', 'No se cargaron las librerías de PDF.', 'error');
        return;
    }

    Swal.fire({ title: 'Generando PDF...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

    $.post("../../controller/plantilla.php?op=mostrar_maestra_por_tipo", { tipo_doc: tipoDoc }, function(resPlant) {
        let plantilla = null;
        try {
            let parsed = typeof resPlant === 'string' ? JSON.parse(resPlant) : resPlant;
            if (parsed && parsed.plant_id) plantilla = parsed;
        } catch (e) {}

        if (!plantilla) {
            Swal.fire('Sin Plantilla', 'No hay una plantilla maestra configurada para ' + tipoDoc, 'warning');
            return;
        }

        $.post("../../controller/plantilla.php?op=generar_json_impresion", {
            temd_id: temd_id,
            plant_id: plantilla.plant_id
        }, function(data) {
            Swal.close();
            try {
                let jsonGenerado = typeof data === 'object' ? data : JSON.parse(data);
                if (jsonGenerado.error) { Swal.fire('Error', jsonGenerado.error, 'warning'); return; }
                generarPDFUsuario(jsonGenerado, plantilla, temd_id);
            } catch (e) {
                Swal.fire('Error', 'No se pudo procesar el documento.', 'error');
            }
        });
    });
}

function generarPDFUsuario(jsonGenerado, plantillaData, temd_id) {
    $.post("../../controller/consulta.php?op=registrar_descarga", {
        temd_id: temd_id,
        origen: "PORTAL_USUARIO"
    });
    let jsonFront = jsonGenerado.front || jsonGenerado;
    let jsonBack = jsonGenerado.back || null;
    let bgFrontUrl = plantillaData.bg_anverso || jsonGenerado.bgFrontUrl || "";
    let bgBackUrl = plantillaData.bg_reverso || jsonGenerado.bgBackUrl || "";

    fabricCanvasD.clear();
    fabricCanvasD.loadFromJSON(jsonFront, function() {
        ajustarTextosResponsivosCanvas(fabricCanvasD, jsonFront);
        aplicarFondoCanvas(fabricCanvasD, bgFrontUrl, function() {
            estamparQRValidezCanvas(fabricCanvasD, jsonGenerado, function() {
                let imgFront = fabricCanvasD.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                if (jsonBack && Object.keys(jsonBack).length > 0) {
                    fabricCanvasP.clear();
                    fabricCanvasP.loadFromJSON(jsonBack, function() {
                        ajustarTextosResponsivosCanvas(fabricCanvasP, jsonBack);
                        aplicarFondoCanvas(fabricCanvasP, bgBackUrl, function() {
                            let imgBack = fabricCanvasP.toDataURL({ format: 'jpeg', quality: 1.0, multiplier: 2.5 });
                            let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                            doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);
                            doc.addPage();
                            doc.addImage(imgBack, 'JPEG', 0, 0, 297, 210);
                            window.open(doc.output('bloburl'), '_blank');
                        });
                    });
                } else {
                    let doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
                    doc.addImage(imgFront, 'JPEG', 0, 0, 297, 210);
                    window.open(doc.output('bloburl'), '_blank');
                }
            });
        });
    });
}

function estamparQRValidezCanvas(fCanvas, jsonMeta, callback) {
    if (!fCanvas || !jsonMeta || (!jsonMeta.qr_verif_url && !jsonMeta.qr_data_url)) {
        if (callback) callback();
        return;
    }
    let imgSrc = jsonMeta.qr_data_url || '';
    if (typeof QRious !== 'undefined' && jsonMeta.qr_verif_url) {
        let qr = new QRious({ value: jsonMeta.qr_verif_url, size: 240, level: 'M', background: '#ffffff', foreground: '#0f172a' });
        imgSrc = qr.toDataURL('image/png');
    }
    if (!imgSrc) { if (callback) callback(); return; }

    fabric.Image.fromURL(imgSrc, function(qrImg) {
        if (!qrImg || !qrImg.width) {
            if (callback) callback();
            return;
        }
        let qrSize = 84;
        let posX = fCanvas.width - qrSize - 32;
        let posY = 122;
        qrImg.set({
            left: posX,
            top: posY,
            scaleX: qrSize / qrImg.width,
            scaleY: qrSize / qrImg.height,
            originX: 'left',
            originY: 'top'
        });
        let codTxt = jsonMeta.codigo_registro ? ('Validez QR\n' + jsonMeta.codigo_registro) : 'Validez QR';
        let lblQR = new fabric.Textbox(codTxt, {
            left: posX + (qrSize / 2),
            top: posY + qrSize + 4,
            width: 115,
            fontSize: 9,
            fontFamily: 'Montserrat',
            fontWeight: 'bold',
            fill: '#334155',
            textAlign: 'center',
            originX: 'center'
        });
        fCanvas.add(qrImg, lblQR);
        fCanvas.renderAll();
        if (callback) callback();
    });
}

function ajustarTextosResponsivosCanvas(fCanvas, jsonObj) {
    if (!fCanvas) return;
    if (jsonObj && jsonObj.width && jsonObj.height) {
        fCanvas.setDimensions({ width: jsonObj.width, height: jsonObj.height });
    }
    let maxSafeW = fCanvas.width - 70;
    fCanvas.getObjects().forEach(obj => {
        if (!obj || (obj.type !== 'textbox' && obj.type !== 'text' && obj.type !== 'i-text')) return;

        let sx = obj.scaleX || 1;
        let sy = obj.scaleY || 1;
        if (sx !== 1 || sy !== 1) {
            if (obj.type === 'textbox') {
                obj.set({ width: Math.max(80, Math.round((obj.width || 300) * sx)), fontSize: Math.max(9, Math.round((obj.fontSize || 14) * sy)), scaleX: 1, scaleY: 1 });
            } else {
                obj.set({ fontSize: Math.max(9, Math.round((obj.fontSize || 14) * Math.min(sx, sy))), scaleX: 1, scaleY: 1 });
            }
        }
        if (obj.textAlign === 'justify') obj.set('textAlign', 'center');
        if (obj.type === 'textbox') {
            if (obj.width > maxSafeW) {
                obj.set('width', maxSafeW);
                if (obj.originX === 'center') obj.set('left', fCanvas.width / 2);
            }
            obj.initDimensions();
        }

        let fontSize = obj.fontSize || 14;
        let minFont = Math.max(9, Math.floor(fontSize * 0.5));
        let txtStr = obj.text || '';
        let isShortOrSingle = txtStr.indexOf('\n') === -1 && txtStr.length <= 95;
        if (obj.type === 'text' || obj.type === 'i-text') {
            while (obj.getScaledWidth() > maxSafeW && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
            }
        } else if (obj.type === 'textbox') {
            let maxLinesAllowed = isShortOrSingle ? 2 : 5;
            while (((obj._textLines && obj._textLines.length > maxLinesAllowed) || obj.getScaledWidth() > maxSafeW + 20) && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
                obj.initDimensions();
            }
        }
        obj.setCoords();
    });
    fCanvas.renderAll();
}

function aplicarFondoCanvas(fCanvas, bgUrl, callback) {
    if (bgUrl && bgUrl !== "") {
        fabric.Image.fromURL(bgUrl, function(img) {
            if (!img || !img.width) { callback(); return; }
            img.set({ scaleX: fCanvas.width / img.width, scaleY: fCanvas.height / img.height, originX: 'left', originY: 'top' });
            fCanvas.setBackgroundImage(img, function() { fCanvas.renderAll(); callback(); });
        });
    } else {
        fCanvas.backgroundImage = null;
        fCanvas.setBackgroundColor('#ffffff', function() { fCanvas.renderAll(); callback(); });
    }
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
