<?php
    ob_start();
    require_once("../config/conexion.php");
    require_once("../models/FirmaSolicitud.php");
    require_once("../models/Reporte.php");

    if (!isset($_SESSION["usu_id"])) {
        ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(["error" => "Sesión no iniciada."]);
        exit();
    }

    $firma = new FirmaSolicitud();
    $op = $_GET["op"] ?? "";
    $rolId = (int)($_SESSION["rol_id"] ?? 1);
    $usuId = (int)$_SESSION["usu_id"];
    $usuNom = trim($_SESSION["usu_nom"] ?? "Usuario");

    switch ($op) {
        case "listar_jefes_disponibles":
            $datos = $firma->get_jefes_disponibles();
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($datos);
            exit();

        case "solicitar_firmas":
            if ($rolId !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "Solo el Administrador puede solicitar firmas."]);
                exit();
            }
            $tem_id = (int)($_POST["tem_id"] ?? 0);
            $tipo_doc = $_POST["tipo_doc"] ?? "CONSTANCIA";
            $destinosRaw = $_POST["destinos"] ?? "[]";
            $destinos = is_string($destinosRaw) ? json_decode($destinosRaw, true) : $destinosRaw;
            $observacion = trim($_POST["observacion"] ?? "");

            if ($tem_id <= 0 || !is_array($destinos) || count($destinos) === 0) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "Seleccione la capacitación y al menos un Jefe / Departamento."]);
                exit();
            }

            $res = $firma->crear_solicitudes($tem_id, $tipo_doc, $destinos, $usuId, $usuNom, $observacion);
            if (!isset($res["error"])) {
                Reporte::log('CREAR', 'Firmas Digitales', "Envió " . $res["creadas"] . " solicitud(es) de firma ($tipo_doc) para tema #$tem_id", $tem_id, $destinos, 'info');
            }

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            exit();

        case "listar_por_tema":
            if ($rolId !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "Acceso restringido al Administrador."]);
                exit();
            }
            $tem_id = (int)($_POST["tem_id"] ?? 0);
            $res = $firma->get_solicitudes_y_timeline_por_tema($tem_id);
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            exit();

        case "listar_bandeja_jefe":
            $orgId = isset($_SESSION["org_id"]) && $_SESSION["org_id"] !== '' ? (int)$_SESSION["org_id"] : null;
            $res = $firma->get_bandeja_jefe($usuId, $orgId);
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            exit();

        case "firmar_solicitud":
            if ($rolId !== 3 && $rolId !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "No tiene permisos para firmar."]);
                exit();
            }
            $sol_id = (int)($_POST["sol_id"] ?? 0);
            $estado = $_POST["estado"] ?? "FIRMADO";
            $firma_imagen = $_POST["firma_imagen"] ?? null;
            $observacion = trim($_POST["observacion"] ?? "");

            $res = $firma->responder_solicitud($sol_id, $usuId, $usuNom, $estado, $firma_imagen, $observacion);
            if (!isset($res["error"])) {
                $tipoNotif = ($res["estado"] === "FIRMADO") ? "success" : "warning";
                Reporte::log('ESTADO', 'Firmas Digitales', "Solicitud #$sol_id marcada como " . $res["estado"] . " por $usuNom", $sol_id, null, $tipoNotif);
            }

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            exit();
    }
?>
