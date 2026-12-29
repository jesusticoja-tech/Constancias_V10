<?php
    /*TODO: Llamando a cadena de Conexion */
    require_once("../config/conexion.php");
    Conectar::requerirSesion();
    /*TODO: Llamando a la clase */
    require_once("../models/Tema.php");
    require_once("../models/Reporte.php");
    /*TODO: Inicializando Clase */
    $tema = new Tema();

    /*TODO: Opcion de solicitud de controller */
    $op = isset($_GET["op"]) ? $_GET["op"] : null; 

    switch ($op) {

    /*TODO: Guardar y editar (Completar Formato 1 y 2) */
        case "guardaryeditar":
            $tem_id = $_POST["tem_id"] ?? '';
            $tem_nom = $_POST["tem_nom"] ?? '';
            $unidad_organica = $_POST["unidad_organica"] ?? '';
            $materia_servir = $_POST["materia_servir"] ?? '';
            $publico_objetivo = $_POST["publico_objetivo"] ?? '';
            $puesto_dirigido = $_POST["puesto_dirigido"] ?? '';
            $tipo_capacitacion = $_POST["tipo_capacitacion"] ?? '';
            $tipo_accion = $_POST["tipo_accion"] ?? '';
            $modalidad = $_POST["modalidad"] ?? '';
            $prioridad = $_POST["prioridad"] ?? '';
            $fecha_inicio = $_POST["fecha_inicio"] ?? '';
            $fecha_fin = $_POST["fecha_fin"] ?? '';
            $hora_inicio = $_POST["hora_inicio"] ?? '';
            $hora_fin = $_POST["hora_fin"] ?? '';
            $duracion_horas = $_POST["duracion_horas"] ?? '';
            $asistentes_planificados = $_POST["asistentes_planificados"] ?? '';
            $presupuesto_total = $_POST["presupuesto_total"] ?? '';
            $lugar_ejecucion = $_POST["lugar_ejecucion"] ?? '';
            $ente_ejecutor = $_POST["ente_ejecutor"] ?? '';
            $req_logistica = $_POST["req_logistica"] ?? '';
            $eval_reaccion = $_POST["eval_reaccion"] ?? 0;
            $eval_aprendizaje = $_POST["eval_aprendizaje"] ?? 0;
            $eval_aplicacion = $_POST["eval_aplicacion"] ?? 0;
            $eval_impacto = $_POST["eval_impacto"] ?? 0;
            $fase_estado = $_POST["fase_estado"] ?? 'PLANIFICADO';
            $ponente_nombre = $_POST["ponente_nombre"] ?? '';
            $ponente_doc = $_POST["ponente_doc"] ?? '';
            $asistentes_reales = $_POST["asistentes_reales"] ?? '';
            $resultados_esperados = $_POST["resultados_esperados"] ?? '';
            $conclusiones = $_POST["conclusiones"] ?? '';
            $recomendaciones = $_POST["recomendaciones"] ?? '';
            
            // NUEVA VARIABLE CAPTURADA DEL JS
            $tem_ds = $_POST["tem_ds"] ?? '';

            if(!empty($tem_id)){
                $tema->update_tema(
                    $tem_id, $tem_nom, $unidad_organica, $materia_servir, $publico_objetivo, 
                    $puesto_dirigido, $tipo_capacitacion, $tipo_accion, $modalidad, $prioridad, 
                    $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $duracion_horas, 
                    $asistentes_planificados, $presupuesto_total, $lugar_ejecucion, $ente_ejecutor, 
                    $req_logistica, $eval_reaccion, $eval_aprendizaje, $eval_aplicacion, 
                    $eval_impacto, $fase_estado, $ponente_nombre, $ponente_doc, 
                    $asistentes_reales, $resultados_esperados, $conclusiones, $recomendaciones, $tem_ds
                );
                $notifTipo = ($fase_estado === 'CONCLUIDO') ? 'success' : null;
                Reporte::log('EDITAR', 'Portafolio de Temas', "Actualizó capacitación #$tem_id ($fase_estado): $tem_nom", $tem_id, ['duracion_horas' => $duracion_horas, 'fase_estado' => $fase_estado], $notifTipo);
            }
            break;
            
        /*TODO: Listar toda la información según formato de datatable */
        case "listar":
            $datos = $tema->get_tema();
            $data = Array();
            
            foreach ($datos as $row) {
                $sub_array = array();
                
                // Extraemos el año real desde la BD
                $anio_real = isset($row["tem_year"]) ? $row["tem_year"] : (isset($row["anio"]) ? $row["anio"] : date("Y"));
                
                // 1. Código PDP
                $id_mostrar = isset($row["pdp_id"]) && !empty($row["pdp_id"]) ? $row["pdp_id"] : $row["tem_id"];
                $codigo = "PDP-" . $anio_real . "-" . str_pad($id_mostrar, 4, "0", STR_PAD_LEFT);
                $sub_array[] = '<span class="font-weight-bold text-dark">' . $codigo . '</span>';
                
                // 2. Tema / Capacitación
                $sub_array[] = strtoupper($row["tem_nom"]);
                
                // 3. Unidad Orgánica
                $sub_array[] = !empty($row["unidad_organica"]) ? $row["unidad_organica"] : '<span class="text-muted small">No asignada</span>';
                
                // 4. Modalidad (Badges)
                $mod = strtoupper($row["modalidad"]);
                if ($mod == 'VIRTUAL') {
                    $badgeMod = '<span class="badge badge-info px-2 py-1">Virtual</span>';
                } elseif ($mod == 'PRESENCIAL') {
                    $badgeMod = '<span class="badge badge-primary px-2 py-1">Presencial</span>';
                } elseif ($mod == 'SEMI PRESENCIAL' || $mod == 'SEMIPRESENCIAL') {
                    $badgeMod = '<span class="badge badge-secondary px-2 py-1">Semipresencial</span>';
                } else {
                    $badgeMod = '<span class="badge badge-light border text-muted px-2 py-1">Por definir</span>';
                }
                $sub_array[] = $badgeMod;
                
                // 5. Fechas Específicas
                $fechas = !empty($row["tem_ds"]) ? $row["tem_ds"] : 'Pendiente';
                $sub_array[] = '<span class="badge badge-warning text-dark px-2 py-1">'.$fechas.'</span>';
                
                // 6. NUEVA COLUMNA: Horario
                if (!empty($row["hora_inicio"]) && $row["hora_inicio"] != '00:00:00' && !empty($row["hora_fin"]) && $row["hora_fin"] != '00:00:00') {
                    $horario = date("h:i A", strtotime($row["hora_inicio"])) . ' a ' . date("h:i A", strtotime($row["hora_fin"]));
                } else {
                    $horario = 'Pendiente';
                }
                $sub_array[] = '<span class="badge badge-light border text-muted px-2 py-1">'.$horario.'</span>';
                
                // 7. Fase / Estado (Badges)
                $fase = strtoupper($row["fase_estado"]);
                if ($fase == 'PLANIFICADO') {
                    $badgeFase = '<span class="badge badge-warning text-dark px-2 py-1"><i class="fa fa-clock-o mr-1"></i> Planificado</span>';
                } elseif ($fase == 'CONCLUIDO') {
                    $badgeFase = '<span class="badge badge-success px-2 py-1"><i class="fa fa-check mr-1"></i> Concluido</span>';
                } elseif ($fase == 'CANCELADO') {
                    $badgeFase = '<span class="badge badge-danger px-2 py-1"><i class="fa fa-times mr-1"></i> Cancelado</span>';
                } else {
                    $badgeFase = '<span class="badge badge-light border text-muted px-2 py-1">' . $row["fase_estado"] . '</span>';
                }
                $sub_array[] = $badgeFase;
                
                // 8. Acciones
                $sub_array[] = '<div class="text-center">
                                    <button type="button" onClick="editar(' . $row["tem_id"] . ');" id="' . $row["tem_id"] . '" class="btn btn-outline-primary btn-sm font-weight-bold shadow-sm rounded-pill">
                                        <i class="fa fa-edit mr-1"></i> Completar
                                    </button>
                                </div>';
                
                // ==========================================
                // COLUMNAS OCULTAS PARA EL GANTT Y JS
                // ==========================================
                $sub_array[] = $anio_real; // [8]
                $sub_array[] = !empty($row["fecha_inicio"]) && $row["fecha_inicio"] != '0000-00-00' ? $row["fecha_inicio"] : ""; // [9]
                $sub_array[] = !empty($row["fecha_fin"]) && $row["fecha_fin"] != '0000-00-00' ? $row["fecha_fin"] : ""; // [10]
                
                $data[] = $sub_array;
            }
            
            $results = array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            );
            
            echo json_encode($results);
            break;

        /*TODO: Mostrar información registrada para editar */
        case "mostrar":
            $datos = $tema->get_tema_id($_POST["tem_id"]);
            if(is_array($datos)==true and count($datos)<>0){
                foreach($datos as $row){
                    $output["tem_id"] = $row["tem_id"];
                    $output["tem_nom"] = $row["tem_nom"];
                    $output["unidad_organica"] = $row["unidad_organica"];
                    $output["materia_servir"] = $row["materia_servir"];
                    $output["publico_objetivo"] = $row["publico_objetivo"];
                    $output["puesto_dirigido"] = $row["puesto_dirigido"];
                    $output["tipo_capacitacion"] = $row["tipo_capacitacion"];
                    $output["tipo_accion"] = $row["tipo_accion"];
                    $output["modalidad"] = $row["modalidad"];
                    $output["prioridad"] = $row["prioridad"];
                    $output["fecha_inicio"] = $row["fecha_inicio"];
                    $output["fecha_fin"] = $row["fecha_fin"];
                    $output["hora_inicio"] = $row["hora_inicio"];
                    $output["hora_fin"] = $row["hora_fin"];
                    $output["duracion_horas"] = $row["duracion_horas"];
                    $output["asistentes_planificados"] = $row["asistentes_planificados"];
                    $output["presupuesto_total"] = $row["presupuesto_total"];
                    $output["lugar_ejecucion"] = $row["lugar_ejecucion"];
                    $output["ente_ejecutor"] = $row["ente_ejecutor"];
                    $output["req_logistica"] = $row["req_logistica"];
                    $output["eval_reaccion"] = $row["eval_reaccion"];
                    $output["eval_aprendizaje"] = $row["eval_aprendizaje"];
                    $output["eval_aplicacion"] = $row["eval_aplicacion"];
                    $output["eval_impacto"] = $row["eval_impacto"];
                    $output["fase_estado"] = $row["fase_estado"];
                    $output["ponente_nombre"] = $row["ponente_nombre"];
                    $output["ponente_doc"] = $row["ponente_doc"];
                    $output["asistentes_reales"] = $row["asistentes_reales"];
                    $output["resultados_esperados"] = $row["resultados_esperados"];
                    $output["conclusiones"] = $row["conclusiones"];
                    $output["recomendaciones"] = $row["recomendaciones"];
                    
                    // 👉 ESTA ES LA LÍNEA MÁGICA QUE FALTABA
                    $output["tem_ds"] = $row["tem_ds"];
                }
                echo json_encode($output);
            }
            break;

        /*TODO: OBTENER FICHA TÉCNICA DETALLADA PARA LA EMISIÓN DE DOCUMENTOS */
        case "obtener_detalle_capacitacion":
            $datos = $tema->get_detalle_capacitacion($_POST["tem_id"]);
            echo json_encode($datos ? $datos : []);
            break;

        /* =========================================================
           OPERACIONES DE LA MATRIZ SERVIR
           ========================================================= */

        case "mostrar_servir":
            $datos = $tema->mostrar_servir($_POST["tem_id"]);
            if(is_array($datos) == true && count($datos) > 0){
                foreach($datos as $row) {
                    $output["horas_fuera_jornada"] = $row["horas_fuera_jornada"];
                    $output["modificacion_pdp"] = $row["modificacion_pdp"];
                    $output["nro_informe_acta"] = $row["nro_informe_acta"];
                    $output["prov_sector"] = $row["prov_sector"];
                    $output["prov_ruc"] = $row["prov_ruc"];
                    $output["prov_nombre"] = $row["prov_nombre"];
                    $output["financiamiento_exclusivo"] = $row["financiamiento_exclusivo"];
                    $output["monto_cofinanciado"] = $row["monto_cofinanciado"];
                    $output["cofinanciamiento_entidad"] = $row["cofinanciamiento_entidad"];
                }
                echo json_encode($output);
            }
            break;

        case "guardar_servir":
            $tem_id = $_POST["tem_id"] ?? '';
            $horas_fuera = $_POST["horas_fuera_jornada"] ?? 0;
            $modificacion = $_POST["modificacion_pdp"] ?? 'NO';
            $nro_acta = $_POST["nro_informe_acta"] ?? '';
            $prov_sector = $_POST["prov_sector"] ?? '';
            $prov_ruc = $_POST["prov_ruc"] ?? '';
            $prov_nombre = $_POST["prov_nombre"] ?? '';
            $fin_exclusivo = $_POST["financiamiento_exclusivo"] ?? 'SÍ';
            $monto_cofin = $_POST["monto_cofinanciado"] ?? 0.00;
            $entidad_cofin = $_POST["cofinanciamiento_entidad"] ?? '';

            if(!empty($tem_id)){
                $tema->guardar_servir(
                    $tem_id, $horas_fuera, $modificacion, $nro_acta, 
                    $prov_sector, $prov_ruc, $prov_nombre, 
                    $fin_exclusivo, $monto_cofin, $entidad_cofin
                );
            }
            break;

        case "exportar_matriz_servir":
            $anio = isset($_GET["anio"]) && !empty($_GET["anio"]) ? $_GET["anio"] : date("Y");
            $datos = $tema->get_temas_servir($anio);
            
            header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
            header("Content-Disposition: attachment; filename=Matriz_Ejecucion_PDP_".$anio.".xls");
            header("Pragma: no-cache");
            header("Expires: 0");

            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta charset="utf-8"></head><body>';
            echo '<table border="1" cellpadding="2" cellspacing="0">';
            
            // CABECERA OFICIAL DE SERVIR
            echo '<tr style="background-color: #d9e1f2; font-weight: bold; text-align: center;">
                    <th>N°</th>
                    <th>1. NOMBRE DE LA ACCIÓN DE CAPACITACIÓN</th>
                    <th>2. TIPO DE LA ACCIÓN DE CAPACITACIÓN</th>
                    <th>3. COSTO TOTAL DE LA CAPACITACIÓN</th>
                    <th>4. CANTIDAD TOTAL DE BENEFICIARIOS</th>
                    <th>5. NOMBRES Y APELLIDOS DEL/A BENEFICIARIO/A</th>
                    <th>6. N° DE DOCUMENTO DE IDENTIDAD</th>
                    <th>7. GÉNERO</th>
                    <th>8. RÉGIMEN LABORAL</th>
                    <th>9. ORGANO O UNIDAD ORGANICA</th>
                    <th>10. PUESTO</th>
                    <th>11. TOTAL DE HORAS DE LA CAPACITACIÓN (CRONOLÓGICAS)</th>
                    <th>12. TOTAL DE HORAS DE LA CAPACITACIÓN FUERA DE LA JORNADA LABORAL (CRONOLÓGICAS)</th>
                    <th>13. NIVEL DE EVALUACIÓN REALIZADO</th>
                    <th>14. RESULTADOS DE LA EVALUACIÓN A NIVEL DE APRENDIZAJE</th>
                    <th>15. RESULTADOS DE LA EVALUACIÓN A NIVEL DE APLICACIÓN</th>
                    <th>16. RUC / DNI</th>
                    <th>17. NOMBRE DEL PROVEEDOR</th>
                    <th>18. SECTOR AL QUE PERTENECE EL PROVEEDOR</th>
                    <th>19. FINANCIAMIENTO EXCLUSIVO DE LA ENTIDAD</th>
                    <th>20. RECIBIÓ COFINANCIAMIENTO</th>
                    <th>21. MONTO COFINANCIADO</th>
                    <th>22. HUBO MODIFICACIÓN AL PDP</th>
                    <th>23. Indicar el N° de Informe de ORH o N° de Acta de Comité que sustenta la modificación al PDP.</th>
                  </tr>';

            $contador = 1;
            if(is_array($datos) && count($datos) > 0) {
                foreach($datos as $row) {
                    // Texto de evaluación
                    $niveles = [];
                    if($row['eval_reaccion'] == 1) $niveles[] = "REACCIÓN";
                    if($row['eval_aprendizaje'] == 1) $niveles[] = "APRENDIZAJE";
                    if($row['eval_aplicacion'] == 1) $niveles[] = "APLICACIÓN";
                    if($row['eval_impacto'] == 1) $niveles[] = "IMPACTO";
                    $evaluacion = !empty($niveles) ? implode(" Y ", $niveles) : "REACCIÓN";

                    // FILA MAESTRO (VERDE)
                    echo '<tr style="background-color: #e2efda;">';
                    echo '<td style="text-align: center;">'.$contador.'</td>';
                    echo '<td>'.$row["tem_nom"].'</td>';
                    echo '<td>'.$row["tipo_accion"].'</td>';
                    echo '<td>S/ '.number_format($row["presupuesto_total"], 2).'</td>';
                    echo '<td style="text-align: center;">'.$row["asistentes_reales"].'</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="font-size: 10px; color: #595959;">VARIOS, SE DETALLAN EN LAS FILAS SIGUIENTES</td>';
                    echo '<td style="text-align: center;">'.$row["duracion_horas"].'</td>';
                    echo '<td style="text-align: center;">'.$row["horas_fuera_jornada"].'</td>';
                    echo '<td>'.$evaluacion.'</td>';
                    echo '<td></td>';
                    echo '<td></td>';
                    echo '<td style="mso-number-format:\'@\';">'.$row["prov_ruc"].'</td>';
                    echo '<td>'.$row["prov_nombre"].'</td>';
                    echo '<td>'.$row["prov_sector"].'</td>';
                    echo '<td>'.$row["financiamiento_exclusivo"].'</td>';
                    echo '<td>'.($row["cofinanciamiento_entidad"] ? $row["cofinanciamiento_entidad"] : 'No').'</td>';
                    echo '<td>S/ '.number_format($row["monto_cofinanciado"], 2).'</td>';
                    echo '<td>'.$row["modificacion_pdp"].'</td>';
                    echo '<td>'.$row["nro_informe_acta"].'</td>';
                    echo '</tr>';

                    // FILAS DETALLE PARTICIPANTES (BLANCO)
                    $participantes = $tema->get_participantes_tema($row["tem_id"]);
                    if(is_array($participantes) && count($participantes) > 0) {
                        foreach($participantes as $p) {
                            
                            // Nombres concatenados
                            $nom = $p["pers_nom"] ?? '';
                            $apep = $p["pers_apep"] ?? '';
                            $apem = $p["pers_apem"] ?? '';
                            $nombreCompleto = trim($nom . ' ' . $apep . ' ' . $apem);
                            
                            // Mapeo exacto según tu base de datos (tm_personal)
                            $dni = $p["pers_dni"] ?? 'S/N';
                            $sexo = $p["pers_sex"] ?? '-'; 
                            $regimen = $p["pers_condicion"] ?? '-';
                            $unidad = $p["pers_unidad_organica"] ?? '-';
                            $puesto = $p["pers_cargo"] ?? '-'; 

                            echo '<tr>';
                            echo '<td style="text-align: center;">'.$contador.'</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td>'.$nombreCompleto.'</td>';
                            echo '<td style="mso-number-format:\'@\'; text-align: center;">'.$dni.'</td>';
                            echo '<td style="text-align: center;">'.$sexo.'</td>';
                            echo '<td>'.$regimen.'</td>';
                            echo '<td>'.$unidad.'</td>';
                            echo '<td>'.$puesto.'</td>';
                            echo '<td style="text-align: center;">'.$row["duracion_horas"].'</td>';
                            echo '<td style="text-align: center;">'.$row["horas_fuera_jornada"].'</td>';
                            echo '<td>'.$evaluacion.'</td>';
                            echo '<td>Aprobado</td>';
                            echo '<td>No se determinó evaluar a nivel de aplicación.</td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '<td></td>';
                            echo '</tr>';
                        }
                    }

                    $contador++;
                }
            }
            
            echo '</table></body></html>';
            exit;
            break;

        /* =========================================================
           FUNCIONES SECUNDARIAS (PARTICIPANTES, CORREOS, GRÁFICOS)
           ========================================================= */

        case "temas":
            $datos = $tema->get_temas();
            if (is_array($datos) == true and count($datos) > 0) {
                foreach ($datos as $row) {
                    $output["TOTAL"] = $row["TOTAL"];
                }
                echo json_encode($output);
            }
            break;
            
        case "morrisBar1":
            $datos = $tema->obtenerDatosParaMorrisBar();
            echo json_encode($datos);
            break;
    
        case "eliminar_tema_personal":
            $tema->delete_tema_personal($_POST["temd_id"]);
            break;

        case "insert_tema_personal":
            $datos = explode(',', $_POST['pers_id']);
            $tip_part = $_POST['tip_part'] ?? 'Asistente'; 
            $pon_tem = $_POST['pon_tem'] ?? 'No definido'; 
            $pon_ds = $_POST['pon_ds'] ?? 'No definido'; 
            $pon_hrs = $_POST['pon_hrs'] ?? 'No definido'; 

            $data = Array();
            foreach($datos as $row){
                $sub_array = array();
                $idx = $tema->insert_tema_personal($_POST["tem_id"], $row, $tip_part, $pon_tem, $pon_ds, $pon_hrs);
                $sub_array[] = $idx;
                $data[] = $sub_array;
            }
            echo json_encode($data);
            break;

        case "mostrar_participacion":
            $datos = $tema->get_participacion_por_id($_POST["temd_id"]);
            echo json_encode($datos);
            break;
            
        case "generar_qr":
            require 'phpqrcode/qrlib.php';
            $temd_id = (int)($_POST["temd_id"] ?? 0);
            if ($temd_id <= 0) {
                echo json_encode(["ok" => false, "error" => "ID inválido."]);
                break;
            }
            $qrText = conectar::ruta() . "view/Constancia/index.php?temd_id=" . $temd_id;
            QRcode::png($qrText, "../public/qr/" . $temd_id . ".png", 'L', 32, 5);
            break;

        case "actualizar_participacion":
            $temd_id = $_POST["temd_id"];
            $tip_part = $_POST["tip_part"];
            $pon_tem = $_POST["pon_tem"];
            $pon_ds = $_POST["pon_ds"];
            $pon_hrs = $_POST["pon_hrs"];
            $tema->update_participacion($temd_id, $tip_part, $pon_tem, $pon_ds, $pon_hrs);
            break;
            
        // =======================================================================
        // CASOS DE CASCADA PARA EL DISEÑADOR Y EMISIÓN
        // =======================================================================
        case "combo_unidades":
            $datos = $tema->get_unidades_x_year($_POST["year"]);
            $html = "";
            if(is_array($datos) == true and count($datos) > 0){
                foreach($datos as $row){
                    $html .= '<option value="'.$row['unidad_organica'].'">'.$row['unidad_organica'].'</option>';
                }
            } else {
                $html .= '<option value="">No hay unidades con cursos registrados ese año</option>';
            }
            echo $html;
            break;

        case "combo_temas":
            $datos = $tema->get_temas_x_unidad($_POST["unidad"], $_POST["year"]);
            $html = "";
            if(is_array($datos) == true and count($datos) > 0){
                foreach($datos as $row){
                    $html .= '<option value="'.$row['tem_id'].'">'.$row['tem_nom'].'</option>';
                }
            } else {
                $html .= '<option value="">No hay temas disponibles</option>';
            }
            echo $html;
            break;

        case "eliminar_todos_participantes_rol":
            $tema->delete_all_tema_personal_rol($_POST["tem_id"], $_POST["rol"]);
            break;

        case "combos_dependientes":
            $year = $_POST["year"] ?? '';
            $dep_id = $_POST["dep_id"] ?? '';

            // 1. Opciones de años
            $currentYear = date("Y");
            $htmlYears = '<option label="Seleccione"></option>';
            for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                $selected = ($year == $i) ? 'selected' : '';
                $htmlYears .= "<option value='$i' $selected>$i</option>";
            }

            // 2. Opciones de departamentos / unidades
            $htmlDeps = '<option label="Seleccione"></option>';
            if (!empty($year)) {
                $unidades = $tema->get_unidades_x_year($year);
                if (is_array($unidades) && count($unidades) > 0) {
                    foreach ($unidades as $u) {
                        $selected = ($dep_id == $u['unidad_organica']) ? 'selected' : '';
                        $htmlDeps .= '<option value="' . $u['unidad_organica'] . '" ' . $selected . '>' . $u['unidad_organica'] . '</option>';
                    }
                }
            }

            // 3. Opciones de temas
            $htmlTemas = '<option label="Seleccione"></option>';
            if (!empty($year) && !empty($dep_id)) {
                $listTemas = $tema->get_temas_x_unidad($dep_id, $year);
                if (is_array($listTemas) && count($listTemas) > 0) {
                    foreach ($listTemas as $t) {
                        $htmlTemas .= '<option value="' . $t['tem_id'] . '">' . $t['tem_nom'] . '</option>';
                    }
                }
            }

            echo json_encode([
                "years" => $htmlYears,
                "deps" => $htmlDeps,
                "temas" => $htmlTemas
            ]);
            break;

        case "listar_cursos_jefe":
            header('Content-Type: application/json; charset=utf-8');
            $usuId = (int)($_SESSION["usu_id"] ?? 0);
            $orgId = isset($_SESSION["org_id"]) && $_SESSION["org_id"] !== '' ? (int)$_SESSION["org_id"] : null;
            $con = Conectar::getPdo();

            $unidadNom = '';
            if ($orgId !== null) {
                try {
                    $stOrg = $con->prepare("SELECT org_nom FROM tm_organigrama WHERE org_id = ? LIMIT 1");
                    $stOrg->bindValue(1, $orgId, PDO::PARAM_INT);
                    $stOrg->execute();
                    $unidadNom = trim((string)$stOrg->fetchColumn());
                } catch (Throwable $e) {}
            }

            // Cursos del departamento del jefe o con solicitudes de firma asignadas a este jefe
            $sqlJ = "SELECT DISTINCT
                        t.tem_id,
                        t.tem_nom,
                        t.unidad_organica,
                        t.modalidad,
                        t.tem_ds,
                        t.fecha_inicio,
                        t.fecha_fin,
                        t.fase_estado,
                        (SELECT s.sol_id FROM tm_solicitud_firma s
                         WHERE s.tem_id = t.tem_id AND (s.jefe_usu_id = :uid " . ($orgId ? "OR s.org_id = :oid" : "") . ")
                         ORDER BY s.sol_id DESC LIMIT 1) AS sol_id,
                        (SELECT s.estado FROM tm_solicitud_firma s
                         WHERE s.tem_id = t.tem_id AND (s.jefe_usu_id = :uid2 " . ($orgId ? "OR s.org_id = :oid2" : "") . ")
                         ORDER BY s.sol_id DESC LIMIT 1) AS firma_estado,
                        (SELECT s.tipo_doc FROM tm_solicitud_firma s
                         WHERE s.tem_id = t.tem_id AND (s.jefe_usu_id = :uid3 " . ($orgId ? "OR s.org_id = :oid3" : "") . ")
                         ORDER BY s.sol_id DESC LIMIT 1) AS sol_tipo_doc,
                        (SELECT s.departamento_nom FROM tm_solicitud_firma s
                         WHERE s.tem_id = t.tem_id AND (s.jefe_usu_id = :uid4 " . ($orgId ? "OR s.org_id = :oid4" : "") . ")
                         ORDER BY s.sol_id DESC LIMIT 1) AS sol_dep_nom,
                        (SELECT s.pdf_firmado_path FROM tm_solicitud_firma s
                         WHERE s.tem_id = t.tem_id AND (s.jefe_usu_id = :uid6 " . ($orgId ? "OR s.org_id = :oid6" : "") . ")
                         ORDER BY s.sol_id DESC LIMIT 1) AS sol_pdf_firmado,
                        (SELECT COUNT(*) FROM td_tema_personal tp WHERE tp.tem_id = t.tem_id AND tp.est = 1) AS total_part,
                        (SELECT tp2.temd_id FROM td_tema_personal tp2 WHERE tp2.tem_id = t.tem_id AND tp2.est = 1 LIMIT 1) AS sample_temd_id
                     FROM tm_tema t
                     WHERE t.est = 1
                       AND (
                           EXISTS (
                               SELECT 1 FROM tm_solicitud_firma sx
                               WHERE sx.tem_id = t.tem_id
                                 AND (sx.jefe_usu_id = :uid5 " . ($orgId ? "OR sx.org_id = :oid5" : "") . ")
                           )
                           " . ($unidadNom !== '' ? "OR UPPER(TRIM(COALESCE(t.unidad_organica, ''))) = UPPER(:unom)" : "") . "
                       )
                     ORDER BY t.tem_id DESC";

            $rowsJ = [];
            try {
                $stmtJ = $con->prepare($sqlJ);
                $stmtJ->bindValue(':uid', $usuId, PDO::PARAM_INT);
                $stmtJ->bindValue(':uid2', $usuId, PDO::PARAM_INT);
                $stmtJ->bindValue(':uid3', $usuId, PDO::PARAM_INT);
                $stmtJ->bindValue(':uid4', $usuId, PDO::PARAM_INT);
                $stmtJ->bindValue(':uid5', $usuId, PDO::PARAM_INT);
                $stmtJ->bindValue(':uid6', $usuId, PDO::PARAM_INT);
                if ($orgId) {
                    $stmtJ->bindValue(':oid', $orgId, PDO::PARAM_INT);
                    $stmtJ->bindValue(':oid2', $orgId, PDO::PARAM_INT);
                    $stmtJ->bindValue(':oid3', $orgId, PDO::PARAM_INT);
                    $stmtJ->bindValue(':oid4', $orgId, PDO::PARAM_INT);
                    $stmtJ->bindValue(':oid5', $orgId, PDO::PARAM_INT);
                    $stmtJ->bindValue(':oid6', $orgId, PDO::PARAM_INT);
                }
                if ($unidadNom !== '') {
                    $stmtJ->bindValue(':unom', $unidadNom, PDO::PARAM_STR);
                }
                $stmtJ->execute();
                $rowsJ = $stmtJ->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
                $rowsJ = [];
            }

            $aaData = [];
            foreach ($rowsJ as $r) {
                $fechaTxt = !empty($r['tem_ds']) ? $r['tem_ds'] : (!empty($r['fecha_inicio']) && $r['fecha_inicio'] !== '0000-00-00' ? $r['fecha_inicio'] : 'Por definir');
                $estadoFirma = strtoupper((string)($r['firma_estado'] ?? 'PENDIENTE'));
                $esFirmado = ($estadoFirma === 'FIRMADO');
                $solId = (int)($r['sol_id'] ?? 0);
                $sampleId = (int)($r['sample_temd_id'] ?? 0);
                $tipoDoc = !empty($r['sol_tipo_doc']) ? $r['sol_tipo_doc'] : 'CONSTANCIA';
                $depNom = !empty($r['sol_dep_nom']) ? $r['sol_dep_nom'] : ($r['unidad_organica'] ?? '');
                $nomJs = htmlspecialchars(str_replace(["'", '"'], ["\\'", '&quot;'], (string)$r['tem_nom']), ENT_QUOTES, 'UTF-8');
                $depJs = htmlspecialchars(str_replace(["'", '"'], ["\\'", '&quot;'], (string)$depNom), ENT_QUOTES, 'UTF-8');

                if ($solId > 0 && !$esFirmado) {
                    $btnAccion = '<button type="button" class="btn btn-primary btn-sm font-weight-bold" onclick="abrirModalFirmarJefe(' . $solId . ', \'' . $nomJs . '\', ' . $sampleId . ', \'' . htmlspecialchars($tipoDoc, ENT_QUOTES, 'UTF-8') . '\', \'' . $depJs . '\')"><i class="fa fa-id-card mr-1"></i> Firmar Lote</button>';
                } elseif ($solId > 0 && $esFirmado && !empty($r['sol_pdf_firmado'])) {
                    $btnAccion = '<a href="../../controller/firmaperu.php?op=descargar_firmado&sol_id=' . $solId . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fa fa-file-pdf-o mr-1"></i> Ver PDF</a>';
                } elseif ($sampleId > 0) {
                    $btnAccion = '<button type="button" class="btn btn-outline-primary btn-sm" onclick="previsualizarDocJefe(' . $sampleId . ', \'' . htmlspecialchars($tipoDoc, ENT_QUOTES, 'UTF-8') . '\')"><i class="fa fa-eye mr-1"></i> Ver PDF</button>';
                } else {
                    $btnAccion = '<span class="text-muted small">Sin participantes</span>';
                }

                $aaData[] = [
                    (int)$r['tem_id'],
                    '<span class="font-weight-bold text-dark">' . htmlspecialchars(strtoupper((string)$r['tem_nom']), ENT_QUOTES, 'UTF-8') . '</span> <small class="text-muted d-block">' . (int)$r['total_part'] . ' participante(s)</small>',
                    htmlspecialchars($fechaTxt, ENT_QUOTES, 'UTF-8'),
                    '<span class="badge badge-light border">' . htmlspecialchars((string)($r['modalidad'] ?: 'Por definir'), ENT_QUOTES, 'UTF-8') . '</span>',
                    $esFirmado ? '1' : '0',
                    $btnAccion
                ];
            }

            echo json_encode([
                "sEcho" => 1,
                "iTotalRecords" => count($aaData),
                "iTotalDisplayRecords" => count($aaData),
                "aaData" => $aaData
            ]);
            break;

        case "cambiar_publicacion_consulta":
            Conectar::requerirSesion([2], true);
            header('Content-Type: application/json; charset=utf-8');
            $temIdPub = (int)($_POST["tem_id"] ?? 0);
            $pubVal = (int)($_POST["publicado"] ?? 0);
            if ($temIdPub <= 0) {
                echo json_encode(["ok" => false, "mensaje" => "Seleccione una capacitación válida."]);
                exit();
            }
            $resPub = $tema->cambiar_publicacion_consulta($temIdPub, $pubVal);
            if (!empty($resPub['ok'])) {
                $accionTxt = ($pubVal === 1) ? 'Publicó en Consulta Externa' : 'Ocultó de Consulta Externa';
                Reporte::log('ESTADO', 'Consulta Externa', "{$accionTxt} la capacitación #{$temIdPub}", $temIdPub, ['publicado_consulta' => $pubVal], $pubVal === 1 ? 'success' : 'warning');
            }
            echo json_encode($resPub);
            break;
    }
?>