<?php
  require_once("../../config/conexion.php");
  if(isset($_SESSION["usu_id"]) && in_array((int)($_SESSION["rol_id"] ?? 0), [2, 3], true)){
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once("../html/MainHead.php"); ?>
    <title>Afiche QR e Impresión | Hospital SJL</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <style>
        body { background-color: #f4f7f9; overflow-x: hidden; }
        .afiche-outer {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            max-width: 1050px;
            margin: 0 auto;
        }
        .afiche-header-wrap {
            border-bottom: 4px solid #1474b8;
            padding-bottom: 4px;
            background: #ffffff;
        }
        .afiche-header {
            background: #1474b8;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            gap: 18px;
        }
        .afiche-logo-circle {
            width: 108px;
            height: 108px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.18);
        }
        .afiche-logo-circle img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .afiche-center {
            flex: 1;
            text-align: center;
            min-width: 0;
        }
        .afiche-modo-lbl {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .afiche-sesion-lbl {
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.28;
            text-transform: uppercase;
            margin-bottom: 8px;
            word-wrap: break-word;
        }
        .afiche-meta-lbl {
            font-size: 0.92rem;
            font-weight: 600;
            line-height: 1.4;
        }
        .afiche-minsa-box {
            background: #ffffff;
            border-radius: 6px;
            padding: 6px 10px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 76px;
        }
        .afiche-minsa-box img {
            max-height: 62px;
            width: auto;
            object-fit: contain;
        }
        .afiche-body {
            padding: 32px 42px;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 36px;
        }
        .afiche-qr-col {
            text-align: center;
            flex-shrink: 0;
        }
        .afiche-qr-frame {
            border: 2px solid #94a3b8;
            background: #ffffff;
            padding: 12px;
            display: inline-block;
            border-radius: 6px;
        }
        .afiche-escaneame {
            font-size: 1.55rem;
            font-weight: 900;
            color: #0f172a;
            margin-top: 10px;
            letter-spacing: 0.8px;
        }
        .afiche-info-card {
            flex: 1;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 28px 30px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .afiche-info-title {
            color: #1474b8;
            font-weight: 800;
            font-size: 1.05rem;
            margin-bottom: 4px;
        }
        .afiche-info-org {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.25rem;
            line-height: 1.3;
            margin-bottom: 18px;
        }
        .afiche-info-coord {
            color: #64748b;
            font-weight: 600;
            font-size: 1.05rem;
            line-height: 1.35;
            margin-bottom: 18px;
        }
        .afiche-info-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #475569;
            font-style: italic;
            font-size: 0.92rem;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
        }

        @media screen and (max-width: 767.98px) {
            .afiche-header { flex-direction: column; text-align: center; }
            .afiche-body { flex-direction: column; padding: 20px; }
        }

        @media print {
            @page { size: A4 landscape; margin: 8mm; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            html, body { background: #ffffff !important; height: auto !important; margin: 0 !important; padding: 0 !important; }
            .br-header, .br-sideleft, .no-print, footer { display: none !important; }
            .br-mainpanel { margin-left: 0 !important; padding: 0 !important; }
            .container-fluid { padding: 0 !important; width: 100% !important; max-width: 100% !important; }
            .afiche-outer {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .afiche-header {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 14px 22px !important;
                text-align: left !important;
            }
            .afiche-center { text-align: center !important; }
            .afiche-logo-circle { width: 92px !important; height: 92px !important; }
            .afiche-minsa-box { height: 68px !important; }
            .afiche-minsa-box img { max-height: 54px !important; }
            .afiche-body {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 26px 34px !important;
                gap: 30px !important;
            }
            #qr_afiche_canvas { width: 220px !important; height: 220px !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require_once("../html/MainMenu.php"); ?>
    <?php require_once("../html/MainHeader.php"); ?>

    <div class="br-mainpanel flex-grow-1 pt-3 pb-5">
        <div class="container-fluid px-3 px-xl-5">

            <!-- CABECERA -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom no-print">
                <div>
                    <h4 class="text-dark font-weight-bold mb-0"><i class="fa fa-qrcode text-primary mr-2"></i> Afiche Institucional QR y Asistencia en Vivo</h4>
                    <small class="text-muted">Filtre por año y departamento, personalice el afiche, imprímalo o proyecte el QR en tiempo real.</small>
                </div>
                <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                    <button type="button" id="btn_toggle_qr" class="btn btn-outline-success btn-sm font-weight-bold rounded-pill px-3" onclick="toggleEstadoQR()">
                        <i class="fa fa-unlock mr-1"></i> Registro Abierto
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold rounded-pill px-3" onclick="descargarQRPng()">
                        <i class="fa fa-download mr-1"></i> Descargar QR
                    </button>
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold rounded-pill px-3 shadow-sm" onclick="window.print()">
                        <i class="fa fa-print mr-1"></i> Imprimir Afiche
                    </button>
                </div>
            </div>

            <!-- FILTROS ESPECÍFICOS + PERSONALIZACIÓN -->
            <div class="hsjl-card p-3 mb-4 no-print">
                <div class="row">
                    <div class="col-12 col-md-2 mb-2">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Año</label>
                        <select id="qr_anio" class="form-control form-control-sm font-weight-bold">
                            <option value="TODOS">Todos</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Departamento / Unidad Orgánica</label>
                        <select id="qr_dep" class="form-control form-control-sm">
                            <option value="TODOS">Todos los departamentos</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Capacitación / Tema</label>
                        <select id="qr_curso_select" class="form-control form-control-sm"></select>
                    </div>
                    <div class="col-12 col-md-2 mb-2">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Tipo de QR</label>
                        <select id="qr_modo" class="form-control form-control-sm font-weight-bold">
                            <option value="ASISTENCIA">Asistencia</option>
                            <option value="INSCRIPCION">Inscripción</option>
                            <option value="ENCUESTA">Encuesta</option>
                        </select>
                    </div>
                </div>

                <hr class="my-2">

                <div class="row align-items-end">
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Fecha en Afiche</label>
                        <input type="text" id="afiche_fecha_input" class="form-control form-control-sm" placeholder="Ej: Miércoles, 28 octubre de 2026">
                    </div>
                    <div class="col-12 col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Horario</label>
                        <input type="text" id="afiche_hora_input" class="form-control form-control-sm" placeholder="Ej: 9:00am - 12:00pm">
                    </div>
                    <div class="col-12 col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Organizado por</label>
                        <input type="text" id="afiche_org_input" class="form-control form-control-sm" placeholder="Departamento organizador">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="small font-weight-bold text-muted mb-1">Enlace directo del QR</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="qr_enlace_txt" class="form-control" readonly>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="copiarEnlaceQR()" title="Copiar enlace"><i class="fa fa-copy"></i></button>
                                <a id="qr_enlace_open" href="#" target="_blank" class="btn btn-outline-primary" title="Abrir enlace"><i class="fa fa-external-link"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <input type="text" id="afiche_nota_input" class="form-control form-control-sm" value="Por favor, complete el registro antes de iniciar la sesión de capacitación." placeholder="Nota informativa del afiche">
                    </div>
                </div>
            </div>

            <!-- AFICHE INSTITUCIONAL IMPRIMIBLE -->
            <div class="afiche-outer mb-4" id="afiche_imprimible">
                <div class="afiche-header-wrap">
                    <div class="afiche-header">
                        <div class="afiche-logo-circle">
                            <img src="../../public/img/logo.png" alt="Logo Hospital SJL">
                        </div>
                        <div class="afiche-center">
                            <div class="afiche-modo-lbl" id="afiche_modo_lbl">REGISTRO DE ASISTENCIA</div>
                            <div class="afiche-sesion-lbl" id="afiche_sesion_lbl">Sesión: “SELECCIONE UNA CAPACITACIÓN”</div>
                            <div class="afiche-meta-lbl">
                                <div id="afiche_fecha_lbl">Fecha: ---</div>
                                <div id="afiche_hora_lbl">Hora: ---</div>
                            </div>
                        </div>
                        <div class="afiche-minsa-box">
                            <img src="../../public/img/hsjl.png" alt="PERÚ - Ministerio de Salud - HSJL">
                        </div>
                    </div>
                </div>

                <div class="afiche-body">
                    <div class="afiche-qr-col">
                        <div class="afiche-qr-frame">
                            <canvas id="qr_afiche_canvas"></canvas>
                        </div>
                        <div class="afiche-escaneame" id="afiche_escaneame_lbl">¡ESCANÉAME!</div>
                    </div>

                    <div class="afiche-info-card">
                        <div class="afiche-info-title">Organizado por:</div>
                        <div class="afiche-info-org" id="afiche_org_lbl">---</div>

                        <div class="afiche-info-title">En Coordinación con:</div>
                        <div class="afiche-info-coord">Equipo de Gestión de la Capacitación y Rendimiento de la Unidad de Recursos Humanos</div>

                        <div class="afiche-info-note">
                            <i class="fa fa-info-circle text-primary mt-1" style="font-size: 1.15rem;"></i>
                            <span id="afiche_nota_lbl">Por favor, complete el registro antes de iniciar la sesión de capacitación.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MONITOR DE ASISTENTES EN VIVO -->
            <div class="dash-card no-print">
                <div class="dash-card-header bg-white">
                    <h6 class="dash-card-title text-dark">
                        <i class="fa fa-users text-primary mr-2"></i> Monitor de Asistentes Registrados en Vivo
                        <span class="badge badge-success ml-2 px-2 py-1" id="qr_total_asist">0 registrados</span>
                    </h6>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <button type="button" class="btn btn-outline-success btn-sm font-weight-bold shadow-sm px-3" onclick="exportarAsistentesQRCSV()">
                            <i class="fa fa-file-excel-o mr-1"></i> Exportar Asistentes
                        </button>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm px-3" onclick="cargarAsistentesEnVivo()">
                            <i class="fa fa-refresh mr-1"></i> Refrescar
                        </button>
                    </div>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-wrapper-scroll" style="max-height: 360px;">
                        <table class="table table-custom w-100">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>DNI</th>
                                    <th>Trabajador</th>
                                    <th>Unidad Orgánica</th>
                                    <th>Rol</th>
                                    <th>Fechas Registradas</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_qr_asistentes">
                                <tr><td colspan="6" class="text-center text-muted py-4">Seleccione una capacitación...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once("../html/MainJs.php"); ?>
    <script type="text/javascript" src="adminasistenciaqr.js?v=<?php echo filemtime('adminasistenciaqr.js'); ?>"></script>
</body>
</html>
<?php } else { header("Location:".Conectar::ruta()."view/404/"); } ?>
