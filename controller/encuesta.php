<?php
require_once("../config/conexion.php");
require_once("../models/Encuesta.php");

$enc = new Encuesta();
$op = $_GET["op"] ?? "";
ob_start();
header('Content-Type: application/json; charset=utf-8');

switch ($op) {
    case "guardar":
        $temId = (int)($_POST["tem_id"] ?? 0);
        if ($temId <= 0) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Seleccione una capacitación válida."]);
            exit();
        }
        if (!Conectar::verificarRateLimit('encuesta_' . $temId, 10, 300)) {
            http_response_code(429);
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Demasiados envíos seguidos."]);
            exit();
        }
        $ok = $enc->guardar(
            $temId,
            $_POST["dni"] ?? "",
            $_POST["calificacion"] ?? 5,
            $_POST["utilidad"] ?? 5,
            $_POST["ponente"] ?? 5,
            $_POST["comentario"] ?? ""
        );
        ob_clean();
        echo json_encode(["ok" => (bool)$ok, "mensaje" => $ok ? "¡Gracias! Tu evaluación de satisfacción ha sido registrada." : "No se pudo guardar."]);
        exit();

    case "resumen_admin":
        Conectar::requerirSesion([2], true);
        $res = $enc->resumen_admin();
        ob_clean();
        echo json_encode(["ok" => true, "kpis" => $res["kpis"], "data" => $res["data"]]);
        exit();
}
?>
