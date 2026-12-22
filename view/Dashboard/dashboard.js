// =========================================================================
// MOTOR ANALÍTICO DEL DASHBOARD (APEXCHARTS) - HOSPITAL SJL
// =========================================================================

let chartTimeline, chartModalidad, chartCondicion, chartDepartamentos;
let chartM1, chartM2, chartM3;
let chartGaugePers, chartGaugeCurs, chartGaugeInv; 
let chartConstancias, chartCertificados, chartAsistenciasMes;
let chartCursosMes; 
let chartGrupoOcup, chartTipoAccion, chartPrioridad, chartSexo, chartEvaluaciones, chartTopTemas;

// Variable global para almacenar la data de asistencias y poder cambiarla sin recargar la BD
let dataAsistenciasGlobal = null; 

$(document).ready(function() {
    recargarDashboard();
    
    // Escuchando los filtros principales
    $('#filtro_anio, #filtro_semestre, #filtro_mes, #filtro_condicion').on('change', function() {
        recargarDashboard();
    });

    // Escuchador para el botón de Exportar Personal
    $(document).on('click', '#btnExportarPersonal', function() {
        exportarPersonalExcel();
    });

    // Escuchador exclusivo para el select de la gráfica azul (Cambia Totales a Únicas)
    $('#filtro_tipo_asistencia').on('change', function() {
        renderAsistenciasMes();
    });
});

