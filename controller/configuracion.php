<?php
require_once("../config/conexion.php");
Conectar::requerirSesion([2], true);

$op = $_GET["op"] ?? "";
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $con = Conectar::getPdo();
    $con->exec("CREATE TABLE IF NOT EXISTS tm_configuracion (
        cfg_clave VARCHAR(80) PRIMARY KEY,
        cfg_valor MEDIUMTEXT NULL,
        fech_act DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ($op === "obtener") {
        $stmt = $con->prepare("SELECT cfg_valor FROM tm_configuracion WHERE cfg_clave = 'inst_config' LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $inst = $row && !empty($row['cfg_valor']) ? (json_decode($row['cfg_valor'], true) ?: []) : [];
        $inst = array_merge([
            "institucion" => "Hospital San Juan de Lurigancho",
            "unidad" => "Unidad de Recursos Humanos - Equipo de Capacitación",
            "pie_constancia" => "Documento emitido electrónicamente con validez institucional.",
            "otp_minutos" => 10
        ], $inst);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $inst]);
        exit();
    }

    if ($op === "guardar") {
        $payload = json_encode([
            "institucion" => trim($_POST["institucion"] ?? "Hospital San Juan de Lurigancho"),
            "unidad" => trim($_POST["unidad"] ?? "Unidad de Recursos Humanos"),
            "pie_constancia" => trim($_POST["pie_constancia"] ?? ""),
            "otp_minutos" => max(5, min(60, (int)($_POST["otp_minutos"] ?? 10)))
        ], JSON_UNESCAPED_UNICODE);

        $stmt = $con->prepare("INSERT INTO tm_configuracion (cfg_clave, cfg_valor) VALUES ('inst_config', ?) ON DUPLICATE KEY UPDATE cfg_valor = VALUES(cfg_valor)");
        $ok = $stmt->execute([$payload]);
        ob_clean();
        echo json_encode(["ok" => (bool)$ok, "mensaje" => "Configuración institucional guardada."]);
        exit();
    }
} catch (Exception $e) {
    error_log("Error configuracion.php: " . $e->getMessage());
    ob_clean();
    echo json_encode(["ok" => false, "mensaje" => "Error interno del servidor."]);
}
?>
