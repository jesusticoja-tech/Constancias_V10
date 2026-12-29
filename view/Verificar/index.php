<?php
require_once("../../config/conexion.php");

$temd_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$hash = isset($_GET["h"]) ? trim((string)$_GET["h"]) : "";
$codigoParam = isset($_GET["c"]) ? trim((string)$_GET["c"]) : "";

$valido = false;
$doc = null;
$codigoRegistro = "";

if (($temd_id > 0 && $hash !== "") || $codigoParam !== "") {
    try {
        $con = Conectar::getPdo();
        $con->query("SET NAMES 'utf8mb4'");

        $sqlTema = "SELECT
                        tp.temd_id,
                        tp.tip_part AS rol,
                        tp.pon_ds AS fechas_brutas,
                        p.pers_nom,
                        p.pers_dni,
                        p.pers_unidad_organica,
                        t.tem_id,
                        IFNULL(t.tem_nom, pdp.nombre_formacion) AS curso,
                        IFNULL(t.tem_year, YEAR(t.fech_crea)) AS anio,
                        IFNULL(t.modalidad, IFNULL(pdp.modalidad, 'Presencial')) AS modalidad,
                        IFNULL(t.duracion_horas, 0) AS duracion_horas,
                        IFNULL(t.unidad_organica, IFNULL(pdp.organo_unidad, 'Unidad de Recursos Humanos')) AS organizador,
                        t.fase_estado
                    FROM td_tema_personal tp
                    INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                    INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                    LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                    WHERE tp.temd_id = ? AND tp.est = 1 AND t.est = 1
                    LIMIT 1";

        if ($temd_id > 0 && $hash !== "") {
            $stmt = $con->prepare($sqlTema);
            $stmt->bindValue(1, $temd_id, PDO::PARAM_INT);
            $stmt->execute();
            $doc = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($doc) {
                $expected = substr(hash('sha256', 'HSJL_VERIF|' . $doc['temd_id'] . '|' . trim((string)$doc['pers_dni'])), 0, 16);
                if (hash_equals($expected, $hash)) {
                    $valido = true;
                    $anioCorto = substr((string)$doc['anio'], -2);
                    $codigoRegistro = "EGCAR-" . $anioCorto . "-" . str_pad((string)$doc['temd_id'], 4, "0", STR_PAD_LEFT);
                }
            }
        } elseif ($codigoParam !== "") {
            if (preg_match('/^EGCAR-(\d{2})-(\d+)$/i', $codigoParam, $m)) {
                $anioParam = $m[1];
                $idFromCode = (int)$m[2];
                $stmt = $con->prepare($sqlTema);
                $stmt->bindValue(1, $idFromCode, PDO::PARAM_INT);
                $stmt->execute();
                $doc = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($doc && substr((string)$doc['anio'], -2) === $anioParam) {
                    $valido = true;
                    $codigoRegistro = "EGCAR-" . $anioParam . "-" . str_pad((string)$doc['temd_id'], 4, "0", STR_PAD_LEFT);
                }
            } else {
                // Verificación de constancias emitidas por Aula Virtual (Cursos Grabados)
                $sqlCurv = "SELECT
                                p.codigo_constancia,
                                CONCAT(TRIM(IFNULL(u.usu_nom, '')), ' ', TRIM(IFNULL(u.usu_ape, ''))) AS pers_nom,
                                IFNULL(per.pers_dni, '') AS pers_dni,
                                'Participante' AS rol,
                                c.titulo AS curso,
                                IFNULL(c.unidad_organica, 'Unidad de Recursos Humanos') AS organizador,
                                'Virtual (Aula Virtual)' AS modalidad,
                                IFNULL(c.horas, 0) AS duracion_horas,
                                'APROBADO' AS fase_estado
                            FROM td_curso_virtual_progreso p
                            INNER JOIN tm_curso_virtual c ON p.curv_id = c.curv_id
                            INNER JOIN tm_usuario u ON p.usu_id = u.usu_id
                            LEFT JOIN tm_personal per ON LOWER(TRIM(per.pers_correo)) = LOWER(TRIM(u.usu_correo)) AND per.est = 1
                            WHERE p.codigo_constancia = ? AND p.aprobado = 1 AND c.est = 1
                            LIMIT 1";
                $stmt = $con->prepare($sqlCurv);
                $stmt->bindValue(1, $codigoParam, PDO::PARAM_STR);
                $stmt->execute();
                $doc = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($doc) {
                    $valido = true;
                    $codigoRegistro = (string)$doc['codigo_constancia'];
                }
            }
        }
    } catch (Throwable $e) {
        error_log("Error en view/Verificar/index.php: " . $e->getMessage());
        $valido = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#005c97">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Verificación de Validez Legal | Hospital SJL</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
    <link rel="stylesheet" href="../../public/css/responsive-global.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/responsive-global.css'); ?>">
    <link rel="stylesheet" href="../../public/css/hsjl-ui.css?v=<?php echo filemtime(__DIR__ . '/../../public/css/hsjl-ui.css'); ?>">
    <style>
        body { background: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        .verif-hero { background: linear-gradient(135deg, #005c97 0%, #363795 100%); color: #fff; padding: calc(1.75rem + env(safe-area-inset-top, 0px)) 1rem 3.5rem; }
        .verif-card { margin-top: -2.5rem; border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        @media (max-width: 575.98px) {
            .verif-card { padding: 1.25rem !important; }
            .verif-card .table th,
            .verif-card .table td { display: block; width: 100% !important; text-align: left !important; }
            .verif-card .table th { border-bottom: none; padding-bottom: 0.2rem; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.4px; }
            .verif-card .table td { border-top: none; padding-top: 0.25rem; padding-bottom: 0.65rem; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 hsjl-public">

    <section class="verif-hero text-center">
        <div class="container">
            <img src="../../public/img/logo.png" alt="HSJL" style="height: 56px; background: #fff; border-radius: 50%; padding: 6px;" class="mb-2">
            <h4 class="font-weight-bold mb-1">Hospital San Juan de Lurigancho</h4>
            <p class="mb-0 text-white-50">Sistema de Verificación de Autenticidad de Constancias y Certificados</p>
        </div>
    </section>

    <section class="container flex-grow-1 pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card verif-card bg-white p-4 p-md-5">
                    <?php if ($valido && $doc) {
                        $dni = trim((string)($doc['pers_dni'] ?? ''));
                        $dniMask = $dni === ''
                            ? 'Registrado en sistema'
                            : (strlen($dni) > 4 ? str_repeat('*', strlen($dni) - 4) . substr($dni, -4) : $dni);
                    ?>
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white mb-3" style="width: 68px; height: 68px; font-size: 2rem;">
                                <i class="fa fa-check"></i>
                            </div>
                            <h4 class="text-success font-weight-bold mb-1">DOCUMENTO AUTÉNTICO Y VÁLIDO</h4>
                            <span class="badge badge-primary px-3 py-2" style="font-size: 0.9rem;">Código de Registro: <?php echo htmlspecialchars($codigoRegistro, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-secondary" style="width: 35%;">Titular</th>
                                        <td class="font-weight-bold text-dark"><?php echo htmlspecialchars($doc['pers_nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Documento (DNI)</th>
                                        <td><?php echo htmlspecialchars($dniMask, ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Participación / Rol</th>
                                        <td><span class="badge badge-info"><?php echo htmlspecialchars($doc['rol'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Capacitación / Programa</th>
                                        <td class="font-weight-bold text-primary"><?php echo htmlspecialchars($doc['curso'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Organizador</th>
                                        <td><?php echo htmlspecialchars($doc['organizador'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Modalidad / Duración</th>
                                        <td><?php echo htmlspecialchars($doc['modalidad'], ENT_QUOTES, 'UTF-8'); ?> — <?php echo htmlspecialchars($doc['duracion_horas'], ENT_QUOTES, 'UTF-8'); ?> horas</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-secondary">Estado del Programa</th>
                                        <td><span class="badge badge-success"><?php echo htmlspecialchars($doc['fase_estado'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small text-center mt-4 mb-0">
                            <i class="fa fa-lock mr-1"></i> Validación emitida oficialmente por el Equipo de Gestión de la Capacitación y Rendimiento (URH) — Hospital San Juan de Lurigancho.
                        </p>
                    <?php } else { ?>
                        <div class="text-center py-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger text-white mb-3" style="width: 68px; height: 68px; font-size: 2rem;">
                                <i class="fa fa-times"></i>
                            </div>
                            <h4 class="text-danger font-weight-bold mb-2">DOCUMENTO NO VÁLIDO O NO ENCONTRADO</h4>
                            <p class="text-muted mb-0">El código QR escaneado no corresponde a un registro oficial vigente en el sistema del Hospital San Juan de Lurigancho.</p>
                        </div>
                    <?php } ?>
                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="../Consulta/" class="btn btn-outline-primary btn-sm rounded-pill px-4 font-weight-bold">
                            <i class="fa fa-search mr-1"></i> Ir a Consulta de Constancias
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-3 text-center mt-auto">
        <small class="text-muted font-weight-bold">&copy; <?php echo date("Y"); ?> Hospital San Juan de Lurigancho - Unidad de Recursos Humanos.</small>
    </footer>
</body>
</html>
