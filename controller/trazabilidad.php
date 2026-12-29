<?php
ob_start();
require_once("../config/conexion.php");
Conectar::requerirSesion([2], true);
require_once("../models/Trazabilidad.php");

$traza = new Trazabilidad();
$op = $_GET["op"] ?? "";

try {
    switch ($op) {
        case "filtros":
            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["ok" => true, "data" => $traza->listar_anios_y_unidades()]);
            break;

        case "listar":
            $anio = $_POST["anio"] ?? "TODOS";
            $estado = $_POST["estado"] ?? "TODOS";
            $unidad = $_POST["unidad"] ?? "TODOS";

            $res = $traza->listar_trazabilidad($anio, $estado, $unidad);

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "ok" => true,
                "kpis" => $res["kpis"],
                "data" => $res["rows"]
            ]);
            break;
    }
} catch (Throwable $e) {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "ok" => false,
        "error" => "Error interno al consultar trazabilidad: " . $e->getMessage()
    ]);
}
?>
