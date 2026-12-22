<?php
    ob_start();
    require_once("../config/conexion.php");
    require_once("../models/UsuPortal.php");

    if (!isset($_SESSION["usu_id"])) {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(["error" => "Sesión no iniciada."]);
        exit();
    }

    $portal = new UsuPortal();
    $op = $_GET["op"] ?? "";

    switch ($op) {
        case "get_dashboard_usuario":
            $correo = $_SESSION["usu_correo"] ?? "";
            $nombre = $_SESSION["usu_nom"] ?? "";
            $datos = $portal->get_datos_portal($correo, $nombre);

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($datos);
            exit();
    }
?>