function recargarDashboard() {
    let anio = $('#filtro_anio').val();
    let semestre = $('#filtro_semestre').val();
    let mes = $('#filtro_mes').val();
    let condicion = $('#filtro_condicion').val();

    $('.kpi-value').html('<i class="fa fa-spinner fa-spin text-muted" style="font-size: 1.5rem;"></i>');

    // Enviando los parámetros al Backend
    $.post("../../controller/dashboard.php?op=get_global_data", { 
        anio: anio, 
        semestre: semestre, 
        mes: mes,
        condicion: condicion
    }, function(data) {
        try {
            let res = typeof data === 'string' ? JSON.parse(data) : data;
            
            if(res.error) {
                console.error("Error SQL del Servidor:", res.error);
                alert("Hubo un error al consultar la Base de Datos:\n\n" + res.error);
                return;
            }

            // 0. Actualizar dinámicamente opciones de Condición Laboral
            if (res.filtros && Array.isArray(res.filtros.condiciones) && res.filtros.condiciones.length > 0) {
                let $selCond = $('#filtro_condicion');
                let valActual = $selCond.val() || 'TODOS';
                let htmlOpt = '<option value="TODOS">Todas las Condiciones</option>';
                res.filtros.condiciones.forEach(c => {
                    let esc = escapeHtml(c);
                    htmlOpt += `<option value="${esc}">${esc}</option>`;
                });
                $selCond.html(htmlOpt);
                let existeOpcion = $selCond.find('option').filter(function() {
                    return $(this).val() === valActual;
                }).length > 0;
                $selCond.val(existeOpcion ? valActual : 'TODOS');
            }

            // 1. Actualizar KPIs Principales Superiores
            let totalCursos = parseInt(res.kpis.total_cursos) || 0;
            let ejecutados = parseInt(res.kpis.ejecutados) || 0;
            let pendientes = parseInt(res.kpis.cursos_pendientes) || 0;
            let temasConcluidos = parseInt(res.kpis.temas_concluidos) || 0;
            let temasPlanificados = parseInt(res.kpis.temas_planificados) || 0;
            let temasCancelados = parseInt(res.kpis.temas_cancelados) || 0;

            $('#kpi_total_cursos').text(totalCursos);
            $('#kpi_sub_cursos').html(`<i class="fa fa-bar-chart mr-1"></i> ${temasConcluidos} concl. / ${temasPlanificados} planif. / ${temasCancelados} cancel.`);

            $('#kpi_ejecutados').text(ejecutados);
            let avanceFisico = totalCursos > 0 ? Math.round((ejecutados / totalCursos) * 100) : 0;
            $('#kpi_sub_ejecutados').html(`<i class="fa fa-line-chart mr-1"></i> ${avanceFisico}% de Avance Físico`);

            $('#kpi_pendientes').text(pendientes);
            let pctPendiente = totalCursos > 0 ? Math.round((pendientes / totalCursos) * 100) : 0;
            $('#kpi_sub_pendientes').html(`<i class="fa fa-hourglass-half mr-1"></i> ${pctPendiente}% por ejecutar`);

            $('#kpi_participantes').text((parseInt(res.kpis.participantes) || 0).toLocaleString('en-US'));
            $('#kpi_sub_participantes').html(`<i class="fa fa-user mr-1"></i> ${(parseInt(res.kpis.participantes_unicos) || 0).toLocaleString('en-US')} trabajadores únicos`);

            // 1B. Actualizar KPIs Complementarios
            let horasEj = parseFloat(res.kpis.horas_ejecutadas) || 0;
            let horasProg = parseFloat(res.kpis.horas_programadas) || 0;
            $('#kpi_horas_ejecutadas').text(horasEj.toLocaleString('en-US') + ' hrs');
            $('#kpi_sub_horas').html(`<i class="fa fa-calendar-check-o mr-1"></i> De ${horasProg.toLocaleString('en-US')} hrs programadas`);

            $('#kpi_participantes_unicos').text((parseInt(res.kpis.participantes_unicos) || 0).toLocaleString('en-US'));

            let presEj = parseFloat(res.kpis.presupuesto_ejecutado) || 0;
            let presPend = parseFloat(res.kpis.presupuesto_pendiente) || 0;
            $('#kpi_presupuesto').text("S/ " + presEj.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            $('#kpi_sub_presupuesto').html(`<i class="fa fa-calculator mr-1"></i> Pendiente: S/ ${presPend.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`);

            // 2. Renderizar Medidores de Cumplimiento (Gauges)
            renderGauges(res.charts.gauges);
            renderGaugeInversion(res.kpis.presupuesto_total, res.kpis.presupuesto_ejecutado);

            // 3. Guardar la data global de asistencias y renderizar el gráfico
            dataAsistenciasGlobal = res.charts.asistencias_mes;
            renderAsistenciasMes(); 

            // 4. Renderizar Gráficos de Líneas de Tiempo (Cursos Programados)
            renderCursosMes(res.charts.cursos_mes);

            // 5. Renderizar Gráfico de Brecha por Departamento
            renderBrechaDepartamentos(res.charts.timeline);

            // 6. Renderizar los Gráficos de Documentos
            renderDocumentos(res.charts.constancias, res.charts.certificados);

            // 7. Renderizar Gráficos de Modalidad, Condición y Departamentos
            renderModalidad(res.charts.modalidad);
            renderCondicion(res.charts.condicion);
            renderDepartamentos(res.charts.departamentos);

            // 7B. Renderizar Nuevos Indicadores
            renderGrupoOcupacional(res.charts.grupo_ocupacional);
            renderTipoAccion(res.charts.tipo_accion);
            renderPrioridad(res.charts.prioridad);
            renderSexo(res.charts.sexo);
            renderEvaluaciones(res.charts.evaluaciones);
            renderTopTemas(res.charts.top_temas);
            renderResumenDepartamentos(res.charts.resumen_departamentos);

            // 8. Renderizar Metas Físicas (SERVIR)
            renderMetasFisicas(res.charts.metas);

        } catch (e) {
            console.error("Error al procesar la data:", e);
            console.log("TEXTO RECIBIDO DEL SERVIDOR:", data);
            $('.kpi-value').text('0');
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error en Dashboard', 'No se pudo procesar la respuesta del servidor. Revisa la consola (F12) para más detalles.', 'error');
            }
        }
    }).fail(function(xhr) {
        console.error("Error Fatal 500:", xhr.responseText);
        $('.kpi-value').text('0');
    });
}

