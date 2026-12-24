<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && in_array((int)($_SESSION["rol_id"] ?? 0), [2, 3], true)){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Legajo Académico por Trabajador | Hospital SJL</title>
    <style>
        .print-only { display: none; }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            body { background: #ffffff !important; }
            .br-header, .br-sideleft, .no-print, footer { display: none !important; }
            .br-mainpanel { margin-left: 0 !important; padding: 0 !important; }
            .container-fluid { padding: 0 !important; width: 100% !important; }
            .print-only { display: block !important; }
            .hsjl-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100" style="background:#f4f7f9;">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">

            <!-- MEMBRETE OFICIAL SOLO PARA IMPRESIÓN -->
            <div class="print-only mb-3 pb-2 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <img src="../../public/img/hsjl.png" alt="MINSA HSJL" style="height: 48px;">
                    <div class="text-right">
                        <strong class="d-block text-dark">RÉCORD HISTÓRICO DE CAPACITACIONES</strong>
                        <small class="text-muted">Unidad de Recursos Humanos — Equipo de Capacitación | Emitido: <?php echo date('d/m/Y'); ?></small>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom no-print">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-graduation-cap text-primary mr-2"></i> Legajo Académico del Trabajador</h4>
                    <small class="text-muted">Historial consolidado de horas, créditos referenciales (16h = 1 créd.), capacitaciones presenciales y aula virtual.</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex" style="gap: 8px;">
                    <button type="button" class="btn btn-outline-success btn-sm font-weight-bold rounded-pill px-3" onclick="exportarLegajoCSV()">
                        <i class="fa fa-file-excel-o mr-1"></i> Exportar CSV
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold rounded-pill px-3" onclick="window.print()">
                        <i class="fa fa-print mr-1"></i> Imprimir Récord PDF
                    </button>
                </div>
            </div>

            <!-- BUSCADOR -->
            <div class="hsjl-card p-3 mb-3 no-print">
                <div class="row align-items-end">
                    <div class="col-12 col-md-5 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-uppercase text-muted">Buscar por DNI o Apellidos y Nombres</label>
                        <div class="input-group">
                            <input type="text" id="legajo_q" class="form-control" placeholder="Ej: 75496494 o TRIGOSO...">
                            <div class="input-group-append">
                                <button class="btn btn-primary font-weight-bold" onclick="buscarPersonalLegajo()"><i class="fa fa-search mr-1"></i> Buscar</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-7">
                        <label class="small font-weight-bold text-uppercase text-muted">Seleccionar Trabajador</label>
                        <select id="legajo_pers_select" class="form-control">
                            <option value="">Busque primero un trabajador...</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="legajo_contenido" style="display:none;">
                <!-- FICHA DEL TRABAJADOR + KPIs -->
                <div class="hsjl-card p-4 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 pb-2 border-bottom">
                        <div>
                            <h5 class="font-weight-bold text-dark mb-1" id="leg_nom">---</h5>
                            <div class="small text-muted" id="leg_meta">---</div>
                            <div class="small text-muted mt-1" id="leg_extra">---</div>
                        </div>
                        <span class="badge badge-primary px-3 py-2 mt-2 mt-sm-0" id="leg_dni">DNI: ---</span>
                    </div>
                    <div class="row text-center">
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <div class="p-2 rounded bg-light border"><small class="text-muted d-block font-weight-bold">CAPACITACIONES</small><h4 class="mb-0 font-weight-bold text-primary hsjl-kpi-val" id="leg_total">0</h4></div>
                        </div>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <div class="p-2 rounded bg-light border"><small class="text-muted d-block font-weight-bold">CONCLUIDAS</small><h4 class="mb-0 font-weight-bold text-success hsjl-kpi-val" id="leg_concluidos">0</h4></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded bg-light border"><small class="text-muted d-block font-weight-bold">HORAS ACUMULADAS</small><h4 class="mb-0 font-weight-bold text-info hsjl-kpi-val" id="leg_horas">0 hrs</h4></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 rounded bg-light border"><small class="text-muted d-block font-weight-bold">CRÉDITOS REF. (16H)</small><h4 class="mb-0 font-weight-bold text-warning hsjl-kpi-val" id="leg_creditos">0</h4></div>
                        </div>
                    </div>
                </div>

                <!-- FILTROS LOCALES DEL LEGAJO -->
                <div class="hsjl-card p-3 mb-3 no-print">
                    <div class="row align-items-center">
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <select id="leg_filtro_anio" class="form-control form-control-sm font-weight-bold">
                                <option value="TODOS">Todos los años</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <select id="leg_filtro_rol" class="form-control form-control-sm">
                                <option value="TODOS">Todos los roles</option>
                                <option value="Asistente">Asistente</option>
                                <option value="Ponente">Ponente / Expositor</option>
                                <option value="Organizador">Comité Organizador</option>
                                <option value="Participante">Aula Virtual</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <input type="text" id="leg_buscar_curso" class="form-control form-control-sm" placeholder="Filtrar por nombre de curso o código QR...">
                        </div>
                    </div>
                </div>

                <!-- TABLA DE CURSOS -->
                <div class="dash-card">
                    <div class="dash-card-header bg-white">
                        <h6 class="dash-card-title text-dark">
                            <i class="fa fa-list-alt mr-2 text-primary"></i> Historial de Capacitaciones del Servidor
                        </h6>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <div class="table-wrapper-scroll">
                            <table class="table table-custom w-100">
                                <thead>
                                    <tr>
                                        <th>Año</th>
                                        <th>Código QR</th>
                                        <th>Capacitación / Curso</th>
                                        <th>Modalidad</th>
                                        <th>Fechas</th>
                                        <th>Rol</th>
                                        <th class="text-center">Horas</th>
                                        <th class="text-center">Créditos</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_legajo"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- FIRMA SOLO PARA IMPRESIÓN -->
                <div class="print-only mt-5 pt-4 text-center">
                    <div style="display:inline-block; width: 280px; border-top: 1px solid #334155; padding-top: 6px;">
                        <strong class="d-block small">Equipo de Gestión de la Capacitación y Rendimiento</strong>
                        <small class="text-muted">Unidad de Recursos Humanos — Hospital San Juan de Lurigancho</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script>
    let legajoPersonaActual = null;
    let legajoCursosAll = [];
    let legajoCursosFiltered = [];

    $(document).ready(function() {
        $('#legajo_pers_select').select2({ width: '100%' }).on('change', function() {
            let id = $(this).val();
            if (id) cargarLegajoPersona(id);
        });
        $('#legajo_q').on('keypress', function(e) { if (e.which === 13) buscarPersonalLegajo(); });
        $('#leg_filtro_anio, #leg_filtro_rol').on('change', renderizarLegajoFiltrado);
        $('#leg_buscar_curso').on('input', renderizarLegajoFiltrado);
    });

    function buscarPersonalLegajo() {
        let q = $('#legajo_q').val().trim();
        if (!q) return;
        $.post('../../controller/legajo.php?op=buscar_personal', { q: q }, function(res) {
            if (!res.ok) return;
            let list = res.data || [];
            let html = '<option value="">Seleccione un resultado (' + list.length + ')...</option>';
            list.forEach(p => {
                html += `<option value="${p.pers_id}">${p.pers_dni} — ${p.pers_nom} (${p.pers_unidad_organica || ''})</option>`;
            });
            $('#legajo_pers_select').html(html);
            if (list.length === 1) {
                $('#legajo_pers_select').val(list[0].pers_id).trigger('change');
            } else {
                $('#legajo_pers_select').trigger('change');
            }
        }, 'json');
    }

    function cargarLegajoPersona(persId) {
        $.post('../../controller/legajo.php?op=obtener_legajo', { pers_id: persId }, function(res) {
            if (!res.ok || !res.data) return;
            let p = res.data.persona;
            legajoPersonaActual = p;
            legajoCursosAll = res.data.cursos || [];

            $('#leg_nom').text(p.pers_nom);
            $('#leg_dni').text('DNI: ' + p.pers_dni);
            $('#leg_meta').text(`${p.pers_unidad_organica || 'Sin unidad'} | ${p.pers_regimen || ''} | ${p.pers_condicion || ''} | ${p.pers_cargo || ''}`);
            $('#leg_extra').text(`Grupo: ${p.pers_grupo || '---'} | Correo: ${p.pers_correo || 'No registrado'}`);

            // Poblar filtro de años dinámico
            let anios = [...new Set(legajoCursosAll.map(c => String(c.anio || '')).filter(a => a !== ''))].sort().reverse();
            let hAnio = '<option value="TODOS">Todos los años</option>';
            anios.forEach(a => { hAnio += `<option value="${a}">${a}</option>`; });
            $('#leg_filtro_anio').html(hAnio);

            renderizarLegajoFiltrado();
            $('#legajo_contenido').show();
        }, 'json');
    }

    function renderizarLegajoFiltrado() {
        let fAnio = $('#leg_filtro_anio').val() || 'TODOS';
        let fRol = $('#leg_filtro_rol').val() || 'TODOS';
        let q = ($('#leg_buscar_curso').val() || '').toLowerCase().trim();

        legajoCursosFiltered = legajoCursosAll.filter(c => {
            if (fAnio !== 'TODOS' && String(c.anio) !== fAnio) return false;
            if (fRol !== 'TODOS' && !String(c.rol || '').toLowerCase().includes(fRol.toLowerCase())) return false;
            if (q !== '' && !`${c.curso} ${c.codigo_qr}`.toLowerCase().includes(q)) return false;
            return true;
        });

        let concluidos = 0, hrs = 0, creds = 0;
        let tb = '';
        legajoCursosFiltered.forEach(c => {
            let esFin = ['FINALIZADO', 'CONCLUIDO'].includes(String(c.estado_pdp || '').toUpperCase());
            if (esFin) {
                concluidos++;
                hrs += parseFloat(c.horas || 0);
                creds += parseFloat(c.creditos || 0);
            }
            let qrLink = c.codigo_qr ? `<a href="../Verificar/?c=${encodeURIComponent(c.codigo_qr)}" target="_blank" class="badge badge-light border text-primary">${c.codigo_qr}</a>` : '---';
            tb += `<tr>
                <td>${c.anio || '---'}</td>
                <td>${qrLink}</td>
                <td class="font-weight-bold">${c.curso}</td>
                <td><span class="badge badge-secondary">${c.modalidad || 'Presencial'}</span></td>
                <td class="small">${c.fechas || '---'}</td>
                <td>${c.rol}</td>
                <td class="text-center font-weight-bold">${parseFloat(c.horas || 0).toFixed(2)}</td>
                <td class="text-center">${parseFloat(c.creditos || 0).toFixed(2)}</td>
                <td><span class="badge badge-${esFin ? 'success' : 'warning text-dark'}">${c.estado_pdp}</span></td>
            </tr>`;
        });

        $('#leg_total').text(legajoCursosFiltered.length);
        $('#leg_concluidos').text(concluidos);
        $('#leg_horas').text(hrs.toFixed(1).replace(/\.0$/, '') + ' hrs');
        $('#leg_creditos').text(creds.toFixed(2));

        if (!tb) tb = '<tr><td colspan="9" class="text-center text-muted py-4">No registra capacitaciones con esos filtros.</td></tr>';
        $('#tbody_legajo').html(tb);
    }

    function exportarLegajoCSV() {
        if (!legajoPersonaActual || !legajoCursosFiltered.length) {
            return Swal.fire('Sin datos', 'Busque un trabajador con capacitaciones para exportar.', 'info');
        }
        let lines = ['"DNI";"Trabajador";"Año";"Código QR";"Curso";"Modalidad";"Fechas";"Rol";"Horas";"Créditos Ref.";"Estado"'];
        legajoCursosFiltered.forEach(c => {
            lines.push([
                legajoPersonaActual.pers_dni, legajoPersonaActual.pers_nom, c.anio, c.codigo_qr, c.curso,
                c.modalidad, c.fechas, c.rol, c.horas, c.creditos, c.estado_pdp
            ].map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(';'));
        });
        let blob = new Blob(["\uFEFF" + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        let a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `Legajo_${legajoPersonaActual.pers_dni}.csv`;
        a.click();
    }
    </script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
