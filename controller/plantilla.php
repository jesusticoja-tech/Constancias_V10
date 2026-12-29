<?php
    // Evitar que avisos/deprecations de librerías heredadas (PHP 8.2+) ensucien las respuestas JSON
    error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
    ini_set('display_errors', '0');

    require_once("../config/conexion.php");
    $op = isset($_GET["op"]) ? $_GET["op"] : "";
    if (in_array($op, ["mostrar_maestra_por_tipo", "generar_json_impresion"], true)) {
        Conectar::requerirSesionOConsulta();
    } else {
        Conectar::requerirSesion();
    }
    require_once("../models/Plantilla.php");
    require_once("../models/Reporte.php");
    
    $plantilla = new Plantilla();
    $usu_id = isset($_SESSION["usu_id"]) ? $_SESSION["usu_id"] : 0;

    switch($op){

        case "guardaryeditar":
            $bg_anverso = isset($_POST["bg_anverso"]) ? $_POST["bg_anverso"] : "";
            $bg_reverso = isset($_POST["bg_reverso"]) ? $_POST["bg_reverso"] : "";

            if(empty($_POST["plant_id"])){
                $nuevo_id = $plantilla->insert_plantilla(
                    $_POST["tem_id"], 
                    $_POST["plant_nom"], 
                    $_POST["plant_tipo"], 
                    $bg_anverso,
                    $bg_reverso,
                    $_POST["plant_json"], 
                    $usu_id
                );
                echo $nuevo_id;
                Reporte::log('CREAR', 'Plantillas', 'Creó plantilla: ' . ($_POST["plant_nom"] ?? ''), $nuevo_id, ['tipo' => $_POST["plant_tipo"] ?? '']);
            } else {
                $plant_id_actualizado = $plantilla->update_plantilla(
                    $_POST["plant_id"], 
                    $_POST["tem_id"], 
                    $_POST["plant_nom"], 
                    $_POST["plant_tipo"], 
                    $bg_anverso,
                    $bg_reverso,
                    $_POST["plant_json"], 
                    $usu_id
                );
                echo $plant_id_actualizado;
                Reporte::log('EDITAR', 'Plantillas', 'Actualizó plantilla #' . $_POST["plant_id"] . ': ' . ($_POST["plant_nom"] ?? ''), $_POST["plant_id"], ['tipo' => $_POST["plant_tipo"] ?? '']);
            }
            break;

        case "mostrar_por_tema":
            $datos = $plantilla->get_plantilla_x_tem_id($_POST["tem_id"]);
            if(is_array($datos) == true and count($datos) > 0){
                foreach($datos as $row){
                    $output["plant_id"] = $row["plant_id"];
                    $output["plant_nom"] = $row["plant_nom"];
                    $output["plant_tipo"] = $row["plant_tipo"];
                    $output["bg_anverso"] = $row["bg_anverso"];
                    $output["bg_reverso"] = $row["bg_reverso"];
                    $output["plant_json"] = $row["plant_json"];
                }
                echo json_encode($output);
            } else {
                echo "";
            }
            break;

        case "mostrar_maestra_por_tipo":
            $tipo_doc = isset($_POST["tipo_doc"]) ? $_POST["tipo_doc"] : '';
            $datos = $plantilla->get_plantilla_maestra($tipo_doc);
            
            if(is_array($datos) == true and count($datos) > 0){
                $output = array();
                foreach($datos as $row){
                    $output["plant_id"] = $row["plant_id"];
                    $output["plant_nom"] = $row["plant_nom"];
                    $output["plant_tipo"] = $row["plant_tipo"];
                    $output["bg_anverso"] = $row["bg_anverso"];
                    $output["bg_reverso"] = $row["bg_reverso"];
                    $output["plant_json"] = $row["plant_json"];
                }
                echo json_encode($output);
            } else {
                echo "null";
            }
            break;
            
        case "listar":
            $datos=$plantilla->get_plantillas();
            $data= Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["plant_nom"];
                $sub_array[] = $row["tem_nom"];
                $sub_array[] = $row["plant_tipo"];
                $sub_array[] = date("d/m/Y", strtotime($row["fech_crea"]));
                
                $sub_array[] = '<a href="../AdminMntPlantilla/index.php?plant_id='.$row["plant_id"].'" class="btn btn-outline-primary btn-icon"><i class="fa fa-edit"></i></a>';
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["plant_id"].')" id="'.$row["plant_id"].'" class="btn btn-outline-danger btn-icon"><i class="fa fa-trash"></i></button>';
                
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            break;

        case "mostrar":
            $datos=$plantilla->get_plantilla_id($_POST["plant_id"]);
            if(is_array($datos)==true and count($datos)>0){
                echo json_encode($datos);
            }
            break;

        case "eliminar":
            $plantilla->delete_plantilla($_POST["plant_id"]);
            Reporte::log('ELIMINAR', 'Plantillas', 'Eliminó plantilla #' . ($_POST["plant_id"] ?? ''), $_POST["plant_id"] ?? null, null, 'warning');
            break;

        /* =========================================================================================
           GENERAR JSON DE IMPRESIÓN (MÁXIMA COMPATIBILIDAD CON PHP ANTIGUOS)
        ========================================================================================= */
        case "generar_json_impresion":
            ob_start();
            $temd_id = isset($_POST["temd_id"]) ? $_POST["temd_id"] : 0;
            $plant_id = isset($_POST["plant_id"]) ? $_POST["plant_id"] : 0;

            $datos = $plantilla->get_datos_emision_documento($temd_id);
            $plant_data = $plantilla->get_plantilla_id($plant_id);

            // Validar si existen los datos
            if (!$datos || !$plant_data || empty($plant_data['plant_json'])) {
                if (ob_get_length()) ob_clean(); 
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "No se encontraron los datos necesarios."]);
                exit();
            }

            $jsonPlantilla = $plant_data['plant_json'];

            // 1. SANITIZAR VARIABLES 
            $participante = isset($datos['participante']) ? (string)$datos['participante'] : '';
            $rol = isset($datos['rol']) ? (string)$datos['rol'] : 'Asistente';
            $curso = isset($datos['curso']) ? (string)$datos['curso'] : '';
            $depto = isset($datos['depto_organi']) ? (string)$datos['depto_organi'] : 'Unidad de Recursos Humanos';
            $modalidadRaw = isset($datos['modalidad']) ? (string)$datos['modalidad'] : 'Presencial';
            $fechas_brutas = isset($datos['fechas_brutas']) ? (string)$datos['fechas_brutas'] : '';
            $duracionVal = isset($datos['duracion']) ? (string)$datos['duracion'] : 'No definido';

            // A. Formato del Departamento
            $prefijo = (strpos(strtoupper($depto), 'UNIDAD') !== false || strpos(strtoupper($depto), 'DIRECCION') !== false) ? 'la ' : 'el ';
            $deptoFormateado = $prefijo . mb_convert_case($depto, MB_CASE_TITLE, "UTF-8");

            // B. Formato de la Modalidad
            $modalidadFormateada = mb_convert_case($modalidadRaw, MB_CASE_TITLE, "UTF-8");

            // C. Formato Inteligente de Fechas (nunca imprime "Todas las sesiones")
            $meses = ["01"=>"enero", "02"=>"febrero", "03"=>"marzo", "04"=>"abril", "05"=>"mayo", "06"=>"junio", "07"=>"julio", "08"=>"agosto", "09"=>"setiembre", "10"=>"octubre", "11"=>"noviembre", "12"=>"diciembre"];

            if (!function_exists('extraerFechasNormalizadasHSJL')) {
                function extraerFechasNormalizadasHSJL($texto) {
                    $raw = trim((string)$texto);
                    if ($raw === '' || preg_match('/^(todas\s+las\s+sesiones|no\s+definido|sin\s+fecha|---)$/iu', $raw)) {
                        return [];
                    }
                    $encontradas = [];
                    // Capturar DD/MM/YYYY o DD-MM-YYYY
                    if (preg_match_all('/\b(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})\b/', $raw, $m, PREG_SET_ORDER)) {
                        foreach ($m as $hit) {
                            $d = (int)$hit[1];
                            $mo = (int)$hit[2];
                            $y = (int)$hit[3];
                            if (checkdate($mo, $d, $y)) {
                                $iso = sprintf('%04d-%02d-%02d', $y, $mo, $d);
                                $encontradas[$iso] = [
                                    'y' => sprintf('%04d', $y),
                                    'm' => sprintf('%02d', $mo),
                                    'd' => sprintf('%02d', $d)
                                ];
                            }
                        }
                    }
                    // Capturar YYYY-MM-DD o YYYY/MM/DD
                    if (preg_match_all('/\b(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})\b/', $raw, $m2, PREG_SET_ORDER)) {
                        foreach ($m2 as $hit) {
                            $y = (int)$hit[1];
                            $mo = (int)$hit[2];
                            $d = (int)$hit[3];
                            if (checkdate($mo, $d, $y)) {
                                $iso = sprintf('%04d-%02d-%02d', $y, $mo, $d);
                                $encontradas[$iso] = [
                                    'y' => sprintf('%04d', $y),
                                    'm' => sprintf('%02d', $mo),
                                    'd' => sprintf('%02d', $d)
                                ];
                            }
                        }
                    }
                    ksort($encontradas);
                    return array_values($encontradas);
                }
            }

            // Prioridad: 1) sesiones específicas asistidas (pon_ds), 2) sesiones del programa (tem_ds), 3) fecha_inicio / fecha_fin
            $fechasParsed = extraerFechasNormalizadasHSJL($fechas_brutas);
            if (empty($fechasParsed)) {
                $fechasParsed = extraerFechasNormalizadasHSJL($datos['fechas_curso'] ?? '');
            }
            if (empty($fechasParsed)) {
                $fallbackRango = [];
                if (!empty($datos['fecha_inicio']) && $datos['fecha_inicio'] !== '0000-00-00') {
                    $fallbackRango[] = $datos['fecha_inicio'];
                }
                if (!empty($datos['fecha_fin']) && $datos['fecha_fin'] !== '0000-00-00') {
                    $fallbackRango[] = $datos['fecha_fin'];
                }
                if (!empty($fallbackRango)) {
                    $fechasParsed = extraerFechasNormalizadasHSJL(implode(', ', $fallbackRango));
                }
            }

            $totalFechas = count($fechasParsed);
            if ($totalFechas > 0) {
                $pron_dias = ($totalFechas > 1) ? "los días" : "el día";

                // Agrupar por año -> mes manteniendo orden cronológico
                $porAnio = [];
                foreach ($fechasParsed as $fp) {
                    $porAnio[$fp['y']][$fp['m']][] = $fp['d'];
                }

                $bloquesAnio = [];
                foreach ($porAnio as $anioKey => $mesesMap) {
                    $numMesesEnAnio = count($mesesMap);
                    $bloquesMes = [];
                    foreach ($mesesMap as $mesIdx => $diasList) {
                        $nombreMes = $meses[$mesIdx] ?? "enero";
                        if ($numMesesEnAnio === 1) {
                            // Mismo mes y mismo año: "06 de febrero", "06 y 08 de febrero", "06, 08 y 10 de febrero"
                            if (count($diasList) === 1) {
                                $diasTxt = $diasList[0];
                            } else {
                                $ultimoDia = array_pop($diasList);
                                $diasTxt = implode(', ', $diasList) . " y " . $ultimoDia;
                            }
                        } else {
                            // Varios meses en el mismo año: "29, 30 de enero" y "02 de febrero"
                            $diasTxt = implode(', ', $diasList);
                        }
                        $bloquesMes[] = $diasTxt . " de " . $nombreMes;
                    }

                    if (count($bloquesMes) === 1) {
                        $mesesTxt = $bloquesMes[0];
                    } else {
                        $ultimoMes = array_pop($bloquesMes);
                        $mesesTxt = implode(', ', $bloquesMes) . " y " . $ultimoMes;
                    }
                    $bloquesAnio[] = $mesesTxt . " de " . $anioKey;
                }

                if (count($bloquesAnio) === 1) {
                    $f_ejecucion = $bloquesAnio[0];
                } else {
                    $ultimoAnio = array_pop($bloquesAnio);
                    $f_ejecucion = implode(', ', $bloquesAnio) . " y " . $ultimoAnio;
                }
            } else {
                $anioRespaldo = !empty($datos['tem_year']) ? (string)$datos['tem_year'] : date('Y');
                $pron_dias = "en el año";
                $f_ejecucion = $anioRespaldo;
            }

            // D. Formato de la Fecha de Emisión (Hoy)
            $fechaEmision = date('d') . ' de ' . $meses[date('m')] . ' de ' . date('Y');

            // E. Formato Elegante de Horas (COMPATIBLE CON CUALQUIER VERSIÓN PHP)
            $duracionNum = (int)$duracionVal;
            
            if (!function_exists('convertirNumeroTexto')) {
                function convertirNumeroTexto($num) {
                    $unidades = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve', 'veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'];
                    $decenas = ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
                    $centenas = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];

                    $num = (int)$num;
                    if ($num == 0) return 'cero';
                    if ($num == 100) return 'cien';
                    if ($num < 30) return $unidades[$num];
                    
                    $c = floor($num / 100);
                    $resto = $num % 100;
                    $d = floor($resto / 10);
                    $u = $resto % 10;
                    
                    $res = '';
                    if ($c > 0) $res .= $centenas[$c] . ' ';
                    
                    if ($resto > 0 && $resto < 30) {
                        $res .= $unidades[$resto];
                    } else {
                        if ($d > 0) $res .= $decenas[$d];
                        if ($u > 0 && $d > 0) $res .= ' y ' . $unidades[$u];
                        else if ($u > 0) $res .= $unidades[$u];
                    }
                    return trim($res);
                }
            }

            if ($duracionNum > 0) {
                $duracionFormateada = $duracionNum . " (" . convertirNumeroTexto($duracionNum) . ")";
            } else {
                $duracionFormateada = $duracionVal; 
            }

            // 2. ARRAY MAESTRO DE REEMPLAZOS
            $anioCorto = substr((string)($datos['tem_year'] ?? date('Y')), -2);
            $codigoRegistro = "EGCAR\n" . $anioCorto . "-" . str_pad((string)$temd_id, 4, "0", STR_PAD_LEFT);
            $codigoRegistroLinea = "EGCAR-" . $anioCorto . "-" . str_pad((string)$temd_id, 4, "0", STR_PAD_LEFT);
            $auspicio = !empty($datos['auspicio']) ? (string)$datos['auspicio'] : 'Hospital San Juan de Lurigancho';
            $creditos = ($duracionNum >= 16) ? (string)round($duracionNum / 16, 1) : 'No aplica';

            $reemplazos = [
                '{{PARTICIPANTE}}'     => mb_strtoupper($participante, 'UTF-8'), 
                '{{ROL}}'              => ucwords(mb_strtolower($rol, "UTF-8")), 
                '{{CURSO}}'            => mb_strtoupper($curso, 'UTF-8'), 
                '{{DEPTO_ORGANI}}'     => $deptoFormateado,
                '{{ORGANIZADOR}}'      => $deptoFormateado,
                '{{MODALIDAD}}'        => $modalidadFormateada, 
                '{{PRON_DIAS}}'        => $pron_dias, 
                '{{F_EJECUCION}}'      => $f_ejecucion,
                '{{FECHAS_EJECUCION}}' => trim($pron_dias . ' ' . $f_ejecucion),
                '{{DURACION}}'         => $duracionFormateada, 
                '{{FECHA_EMISION}}'    => $fechaEmision,
                '{{REGISTRO}}'         => $codigoRegistro,
                '{{CODIGO_REGISTRO}}'  => $codigoRegistro,
                '{{COD_REGISTRO}}'     => $codigoRegistroLinea,
                '{{AUSPICIO}}'         => $auspicio,
                '{{CREDITOS}}'         => $creditos
            ];

            // 3. REEMPLAZO SEGURO Y PROTEGIDO PARA JSON (Uso de json_encode estándar)
            foreach ($reemplazos as $etiqueta => $valorFinal) {
                $valorEscapado = json_encode((string)$valorFinal);
                // Quitamos las comillas " externas 
                $valorEscapado = substr($valorEscapado, 1, -1);
                $jsonPlantilla = str_replace($etiqueta, $valorEscapado, $jsonPlantilla);
            }

            // 4. GENERAR QR DE VALIDEZ LEGAL Y ADJUNTAR METADATA AL JSON
            $qrDataUrl = null;
            $verifUrl = "";
            $qrLib = __DIR__ . "/phpqrcode/qrlib.php";
            $dniClean = trim((string)($datos['pers_dni'] ?? ''));
            $verifHash = substr(hash('sha256', 'HSJL_VERIF|' . $temd_id . '|' . $dniClean), 0, 16);
            $verifUrl = Conectar::ruta() . "view/Verificar/index.php?id=" . urlencode((string)$temd_id) . "&h=" . urlencode($verifHash);

            if (file_exists($qrLib)) {
                require_once($qrLib);
                if (function_exists('imagecreate')) {
                    ob_start();
                    QRcode::png($verifUrl, null, QR_ECLEVEL_M, 4, 2);
                    $qrPng = ob_get_clean();
                    if ($qrPng) {
                        $qrDataUrl = 'data:image/png;base64,' . base64_encode($qrPng);
                    }
                } else {
                    $matrix = QRcode::text($verifUrl, false, QR_ECLEVEL_M);
                    if (is_array($matrix) && count($matrix) > 0) {
                        $size = count($matrix);
                        $margin = 2;
                        $total = $size + ($margin * 2);
                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $total . '" shape-rendering="crispEdges">';
                        $svg .= '<rect width="100%" height="100%" fill="#ffffff"/>';
                        for ($y = 0; $y < $size; $y++) {
                            $line = $matrix[$y];
                            for ($x = 0; $x < strlen($line); $x++) {
                                if ($line[$x] === '1') {
                                    $svg .= '<rect x="' . ($x + $margin) . '" y="' . ($y + $margin) . '" width="1" height="1" fill="#000000"/>';
                                }
                            }
                        }
                        $svg .= '</svg>';
                        $qrDataUrl = 'data:image/svg+xml;base64,' . base64_encode($svg);
                    }
                }
            }

            $decodedResp = json_decode($jsonPlantilla, true);
            if (is_array($decodedResp)) {
                $decodedResp['qr_data_url'] = $qrDataUrl;
                $decodedResp['qr_verif_url'] = $verifUrl;
                $decodedResp['codigo_registro'] = $codigoRegistroLinea;

                // Adjuntar firmas digitales (Piloto Digital / Firma Perú) registradas para este programa
                $firmasDigitales = [];
                if (!empty($datos['tem_id'])) {
                    try {
                        require_once("../models/FirmaPeru.php");
                        $fpModelDoc = new FirmaPeru();
                        $firmasDigitales = $fpModelDoc->obtener_firmas_digitales_tema((int)$datos['tem_id']);
                    } catch (Throwable $e) {
                        $firmasDigitales = [];
                    }
                }
                $decodedResp['firmas_digitales'] = $firmasDigitales;

                $jsonFinalOut = json_encode($decodedResp);
            } else {
                $jsonFinalOut = $jsonPlantilla;
            }

            // Registrar emisión automáticamente cuando un administrador genera el documento
            if (isset($_SESSION["rol_id"]) && (int)$_SESSION["rol_id"] === 2 && (int)$temd_id > 0) {
                require_once("../models/Consulta.php");
                $consultaEmi = new Consulta();
                $consultaEmi->registrar_emision((int)$temd_id, 'PDF', (string)($plant_data['plant_tipo'] ?? ''), (int)($_SESSION["usu_id"] ?? 0));
            }

            // 5. LIMPIAR BUFFER Y ENVIAR JSON PURO
            if (ob_get_length()) { ob_clean(); }
            header('Content-Type: application/json; charset=utf-8');
            echo $jsonFinalOut;
            exit();

        case "enviar_documento_correo":
            require_once("../models/Mailer.php");
            $temd_id = (int)($_POST["temd_id"] ?? 0);
            $tipo_doc = trim($_POST["tipo_doc"] ?? "Constancia");
            $pdfBase64 = $_POST["pdf_base64"] ?? "";

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');

            if ($temd_id <= 0 || $pdfBase64 === "") {
                echo json_encode(["ok" => false, "mensaje" => "Datos incompletos para enviar el documento."]);
                exit();
            }

            $datos = $plantilla->get_datos_emision_documento($temd_id);
            if (!$datos) {
                echo json_encode(["ok" => false, "mensaje" => "No se encontró el registro del participante."]);
                exit();
            }

            $correo = trim((string)($datos['pers_correo'] ?? ''));
            if ($correo === "") {
                echo json_encode([
                    "ok" => false,
                    "sin_correo" => true,
                    "pers_nom" => $datos['participante'] ?? '',
                    "mensaje" => "El trabajador " . ($datos['participante'] ?? '') . " no cuenta con correo electrónico registrado."
                ]);
                exit();
            }

            if (strpos($pdfBase64, 'base64,') !== false) {
                $pdfBase64 = explode('base64,', $pdfBase64)[1];
            }
            $pdfBinary = base64_decode($pdfBase64);
            if (!$pdfBinary) {
                echo json_encode(["ok" => false, "mensaje" => "No se pudo decodificar el archivo PDF."]);
                exit();
            }

            $mesesMail = ["01"=>"enero", "02"=>"febrero", "03"=>"marzo", "04"=>"abril", "05"=>"mayo", "06"=>"junio", "07"=>"julio", "08"=>"agosto", "09"=>"setiembre", "10"=>"octubre", "11"=>"noviembre", "12"=>"diciembre"];
            $fechaEmisionMail = date('d') . ' de ' . $mesesMail[date('m')] . ' de ' . date('Y');
            $anioCortoMail = substr((string)($datos['tem_year'] ?? date('Y')), -2);
            $codigoRegistroMail = "EGCAR-" . $anioCortoMail . "-" . str_pad((string)$temd_id, 4, "0", STR_PAD_LEFT);
            $dniCleanMail = trim((string)($datos['pers_dni'] ?? ''));
            $verifHashMail = substr(hash('sha256', 'HSJL_VERIF|' . $temd_id . '|' . $dniCleanMail), 0, 16);
            $verifUrlMail = Conectar::ruta() . "view/Verificar/index.php?id=" . urlencode((string)$temd_id) . "&h=" . urlencode($verifHashMail);
            $consultaUrlMail = Conectar::ruta() . "view/Consulta/";

            $asunto = "Entrega Oficial de " . $tipo_doc . " Digital - " . ($datos['curso'] ?? 'Capacitación') . " | Hospital SJL";
            $cuerpoHtml = Mailer::plantillaEntregaDocumento([
                'tipo_doc'        => $tipo_doc,
                'participante'    => $datos['participante'] ?? '',
                'curso'           => $datos['curso'] ?? 'Capacitación Institucional',
                'rol'             => $datos['rol'] ?? 'Asistente',
                'organizador'     => $datos['depto_organi'] ?? 'Unidad de Recursos Humanos',
                'modalidad'       => $datos['modalidad'] ?? 'Presencial',
                'duracion'        => $datos['duracion'] ?? '',
                'codigo_registro' => $codigoRegistroMail,
                'fecha_emision'   => $fechaEmisionMail,
                'verif_url'       => $verifUrlMail,
                'consulta_url'    => $consultaUrlMail,
            ]);
            $nombreArchivo = preg_replace('/[^A-Za-z0-9_-]/', '_', $tipo_doc . "_" . $codigoRegistroMail) . ".pdf";

            $envio = Mailer::enviar($correo, $asunto, $cuerpoHtml, $pdfBinary, $nombreArchivo);
            if ($envio["ok"]) {
                require_once("../models/Consulta.php");
                $consultaEmi = new Consulta();
                $consultaEmi->registrar_emision($temd_id, 'CORREO', $tipo_doc, (int)($_SESSION["usu_id"] ?? 0));
                Reporte::log('CORREO', 'Envío de Documentos', "Envió $tipo_doc a " . $datos['participante'] . " ($correo)", $temd_id);
                echo json_encode(["ok" => true, "correo" => $correo]);
            } else {
                echo json_encode([
                    "ok" => false,
                    "smtp_no_configurado" => !empty($envio["smtp_no_configurado"]),
                    "mensaje" => $envio["error"] ?? "No se pudo enviar el correo."
                ]);
            }
            exit();
            break;
    }
?>