// ==========================================
// LÍNEA DE TIEMPO DE ASISTENCIAS (AHORA DINÁMICA)
// ==========================================
function renderAsistenciasMes() {
    if (!dataAsistenciasGlobal) return;

    // Detectamos qué opción eligió el usuario en el Select
    let tipo = $('#filtro_tipo_asistencia').val() || 'total';
    
    // Seleccionamos los arrays correctos enviados por el PHP
    let categorias = tipo === 'total' ? dataAsistenciasGlobal.meses_total : dataAsistenciasGlobal.meses_unico;
    let valoresRaw = tipo === 'total' ? dataAsistenciasGlobal.valores_total : dataAsistenciasGlobal.valores_unico;
    
    let valores = valoresRaw ? valoresRaw.map(val => parseInt(val) || 0) : [];
    let nombreSerie = tipo === 'total' ? 'Asistencias Totales' : 'Asistencias Únicas';

    let options = {
        series: [{ name: nombreSerie, data: valores }],
        chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#0ea5e9'],
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { 
            enabled: true, 
            background: { enabled: true, foreColor: '#fff', borderRadius: 4, padding: 4, borderWidth: 0 },
            style: { fontWeight: 'bold' }
        },
        xaxis: { categories: categorias, labels: { style: { colors: '#64748b', fontWeight: 600 } } },
        yaxis: { labels: { style: { colors: '#64748b', fontWeight: 600 } } },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
        markers: { size: 5, colors: ['#fff'], strokeColors: '#0ea5e9', strokeWidth: 2 }
    };

    if (chartAsistenciasMes) { chartAsistenciasMes.destroy(); }
    chartAsistenciasMes = new ApexCharts(document.querySelector("#chartAsistenciasMes"), options);
    chartAsistenciasMes.render();
}

// ==========================================
// RENDERIZADO DE MEDIDORES DE COBERTURA
// ==========================================
function renderGauges(data) {
    $('#lbl_gauge_pers_val').text(data.personal_capacitado.toLocaleString('en-US'));
    $('#lbl_gauge_pers_max').text(data.personal_total.toLocaleString('en-US'));
    
    $('#lbl_gauge_curso_val').text(data.cursos_ejecutados.toLocaleString('en-US'));
    $('#lbl_gauge_curso_max').text(data.cursos_total.toLocaleString('en-US'));

    let pctPers = data.personal_total > 0 ? parseFloat(((data.personal_capacitado / data.personal_total) * 100).toFixed(2)) : 0;
    let pctCurs = data.cursos_total > 0 ? parseFloat(((data.cursos_ejecutados / data.cursos_total) * 100).toFixed(2)) : 0;

    function getRadialOptions(pct, color) {
        return {
            series: [pct],
            chart: { type: 'radialBar', height: 185, sparkline: { enabled: true } },
            plotOptions: {
                radialBar: {
                    hollow: { size: '64%' },
                    track: { background: '#e2e8f0', strokeWidth: '100%', margin: 0 },
                    dataLabels: {
                        name: { show: false },
                        value: { offsetY: 8, fontSize: '28px', fontWeight: '800', color: color, formatter: function(val) { return val + "%"; } }
                    }
                }
            },
            colors: [color],
            stroke: { lineCap: 'round' } 
        };
    }

    if(chartGaugePers) chartGaugePers.destroy();
    chartGaugePers = new ApexCharts(document.querySelector("#gaugePersonal"), getRadialOptions(pctPers, '#005c97'));
    chartGaugePers.render();

    if(chartGaugeCurs) chartGaugeCurs.destroy();
    chartGaugeCurs = new ApexCharts(document.querySelector("#gaugeCursos"), getRadialOptions(pctCurs, '#10b981'));
    chartGaugeCurs.render();
}

