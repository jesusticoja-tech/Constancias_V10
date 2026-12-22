<?php
    ob_start();
    require_once("../config/conexion.php");
    Conectar::requerirSesion();
    require_once("../models/Reporte.php");
    
    $reporte = new Reporte();

    switch($_GET["op"]){
        
        /* --------------------------------------------------------
           A. ALIMENTAR LA CAMPANITA Y LA TABLA DE ALERTAS
           -------------------------------------------------------- */
        case "listar_notificaciones":
            $datos = $reporte->get_notificaciones_reportes();
            
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($datos);
            exit();

        /* --------------------------------------------------------
           A2. LISTAR BITÁCORA DE AUDITORÍA DE CAMBIOS
           -------------------------------------------------------- */
        case "listar_auditoria":
            $modulo = $_POST["modulo"] ?? "";
            $accion = $_POST["accion"] ?? "";
            $fecha_inicio = $_POST["fecha_inicio"] ?? "";
            $fecha_fin = $_POST["fecha_fin"] ?? "";

            $datos = $reporte->get_auditoria($modulo, $accion, $fecha_inicio, $fecha_fin);

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($datos);
            exit();
            
        /* --------------------------------------------------------
           B. MOSTRAR DETALLE DE UNA ALERTA ESPECÍFICA
           -------------------------------------------------------- */
        case "mostrar_detalle":
            if(isset($_POST["notif_id"])) {
                $datos = $reporte->get_reporte_id($_POST["notif_id"]);
                
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                
                if(isset($datos["error"])) {
                    echo json_encode(["error" => $datos["error"]]);
                } else if(is_array($datos) == true and count($datos) > 0){
                    echo json_encode($datos[0]);
                } else {
                    echo json_encode(["error" => "No se encontró el registro"]);
                }
                exit();
            }
            break;

        /* --------------------------------------------------------
           C. ACCIÓN AL DAR CLIC EN "MARCAR LEÍDAS"
           -------------------------------------------------------- */
        case "marcar_leidas":
            $resultado = $reporte->marcar_todas_leidas();
            
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            if ($resultado) {
                echo json_encode(["status" => "ok", "mensaje" => "Notificaciones actualizadas"]);
            } else {
                echo json_encode(["status" => "error", "mensaje" => "No se pudo actualizar la base de datos"]);
            }
            exit();
            break;
    }
?>
