<?php
require_once("../config/conexion.php");
Conectar::requerirSesion([2], true);
require_once("../models/Trazabilidad.php");

$traza = new Trazabilidad();
$op = $_GET["op"] ?? "";

switch ($op) {
    case "filtros":
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(["ok" => true, "data" => $traza->listar_anios_y_unidades()]);
        break;

    case "listar":
        $anio = $_POST["anio"] ?? "TODOS";
        $estado = $_POST["estado"] ?? "TODOS";
        $unidad = $_POST["unidad"] ?? "TODOS";

        $rows = $traza->listar_trazabilidad($anio, $estado, $unidad);
        $totalEmitidos = count($rows);
        $totalDescargados = 0;
        $totalAcumulado = 0;

        foreach ($rows as $r) {
            if ((int)$r["total_descargas"] > 0) $totalDescargados++;
            $totalAcumulado += (int)$r["total_descargas"];
        }
        $totalPendientes = max(0, $totalEmitidos - $totalDescargados);
        $tasa = $totalEmitidos > 0 ? round(($totalDescargados / $totalEmitidos) * 100, 1) : 0;

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            "ok" => true,
            "kpis" => [
                "emitidos" => $totalEmitidos,
                "descargados" => $totalDescargados,
                "pendientes" => $totalPendientes,
                "tasa" => $tasa,
                "acumulado" => $totalAcumulado
            ],
            "data" => $rows
        ]);
        break;
}
?>