// ==========================================
// GAUGE DE INVERSIÓN (Ejecutado vs Programado)
// ==========================================
function renderGaugeInversion(total, ejecutado) {
    let totalVal = parseFloat(total) || 0;
    let ejecutadoVal = parseFloat(ejecutado) || 0;
    let pendienteVal = Math.max(0, totalVal - ejecutadoVal);
    let pct = totalVal > 0 ? Math.round((ejecutadoVal / totalVal) * 100) : 0;

    $('#lbl_gauge_inv_val').text("S/ " + ejecutadoVal.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0}));
    $('#lbl_gauge_inv_max').text("S/ " + pendienteVal.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0}));

    let options = {
        series: [pct], 
        chart: { type: 'radialBar', height: 185, sparkline: { enabled: true } },
        plotOptions: {
            radialBar: {
                hollow: { size: '64%' },
                track: { background: '#fef3c7', strokeWidth: '100%', margin: 0 },
                dataLabels: {
                    name: { show: false },
                    value: { 
                        offsetY: 8, 
                        fontSize: '26px', 
                        fontWeight: '800', 
                        color: '#f59e0b', 
                        formatter: function(val) { return val + "%"; } 
                    }
                }
            }
        },
        colors: ['#f59e0b'],
        stroke: { lineCap: 'round' } 
    };

    if(chartGaugeInv) chartGaugeInv.destroy();
    chartGaugeInv = new ApexCharts(document.querySelector("#gaugeInversion"), options);
    chartGaugeInv.render();
}

// ==========================================
// LÍNEA DE TIEMPO: CURSOS PROGRAMADOS
// ==========================================
function renderCursosMes(data) {
    let categorias = data && data.meses ? data.meses : [];
    let valores = data && data.total ? data.total.map(val => parseInt(val) || 0) : [];

    let options = {
        series: [{ name: 'Cursos Programados', data: valores }],
        chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#f59e0b'],
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { 
            enabled: true, 
            background: { enabled: true, foreColor: '#fff', borderRadius: 4, padding: 4, borderWidth: 0 },
            style: { fontWeight: 'bold' }
        },
        xaxis: { categories: categorias, labels: { style: { colors: '#64748b', fontWeight: 600 } } },
        yaxis: { 
            labels: { 
                style: { colors: '#64748b', fontWeight: 600 },
                formatter: function (val) { return Math.round(val); } 
            } 
        },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
        markers: { size: 5, colors: ['#fff'], strokeColors: '#f59e0b', strokeWidth: 2 }
    };

    if (chartCursosMes) { chartCursosMes.destroy(); }
    chartCursosMes = new ApexCharts(document.querySelector("#chartCursosMes"), options);
    chartCursosMes.render();
}

// ==========================================
// BRECHA DE CAPACITACIÓN POR DEPARTAMENTO
// ==========================================
function renderBrechaDepartamentos(data) {
    let categorias = data && data.departamentos ? data.departamentos : [];
    let capacitados = data && data.capacitados ? data.capacitados.map(val => parseInt(val) || 0) : [];
    let noCapacitados = data && data.no_capacitados ? data.no_capacitados.map(val => parseInt(val) || 0) : [];

    let dynamicHeight = Math.max(480, (categorias.length * 35) + 100);

    let options = {
        series: [
            { name: 'Personal Capacitado', data: capacitados },
            { name: 'Personal NO Capacitado', data: noCapacitados }
        ],
        chart: { type: 'bar', height: dynamicHeight, stacked: true, toolbar: { show: true }, fontFamily: 'inherit' },
        colors: ['#10b981', '#ef4444'], 
        plotOptions: { bar: { horizontal: true, barHeight: '65%', borderRadius: 4 } },
        dataLabels: { enabled: true },
        stroke: { width: 1, colors: ['#fff'] },
        xaxis: { categories: categorias, labels: { style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 } } },
        yaxis: { labels: { style: { colors: '#334155', fontWeight: 600, fontSize: '11px' }, maxWidth: 300 } },
        legend: { position: 'top', horizontalAlign: 'right' },
        fill: { opacity: 1 },
        tooltip: { y: { formatter: function (val) { return val + " Trabajadores"; } } }
    };

    if (chartTimeline) { chartTimeline.destroy(); }
    chartTimeline = new ApexCharts(document.querySelector("#chartTimeline"), options);
    chartTimeline.render();
}

