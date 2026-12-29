/* ==========================================================================
   HELPER COMPARTIDO PARA RENDERIZADO FIEL DE CONSTANCIAS/CERTIFICADOS (A4)
   Tamaño canónico del Diseñador de Plantillas: 1123 x 794 (A4 horizontal)
   - Respeta exactamente posiciones, fuentes y alineaciones del editor.
   - Corrige justify -> justify-left para evitar espacios gigantes en última línea.
   - Auto-ajusta y resuelve colisiones SOLO cuando un texto dinámico crece y choca.
   ========================================================================== */

var HSJL_CANVAS_WIDTH = 1123;
var HSJL_CANVAS_HEIGHT = 794;

if (typeof fabric !== 'undefined') {
    fabric.Text.prototype.textBaseline = 'alphabetic';
    fabric.Textbox.prototype.textBaseline = 'alphabetic';
    fabric.Object.prototype.objectCaching = false;
}

function esperarFuentesPlantilla(callback) {
    var done = function() {
        if (typeof fabric !== 'undefined' && fabric.util && typeof fabric.util.clearFabricFontCache === 'function') {
            fabric.util.clearFabricFontCache();
        }
        if (callback) callback();
    };
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(done, done);
    } else {
        done();
    }
}

function crearSelloFirmaDigitalDataURL(firmaInfo, escudoImg) {
    // Alta resolución (3x) para máxima nitidez al estampar sobre la línea de firma en A4
    var W = 720;
    var H = 228;
    var c = document.createElement('canvas');
    c.width = W;
    c.height = H;
    var ctx = c.getContext('2d');
    ctx.clearRect(0, 0, W, H);

    // 1. BLOQUE IZQUIERDO: Escudo Perú + PERÚ + MINSA + HOSPITAL SAN JUAN DE LURIGANCHO
    var badgeX = 6;
    var badgeY = 8;
    var badgeW = 196;
    var badgeH = H - 16; // 212px

    var topRowH = 92;
    var midRowH = 52;
    var botRowH = badgeH - topRowH - midRowH - 6; // 62px

    // Fondo blanco limpio para la fila superior (Escudo + PERÚ)
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(badgeX, badgeY, badgeW, topRowH);

    if (escudoImg && escudoImg.width > 0 && escudoImg.height > 0) {
        // hsjl.banner.png tiene en su región izquierda-superior (0..47% ancho, 0..50% alto)
        // el Escudo Nacional del Perú + el bloque rojo PERÚ exactos del estándar MINSA.
        var sx = 0;
        var sy = 0;
        var sw = Math.floor(escudoImg.width * 0.468);
        var sh = Math.floor(escudoImg.height * 0.50);
        ctx.drawImage(escudoImg, sx, sy, sw, sh, badgeX, badgeY, badgeW, topRowH);
    } else {
        // Respaldo vectorial limpio si la imagen no cargó
        var halfW = Math.floor(badgeW * 0.5);
        ctx.fillStyle = '#d91e2a';
        ctx.fillRect(badgeX + halfW, badgeY, badgeW - halfW, topRowH);
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 28px Arial, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('PERÚ', badgeX + halfW + (badgeW - halfW) / 2, badgeY + topRowH / 2);
    }

    // Franja intermedia: MINSA (gris oscuro)
    var midY = badgeY + topRowH + 3;
    ctx.fillStyle = '#5a5a5a';
    ctx.fillRect(badgeX, midY, badgeW, midRowH);
    ctx.fillStyle = '#ffffff';
    ctx.font = '600 28px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('MINSA', badgeX + badgeW / 2, midY + midRowH / 2 + 1);

    // Franja inferior: HOSPITAL SAN JUAN DE LURIGANCHO (gris medio)
    var botY = midY + midRowH + 3;
    ctx.fillStyle = '#858585';
    ctx.fillRect(badgeX, botY, badgeW, botRowH);
    ctx.fillStyle = '#ffffff';
    ctx.font = '600 17px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('HOSPITAL SAN JUAN', badgeX + badgeW / 2, botY + botRowH * 0.34);
    ctx.fillText('DE LURIGANCHO', badgeX + badgeW / 2, botY + botRowH * 0.71);

    // 2. BLOQUE DERECHO: Glosa oficial PCM Firma Perú
    var textX = badgeX + badgeW + 18;
    var maxTextW = W - textX - 8;
    ctx.fillStyle = '#000000';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'top';
    ctx.font = '25px Arial, Helvetica, sans-serif';

    function wrapLines(texto, maxW) {
        var words = String(texto || '').trim().split(/\s+/);
        var lines = [];
        var curr = '';
        for (var i = 0; i < words.length; i++) {
            var test = curr ? (curr + ' ' + words[i]) : words[i];
            if (ctx.measureText(test).width > maxW && curr) {
                lines.push(curr);
                curr = words[i];
            } else {
                curr = test;
            }
        }
        if (curr) lines.push(curr);
        return lines;
    }

    var nombre = String(firmaInfo.firmante_nombre || 'Jefatura HSJL').trim();
    var ruc = String(firmaInfo.ruc || '20512311122').trim();
    var cargo = String(firmaInfo.cargo || 'Jefe(a)').trim();
    var motivo = String(firmaInfo.motivo || 'Soy el autor del documento').trim();
    var fecha = String(firmaInfo.fecha || '').trim();

    var allLines = [];
    allLines = allLines.concat(wrapLines('Firmado digitalmente por ' + nombre + ' FAU ' + ruc + ' soft', maxTextW));
    allLines = allLines.concat(wrapLines('Cargo: ' + cargo, maxTextW));
    allLines = allLines.concat(wrapLines('Motivo: ' + motivo, maxTextW));
    if (fecha) {
        allLines.push('Fecha: ' + fecha);
    }

    // Ajustar tamaño ligeramente si hay más de 6 líneas para que encaje perfecto
    var fontSize = 25;
    var lineH = 31;
    if (allLines.length > 6) {
        fontSize = 21;
        lineH = 26;
        ctx.font = fontSize + 'px Arial, Helvetica, sans-serif';
    }

    var totalTextH = allLines.length * lineH;
    var startY = Math.max(8, Math.floor((H - totalTextH) / 2));

    for (var l = 0; l < allLines.length; l++) {
        ctx.fillText(allLines[l], textX, startY + (l * lineH), maxTextW);
    }

    return c.toDataURL('image/png');
}

