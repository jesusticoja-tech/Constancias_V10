<?php
    require_once("../config/conexion.php");
    Conectar::requerirSesion();
    require_once("../models/Pdp.php");
    require_once("../models/Reporte.php");
    $pdp = new Pdp();

    switch($_GET["op"]){
        case "guardaryeditar":
            $costo_dir = empty($_POST["costos_directos"]) ? '0.00' : $_POST["costos_directos"];
            $costo_ind = empty($_POST["costos_indirectos"]) ? '0.00' : $_POST["costos_indirectos"];
            $cant_ben = empty($_POST["cantidad_beneficiarios"]) ? 1 : $_POST["cantidad_beneficiarios"];
            $anio = empty($_POST["anio"]) ? date('Y') : $_POST["anio"];

            if(empty($_POST["pdp_id"])){
                $pdp->insert_pdp($anio, $_POST["organo_unidad"], $_POST["puesto"], $_POST["nombres_beneficiario"], $cant_ben, $_POST["materia_formacion"], $_POST["nombre_formacion"], $_POST["tipo_capacitacion"], $_POST["tipo_accion_formacion"], $_POST["prioridad"], $_POST["nivel_evaluacion"], $_POST["modalidad"], $_POST["oportunidad"], $costo_dir, $costo_ind);
                Reporte::log('CREAR', 'PDP', 'Registró nuevo curso PDP: ' . ($_POST["nombre_formacion"] ?? ''), null, ['anio' => $anio, 'unidad' => $_POST["organo_unidad"] ?? ''], 'info');
            } else {
                $pdp->update_pdp($_POST["pdp_id"], $anio, $_POST["organo_unidad"], $_POST["puesto"], $_POST["nombres_beneficiario"], $cant_ben, $_POST["materia_formacion"], $_POST["nombre_formacion"], $_POST["tipo_capacitacion"], $_POST["tipo_accion_formacion"], $_POST["prioridad"], $_POST["nivel_evaluacion"], $_POST["modalidad"], $_POST["oportunidad"], $costo_dir, $costo_ind);
                Reporte::log('EDITAR', 'PDP', 'Actualizó curso PDP #' . $_POST["pdp_id"] . ': ' . ($_POST["nombre_formacion"] ?? ''), $_POST["pdp_id"], ['anio' => $anio, 'unidad' => $_POST["organo_unidad"] ?? '']);
            }
            break;

        case "listar":
            $datos = $pdp->get_pdp();
            $data = Array();
            
            foreach ($datos as $row) {
                $sub_array = array();
                $sub_array[] = $row["pdp_id"]; // 0
                $sub_array[] = '<span class="badge badge-dark px-2 py-1">'.$row["anio"].'</span>'; // 1
                $sub_array[] = $row["organo_unidad"]; // 2
                $sub_array[] = $row["puesto"]; // 3
                $sub_array[] = $row["nombres_beneficiario"]; // 4
                $sub_array[] = $row["cantidad_beneficiarios"]; // 5
                $sub_array[] = $row["materia_formacion"]; // 6
                $sub_array[] = $row["nombre_formacion"]; // 7
                $sub_array[] = '<span class="badge badge-info px-2 py-1">'.$row["tipo_capacitacion"].'</span>'; // 8
                $sub_array[] = $row["tipo_accion_formacion"]; // 9
                $sub_array[] = $row["prioridad"]; // 10
                $sub_array[] = $row["nivel_evaluacion"]; // 11
                
                $modalidad_badge = '';
                if ($row["modalidad"] == 'Presencial') { $modalidad_badge = '<span class="badge badge-success px-2 py-1">Presencial</span>'; } 
                elseif ($row["modalidad"] == 'Virtual') { $modalidad_badge = '<span class="badge badge-warning px-2 py-1">Virtual</span>'; } 
                else { $modalidad_badge = '<span class="badge badge-secondary px-2 py-1">Mixta</span>'; }
                
                $sub_array[] = $modalidad_badge; // 12
                $sub_array[] = $row["oportunidad"]; // 13
                $sub_array[] = $row["costos_directos"]; // 14
                $sub_array[] = $row["costos_indirectos"]; // 15

                $estado_actual = isset($row["estado_pdp"]) ? $row["estado_pdp"] : 'Pendiente';
                $badge_estado = ($estado_actual == 'Finalizado') 
                                ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check-circle mr-1"></i>Finalizado</span>' 
                                : '<span class="badge badge-warning px-2 py-1"><i class="fa fa-clock-o mr-1"></i>Pendiente</span>';
                $sub_array[] = $badge_estado; // 16

                $acciones = '<div class="text-center" style="min-width: 120px;">'; 
                if($estado_actual != 'Finalizado'){
                    $acciones .= '<button type="button" onClick="finalizar(' . $row["pdp_id"] . ');" title="Marcar como Finalizado" class="btn btn-outline-success btn-icon mr-1"><div><i class="fa fa-check"></i></div></button>';
                } else {
                    $acciones .= '<button type="button" onClick="revertir(' . $row["pdp_id"] . ');" title="Revertir a Pendiente" class="btn btn-outline-secondary btn-icon mr-1"><div><i class="fa fa-undo"></i></div></button>';
                }
                
                $acciones .= '<button type="button" onClick="editar(' . $row["pdp_id"] . ');" title="Editar" class="btn btn-outline-warning btn-icon mr-1"><div><i class="fa fa-edit"></i></div></button>';
                $acciones .= '<button type="button" onClick="eliminar(' . $row["pdp_id"] . ');" title="Eliminar" class="btn btn-outline-danger btn-icon"><div><i class="fa fa-close"></i></div></button>';
                $acciones .= '</div>';
                
                $sub_array[] = $acciones; // 17
                $data[] = $sub_array;
            }
            $results = array("sEcho" => 1, "iTotalRecords" => count($data), "iTotalDisplayRecords" => count($data), "aaData" => $data);
            echo json_encode($results);
            break;

        case "mostrar":
            $datos = $pdp->get_pdp_x_id($_POST["pdp_id"]);
            if(is_array($datos)==true and count($datos)>0){
                foreach($datos as $row){
                    $output["pdp_id"] = $row["pdp_id"];
                    $output["anio"] = $row["anio"];
                    $output["organo_unidad"] = $row["organo_unidad"];
                    $output["puesto"] = $row["puesto"];
                    $output["nombres_beneficiario"] = $row["nombres_beneficiario"];
                    $output["cantidad_beneficiarios"] = $row["cantidad_beneficiarios"];
                    $output["materia_formacion"] = $row["materia_formacion"];
                    $output["nombre_formacion"] = $row["nombre_formacion"];
                    $output["tipo_capacitacion"] = $row["tipo_capacitacion"];
                    $output["tipo_accion_formacion"] = $row["tipo_accion_formacion"];
                    $output["prioridad"] = $row["prioridad"];
                    $output["nivel_evaluacion"] = $row["nivel_evaluacion"];
                    $output["modalidad"] = $row["modalidad"];
                    $output["oportunidad"] = $row["oportunidad"];
                    $output["costos_directos"] = $row["costos_directos"];
                    $output["costos_indirectos"] = $row["costos_indirectos"];
                    $output["estado_pdp"] = isset($row["estado_pdp"]) ? $row["estado_pdp"] : 'Pendiente';
                }
                echo json_encode($output);
            }
            break;

        case "eliminar":
            $pdp->delete_pdp($_POST["pdp_id"]);
            Reporte::log('ELIMINAR', 'PDP', 'Eliminó el curso PDP #' . ($_POST["pdp_id"] ?? ''), $_POST["pdp_id"] ?? null, null, 'warning');
            break;
            
        case "finalizar":
            $pdp->finalizar_pdp($_POST["pdp_id"]);
            Reporte::log('ESTADO', 'PDP', 'Marcó como FINALIZADO el curso PDP #' . ($_POST["pdp_id"] ?? ''), $_POST["pdp_id"] ?? null, ['estado' => 'Finalizado'], 'success');
            break;

        case "revertir":
            $pdp->revertir_pdp($_POST["pdp_id"]);
            Reporte::log('ESTADO', 'PDP', 'Revirtió a PENDIENTE el curso PDP #' . ($_POST["pdp_id"] ?? ''), $_POST["pdp_id"] ?? null, ['estado' => 'Pendiente'], 'warning');
            break;

        case "listar_balance":
            $anio = isset($_POST["anio"]) && $_POST["anio"] != "" ? $_POST["anio"] : date("Y");
            $datos = $pdp->get_balance_ejecucion($anio);
            
            if (isset($datos["error_sql"])) {
                echo json_encode(["error" => $datos["error_sql"]]);
                exit();
            }
            echo json_encode($datos ? $datos : []);
            break;

        case "guardar_ajuste":
            $anio = $_POST["anio"];
            $unidad_organica = $_POST["unidad_organica"];
            $ajuste = $_POST["ajuste"]; 
            $result = $pdp->guardar_ajuste_presupuesto($anio, $unidad_organica, $ajuste);
            echo json_encode(["status" => $result ? "ok" : "error"]);
            break;

        // =========================================================
        // NUEVO: EXPORTACIÓN DE BASE DE PARTICIPANTES (DISEÑO PREMIUM)
        // =========================================================
        case "exportar_participantes_excel":
            $anio = isset($_GET["anio"]) ? $_GET["anio"] : "TODOS";
            
            // Llamamos al Modelo en lugar de hacer la consulta aquí
            $datos = $pdp->get_participantes_excel($anio);

            // Cabeceras XML Spreadsheet
            ob_clean();
            header("Content-Type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=Base_General_Participantes_" . date('Ymd_His') . ".xls");
            header("Pragma: no-cache");
            header("Expires: 0");

            echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
            echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" ';
            echo 'xmlns:o="urn:schemas-microsoft-com:office:office" ';
            echo 'xmlns:x="urn:schemas-microsoft-com:office:excel" ';
            echo 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet" ';
            echo 'xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
            
            // ESTILOS
            echo '<Styles>
                    <Style ss:ID="Default" ss:Name="Normal">
                        <Alignment ss:Vertical="Bottom"/>
                        <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#000000"/>
                    </Style>
                    <Style ss:ID="Title">
                        <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
                        <Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#FFFFFF"/>
                        <Interior ss:Color="#0F172A" ss:Pattern="Solid"/>
                    </Style>
                    <Style ss:ID="Header">
                        <Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                        <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>
                        <Interior ss:Color="#005C97" ss:Pattern="Solid"/>
                    </Style>
                    <Style ss:ID="BodyText">
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                    </Style>
                    <Style ss:ID="BodyCenter">
                        <Alignment ss:Horizontal="Center"/>
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                    </Style>
                    <Style ss:ID="BadgeGreen">
                        <Alignment ss:Horizontal="Center"/>
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                        <Font ss:Bold="1" ss:Color="#047857"/>
                        <Interior ss:Color="#D1FAE5" ss:Pattern="Solid"/>
                    </Style>
                    <Style ss:ID="BadgeRed">
                        <Alignment ss:Horizontal="Center"/>
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                        <Font ss:Bold="1" ss:Color="#E11D48"/>
                        <Interior ss:Color="#FFE4E6" ss:Pattern="Solid"/>
                    </Style>
                    <Style ss:ID="BadgeAmber">
                        <Alignment ss:Horizontal="Center"/>
                        <Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/></Borders>
                        <Font ss:Bold="1" ss:Color="#B45309"/>
                        <Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/>
                    </Style>
                  </Styles>' . "\n";

            echo '<Worksheet ss:Name="Base de Participantes">' . "\n";
            echo '<Table>' . "\n";
            echo '<Column ss:AutoFitWidth="0" ss:Width="40"/>';  // N°
            echo '<Column ss:AutoFitWidth="0" ss:Width="250"/>'; // Tema
            echo '<Column ss:AutoFitWidth="0" ss:Width="160"/>'; // F. Prog
            echo '<Column ss:AutoFitWidth="0" ss:Width="250"/>'; // Nombres
            echo '<Column ss:AutoFitWidth="0" ss:Width="200"/>'; // Unidad
            echo '<Column ss:AutoFitWidth="0" ss:Width="120"/>'; // Condicion
            echo '<Column ss:AutoFitWidth="0" ss:Width="150"/>'; // Grupo
            echo '<Column ss:AutoFitWidth="0" ss:Width="180"/>'; // Cargo
            echo '<Column ss:AutoFitWidth="0" ss:Width="90"/>';  // Rol
            echo '<Column ss:AutoFitWidth="0" ss:Width="120"/>'; // Sesiones
            echo '<Column ss:AutoFitWidth="0" ss:Width="180"/>'; // Fechas Asistencia

            // Título Principal
            echo '<Row ss:Height="25"><Cell ss:MergeAcross="10" ss:StyleID="Title"><Data ss:Type="String">PADRÓN GENERAL DE PARTICIPANTES (PLAN DE DESARROLLO DE LAS PERSONAS)</Data></Cell></Row>';
            echo '<Row><Cell></Cell></Row>';

            // Cabeceras
            echo '<Row ss:Height="25">';
            $headers = ['N°', 'TEMA / CAPACITACIÓN', 'FECHA DE PROGRAMACIÓN', 'NOMBRES Y APELLIDOS', 'UNIDAD Y DEPARTAMENTO', 'CONDICIÓN LABORAL', 'GRUPO OCUPACIONAL', 'CARGO FUNCIONAL', 'ROL', 'SESIONES ASISTIDAS', 'FECHAS DE ASISTENCIA'];
            foreach($headers as $h) {
                echo '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $h . '</Data></Cell>';
            }
            echo '</Row>';

            // Imprimir las filas (Renderizado y condicionales de semáforo)
            if (!empty($datos)) {
                foreach ($datos as $i => $row) {
                    $asistidas = (int)$row['sesiones_asistidas'];
                    $total = (int)$row['total_sesiones'];
                    
                    $fraccion = $asistidas . '/' . $total;
                    $styleSemaforo = ($asistidas >= $total && $total > 0) ? 'BadgeGreen' : 'BadgeRed';
                    if($asistidas == 0) $styleSemaforo = 'BadgeRed';

                    echo '<Row>';
                    echo '<Cell ss:StyleID="BodyCenter"><Data ss:Type="Number">' . ($i + 1) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyText"><Data ss:Type="String">' . htmlspecialchars($row['tema']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BadgeAmber"><Data ss:Type="String">' . htmlspecialchars($row['fecha_programacion']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyText"><Data ss:Type="String">' . htmlspecialchars($row['nombres']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyText"><Data ss:Type="String">' . htmlspecialchars($row['departamento']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyCenter"><Data ss:Type="String">' . htmlspecialchars($row['condicion']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyCenter"><Data ss:Type="String">' . htmlspecialchars($row['grupo']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyText"><Data ss:Type="String">' . htmlspecialchars($row['cargo']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyCenter"><Data ss:Type="String">' . htmlspecialchars($row['rol']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="' . $styleSemaforo . '"><Data ss:Type="String">' . $fraccion . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BodyCenter"><Data ss:Type="String">' . htmlspecialchars($row['fechas_asistencia']) . '</Data></Cell>';
                    echo '</Row>' . "\n";
                }
            } else {
                echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="BodyCenter"><Data ss:Type="String">No se encontraron registros para los filtros seleccionados.</Data></Cell></Row>';
            }

            echo '</Table>' . "\n";
            echo '</Worksheet>' . "\n";
            echo '</Workbook>';
            exit();
            break;
    }
?>