// ==========================================
// CONDICIÓN LABORAL (GRÁFICO APILADO)
// ==========================================
function renderCondicion(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let capacitados = data && data.capacitados ? data.capacitados.map(val => parseInt(val) || 0) : [];
    let noCapacitados = data && data.no_capacitados ? data.no_capacitados.map(val => parseInt(val) || 0) : [];

    let options = {
        series: [
            { name: 'Capacitados', data: capacitados },
            { name: 'NO Capacitados', data: noCapacitados }
        ],
        chart: { type: 'bar', height: 320, stacked: true, toolbar: { show: true }, fontFamily: 'inherit' },
        colors: ['#8b5cf6', '#cbd5e1'], 
        plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
        dataLabels: { enabled: true, style: { colors: ['#ffffff', '#475569'] } },
        xaxis: { categories: categorias, labels: { style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 } } },
        yaxis: { show: true, labels: { style: { colors: '#64748b' } } },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { y: { formatter: function (val) { return val + " Trabajadores"; } } }
    };

    if (chartCondicion) { chartCondicion.destroy(); }
    chartCondicion = new ApexCharts(document.querySelector("#chartCondicion"), options);
    chartCondicion.render();
}

// ==========================================
// CONSTANCIAS Y CERTIFICADOS
// ==========================================
function renderDocumentos(constanciasData, certificadosData) {
    let cMeses = (constanciasData && constanciasData.meses) ? constanciasData.meses : [];
    let cEmitidas = (constanciasData && constanciasData.emitidas) ? constanciasData.emitidas : [];
    
    let certMeses = (certificadosData && certificadosData.meses) ? certificadosData.meses : [];
    let certEmitidas = (certificadosData && certificadosData.emitidas) ? certificadosData.emitidas : [];

    let optConstancias = {
        series: [{ name: 'Constancias Emitidas', data: cEmitidas }],
        chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#0ea5e9'],
        plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
        dataLabels: { enabled: true },
        xaxis: { categories: cMeses, labels: { style: { colors: '#64748b' } } },
        yaxis: { labels: { style: { colors: '#64748b' } } }
    };
    if (chartConstancias) { chartConstancias.destroy(); }
    chartConstancias = new ApexCharts(document.querySelector("#chartConstancias"), optConstancias);
    chartConstancias.render();

    let optCertificados = {
        series: [{ name: 'Certificados Emitidos', data: certEmitidas }],
        chart: { type: 'area', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#6366f1'],
        stroke: { curve: 'smooth', width: 2 },
        dataLabels: { enabled: false },
        xaxis: { categories: certMeses, labels: { style: { colors: '#64748b' } } },
        yaxis: { labels: { style: { colors: '#64748b' } } },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } }
    };
    if (chartCertificados) { chartCertificados.destroy(); }
    chartCertificados = new ApexCharts(document.querySelector("#chartCertificados"), optCertificados);
    chartCertificados.render();
}

// ==========================================
// METAS FÍSICAS (SERVIR)
// ==========================================
function renderMetasFisicas(data) {
    $('#lbl_meta1_frac').text(`${data.meta1_qty} / ${data.total_personal} Trabajadores`);
    $('#lbl_meta2_frac').text(`${data.meta2_qty} / ${data.total_personal} Trabajadores`);
    $('#lbl_meta3_frac').text(`${data.meta3_qty} / ${data.total_personal} Trabajadores`);

    let baseOptions = {
        chart: { type: 'radialBar', height: 230, sparkline: { enabled: true } },
        plotOptions: { radialBar: { hollow: { size: '65%' }, track: { background: '#f1f5f9', strokeWidth: '100%' }, dataLabels: { name: { show: false }, value: { fontSize: '28px', fontWeight: 800, color: '#1e293b', formatter: function(val){ return val + "%" } } } } },
        stroke: { lineCap: 'round' }
    };

    if(chartM1) chartM1.destroy();
    chartM1 = new ApexCharts(document.querySelector("#chartMeta1"), Object.assign({}, baseOptions, { series: [data.meta1_pct], colors: ['#005c97'] }));
    chartM1.render();

    if(chartM2) chartM2.destroy();
    chartM2 = new ApexCharts(document.querySelector("#chartMeta2"), Object.assign({}, baseOptions, { series: [data.meta2_pct], colors: ['#0ea5e9'] }));
    chartM2.render();

    if(chartM3) chartM3.destroy();
    chartM3 = new ApexCharts(document.querySelector("#chartMeta3"), Object.assign({}, baseOptions, { series: [data.meta3_pct], colors: ['#f59e0b'] }));
    chartM3.render();
}