function detectarPosicionesLineasFirma(fCanvas) {
    // Detecta automáticamente las líneas horizontales de firma en la parte inferior de la plantilla
    var W = fCanvas.width || HSJL_CANVAS_WIDTH;
    var H = fCanvas.height || HSJL_CANVAS_HEIGHT;
    var minY = H * 0.72;
    var maxY = H * 0.96;
    var candidatas = [];

    fCanvas.getObjects().forEach(function(obj) {
        if (!obj) return;
        var box = obj.getBoundingRect(true);
        if (box.top < minY || box.top > maxY) return;

        // Línea horizontal fabric.Line o rectángulo muy delgado horizontal (ancho 120..420, alto <= 12)
        var esLineaHoriz = (obj.type === 'line' && box.width >= 110 && box.width <= 450 && box.height <= 14)
            || (obj.type === 'rect' && box.width >= 110 && box.width <= 450 && box.height <= 8);
        if (esLineaHoriz) {
            candidatas.push({
                centerX: box.left + (box.width / 2),
                lineTop: box.top,
                width: box.width
            });
        }
    });

    // Si no se detectaron 2 líneas fabric.Line/Rect, intentar ubicar los bloques de texto de firma (parte inferior)
    if (candidatas.length < 2) {
        var textosFirma = [];
        fCanvas.getObjects().forEach(function(obj) {
            if (!obj || (obj.type !== 'textbox' && obj.type !== 'text' && obj.type !== 'i-text')) return;
            var box = obj.getBoundingRect(true);
            if (box.top < H * 0.78 || box.top > H * 0.97) return;
            var txt = String(obj.text || '').toUpperCase();
            if (obj.isSignature || /DIRECTOR|JEFE|HOSPITAL|RECURSOS HUMANOS|____|M\.C\.|LIC\.|DR\./.test(txt)) {
                textosFirma.push({
                    centerX: box.left + (box.width / 2),
                    lineTop: box.top - 8,
                    width: box.width
                });
            }
        });
        if (textosFirma.length >= 2) {
            // Agrupar bloques izquierdo (< 50% ancho) y derecho (>= 50% ancho) tomando el top más alto de cada lado
            var izq = textosFirma.filter(function(t) { return t.centerX < W * 0.5; });
            var der = textosFirma.filter(function(t) { return t.centerX >= W * 0.5; });
            if (izq.length > 0 && candidatas.filter(function(c) { return c.centerX < W * 0.5; }).length === 0) {
                var minTopI = Math.min.apply(null, izq.map(function(t) { return t.lineTop; }));
                var avgXI = izq.reduce(function(s, t) { return s + t.centerX; }, 0) / izq.length;
                candidatas.push({ centerX: avgXI, lineTop: minTopI, width: 220 });
            }
            if (der.length > 0 && candidatas.filter(function(c) { return c.centerX >= W * 0.5; }).length === 0) {
                var minTopD = Math.min.apply(null, der.map(function(t) { return t.lineTop; }));
                var avgXD = der.reduce(function(s, t) { return s + t.centerX; }, 0) / der.length;
                candidatas.push({ centerX: avgXD, lineTop: minTopD, width: 220 });
            }
        }
    }

    candidatas.sort(function(a, b) { return a.centerX - b.centerX; });

    // Coordenadas de respaldo precisas sobre las dos líneas del formato HSJL (1123 x 794)
    var leftSlot = { centerX: W * 0.34, lineTop: H * 0.875 };
    var rightSlot = { centerX: W * 0.625, lineTop: H * 0.875 };

    if (candidatas.length >= 2) {
        leftSlot = candidatas[0];
        rightSlot = candidatas[candidatas.length - 1];
    } else if (candidatas.length === 1) {
        if (candidatas[0].centerX < W * 0.5) {
            leftSlot = candidatas[0];
        } else {
            rightSlot = candidatas[0];
        }
    }

    return { DIRECTOR: leftSlot, JEFE: rightSlot };
}

