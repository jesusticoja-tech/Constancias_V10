<?php
require_once("../config/conexion.php");
$op = $_GET["op"] ?? "";
ob_start();
header('Content-Type: application/json; charset=utf-8');

function asegurarTablaConfigQR($con) {
    $con->exec("CREATE TABLE IF NOT EXISTS tm_configuracion (
        cfg_clave VARCHAR(80) PRIMARY KEY,
        cfg_valor MEDIUMTEXT NULL,
        fech_act DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function estaHabilitadoQR($con, $temId) {
    asegurarTablaConfigQR($con);
    $stmt = $con->prepare("SELECT cfg_valor FROM tm_configuracion WHERE cfg_clave = ? LIMIT 1");
    $stmt->execute(["qr_lock_" . (int)$temId]);
    $val = $stmt->fetchColumn();
    if ($val === false) return true; // Abierto por defecto
    return $val !== '0';
}

try {
    $con = Conectar::getPdo();

    if ($op === "filtros") {
        Conectar::requerirSesion([2, 3]);
        $anios = $con->query("SELECT DISTINCT t.anio FROM tm_pdp t INNER JOIN tm_tema tma ON tma.pdp_id = t.pdp_id WHERE t.est = 1 AND tma.est = 1 AND t.anio IS NOT NULL ORDER BY t.anio DESC")->fetchAll(PDO::FETCH_COLUMN);
        $deps = $con->query("SELECT DISTINCT UPPER(TRIM(IFNULL(NULLIF(tma.unidad_organica, ''), t.organo_unidad))) AS dep
                             FROM tm_tema tma
                             INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                             WHERE t.est = 1 AND tma.est = 1
                             HAVING dep IS NOT NULL AND dep != ''
                             ORDER BY dep ASC")->fetchAll(PDO::FETCH_COLUMN);
        ob_clean();
        echo json_encode(["ok" => true, "anios" => $anios, "departamentos" => $deps]);
        exit();
    }

    if ($op === "listar_cursos_activos") {
        Conectar::requerirSesion([2, 3]);
        $anio = trim($_POST["anio"] ?? "TODOS");
        $dep = trim($_POST["departamento"] ?? "TODOS");

        $where = " WHERE tma.est = 1 AND t.est = 1 ";
        $params = [];
        if ($anio !== "" && $anio !== "TODOS" && preg_match('/^\d{4}$/', $anio)) {
            $where .= " AND t.anio = ? ";
            $params[] = $anio;
        }
        if ($dep !== "" && $dep !== "TODOS") {
            $where .= " AND UPPER(TRIM(IFNULL(NULLIF(tma.unidad_organica, ''), t.organo_unidad))) = UPPER(TRIM(?)) ";
            $params[] = $dep;
        }

        $sql = "SELECT tma.tem_id,
                       tma.tem_nom,
                       t.anio,
                       UPPER(TRIM(IFNULL(NULLIF(tma.unidad_organica, ''), t.organo_unidad))) AS departamento,
                       tma.fecha_inicio,
                       tma.fecha_fin,
                       tma.hora_inicio,
                       tma.hora_fin,
                       tma.tem_ds,
                       IFNULL(tma.modalidad, t.modalidad) AS modalidad,
                       t.estado_pdp,
                       (SELECT COUNT(*) FROM td_tema_personal tp WHERE tp.tem_id = tma.tem_id AND tp.est = 1) AS total_asistentes
                FROM tm_tema tma
                INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                $where
                ORDER BY t.anio DESC, tma.tem_id DESC";
        $stmt = $con->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $r['qr_habilitado'] = estaHabilitadoQR($con, (int)$r['tem_id']);
        }
        unset($r);

        ob_clean();
        echo json_encode(["ok" => true, "data" => $rows, "base_url" => Conectar::ruta()]);
        exit();
    }

    if ($op === "toggle_estado_qr") {
        Conectar::requerirSesion([2, 3], true);
        $temId = (int)($_POST["tem_id"] ?? 0);
        $habilitado = ($_POST["habilitado"] ?? "1") === "1" ? "1" : "0";
        if ($temId <= 0) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Capacitación inválida."]);
            exit();
        }
        asegurarTablaConfigQR($con);
        $stmt = $con->prepare("INSERT INTO tm_configuracion (cfg_clave, cfg_valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE cfg_valor = VALUES(cfg_valor)");
        $stmt->execute(["qr_lock_" . $temId, $habilitado]);
        ob_clean();
        echo json_encode(["ok" => true, "habilitado" => ($habilitado === "1")]);
        exit();
    }

    if ($op === "listar_asistentes") {
        Conectar::requerirSesion([2, 3]);
        $temId = (int)($_POST["tem_id"] ?? 0);
        $stmt = $con->prepare("SELECT tp.temd_id, p.pers_dni, p.pers_nom, IFNULL(p.pers_unidad_organica, '---') AS unidad,
                                      IFNULL(tp.tip_part, 'Asistente') AS rol, IFNULL(tp.pon_ds, '---') AS fechas, tp.fech_crea
                               FROM td_tema_personal tp
                               INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                               WHERE tp.tem_id = ? AND tp.est = 1
                               ORDER BY tp.temd_id DESC
                               LIMIT 200");
        $stmt->execute([$temId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $rows]);
        exit();
    }

    if ($op === "info_curso") {
        $temId = (int)($_POST["tem_id"] ?? $_GET["tem_id"] ?? 0);
        $stmt = $con->prepare("SELECT tma.tem_id, tma.tem_nom, t.anio,
                                      UPPER(TRIM(IFNULL(NULLIF(tma.unidad_organica, ''), t.organo_unidad))) AS organo_unidad,
                                      tma.tem_ds, tma.fecha_inicio, tma.hora_inicio, tma.hora_fin
                               FROM tm_tema tma INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                               WHERE tma.tem_id = ? AND tma.est = 1 AND t.est = 1 LIMIT 1");
        $stmt->execute([$temId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $abierto = $row ? estaHabilitadoQR($con, $temId) : false;
        ob_clean();
        echo json_encode($row ? ["ok" => true, "curso" => $row, "abierto" => $abierto] : ["ok" => false, "mensaje" => "Capacitación no encontrada."]);
        exit();
    }

    if ($op === "registrar_asistencia") {
        $temId = (int)($_POST["tem_id"] ?? 0);
        $dni = trim($_POST["dni"] ?? "");
        if ($temId <= 0 || $dni === "") {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Ingrese su número de DNI."]);
            exit();
        }
        if (!estaHabilitadoQR($con, $temId)) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "El registro de asistencia por QR para esta sesión se encuentra cerrado por el coordinador."]);
            exit();
        }
        if (!Conectar::verificarRateLimit('asist_qr_' . $temId . '_' . $dni, 8, 300)) {
            http_response_code(429);
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Demasiados intentos. Espere unos minutos."]);
            exit();
        }

        $stmtP = $con->prepare("SELECT pers_id, pers_nom FROM tm_personal WHERE TRIM(pers_dni) = ? AND est = 1 LIMIT 1");
        $stmtP->execute([$dni]);
        $pers = $stmtP->fetch(PDO::FETCH_ASSOC);
        if (!$pers) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "DNI no encontrado en el padrón institucional."]);
            exit();
        }

        $hoy = date('d/m/Y');
        $stmtCheck = $con->prepare("SELECT temd_id, pon_ds FROM td_tema_personal WHERE tem_id = ? AND pers_id = ? AND est = 1 LIMIT 1");
        $stmtCheck->execute([$temId, (int)$pers["pers_id"]]);
        $existe = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            $fechas = trim((string)($existe["pon_ds"] ?? ""));
            if (strpos($fechas, $hoy) === false) {
                $nuevasFechas = $fechas !== "" ? ($fechas . ", " . $hoy) : $hoy;
                $con->prepare("UPDATE td_tema_personal SET pon_ds = ? WHERE temd_id = ?")->execute([$nuevasFechas, (int)$existe["temd_id"]]);
            }
        } else {
            $con->prepare("INSERT INTO td_tema_personal (tem_id, pers_id, tip_part, pon_ds, est, fech_crea) VALUES (?, ?, 'Asistente', ?, 1, NOW())")
                ->execute([$temId, (int)$pers["pers_id"], $hoy]);
        }

        ob_clean();
        echo json_encode(["ok" => true, "mensaje" => "Asistencia registrada correctamente para " . $pers["pers_nom"] . " ($hoy)."]);
        exit();
    }

    ob_clean();
    echo json_encode(["ok" => false, "mensaje" => "Operación no válida."]);
} catch (Exception $e) {
    error_log("Error asistencia_qr.php: " . $e->getMessage());
    ob_clean();
    echo json_encode(["ok" => false, "mensaje" => "Error interno del servidor."]);
}
?>