// ==========================================
// MODALIDAD Y DEPARTAMENTOS
// ==========================================
function renderModalidad(data) {
    let options = {
        series: data.valores,
        labels: data.categorias,
        chart: { type: 'donut', height: 280, fontFamily: 'inherit' },
        colors: ['#005c97', '#0ea5e9', '#f59e0b', '#64748b'],
        plotOptions: { pie: { donut: { size: '65%', labels: { show: true, name: { show: true }, value: { show: true, fontWeight: 'bold' }, total: { show: true, showAlways: false, label: 'Total', fontWeight: 'bold' } } } } },
        dataLabels: { enabled: false },
        legend: { position: 'bottom' }
    };
    if (chartModalidad) { chartModalidad.destroy(); }
    chartModalidad = new ApexCharts(document.querySelector("#chartModalidad"), options);
    chartModalidad.render();
}

function renderDepartamentos(data) {
    let options = {
        series: [{ name: 'Inversión Total (S/)', data: data.inversion }],
        chart: { type: 'bar', height: 350, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#f59e0b'],
        plotOptions: { bar: { borderRadius: 4, horizontal: true, barHeight: '50%', dataLabels: { position: 'bottom' } } },
        dataLabels: { enabled: true, textAnchor: 'start', style: { colors: ['#fff'] }, formatter: function (val) { return "S/ " + parseFloat(val).toLocaleString('en-US'); }, offsetX: 0, dropShadow: { enabled: true } },
        stroke: { width: 1, colors: ['#fff'] },
        xaxis: { categories: data.departamentos, labels: { show: false } },
        yaxis: { labels: { show: true, style: { colors: '#334155', fontWeight: 600, fontSize: '11px' }, maxWidth: 200 } }
    };
    if (chartDepartamentos) { chartDepartamentos.destroy(); }
    chartDepartamentos = new ApexCharts(document.querySelector("#chartDepartamentos"), options);
    chartDepartamentos.render();
}

// ==========================================
// NUEVOS INDICADORES ANALÍTICOS
// ==========================================
function renderGrupoOcupacional(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let capacitados = data && data.capacitados ? data.capacitados.map(val => parseInt(val) || 0) : [];
    let noCapacitados = data && data.no_capacitados ? data.no_capacitados.map(val => parseInt(val) || 0) : [];

    let options = {
        series: [
            { name: 'Capacitados', data: capacitados },
            { name: 'NO Capacitados', data: noCapacitados }
        ],
        chart: { type: 'bar', height: 340, stacked: true, toolbar: { show: true }, fontFamily: 'inherit' },
        colors: ['#005c97', '#cbd5e1'],
        plotOptions: { bar: { borderRadius: 4, columnWidth: '48%' } },
        dataLabels: { enabled: true, style: { colors: ['#ffffff', '#475569'] } },
        xaxis: { categories: categorias, labels: { style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 } } },
        yaxis: { labels: { style: { colors: '#64748b' } } },
        legend: { position: 'top', horizontalAlign: 'right' },
        noData: { text: 'Sin datos disponibles' },
        tooltip: { y: { formatter: function (val) { return val + " Trabajadores"; } } }
    };

    if (chartGrupoOcup) { chartGrupoOcup.destroy(); }
    chartGrupoOcup = new ApexCharts(document.querySelector("#chartGrupoOcupacional"), options);
    chartGrupoOcup.render();
}

function renderTipoAccion(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let valores = data && data.valores ? data.valores.map(v => parseInt(v) || 0) : [];

    if (chartTipoAccion) { chartTipoAccion.destroy(); chartTipoAccion = null; }
    if (valores.length === 0 || valores.every(v => v === 0)) {
        $('#chartTipoAccion').html('<div class="text-center text-muted py-5"><i class="fa fa-info-circle mr-1"></i> Sin datos para los filtros seleccionados</div>');
        return;
    }
    $('#chartTipoAccion').empty();

    let options = {
        series: valores,
        labels: categorias,
        chart: { type: 'donut', height: 300, fontFamily: 'inherit' },
        colors: ['#005c97', '#10b981', '#f59e0b', '#8b5cf6', '#0ea5e9', '#ef4444', '#64748b'],
        plotOptions: {
            pie: {
                donut: {
                    size: '62%',
                    labels: {
                        show: true,
                        total: { show: true, label: 'Cursos', fontWeight: 'bold' }
                    }
                }
            }
        },
        dataLabels: { enabled: true, formatter: function (val) { return Math.round(val) + "%"; } },
        legend: { position: 'bottom', fontSize: '12px' }
    };

    chartTipoAccion = new ApexCharts(document.querySelector("#chartTipoAccion"), options);
    chartTipoAccion.render();
}