function estamparFirmasDigitalesCanvas(fCanvas, jsonMeta, callback) {
    if (!fCanvas || !jsonMeta || !Array.isArray(jsonMeta.firmas_digitales) || jsonMeta.firmas_digitales.length === 0) {
        if (callback) callback();
        return;
    }

    var firmas = jsonMeta.firmas_digitales;
    var slots = detectarPosicionesLineasFirma(fCanvas);
    var stampW = 248;
    var stampH = 78;

    function aplicarTodas(escudoImg) {
        var pending = firmas.length;
        if (pending === 0) {
            if (callback) callback();
            return;
        }
        firmas.forEach(function(fInfo) {
            var dataUrl = crearSelloFirmaDigitalDataURL(fInfo, escudoImg);
            var ubicKey = (String(fInfo.ubicacion || 'JEFE').toUpperCase() === 'DIRECTOR') ? 'DIRECTOR' : 'JEFE';
            var slot = slots[ubicKey] || slots.JEFE;

            fabric.Image.fromURL(dataUrl, function(imgObj) {
                if (imgObj && imgObj.width) {
                    var posX = slot.centerX - (stampW / 2);
                    var posY = slot.lineTop - stampH - 6;
                    // Mantener dentro de los márgenes seguros de la hoja
                    posX = Math.max(24, Math.min((fCanvas.width || HSJL_CANVAS_WIDTH) - stampW - 24, posX));
                    posY = Math.max(420, posY);

                    imgObj.set({
                        left: posX,
                        top: posY,
                        scaleX: stampW / imgObj.width,
                        scaleY: stampH / imgObj.height,
                        originX: 'left',
                        originY: 'top',
                        selectable: false,
                        evented: false
                    });
                    fCanvas.add(imgObj);
                    fCanvas.renderAll();
                }
                pending--;
                if (pending <= 0 && callback) callback();
            });
        });
    }

    // Cargar la insignia oficial MINSA/PERÚ desde public/img/hsjl.banner.png (caché en memoria)
    if (window._hsjlEscudoFirmaImg && window._hsjlEscudoFirmaImg.complete && window._hsjlEscudoFirmaImg.naturalWidth > 0) {
        aplicarTodas(window._hsjlEscudoFirmaImg);
        return;
    }
    var bannerImg = new Image();
    bannerImg.crossOrigin = 'anonymous';
    bannerImg.onload = function() {
        window._hsjlEscudoFirmaImg = bannerImg;
        aplicarTodas(bannerImg);
    };
    bannerImg.onerror = function() {
        aplicarTodas(null);
    };
    bannerImg.src = '../../public/img/hsjl.banner.png';
}

