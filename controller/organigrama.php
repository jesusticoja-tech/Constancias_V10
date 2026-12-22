<?php
require_once("../config/conexion.php");
Conectar::requerirSesion();
require_once("../models/Organigrama.php");

$organigrama = new Organigrama();

switch($_GET["op"]){

    case "listar_padres":
        $datos = $organigrama->listar_padres();
        echo json_encode($datos);
        break;

    case "listar_hijos":
        $datos = $organigrama->listar_hijos($_POST["padre_id"]);
        echo json_encode($datos);
        break;

    case "listar_todas":
        $datos = $organigrama->listar_todas_areas();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
        break;

    case "guardaryeditar":
        if(empty($_POST["org_id"])){
            $organigrama->insert_area($_POST["padre_id"], $_POST["org_nom"], $_POST["nivel"]);
        } else {
            $organigrama->update_area($_POST["org_id"], $_POST["padre_id"], $_POST["org_nom"], $_POST["nivel"]);
        }
        break;

    case "mostrar":
        $datos = $organigrama->mostrar($_POST["org_id"]);
        if(is_array($datos) == true and count($datos)>0){
            foreach($datos as $row){
                $output["org_id"] = $row["org_id"];
                $output["padre_id"] = $row["padre_id"];
                $output["org_nom"] = $row["org_nom"];
                $output["nivel"] = $row["nivel"];
            }
            echo json_encode($output);
        }
        break;

    case "eliminar":
        $organigrama->delete_area($_POST["org_id"]);
        break;

    case "importar_excel":
        if(isset($_POST["datos"])) {
            $datos = json_decode($_POST["datos"], true);
            
            if(is_array($datos) && count($datos) > 0){
                
                // 1. Vaciamos la tabla de forma segura para reiniciar los AUTO_INCREMENT a 1
                $organigrama->vaciar_tabla();
                
                // Array temporal en memoria para llevar el control estricto de los padres insertados
                $departamentos_creados = array();

                // 2. Recorremos el Excel saltando los encabezados (fila 0)
                for($i = 1; $i < count($datos); $i++){
                    $fila = $datos[$i];
                    
                    // Nos aseguramos de obtener de forma exacta la columna A (0) y B (1)
                    $departamento = (isset($fila[0]) && $fila[0] !== null) ? trim((string)$fila[0]) : "";
                    $equipo = (isset($fila[1]) && $fila[1] !== null) ? trim((string)$fila[1]) : "";

                    // Solo procesamos si el nombre del Departamento no está vacío
                    if($departamento !== ""){
                        
                        // Si este departamento no ha sido insertado en este proceso, lo creamos como NIVEL 1
                        if(!array_key_exists($departamento, $departamentos_creados)){
                            // CAPTURAMOS EL ID DIRECTAMENTE AQUÍ (Sin llamadas externas)
                            $padre_id = $organigrama->insert_area(null, $departamento, 1);
                            
                            // Guardamos su ID correspondiente en memoria
                            $departamentos_creados[$departamento] = $padre_id;
                        } else {
                            // Si ya existe en memoria, recuperamos el ID correcto para amarrar a sus hijos
                            $padre_id = $departamentos_creados[$departamento];
                        }
                        
                        // Si la columna B tiene un Equipo, lo guardamos obligatoriamente amarrado a su padre (NIVEL 2)
                        if($equipo !== ""){
                            $organigrama->insert_area($padre_id, $equipo, 2);
                        }
                    }
                }
                echo "ok";
            } else {
                echo "El archivo Excel está vacío o no se pudo procesar.";
            }
        } else {
            echo "No se recibieron datos en el servidor.";
        }
        break;
}
?>