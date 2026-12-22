/* ==========================================================================
   HELPER COMPARTIDO PARA RENDERIZADO RESPONSIVO DE CONSTANCIAS/CERTIFICADOS
   ========================================================================== */

function estamparQRValidezCanvas(fCanvas, jsonMeta, callback) {
    if (!fCanvas || !jsonMeta || (!jsonMeta.qr_verif_url && !jsonMeta.qr_data_url)) {
        if (callback) callback();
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
        if (callback) callback();
        return;
    }

    fabric.Image.fromURL(imgSrc, function(qrImg) {
        if (!qrImg || !qrImg.width) {
            if (callback) callback();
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
        if (callback) callback();
    });
}

function ajustarTextosResponsivosCanvas(fCanvas, jsonObj) {
    if (!fCanvas) return;
    if (jsonObj && jsonObj.width && jsonObj.height) {
        fCanvas.setDimensions({ width: jsonObj.width, height: jsonObj.height });
    }
    var maxSafeW = fCanvas.width - 70;
    var textObjs = [];

    fCanvas.getObjects().forEach(function(obj) {
        if (!obj || (obj.type !== 'textbox' && obj.type !== 'text' && obj.type !== 'i-text')) return;
        textObjs.push(obj);

        var sx = obj.scaleX || 1;
        var sy = obj.scaleY || 1;
        if (sx !== 1 || sy !== 1) {
            if (obj.type === 'textbox') {
                obj.set({
                    width: Math.max(80, Math.round((obj.width || 300) * sx)),
                    fontSize: Math.max(9, Math.round((obj.fontSize || 14) * sy)),
                    scaleX: 1,
                    scaleY: 1
                });
            } else {
                obj.set({
                    fontSize: Math.max(9, Math.round((obj.fontSize || 14) * Math.min(sx, sy))),
                    scaleX: 1,
                    scaleY: 1
                });
            }
        }

        if (obj.textAlign === 'justify') {
            obj.set('textAlign', 'center');
        }

        if (obj.type === 'textbox') {
            if (obj.width > maxSafeW) {
                obj.set('width', maxSafeW);
                if (obj.originX === 'center') obj.set('left', fCanvas.width / 2);
            }
            obj.initDimensions();
        }

        var fontSize = obj.fontSize || 14;
        var minFont = Math.max(9, Math.floor(fontSize * 0.5));
        var txtStr = (obj.text || '').trim();
        var isSingleLineCandidate = txtStr.indexOf('\n') === -1 && txtStr.length <= 55;
        var isShortOrTitle = txtStr.indexOf('\n') === -1 && txtStr.length <= 140;

        if (obj.type === 'text' || obj.type === 'i-text') {
            while (obj.getScaledWidth() > maxSafeW && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
            }
        } else if (obj.type === 'textbox') {
            var maxLinesAllowed = isSingleLineCandidate ? 1 : (isShortOrTitle ? 2 : 6);
            while (((obj._textLines && obj._textLines.length > maxLinesAllowed) || obj.getScaledWidth() > maxSafeW + 10) && fontSize > minFont) {
                fontSize -= 1;
                obj.set('fontSize', fontSize);
                obj.initDimensions();
            }
        }
        obj.setCoords();
    });

    var minGap = 8;
    var maxBottom = fCanvas.height - 22;
    for (var pass = 0; pass < 3; pass++) {
        textObjs.sort(function(a, b) {
            return a.getBoundingRect(true).top - b.getBoundingRect(true).top;
        });
        var changed = false;
        for (var i = 0; i < textObjs.length; i++) {
            var prev = textObjs[i];
            var pBox = prev.getBoundingRect(true);
            for (var j = i + 1; j < textObjs.length; j++) {
                var curr = textObjs[j];
                var cBox = curr.getBoundingRect(true);
                var horizOverlap = !(cBox.left >= pBox.left + pBox.width - 6 || cBox.left + cBox.width <= pBox.left + 6);
                if (!horizOverlap) continue;

                var requiredTop = pBox.top + pBox.height + minGap;
                if (cBox.top < requiredTop) {
                    var delta = requiredTop - cBox.top;
                    if (cBox.top + cBox.height + delta <= maxBottom) {
                        curr.set('top', (curr.top || 0) + delta);
                        curr.setCoords();
                        changed = true;
                    } else {
                        if ((prev.fontSize || 12) > 9) {
                            prev.set('fontSize', prev.fontSize - 1);
                            if (prev.type === 'textbox') prev.initDimensions();
                            prev.setCoords();
                            pBox = prev.getBoundingRect(true);
                            changed = true;
                        }
                        if ((curr.fontSize || 12) > 9) {
                            curr.set('fontSize', curr.fontSize - 1);
                            if (curr.type === 'textbox') curr.initDimensions();
                            curr.setCoords();
                            changed = true;
                        }
                    }
                }
            }
        }
        if (!changed) break;
    }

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