function renderPrioridad(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let valores = data && data.valores ? data.valores.map(v => parseInt(v) || 0) : [];

    if (chartPrioridad) { chartPrioridad.destroy(); chartPrioridad = null; }
    if (valores.length === 0 || valores.every(v => v === 0)) {
        $('#chartPrioridad').html('<div class="text-center text-muted py-5"><i class="fa fa-info-circle mr-1"></i> Sin datos para los filtros seleccionados</div>');
        return;
    }
    $('#chartPrioridad').empty();

    let options = {
        series: valores,
        labels: categorias,
        chart: { type: 'donut', height: 300, fontFamily: 'inherit' },
        colors: ['#ef4444', '#f59e0b', '#0ea5e9', '#10b981', '#64748b'],
        plotOptions: {
            pie: {
                donut: {
                    size: '62%',
                    labels: {
                        show: true,
                        total: { show: true, label: 'Total', fontWeight: 'bold' }
                    }
                }
            }
        },
        dataLabels: { enabled: true, formatter: function (val) { return Math.round(val) + "%"; } },
        legend: { position: 'bottom', fontSize: '12px' }
    };

    chartPrioridad = new ApexCharts(document.querySelector("#chartPrioridad"), options);
    chartPrioridad.render();
}

function renderSexo(data) {
    let categorias = data && data.categorias ? data.categorias : [];
    let valores = data && data.valores ? data.valores.map(v => parseInt(v) || 0) : [];

    if (chartSexo) { chartSexo.destroy(); chartSexo = null; }
    if (valores.length === 0 || valores.every(v => v === 0)) {
        $('#chartSexo').html('<div class="text-center text-muted py-5"><i class="fa fa-info-circle mr-1"></i> Sin datos para los filtros seleccionados</div>');
        return;
    }
    $('#chartSexo').empty();

    let options = {
        series: valores,
        labels: categorias,
        chart: { type: 'pie', height: 300, fontFamily: 'inherit' },
        colors: ['#ec4899', '#0ea5e9', '#94a3b8'],
        dataLabels: { enabled: true, formatter: function (val) { return val.toFixed(1) + "%"; } },
        legend: { position: 'bottom', fontSize: '12px' },
        tooltip: { y: { formatter: function (val) { return val + " Trabajadores"; } } }
    };

    chartSexo = new ApexCharts(document.querySelector("#chartSexo"), options);
    chartSexo.render();
}

function renderEvaluaciones(data) {
    let ev = data || {};
    let valores = [
        parseInt(ev.reaccion) || 0,
        parseInt(ev.aprendizaje) || 0,
        parseInt(ev.aplicacion) || 0,
        parseInt(ev.impacto) || 0
    ];

    let options = {
        series: [{ name: 'Temas Evaluados', data: valores }],
        chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#10b981', '#0ea5e9', '#8b5cf6', '#f59e0b'],
        plotOptions: {
            bar: {
                distributed: true,
                borderRadius: 6,
                columnWidth: '48%'
            }
        },
        dataLabels: { enabled: true },
        legend: { show: false },
        xaxis: {
            categories: ['Reacción', 'Aprendizaje', 'Aplicación', 'Impacto'],
            labels: { style: { colors: '#334155', fontWeight: 600, fontSize: '12px' } }
        },
        yaxis: {
            labels: {
                style: { colors: '#64748b' },
                formatter: function (val) { return Math.round(val); }
            }
        },
        tooltip: { y: { formatter: function (val) { return val + " Cursos/Temas"; } } }
    };

    if (chartEvaluaciones) { chartEvaluaciones.destroy(); }
    chartEvaluaciones = new ApexCharts(document.querySelector("#chartEvaluaciones"), options);
    chartEvaluaciones.render();
}

