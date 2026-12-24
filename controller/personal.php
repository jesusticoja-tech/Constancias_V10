<?php
    /*TODO: Llamando a cadena de Conexion */
    require_once("../config/conexion.php");
    $op = isset($_GET["op"]) ? $_GET["op"] : '';
    if ($op === "listar_tema") {
        Conectar::requerirSesionOConsulta((int)($_POST["pers_id"] ?? 0));
    } else {
        Conectar::requerirSesion();
    }
    /*TODO: Llamando a la clase */
    require_once("../models/Personal.php");
    require_once("../models/Reporte.php");
    /*TODO: Inicializando Clase */
    $personal = new Personal();

    switch($op){

        // ==========================================
        // 1. GUARDAR, EDITAR Y EXCEL
        // ==========================================

        case "guardaryeditar":
            $pers_nac = $_POST["pers_nac"] ?? '';
            if (!empty($pers_nac) && strpos($pers_nac, '/') !== false) {
                $partes = explode('/', $pers_nac);
                if (count($partes) == 3) {
                    $pers_nac = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
                }
            }

            $unidad = $_POST["pers_unidad_organica"] ?? '';
            $dni    = $_POST["pers_dni"] ?? '';
            $nom    = $_POST["pers_nom"] ?? '';
            $sex    = $_POST["pers_sex"] ?? '';
            $reg    = $_POST["pers_regimen"] ?? '';
            $cond   = $_POST["pers_condicion"] ?? '';
            $grup   = $_POST["pers_grupo"] ?? '';
            $carg   = $_POST["pers_cargo"] ?? '';
            $mail   = $_POST["pers_correo"] ?? '';

            if(empty($_POST["pers_id"])){
                $personal->insert_personal($unidad, $dni, $nom, $sex, $pers_nac, $reg, $cond, $grup, $carg, $mail);
                Reporte::log('CREAR', 'Personal', "Registró trabajador: $nom (DNI: $dni)", $dni, ['unidad' => $unidad, 'condicion' => $cond]);
            } else {
                $pers_id = $_POST["pers_id"];
                $personal->update_personal($pers_id, $unidad, $dni, $nom, $sex, $pers_nac, $reg, $cond, $grup, $carg, $mail);
                Reporte::log('EDITAR', 'Personal', "Actualizó datos del trabajador #$pers_id: $nom (DNI: $dni)", $pers_id, ['unidad' => $unidad, 'condicion' => $cond]);
            }
            break;
            
        case "guardar_desde_excel":
            $pers_nac = $_POST["pers_nac"] ?? '';
            if (!empty($pers_nac) && strpos($pers_nac, '/') !== false) {
                $partes = explode('/', $pers_nac);
                if (count($partes) == 3) {
                    $pers_nac = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
                }
            }

            $unidad = $_POST["pers_unidad_organica"] ?? '';
            $dni    = $_POST["pers_dni"] ?? '';
            $nom    = $_POST["pers_nom"] ?? '';
            $sex    = $_POST["pers_sex"] ?? '';
            $reg    = $_POST["pers_regimen"] ?? '';
            $cond   = $_POST["pers_condicion"] ?? '';
            $grup   = $_POST["pers_grupo"] ?? '';
            $carg   = $_POST["pers_cargo"] ?? '';
            $mail   = $_POST["pers_correo"] ?? '';

            $personal->insert_personal($unidad, $dni, $nom, $sex, $pers_nac, $reg, $cond, $grup, $carg, $mail);
            Reporte::log('IMPORTAR', 'Personal', "Importó trabajador desde Excel: $nom (DNI: $dni)", $dni, ['unidad' => $unidad]);
            break;

        case "eliminar":
            if (isset($_POST["pers_id"])) {
                $personal->delete_personal($_POST["pers_id"]);
                Reporte::log('ELIMINAR', 'Personal', 'Eliminó trabajador #' . $_POST["pers_id"], $_POST["pers_id"], null, 'warning');
            }
            break;

        // ==========================================
        // VALIDACIÓN DE DNI EN TIEMPO REAL
        // ==========================================
        case "consulta_dni":
            $dni = isset($_POST["pers_dni"]) ? trim($_POST["pers_dni"]) : '';
            header('Content-Type: application/json; charset=utf-8');
            
            if (!empty($dni)) {
                $datos = $personal->get_personal_x_dni($dni); 
                
                if(is_array($datos) && count($datos) > 0){
                    echo json_encode($datos); 
                } else {
                    echo json_encode(array()); 
                }
            } else {
                echo json_encode(["error" => true, "mensaje" => "DNI vacío"]);
            }
            break;

        // ==========================================
        // LISTAR CAPACITACIONES POR SERVIDOR (CONSULTA PÚBLICA)
        // ==========================================
        case "listar_tema":
            $pers_id = isset($_POST["pers_id"]) ? intval($_POST["pers_id"]) : 0;
            $datos = $pers_id > 0 ? $personal->get_temas_x_personal($pers_id) : array();
            $data = array();

            if (is_array($datos) && count($datos) > 0) {
                foreach ($datos as $row) {
                    $sub_array = array();

                    $rol = !empty($row["tip_part"]) ? htmlspecialchars($row["tip_part"], ENT_QUOTES, 'UTF-8') : 'Asistente';
                    $tema = htmlspecialchars(strtoupper($row["tem_nom"] ?? ''), ENT_QUOTES, 'UTF-8');
                    $sub_array[] = $tema . '<div class="small text-muted mt-1"><span class="badge badge-light border text-primary">' . $rol . '</span></div>';

                    $tipoRaw = !empty($row["tipo_accion"]) ? $row["tipo_accion"] : ($row["tip_doc"] ?? 'Constancia');
                    $sub_array[] = '<span class="badge badge-info px-2 py-1">' . htmlspecialchars($tipoRaw, ENT_QUOTES, 'UTF-8') . '</span>';

                    $sub_array[] = htmlspecialchars((string)($row["tem_year"] ?? date('Y')), ENT_QUOTES, 'UTF-8');

                    $temd_id = intval($row["temd_id"]);
                    $tipoDocParam = htmlspecialchars($row["tip_doc"] ?? 'Constancia', ENT_QUOTES, 'UTF-8');
                    $sub_array[] = '<button type="button" onClick="constancia(' . $temd_id . ', \'' . $tipoDocParam . '\');" class="btn btn-outline-primary btn-sm rounded-pill font-weight-bold px-3 shadow-sm"><i class="fa fa-file-pdf-o mr-1"></i> Ver PDF</button>';

                    $data[] = $sub_array;
                }
            }

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ));
            break;

        // ==========================================
        // 2. LISTADOS Y MOSTRAR DATOS
        // ==========================================

        case "listar":
            $datos = $personal->get_personal();
            $data = Array();
            
            if (is_array($datos) && count($datos) > 0) {
                foreach ($datos as $row) {
                    $sub_array = array();
                    
                    $sub_array[] = isset($row["pers_id"]) ? $row["pers_id"] : '-';
                    $sub_array[] = isset($row["pers_dni"]) ? $row["pers_dni"] : '-';
                    $sub_array[] = isset($row["pers_nom"]) ? $row["pers_nom"] : '-';
                    $sub_array[] = isset($row["pers_sex"]) ? $row["pers_sex"] : '-';
                    
                    $fecha_tabla = '-';
                    if (!empty($row["pers_nac"]) && $row["pers_nac"] != '0000-00-00') {
                        $fecha_tabla = date("d/m/Y", strtotime($row["pers_nac"]));
                    }
                    $sub_array[] = $fecha_tabla;
                    
                    $sub_array[] = isset($row["pers_correo"]) ? $row["pers_correo"] : '-';
                    $sub_array[] = isset($row["pers_unidad_organica"]) ? $row["pers_unidad_organica"] : '-';
                    $sub_array[] = isset($row["pers_regimen"]) ? $row["pers_regimen"] : '-';

                    $condicion = isset($row["pers_condicion"]) ? $row["pers_condicion"] : '';
                    $condicion_lower = strtolower($condicion);
                    
                    if (strpos($condicion_lower, 'nombrado') !== false) {
                        $badge_style = '<span class="badge px-2 py-1 text-dark" style="font-size:0.8rem; font-weight:700; background-color:#ff9f05; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>';
                    } 
                    else if (strpos($condicion_lower, 'indeterminado') !== false) {
                        $badge_style = '<span class="badge px-2 py-1 text-white" style="font-size:0.8rem; font-weight:700; background-color:#0284c7; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>';
                    } 
                    else if (strpos($condicion_lower, 'determinado') !== false) {
                        $badge_style = '<span class="badge px-2 py-1 text-white" style="font-size:0.8rem; font-weight:700; background-color:#3b82f6; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>';
                    } 
                    else if (strpos($condicion_lower, 'cas') !== false) {
                        $badge_style = '<span class="badge badge-danger px-2 py-1" style="font-size:0.8rem; font-weight:700; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>';
                    } 
                    else if (strpos($condicion_lower, 'tercero') !== false || strpos($condicion_lower, 'locador') !== false) {
                        $badge_style = '<span class="badge badge-primary px-2 py-1" style="font-size:0.8rem; font-weight:700; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>';
                    } 
                    else {
                        $badge_style = $condicion != '' ? '<span class="badge badge-secondary px-2 py-1" style="font-size:0.8rem; font-weight:700; border-radius:4px;">' . htmlspecialchars($condicion) . '</span>' : '-';
                    }
                    
                    $sub_array[] = $badge_style;  
                    $sub_array[] = isset($row["pers_grupo"]) ? $row["pers_grupo"] : '-';
                    $sub_array[] = isset($row["pers_cargo"]) ? $row["pers_cargo"] : '-';

                    $rol_jefe = isset($row["pers_jefe"]) ? (int)$row["pers_jefe"] : 0;
                    if ($rol_jefe === 1) {
                        $sub_array[] = '<div class="text-center">
                                            <button type="button" onClick="revocarJefatura('.$row["pers_id"].');" class="btn btn-sm btn-success rounded-pill shadow-sm font-weight-bold">
                                                <i class="fa fa-star mr-1"></i> Jefe Activo
                                            </button>
                                        </div>';
                    } else {
                        $sub_array[] = '<div class="text-center">
                                            <button type="button" onClick="asignarJefatura('.$row["pers_id"].');" class="btn btn-sm btn-outline-secondary rounded-pill font-weight-bold">
                                                <i class="fa fa-star-o mr-1"></i> Asignar Rol
                                            </button>
                                        </div>';
                    }

                    $acciones = '<div class="text-center">'; 
                    $acciones .= '<button type="button" onClick="editar(' . $row["pers_id"] . ');" class="btn btn-outline-warning btn-icon mr-1"><i class="fa fa-edit"></i></button>';
                    $acciones .= '<button type="button" onClick="eliminar(' . $row["pers_id"] . ');" class="btn btn-outline-danger btn-icon"><i class="fa fa-close"></i></button>';
                    $acciones .= '</div>';

                    $sub_array[] = $acciones;
                    $data[] = $sub_array;
                }
            }
            
            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ));
            break;

        case "mostrar":
            if (isset($_POST["pers_id"])) {
                $datos = $personal->get_personal_id($_POST["pers_id"]);
                if(is_array($datos) && count($datos) > 0){
                    foreach($datos as $row){
                        $output["pers_id"] = $row["pers_id"];
                        $output["pers_dni"] = $row["pers_dni"];
                        $output["pers_nom"] = $row["pers_nom"];
                        $output["pers_sex"] = $row["pers_sex"];
                        $output["pers_nac"] = $row["pers_nac"];
                        $output["pers_unidad_organica"] = $row["pers_unidad_organica"];
                        $output["pers_regimen"] = $row["pers_regimen"];
                        $output["pers_condicion"] = $row["pers_condicion"];
                        $output["pers_grupo"] = $row["pers_grupo"];
                        $output["pers_cargo"] = $row["pers_cargo"];
                        $output["pers_correo"] = $row["pers_correo"];
                    }
                    echo json_encode($output);
                }
            }
            break;     

        /* LISTAR PARTICIPANTES REGISTRADOS EN LA TABLA PRINCIPAL DEL CURSO */
        case "listar_temas_personal":
            $tem_id = $_POST["tem_id"] ?? null;
            $datos = $tem_id ? $personal->get_temas_personal($tem_id) : array();
            $data = array();

            if (is_array($datos) && count($datos) > 0) {
                foreach ($datos as $row) {
                    $sub_array = array();
                    
                    // Col 0: Tema
                    $sub_array[] = $row["tem_nom"];
                    
                    // Col 1: Participación / Rol
                    $sub_array[] = '<span class="badge badge-info px-2 py-1">' . htmlspecialchars($row["tip_part"]) . '</span>';
                    
                    // Col 2, 3, 4: Auxiliares
                    $sub_array[] = $row["temd_id"];
                    $sub_array[] = $row["tem_id"];
                    $sub_array[] = $row["pers_id"];
                    
                    // Col 5: Tipo
                    $sub_array[] = $row["tip_doc"];
                    
                    // Col 6: Emisión
                    $sub_array[] = $row["tem_ems"];
                    
                    // Col 7: Nombres y Apellidos
                    $sub_array[] = strtoupper($row["pers_nom"]);
                    
                    // Col 8: Unidad Orgánica
                    $sub_array[] = !empty($row["pers_unidad_organica"]) ? $row["pers_unidad_organica"] : '-';
                    
                    // Col 9: DNI
                    $sub_array[] = $row["pers_dni"];
                    
                    // Col 10: Condición Laboral
                    $sub_array[] = !empty($row["pers_condicion"]) ? $row["pers_condicion"] : '-';
                    
                    // Col 11: Fechas de Asistencia (NUEVA COLUMNA AQUÍ)
                    $fechas = (!empty($row["pon_ds"]) && $row["pon_ds"] != "No definido") ? $row["pon_ds"] : 'Todas las sesiones';
                    $sub_array[] = '<span class="text-primary font-weight-bold" style="font-size: 0.8rem;">' . htmlspecialchars($fechas) . '</span>';
                    
                    // Col 12: Acciones (AHORA ES LA COLUMNA 12)
                    $sub_array[] = '<div class="text-center">
                                        <button type="button" onClick="certificado('.$row["temd_id"].');" class="btn btn-outline-primary btn-sm rounded-pill font-weight-bold mr-1" title="Ver Certificado">
                                            <i class="fa fa-file-pdf-o mr-1"></i> Ver
                                        </button>
                                        <button type="button" onClick="eliminar('.$row["temd_id"].');" class="btn btn-outline-danger btn-sm rounded-pill font-weight-bold" title="Eliminar">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>';
                    
                    $data[] = $sub_array;
                }
            }

            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ));
            break;

        /* LISTAR PERSONAL DISPONIBLE DENTRO DEL MODAL */
        case "listar_detalle_personal":
            $tem_id = $_POST["tem_id"] ?? null;
            $datos = $tem_id ? $personal->get_personal_x_tem_id($tem_id) : array();

            $data = array();
            if (is_array($datos) && count($datos) > 0) {
                foreach ($datos as $row) {
                    $sub_array = array();
                    
                    $sub_array[] = "<input type='checkbox' class='table-checkbox' value='" . $row["pers_id"] . "'>";
                    $sub_array[] = isset($row["pers_nom"]) ? strtoupper($row["pers_nom"]) : '-';
                    $sub_array[] = isset($row["pers_dni"]) ? $row["pers_dni"] : '-';
                    $sub_array[] = !empty($row["pers_unidad_organica"]) ? $row["pers_unidad_organica"] : '-';
                    $sub_array[] = !empty($row["pers_condicion"]) ? $row["pers_condicion"] : '-';
                    $sub_array[] = !empty($row["pers_grupo"]) ? $row["pers_grupo"] : '-';
                    
                    $data[] = $sub_array;
                }
            }
        
            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ));
            break;

        case "asignar_jefe":
            if (isset($_POST["pers_id"])) {
                $personal->update_rol_jefe($_POST["pers_id"], 1);
                echo json_encode(["success" => true]);
            }
            break;

        case "revocar_jefe":
            if (isset($_POST["pers_id"])) {
                $personal->update_rol_jefe($_POST["pers_id"], 0);
                echo json_encode(["success" => true]);
            }
            break;

        /* LISTAR A TODOS LOS PARTICIPANTES A NIVEL GLOBAL (Para la Pestaña 4 del PDP) */
        case "listar_todos_participantes":
            $datos = $personal->get_todos_participantes();
            $data = array();

            if (is_array($datos) && count($datos) > 0) {
                foreach ($datos as $row) {
                    $sub_array = array();
                    
                    $sub_array[] = strtoupper($row["tem_nom"] ?? '-'); // [0] Tema
                    $sub_array[] = strtoupper($row["pers_nom"] ?? '-'); // [1] Nombres
                    $sub_array[] = !empty($row["pers_unidad_organica"]) ? $row["pers_unidad_organica"] : '-'; // [2] Unidad
                    $sub_array[] = !empty($row["pers_condicion"]) ? $row["pers_condicion"] : '-'; // [3] Condición
                    $sub_array[] = !empty($row["pers_grupo"]) ? $row["pers_grupo"] : '-'; // [4] Grupo
                    $sub_array[] = !empty($row["pers_cargo"]) ? $row["pers_cargo"] : '-'; // [5] Cargo
                    $sub_array[] = !empty($row["tip_part"]) ? $row["tip_part"] : '-'; // [6] Rol
                    
                    $pon_ds = !empty($row["pon_ds"]) ? $row["pon_ds"] : 'Todas las sesiones';
                    $sub_array[] = $pon_ds; // [7] Asistencia personal
                    
                    // --- FECHAS PLANIFICADAS (Rango para visualización) ---
                    $fecha_prog = 'Pendiente';
                    if (!empty($row["fecha_inicio"]) && $row["fecha_inicio"] != '0000-00-00') {
                        $fecha_prog = date("d/m/Y", strtotime($row["fecha_inicio"]));
                        if (!empty($row["fecha_fin"]) && $row["fecha_fin"] != '0000-00-00' && $row["fecha_inicio"] != $row["fecha_fin"]) {
                            $fecha_prog .= ' al ' . date("d/m/Y", strtotime($row["fecha_fin"]));
                        }
                    }
                    $sub_array[] = $fecha_prog; // [8] Fechas Programadas Rango
                    
                    // --- MAGIA: CÁLCULO DE SESIONES ASISTIDAS (Ej: 1/3) ---
                    $tem_ds = !empty($row["tem_ds"]) ? $row["tem_ds"] : '';
                    preg_match_all('/\d{2}[\/-]\d{2}[\/-]\d{4}/', $tem_ds, $matches_prog);
                    $total_prog = count($matches_prog[0]);
                    if ($total_prog == 0) $total_prog = 1; // Mínimo 1 sesión
                    
                    if ($pon_ds === 'Todas las sesiones' || $pon_ds === 'Todas' || $pon_ds === '') {
                        $asistidas = $total_prog;
                    } else {
                        preg_match_all('/\d{2}[\/-]\d{2}[\/-]\d{4}/', $pon_ds, $matches_asist);
                        $asistidas = count($matches_asist[0]);
                    }
                    
                    // Evitar que exceda el máximo si hubo un error de tipeo
                    if ($asistidas > $total_prog) $asistidas = $total_prog;
                    
                    $sub_array[] = $asistidas . '/' . $total_prog; // [9] Nueva columna de Sesiones
                    
                    $data[] = $sub_array;
                }
            }

            echo json_encode(array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ));
        break;

        /* COMBO DE PERSONAL PARA EMISIÓN INDIVIDUAL POR PERSONA */
        case "combo_personal_emision":
            header('Content-Type: application/json; charset=utf-8');
            $datos = $personal->get_personal_con_cursos();
            echo json_encode($datos);
        break;

        /* LISTAR TODAS LAS CAPACITACIONES DE UNA PERSONA PARA EMISIÓN INDIVIDUAL / TOTAL */
        case "listar_emision_persona":
            header('Content-Type: application/json; charset=utf-8');
            $pers_id = isset($_POST["pers_id"]) ? (int)$_POST["pers_id"] : 0;
            $dni = isset($_POST["pers_dni"]) ? trim((string)$_POST["pers_dni"]) : "";

            $persona = null;
            if ($pers_id > 0) {
                $rows = $personal->get_personal_id($pers_id);
                if (!empty($rows)) $persona = $rows[0];
            } elseif ($dni !== "") {
                $rows = $personal->get_personal_x_dni($dni);
                if (!empty($rows)) {
                    $persona = $rows[0];
                    $pers_id = (int)$persona["pers_id"];
                }
            }

            if (!$persona) {
                echo json_encode(["ok" => false, "mensaje" => "No se encontró el servidor seleccionado."]);
                exit();
            }

            $cursos = $personal->get_cursos_emision_x_personal($pers_id);
            foreach ($cursos as &$c) {
                $anioCorto = substr((string)($c["tem_year"] ?? date("Y")), -2);
                $c["codigo_qr"] = "EGCAR-" . $anioCorto . "-" . str_pad((string)$c["temd_id"], 4, "0", STR_PAD_LEFT);
            }
            unset($c);

            echo json_encode([
                "ok" => true,
                "persona" => [
                    "pers_id"              => (int)$persona["pers_id"],
                    "pers_dni"             => $persona["pers_dni"] ?? "",
                    "pers_nom"             => $persona["pers_nom"] ?? "",
                    "pers_unidad_organica" => $persona["pers_unidad_organica"] ?? "",
                    "pers_condicion"       => $persona["pers_condicion"] ?? "",
                    "pers_correo"          => $persona["pers_correo"] ?? ""
                ],
                "cursos" => $cursos
            ]);
        break;
    }
?>