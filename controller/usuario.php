<?php
    /*TODO: Llamando a cadena de Conexion */
    require_once("../config/conexion.php");
    Conectar::requerirSesion();
    /*TODO: Llamando a la clase */
    require_once("../models/Usuario.php");
    require_once("../models/Reporte.php");
    /*TODO: Inicializando Clase */
    $usuario = new Usuario();

    /*TODO: Opcion de solicitud de controller */
    $op = isset($_GET['op']) ? $_GET['op'] : '';
    switch($op) {

        /*TODO: Mostrar informacion del usuario en la seccion del perfil o para Editar */
        case "mostrar":
            $reqUsuId = (int)($_POST["usu_id"] ?? 0);
            if ((int)($_SESSION["rol_id"] ?? 0) !== 2 && $reqUsuId !== (int)$_SESSION["usu_id"]) {
                Conectar::requerirSesion([2]);
            }
            $datos = $usuario->get_usuario_x_id($reqUsuId);
            if(is_array($datos)==true and count($datos)<>0){
                foreach($datos as $row){
                    $output["usu_id"] = $row["usu_id"];
                    $output["usu_nom"] = $row["usu_nom"];
                    $output["rol_id"] = $row["rol_id"];
                    $output["org_id"] = $row["org_id"];
                    $output["usu_correo"] = $row["usu_correo"];
                    $output["usu_pass"] = ""; // Nunca exponer hash o contraseña en respuestas JSON
                }
                echo json_encode($output);
            }
            break;
            
        /*TODO: Actualizar datos de perfil */
        case "update_perfil":
            $reqUsuId = (int)($_POST["usu_id"] ?? 0);
            if ((int)($_SESSION["rol_id"] ?? 0) !== 2 && $reqUsuId !== (int)$_SESSION["usu_id"]) {
                Conectar::requerirSesion([2]);
            }
            $usuario->update_usuario_perfil(
                $reqUsuId,
                $_POST["usu_nom"],
                $_POST["usu_correo"],
                $_POST["usu_pass"] ?? ""
            );
            Reporte::log('EDITAR', 'Usuarios', 'Actualizó su perfil de usuario: ' . ($_POST["usu_nom"] ?? ''), $reqUsuId);
            break;

        /*TODO: Guardar y editar cuando se tenga el ID */
        case "guardaryeditar":
            Conectar::requerirSesion([2], true);
            // Comprobamos si nos mandan el org_id, si no, es nulo.
            $org_id = isset($_POST["org_id"]) ? $_POST["org_id"] : null;

            if(empty($_POST["usu_id"])){
                $usuario->insert_usuario($_POST["usu_nom"], $_POST["rol_id"], $org_id, $_POST["usu_correo"], $_POST["usu_pass"]);
                Reporte::log('CREAR', 'Usuarios', 'Creó nuevo usuario: ' . ($_POST["usu_nom"] ?? ''), null, ['rol_id' => $_POST["rol_id"] ?? ''], 'info');
            }else{
                $usuario->update_usuario($_POST["usu_id"], $_POST["usu_nom"], $_POST["rol_id"], $org_id, $_POST["usu_correo"], $_POST["usu_pass"]);
                Reporte::log('EDITAR', 'Usuarios', 'Editó usuario #' . $_POST["usu_id"] . ': ' . ($_POST["usu_nom"] ?? ''), $_POST["usu_id"], ['rol_id' => $_POST["rol_id"] ?? '']);
            }
            break;

        /*TODO: Eliminar segun ID */
        case "eliminar":
            Conectar::requerirSesion([2], true);
            $usuario->delete_usuario($_POST["usu_id"]);
            Reporte::log('ELIMINAR', 'Usuarios', 'Eliminó usuario #' . ($_POST["usu_id"] ?? ''), $_POST["usu_id"] ?? null, null, 'warning');
            break;

        /*TODO:  Listar toda la informacion para la tabla renderizada nativamente en JS */
        case "listar":
            Conectar::requerirSesion([2]);
            $datos=$usuario->get_usuario();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                
                // 1. ID
                $sub_array[] = $row["usu_id"];
                
                // 2. Nombres
                $sub_array[] = '<div class="font-weight-bold text-dark">'.htmlspecialchars($row["usu_nom"]).'</div>';

                // 3. Rol con Badges dinámicos
                if ($row["rol_id"] == 1) {
                    $sub_array[] = '<span class="badge badge-primary px-3 py-1">Usuario</span>';
                } else if ($row["rol_id"] == 2) {
                    $sub_array[] = '<span class="badge badge-danger px-3 py-1">Administrador</span>';
                } else if ($row["rol_id"] == 3) {
                    $sub_array[] = '<span class="badge badge-info px-3 py-1">Jefe Depto.</span>';
                } else {
                    $sub_array[] = '<span class="badge badge-secondary px-3 py-1">Desconocido</span>';
                }

                // 4. Departamento (Nuevo)
                $sub_array[] = '<span class="text-muted"><i class="fa fa-sitemap mr-1"></i> '.htmlspecialchars((string)$row["departamento"], ENT_QUOTES, 'UTF-8').'</span>';
                
                // 5. Correo
                $sub_array[] = htmlspecialchars((string)$row["usu_correo"], ENT_QUOTES, 'UTF-8');
                
                // 6. Pass
                $sub_array[] = '********'; // Puedes ocultarlo visualmente, o imprimir $row["usu_pass"]

                // 7. Acciones
                $acciones = '<div class="d-flex justify-content-center gap-2">'; 
                $acciones .= '<button type="button" onClick="editar(' . $row["usu_id"] . ');" title="Editar" class="btn btn-sm btn-outline-warning shadow-sm rounded-pill px-3 mr-2"><i class="fa fa-edit"></i></button>';
                $acciones .= '<button type="button" onClick="eliminar(' . $row["usu_id"] . ');" title="Eliminar" class="btn btn-sm btn-outline-danger shadow-sm rounded-pill px-3"><i class="fa fa-trash"></i></button>';
                $acciones .= '</div>';
                
                $sub_array[] = $acciones;
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data
            );
            echo json_encode($results);
            break;

        /*TODO: Cargar excel*/
        case "guardar_desde_excel":
            Conectar::requerirSesion([2]);
            $org_id = isset($_POST["org_id"]) ? $_POST["org_id"] : null;
            $usuario->insert_usuario($_POST["usu_nom"], $_POST["rol_id"], $org_id, $_POST["usu_correo"], $_POST["usu_pass"]);
            break;
   
    }
?>