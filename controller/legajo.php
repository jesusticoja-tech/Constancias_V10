<?php
require_once("../config/conexion.php");
Conectar::requerirSesion([1, 2, 3], true);
require_once("../models/Legajo.php");

$legajo = new Legajo();
$op = $_GET["op"] ?? "";
header('Content-Type: application/json; charset=utf-8');

switch ($op) {
    case "buscar_personal":
        Conectar::requerirSesion([2, 3], true);
        echo json_encode(["ok" => true, "data" => $legajo->buscar_personal($_POST["q"] ?? "")]);
        break;

    case "obtener_legajo":
        $persId = (int)($_POST["pers_id"] ?? 0);
        $data = $legajo->obtener_legajo_por_persona($persId);
        echo json_encode($data ? ["ok" => true, "data" => $data] : ["ok" => false, "mensaje" => "Trabajador no encontrado."]);
        break;
}
?>
