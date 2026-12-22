<?php
require_once("../config/conexion.php");
Conectar::requerirSesion([2, 3], true);
require_once("../models/Brechas.php");

$brechas = new Brechas();
$op = $_GET["op"] ?? "";
header('Content-Type: application/json; charset=utf-8');

switch ($op) {
    case "filtros":
        echo json_encode(["ok" => true, "data" => $brechas->obtener_filtros()]);
        break;

    case "listar":
        $anio = $_POST["anio"] ?? "TODOS";
        $unidad = $_POST["unidad"] ?? "TODOS";
        $condicion = $_POST["condicion"] ?? "TODOS";
        $estado = $_POST["estado"] ?? "TODOS";

        $rows = $brechas->listar_brechas($anio, $unidad, $condicion, $estado);
        $total = count($rows);
        $capacitados = 0;
        foreach ($rows as $r) {
            if ((int)$r["cursos_concluidos"] > 0) $capacitados++;
        }
        $enBrecha = max(0, $total - $capacitados);
        $cobertura = $total > 0 ? round(($capacitados / $total) * 100, 1) : 0;

        echo json_encode([
            "ok" => true,
            "kpis" => [
                "total" => $total,
                "capacitados" => $capacitados,
                "brecha" => $enBrecha,
                "cobertura" => $cobertura
            ],
            "data" => $rows
        ]);
        break;
}
?>