function renderTopTemas(data) {
    let temas = data && data.temas ? data.temas : [];
    let participantes = data && data.participantes ? data.participantes.map(v => parseInt(v) || 0) : [];

    if (chartTopTemas) { chartTopTemas.destroy(); chartTopTemas = null; }
    if (temas.length === 0 || participantes.length === 0) {
        $('#chartTopTemas').html('<div class="text-center text-muted py-5"><i class="fa fa-info-circle mr-1"></i> Sin capacitaciones registradas para los filtros seleccionados</div>');
        return;
    }
    $('#chartTopTemas').empty();

    let options = {
        series: [{ name: 'Participantes Únicos', data: participantes }],
        chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
        colors: ['#363795'],
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 5,
                barHeight: '55%',
                dataLabels: { position: 'bottom' }
            }
        },
        dataLabels: {
            enabled: true,
            textAnchor: 'start',
            style: { colors: ['#fff'], fontWeight: 'bold' },
            formatter: function (val) { return val + " asistentes"; },
            offsetX: 4,
            dropShadow: { enabled: true }
        },
        xaxis: { categories: temas, labels: { style: { colors: '#64748b' } } },
        yaxis: { labels: { style: { colors: '#334155', fontWeight: 600, fontSize: '11px' }, maxWidth: 280 } },
        noData: { text: 'Sin capacitaciones registradas' }
    };

    chartTopTemas = new ApexCharts(document.querySelector("#chartTopTemas"), options);
    chartTopTemas.render();
}

function renderResumenDepartamentos(rows) {
    let $tbody = $('#tabla_resumen_departamentos tbody');
    if (!Array.isArray(rows) || rows.length === 0) {
        $tbody.html('<tr><td colspan="6" class="text-center text-muted py-3">No hay datos de departamentos para los filtros seleccionados.</td></tr>');
        return;
    }

    let html = '';
    rows.forEach(r => {
        let pct = parseFloat(r.cobertura_pct) || 0;
        let barColor = pct >= 60 ? 'bg-success' : (pct >= 30 ? 'bg-info' : 'bg-warning');
        let presEj = parseFloat(r.presupuesto_ejecutado) || 0;
        html += `
            <tr>
                <td class="font-weight-bold text-dark">${escapeHtml(r.departamento)}</td>
                <td class="text-center">${parseInt(r.total_personal) || 0}</td>
                <td class="text-center font-weight-bold text-primary">${parseInt(r.capacitados) || 0}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="progress flex-grow-1 mr-2" style="height: 8px;">
                            <div class="progress-bar ${barColor}" role="progressbar" style="width: ${Math.min(100, pct)}%;" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="font-weight-bold text-dark">${pct}%</small>
                    </div>
                </td>
                <td class="text-center">
                    <span class="badge badge-light border">${parseInt(r.cursos_ejecutados) || 0} / ${parseInt(r.cursos_planificados) || 0}</span>
                </td>
                <td class="text-right font-weight-bold text-dark">S/ ${presEj.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
            </tr>
        `;
    });
    $tbody.html(html);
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

// ==========================================
// EXPORTACIÓN DETALLADA A EXCEL
// ==========================================
function exportarPersonalExcel() {
    let anio = $('#filtro_anio').val() || "TODOS";
    let semestre = $('#filtro_semestre').val() || "TODOS";
    let mes = $('#filtro_mes').val() || "TODOS";
    let condicion = $('#filtro_condicion').val() || "TODOS";

    let url = `../../controller/dashboard.php?op=exportar_personal_excel&anio=${anio}&semestre=${semestre}&mes=${mes}&condicion=${condicion}`;
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Generando Reporte...',
            text: 'Procesando el listado detallado (Capacitados vs No Capacitados). Esto puede tardar unos segundos.',
            icon: 'info',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        
        setTimeout(() => { 
            Swal.close(); 
            window.location.href = url;
        }, 1500);
    } else {
        window.location.href = url;
    }
}