function estamparQRValidezCanvas(fCanvas, jsonMeta, callback) {
    var finalizarConFirmas = function() {
        estamparFirmasDigitalesCanvas(fCanvas, jsonMeta, callback);
    };

    if (!fCanvas || !jsonMeta || (!jsonMeta.qr_verif_url && !jsonMeta.qr_data_url)) {
        finalizarConFirmas();
        return;
    }

    var imgSrc = jsonMeta.qr_data_url || '';
    if (typeof QRious !== 'undefined' && jsonMeta.qr_verif_url) {
        var qr = new QRious({
            value: jsonMeta.qr_verif_url,
            size: 240,
            level: 'M',
            background: '#ffffff',
            foreground: '#0f172a'
        });
        imgSrc = qr.toDataURL('image/png');
    }

    if (!imgSrc) {
        finalizarConFirmas();
        return;
    }

    fabric.Image.fromURL(imgSrc, function(qrImg) {
        if (!qrImg || !qrImg.width) {
            finalizarConFirmas();
            return;
        }
        var qrSize = 84;
        var posX = fCanvas.width - qrSize - 32;
        var posY = 122;
        qrImg.set({
            left: posX,
            top: posY,
            scaleX: qrSize / qrImg.width,
            scaleY: qrSize / qrImg.height,
            originX: 'left',
            originY: 'top'
        });
        var codTxt = jsonMeta.codigo_registro ? ('Validez QR\n' + jsonMeta.codigo_registro) : 'Validez QR';
        var lblQR = new fabric.Textbox(codTxt, {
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
        finalizarConFirmas();
    });
}

function ajustarTextosResponsivosCanvas(fCanvas, jsonObj) {
    if (!fCanvas) return;

    // 1. Dimensiones exactas del Diseñador (1123 x 794 por defecto)
    var targetW = (jsonObj && jsonObj.width) ? jsonObj.width : HSJL_CANVAS_WIDTH;
    var targetH = (jsonObj && jsonObj.height) ? jsonObj.height : HSJL_CANVAS_HEIGHT;
    if (fCanvas.width !== targetW || fCanvas.height !== targetH) {
        fCanvas.setDimensions({ width: targetW, height: targetH });
    }

    if (typeof fabric !== 'undefined' && fabric.util && typeof fabric.util.clearFabricFontCache === 'function') {
        fabric.util.clearFabricFontCache();
    }

    var rawObjects = (jsonObj && Array.isArray(jsonObj.objects)) ? jsonObj.objects : [];
    var allObjs = fCanvas.getObjects();
    var maxSafeW = fCanvas.width - 40;

    function isTextObj(o) {
        return o && (o.type === 'textbox' || o.type === 'text' || o.type === 'i-text');
    }

    function boxesOverlapX(a, b) {
        return !(a.left >= b.left + b.width - 8 || a.left + a.width <= b.left + 8);
    }

    function refreshObj(o) {
        o.dirty = true;
        if (o.type === 'textbox') o.initDimensions();
        o.setCoords();
    }

    // 2. Recopilar metadatos originales del JSON (antes de cualquier ajuste) y corregir justify -> justify-left
    var entries = [];
    var signatureTopLimit = fCanvas.height - 22;

    allObjs.forEach(function(obj, idx) {
        if (!obj) return;
        var raw = rawObjects[idx] || {};

        if (isTextObj(obj)) {
            // Fabric.js 'justify' estira también la última línea ("horas      cronológicas.").
            // 'justify-left' justifica todas las líneas completas y alinea la última a la izquierda.
            if (obj.textAlign === 'justify') {
                obj.set('textAlign', 'justify-left');
            }
            refreshObj(obj);
        }

        var box = obj.getBoundingRect(true);
        var origH = (typeof raw.height === 'number' && raw.height > 0)
            ? raw.height * (raw.scaleY || 1)
            : box.height;
        var origTop = (typeof raw.top === 'number') ? raw.top : box.top;
        var origFontSize = (typeof raw.fontSize === 'number') ? raw.fontSize : (obj.fontSize || 14);
        var esZonaFirma = !!obj.isSignature || !!raw.isSignature || (box.top >= fCanvas.height * 0.84);

        if (esZonaFirma && box.top < signatureTopLimit) {
            signatureTopLimit = box.top;
        }

        entries.push({
            obj: obj,
            isText: isTextObj(obj),
            isLine: obj.type === 'line',
            isSignatureZone: esZonaFirma,
            origTop: origTop,
            origH: origH,
            origFontSize: origFontSize,
            origLineHeight: obj.lineHeight || 1.16
        });
    });

    // 3. Evitar desborde horizontal en objetos 'text' / 'i-text' no envolventes
    entries.forEach(function(e) {
        if (!e.isText) return;
        var obj = e.obj;
        if (obj.type === 'text' || obj.type === 'i-text') {
            var fs = obj.fontSize || 14;
            var minFs = Math.max(10, Math.floor(e.origFontSize * 0.65));
            while (obj.getScaledWidth() > maxSafeW && fs > minFs) {
                fs -= 0.5;
                obj.set('fontSize', fs);
            }
            refreshObj(obj);
        }
    });

    // 4. Ordenar elementos por posición vertical original (de arriba hacia abajo)
    var layoutEntries = entries.filter(function(e) { return e.isText || e.isLine; });
    layoutEntries.sort(function(a, b) {
        return a.origTop - b.origTop;
    });

    // Helper: buscar el obstáculo más cercano debajo de un elemento de texto
    function findNextBarrier(entryIdx) {
        var curr = layoutEntries[entryIdx];
        var currBox = curr.obj.getBoundingRect(true);
        var best = null;
        var bestTop = Infinity;

        for (var j = entryIdx + 1; j < layoutEntries.length; j++) {
            var cand = layoutEntries[j];
            if (cand.origTop <= curr.origTop + 4) continue;
            var candBox = cand.obj.getBoundingRect(true);
            if (!boxesOverlapX(currBox, candBox)) continue;
            if (candBox.top < bestTop) {
                bestTop = candBox.top;
                best = cand;
            }
        }
        return best;
    }

    // 5. FASE A: Auto-ajuste suave de fuente SOLO en elementos cuyo texto creció y choca con el siguiente elemento/línea
    for (var i = 0; i < layoutEntries.length; i++) {
        var curr = layoutEntries[i];
        if (!curr.isText || curr.isSignatureZone) continue;

        var obj = curr.obj;
        var currBox = obj.getBoundingRect(true);
        var grew = currBox.height > (curr.origH + 3);
        var next = findNextBarrier(i);
        if (!next) continue;

        var nextBox = next.obj.getBoundingRect(true);
        var origGap = next.origTop - (curr.origTop + curr.origH);
        var desiredGap = next.isLine
            ? Math.max(4, Math.min(8, origGap > 0 ? origGap : 6))
            : Math.max(3, Math.min(10, origGap > 0 ? origGap : 8));

        var actuallyCollides = (currBox.top + currBox.height) > (nextBox.top - (grew ? desiredGap : 1));
        if (!actuallyCollides) continue;

        // Definir piso de tamaño legible según jerarquía tipográfica
        var minFont;
        if (curr.origFontSize >= 22) {
            minFont = Math.max(15, Math.floor(curr.origFontSize * 0.60));
        } else if (curr.origFontSize >= 15) {
            minFont = Math.max(12.5, Math.floor(curr.origFontSize * 0.72));
        } else {
            minFont = Math.max(11, Math.floor(curr.origFontSize * 0.78));
        }

        var fs = obj.fontSize || curr.origFontSize;
        while ((currBox.top + currBox.height + desiredGap > nextBox.top) && fs > minFont) {
            fs = Math.max(minFont, fs - 0.5);
            obj.set('fontSize', fs);
            refreshObj(obj);
            currBox = obj.getBoundingRect(true);
        }
    }

    // 6. FASE B: Si tras el auto-ajuste suave AÚN hay colisión (ej. curso de 150+ caracteres o párrafo muy largo),
    // desplazar únicamente los bloques inferiores afectados (nunca firmas ni líneas fijas) sin invadir la zona de firmas.
    var maxBodyBottom = signatureTopLimit - 12;

    for (var pass = 0; pass < 16; pass++) {
        var movedAny = false;
        for (var a = 0; a < layoutEntries.length; a++) {
            var upper = layoutEntries[a];
            if (!upper.isText || upper.isSignatureZone) continue;

            var uBox = upper.obj.getBoundingRect(true);
            var uGrew = uBox.height > (upper.origH + 3);

            for (var b = a + 1; b < layoutEntries.length; b++) {
                var lower = layoutEntries[b];
                if (lower.origTop <= upper.origTop + 4) continue;
                var lBox = lower.obj.getBoundingRect(true);
                if (!boxesOverlapX(uBox, lBox)) continue;

                var oGap = lower.origTop - (upper.origTop + upper.origH);
                var reqGap = lower.isLine
                    ? Math.max(4, Math.min(8, oGap > 0 ? oGap : 6))
                    : Math.max(3, Math.min(10, oGap > 0 ? oGap : 8));

                var limitGap = (uGrew || upper.wasPushed) ? reqGap : 1;
                var neededTop = uBox.top + uBox.height + limitGap;

                if (lBox.top < neededTop) {
                    var delta = neededTop - lBox.top;

                    if (lower.isText && !lower.isSignatureZone && (lBox.top + lBox.height + delta <= maxBodyBottom)) {
                        lower.obj.set('top', (lower.obj.top || 0) + delta);
                        lower.wasPushed = true;
                        refreshObj(lower.obj);
                        movedAny = true;
                    } else {
                        // El bloque inferior es línea fija o zona de firmas, o no queda espacio vertical:
                        // compactar ligeramente el bloque superior (interlineado y fuente) para que encaje limpio.
                        var uFs = upper.obj.fontSize || 12;
                        var uLh = upper.obj.lineHeight || 1.16;
                        if (uLh > 1.12) {
                            upper.obj.set('lineHeight', Math.max(1.12, +(uLh - 0.08).toFixed(2)));
                            refreshObj(upper.obj);
                            uBox = upper.obj.getBoundingRect(true);
                            movedAny = true;
                        } else if (uFs > 9.5) {
                            upper.obj.set('fontSize', Math.max(9.5, uFs - 0.5));
                            refreshObj(upper.obj);
                            uBox = upper.obj.getBoundingRect(true);
                            movedAny = true;
                        }
                    }
                }
            }
        }
        if (!movedAny) break;
    }

    fCanvas.renderAll();
}

function aplicarFondoCanvas(fCanvas, bgUrl, callback) {
    if (bgUrl && bgUrl !== "") {
        fabric.Image.fromURL(bgUrl, function(img) {
            if (!img || !img.width) { callback(); return; }
            img.set({
                scaleX: fCanvas.width / img.width,
                scaleY: fCanvas.height / img.height,
                originX: 'left',
                originY: 'top'
            });
            fCanvas.setBackgroundImage(img, function() {
                fCanvas.renderAll();
                callback();
            });
        });
    } else {
        fCanvas.backgroundImage = null;
        fCanvas.setBackgroundColor('#ffffff', function() {
            fCanvas.renderAll();
            callback();
        });
    }
}
