<?php
ob_start();
require_once("../config/conexion.php");
require_once("../config/firmaperu.php");
require_once("../models/FirmaPeru.php");
require_once("../models/Reporte.php");

$fpModel = new FirmaPeru();
$op = $_GET["op"] ?? "";

function responderJsonFp(array $payload, $statusCode = 200) {
    if (ob_get_length()) ob_clean();
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit();
}

function asegurarDirsFirmaPdf() {
    $base = dirname(__DIR__) . '/storage/firmas_pdf';
    foreach ([$base, $base . '/pendientes', $base . '/firmados', $base . '/tmp'] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }
    return $base;
}

function guardarPdfBase64EnDisco($dataUriOrBase64, $destAbsPath) {
    $clean = preg_replace('#^data:application/pdf[^,]*,#i', '', trim((string)$dataUriOrBase64));
    $bin = base64_decode($clean, true);
    if ($bin === false || strlen($bin) < 100 || strncmp($bin, '%PDF-', 5) !== 0) {
        return false;
    }
    return @file_put_contents($destAbsPath, $bin) !== false;
}

function mascararSecretoFp($val) {
    $s = trim((string)$val);
    if ($s === '') return '';
    if (strlen($s) <= 8) return str_repeat('*', strlen($s));
    return substr($s, 0, 4) . str_repeat('*', strlen($s) - 8) . substr($s, -4);
}

/**
 * Detecta el ejecutable 7-Zip (7z / 7za) para empaquetar/desempaquetar lotes .7z de Firma Perú.
 */
function detectarBinario7z() {
    if (!function_exists('exec')) return null;
    $candidatos = [
        '7z',
        '7za',
        '/usr/bin/7z',
        '/usr/bin/7za',
        'C:\\Program Files\\7-Zip\\7z.exe',
        'C:\\Program Files (x86)\\7-Zip\\7z.exe'
    ];
    foreach ($candidatos as $bin) {
        if (strpos($bin, DIRECTORY_SEPARATOR) !== false || strpos($bin, ':') !== false) {
            if (file_exists($bin)) return $bin;
        } else {
            $out = [];
            $code = 1;
            @exec(escapeshellcmd($bin) . ' --help 2>&1', $out, $code);
            if ($code === 0) return $bin;
        }
    }
    return null;
}

function validarAccesoJefeASolicitud(array $sol) {
    $rolId = (int)($_SESSION["rol_id"] ?? 1);
    if ($rolId === 2) return true;
    $usuId = (int)($_SESSION["usu_id"] ?? 0);
    $orgId = isset($_SESSION["org_id"]) && $_SESSION["org_id"] !== '' ? (int)$_SESSION["org_id"] : null;
    return (!empty($sol['jefe_usu_id']) && (int)$sol['jefe_usu_id'] === $usuId)
        || (empty($sol['jefe_usu_id']) && $orgId !== null && (int)$sol['org_id'] === $orgId);
}

function limpiarDirectorioRecursivo($dir) {
    if (!is_dir($dir)) return;
    $items = @scandir($dir);
    if (!is_array($items)) return;
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $p = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($p)) {
            limpiarDirectorioRecursivo($p);
        } else {
            @unlink($p);
        }
    }
    @rmdir($dir);
}

try {
    switch ($op) {

        /* =====================================================================
           1. CONFIGURACIÓN DE FIRMA PERÚ (SOLO ADMINISTRADOR rol_id = 2)
           ===================================================================== */
        case "obtener_config":
            Conectar::requerirSesion([2], true);
            $cfg = FirmaPeruConfig::get();
            responderJsonFp([
                "ok" => true,
                "configurado" => FirmaPeruConfig::estaConfigurado(),
                "tiene_fw_json" => file_exists(FirmaPeruConfig::rutaFwJson()),
                "tiene_7z" => detectarBinario7z() !== null,
                "data" => [
                    "enabled"          => !empty($cfg['enabled']),
                    "client_id"        => $cfg['client_id'],
                    "client_id_mask"   => mascararSecretoFp($cfg['client_id']),
                    "has_client_secret"=> trim((string)$cfg['client_secret']) !== '',
                    "token_url"        => $cfg['token_url'],
                    "local_port"       => (int)$cfg['local_port'],
                    "signature_level"  => $cfg['signature_level'],
                    "signature_style"  => (int)$cfg['signature_style'],
                    "theme"            => $cfg['theme'],
                    "stamp_image_url"  => FirmaPeruConfig::obtenerUrlSello(Conectar::ruta()),
                    "contact_info"     => $cfg['contact_info'],
                    "location"         => $cfg['location'],
                    "default_reason"   => $cfg['default_reason'],
                    "tsa_url"          => $cfg['tsa_url'],
                    "tsa_user"         => $cfg['tsa_user'],
                    "has_tsa_pass"     => trim((string)$cfg['tsa_pass']) !== '',
                    "pos_x_jefe"       => (int)$cfg['pos_x_jefe'],
                    "pos_y_jefe"       => (int)$cfg['pos_y_jefe'],
                    "pos_x_director"   => (int)$cfg['pos_x_director'],
                    "pos_y_director"   => (int)$cfg['pos_y_director'],
                    "visible_position" => !empty($cfg['visible_position'])
                ]
            ]);
            break;

        case "guardar_config":
            Conectar::requerirSesion([2], true);
            $ok = FirmaPeruConfig::guardar($_POST);
            if ($ok) {
                Reporte::log('EDITAR', 'Firma Perú', 'Actualizó configuración de integración Firma Perú (DNIe / PAdES)', null, null, 'info');
            }
            responderJsonFp([
                "ok" => $ok,
                "configurado" => FirmaPeruConfig::estaConfigurado(),
                "mensaje" => $ok ? "Configuración de Firma Perú guardada correctamente." : "No se pudo escribir el archivo de configuración."
            ]);
            break;

        case "importar_fw_json":
            Conectar::requerirSesion([2], true);
            if (empty($_FILES['fw_json']) || $_FILES['fw_json']['error'] !== UPLOAD_ERR_OK) {
                responderJsonFp(["ok" => false, "mensaje" => "Seleccione el archivo fwAuthorization.json emitido por PCM."]);
            }
            $raw = @file_get_contents($_FILES['fw_json']['tmp_name']);
            $res = FirmaPeruConfig::importarFwAuthorizationJson((string)$raw);
            if (!empty($res['ok'])) {
                Reporte::log('CONFIG', 'Firma Perú', 'Importó credenciales oficiales fwAuthorization.json de PCM', null, null, 'success');
            }
            $res['configurado'] = FirmaPeruConfig::estaConfigurado();
            responderJsonFp($res);
            break;

        case "subir_sello":
            Conectar::requerirSesion([2], true);
            if (empty($_FILES['sello_png']) || $_FILES['sello_png']['error'] !== UPLOAD_ERR_OK) {
                responderJsonFp(["ok" => false, "mensaje" => "Seleccione una imagen PNG del sello institucional."]);
            }
            $mime = @mime_content_type($_FILES['sello_png']['tmp_name']);
            if ($mime !== 'image/png') {
                responderJsonFp(["ok" => false, "mensaje" => "Firma Perú exige el sello gráfico en formato PNG."]);
            }
            $rel = 'public/img/sello_firmaperu_hsjl.png';
            $dest = dirname(__DIR__) . '/' . $rel;
            if (!move_uploaded_file($_FILES['sello_png']['tmp_name'], $dest)) {
                responderJsonFp(["ok" => false, "mensaje" => "No se pudo guardar la imagen del sello en el servidor."]);
            }
            FirmaPeruConfig::guardar(['stamp_image' => $rel]);
            responderJsonFp([
                "ok" => true,
                "mensaje" => "Sello gráfico PNG actualizado correctamente.",
                "stamp_image_url" => FirmaPeruConfig::obtenerUrlSello(Conectar::ruta()) . '?v=' . time()
            ]);
            break;

        case "probar_conexion":
            Conectar::requerirSesion([2], true);
            $test = FirmaPeruConfig::solicitarJwtPcm();
            if (!empty($test['ok'])) {
                responderJsonFp([
                    "ok" => true,
                    "mensaje" => "Conexión exitosa con PCM Firma Perú. Token JWT emitido correctamente."
                ]);
            }
            responderJsonFp([
                "ok" => false,
                "mensaje" => $test['error'] ?? "No se pudo autenticar con PCM."
            ]);
            break;

        /* =====================================================================
           2. ESTADO, LISTADO DE PARTICIPANTES DEL LOTE Y FIRMA EN LOTE (rol 2/3)
           ===================================================================== */
        case "estado_integracion":
            Conectar::requerirSesion([2, 3], true);
            $cfg = FirmaPeruConfig::get();
            $tiene7z = detectarBinario7z() !== null;
            responderJsonFp([
                "ok" => true,
                "configurado" => FirmaPeruConfig::estaConfigurado(),
                "tiene_7z" => $tiene7z,
                "modo_lote" => $tiene7z ? "7z" : "consolidado",
                "local_port" => (int)$cfg['local_port'],
                "default_reason" => $cfg['default_reason'],
                "pos_x_jefe" => (int)$cfg['pos_x_jefe'],
                "pos_y_jefe" => (int)$cfg['pos_y_jefe'],
                "pos_x_director" => (int)$cfg['pos_x_director'],
                "pos_y_director" => (int)$cfg['pos_y_director'],
                "stamp_image_url" => FirmaPeruConfig::obtenerUrlSello(Conectar::ruta())
            ]);
            break;

        case "listar_participantes_solicitud":
            Conectar::requerirSesion([2, 3], true);
            $sol_id = (int)($_POST["sol_id"] ?? $_GET["sol_id"] ?? 0);
            if ($sol_id <= 0) {
                responderJsonFp(["ok" => false, "mensaje" => "Solicitud inválida."]);
            }
            $sol = $fpModel->obtener_solicitud($sol_id);
            if (!$sol) {
                responderJsonFp(["ok" => false, "mensaje" => "No se encontró la solicitud de firma."]);
            }
            if (!validarAccesoJefeASolicitud($sol)) {
                responderJsonFp(["ok" => false, "mensaje" => "No tiene permiso para acceder a esta solicitud."], 403);
            }

            $participantes = $fpModel->listar_participantes_por_tema((int)$sol['tem_id']);
            $tiene7z = detectarBinario7z() !== null;

            responderJsonFp([
                "ok" => true,
                "solicitud" => [
                    "sol_id" => (int)$sol['sol_id'],
                    "tem_id" => (int)$sol['tem_id'],
                    "tem_nom" => $sol['tem_nom'],
                    "tipo_doc" => $sol['tipo_doc'],
                    "departamento_nom" => $sol['departamento_nom'],
                    "estado" => $sol['estado'],
                    "observacion" => $sol['observacion']
                ],
                "modo_lote" => $tiene7z ? "7z" : "consolidado",
                "total" => count($participantes),
                "participantes" => $participantes
            ]);
            break;

        /**
         * Sube un PDF individual de participante a la carpeta temporal del lote (evita límites de post_max_size).
         */
        case "subir_pdf_lote":
            Conectar::requerirSesion([2, 3], true);
            $sol_id = (int)($_POST["sol_id"] ?? 0);
            $temd_id = (int)($_POST["temd_id"] ?? 0);
            $batch_id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST["batch_id"] ?? ''));
            $pdfBase64 = $_POST["pdf_base64"] ?? "";

            if ($sol_id <= 0 || $temd_id <= 0 || $batch_id === '') {
                responderJsonFp(["ok" => false, "mensaje" => "Parámetros de lote incompletos."]);
            }
            $sol = $fpModel->obtener_solicitud($sol_id);
            if (!$sol || !validarAccesoJefeASolicitud($sol)) {
                responderJsonFp(["ok" => false, "mensaje" => "Solicitud no autorizada."], 403);
            }

            $baseDir = asegurarDirsFirmaPdf();
            $loteDir = $baseDir . '/tmp/lote_' . $sol_id . '_' . $batch_id;
            if (!is_dir($loteDir)) {
                @mkdir($loteDir, 0775, true);
            }

            $destAbs = $loteDir . '/constancia_' . $temd_id . '.pdf';

            // Si este participante ya tiene un PDF firmado previamente (co-firma incremental PAdES),
            // reutilizamos ese PDF firmado para sumar la nueva firma sin invalidar la anterior.
            $prevDoc = $fpModel->obtener_ultimo_pdf_firmado_tema((int)$sol['tem_id'], $temd_id);
            $rootDir = dirname(__DIR__);
            if ($prevDoc && !empty($prevDoc['temd_id']) && (int)$prevDoc['temd_id'] === $temd_id
                && !empty($prevDoc['ruta_pdf']) && file_exists($rootDir . '/' . $prevDoc['ruta_pdf'])) {
                if (@copy($rootDir . '/' . $prevDoc['ruta_pdf'], $destAbs)) {
                    responderJsonFp(["ok" => true, "temd_id" => $temd_id, "cofirma" => true]);
                }
            }

            if (!guardarPdfBase64EnDisco($pdfBase64, $destAbs)) {
                responderJsonFp(["ok" => false, "mensaje" => "El PDF generado para el participante #{$temd_id} no es válido."]);
            }

            responderJsonFp(["ok" => true, "temd_id" => $temd_id, "cofirma" => false]);
            break;

        /**
         * Inicia la firma en lote de TODOS los participantes con una sola operación en Firma Perú (DNIe).
         * - Modo '7z': comprime todos los PDFs subidos en un .7z y activa bachtOperation = true.
         * - Modo 'consolidado': firma el PDF consolidado multipágina con todos los participantes.
         */
        case "preparar_y_iniciar_lote":
        case "preparar_y_iniciar":
            Conectar::requerirSesion([2, 3], true);
            $cfg = FirmaPeruConfig::get();

            if (!FirmaPeruConfig::estaConfigurado()) {
                responderJsonFp([
                    "ok" => false,
                    "falta_json" => true,
                    "mensaje" => "Firma Perú aún no tiene cargado el archivo fwAuthorization.json de la PCM. Solicite al Administrador cargarlo en Configuración Institucional → Firma Perú (DNIe)."
                ]);
            }

            $sol_id = (int)($_POST["sol_id"] ?? 0);
            $modo = trim((string)($_POST["modo"] ?? "consolidado")); // 7z | consolidado
            $batch_id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST["batch_id"] ?? ''));
            $temdIdsRaw = $_POST["temd_ids"] ?? "[]";
            $temdIds = is_string($temdIdsRaw) ? json_decode($temdIdsRaw, true) : $temdIdsRaw;
            if (!is_array($temdIds)) $temdIds = [];
            $temd_id_single = (int)($_POST["temd_id"] ?? 0);
            if (empty($temdIds) && $temd_id_single > 0) $temdIds = [$temd_id_single];

            $pdfBase64 = $_POST["pdf_base64"] ?? "";
            $cargo = trim((string)($_POST["cargo"] ?? ""));
            $motivo = trim((string)($_POST["motivo"] ?? $cfg['default_reason']));
            $ubicacionFirma = trim((string)($_POST["ubicacion_firma"] ?? "JEFE")); // JEFE | DIRECTOR | CUSTOM
            $pagina = max(1, (int)($_POST["pagina"] ?? 1));

            if ($sol_id <= 0) {
                responderJsonFp(["ok" => false, "mensaje" => "Solicitud de firma inválida."]);
            }

            $sol = $fpModel->obtener_solicitud($sol_id);
            if (!$sol) {
                responderJsonFp(["ok" => false, "mensaje" => "No se encontró la solicitud de firma."]);
            }
            if (!validarAccesoJefeASolicitud($sol)) {
                responderJsonFp(["ok" => false, "mensaje" => "Esta solicitud no corresponde a su cuenta de Jefatura."], 403);
            }

            // Si no llegaron temd_ids explícitos, cargar TODOS los participantes del curso
            if (empty($temdIds)) {
                $parts = $fpModel->listar_participantes_por_tema((int)$sol['tem_id']);
                foreach ($parts as $p) {
                    $temdIds[] = (int)$p['temd_id'];
                }
            }
            $temdIds = array_values(array_unique(array_filter(array_map('intval', $temdIds), function($v) { return $v > 0; })));
            if (empty($temdIds)) {
                responderJsonFp(["ok" => false, "mensaje" => "Esta capacitación no cuenta con participantes registrados para firmar."]);
            }

            $usuId = (int)$_SESSION["usu_id"];
            $usuNom = trim((string)($_SESSION["usu_nom"] ?? "Jefatura"));

            if ($cargo === "") {
                $cargo = !empty($sol['departamento_nom']) ? ("Jefe(a) - " . $sol['departamento_nom']) : "Jefe(a)";
            }

            if ($ubicacionFirma === "DIRECTOR") {
                $posX = (int)$cfg['pos_x_director'];
                $posY = (int)$cfg['pos_y_director'];
            } elseif ($ubicacionFirma === "CUSTOM") {
                $posX = (int)($_POST["pos_x"] ?? $cfg['pos_x_jefe']);
                $posY = (int)($_POST["pos_y"] ?? $cfg['pos_y_jefe']);
            } else {
                $posX = (int)$cfg['pos_x_jefe'];
                $posY = (int)$cfg['pos_y_jefe'];
            }

            $baseDir = asegurarDirsFirmaPdf();
            $rootDir = dirname(__DIR__);
            $rutaOrigenRel = '';
            $extension = 'pdf';

            $bin7z = detectarBinario7z();
            if ($modo === '7z' && $bin7z !== null && $batch_id !== '') {
                $loteDir = $baseDir . '/tmp/lote_' . $sol_id . '_' . $batch_id;
                $pdfsEnLote = is_dir($loteDir) ? glob($loteDir . '/constancia_*.pdf') : [];
                if (empty($pdfsEnLote)) {
                    responderJsonFp(["ok" => false, "mensaje" => "No se encontraron los documentos del lote para empaquetar."]);
                }

                $nombre7z = 'lote_sol_' . $sol_id . '_tema_' . (int)$sol['tem_id'] . '_' . date('Ymd_His') . '.7z';
                $rutaOrigenRel = 'storage/firmas_pdf/pendientes/' . $nombre7z;
                $dest7zAbs = $rootDir . '/' . $rutaOrigenRel;

                // Comprimir todos los PDFs en un único archivo .7z (raíz plana sin subcarpetas)
                $cmd = escapeshellarg($bin7z) . ' a -t7z -y ' . escapeshellarg($dest7zAbs) . ' ' . escapeshellarg($loteDir . DIRECTORY_SEPARATOR . '*.pdf') . ' 2>&1';
                $out = [];
                $code = 1;
                @exec($cmd, $out, $code);
                limpiarDirectorioRecursivo($loteDir);

                if ($code !== 0 || !file_exists($dest7zAbs)) {
                    responderJsonFp(["ok" => false, "mensaje" => "No se pudo empaquetar el lote .7z: " . implode(' ', $out)]);
                }

                $extension = '7z';
                $fpModel->guardar_pdf_origen_solicitud($sol_id, $rutaOrigenRel);
            } else {
                // Modo PDF Consolidado (1 solo PDF multipágina con todos los participantes)
                // Si ya existe un PDF consolidado firmado para co-firma incremental, lo reutilizamos
                $prevFirmado = $fpModel->obtener_ultimo_pdf_firmado_tema((int)$sol['tem_id'], null);
                if ($prevFirmado && !empty($prevFirmado['ruta_pdf']) && file_exists($rootDir . '/' . $prevFirmado['ruta_pdf']) && trim((string)$pdfBase64) === '') {
                    $rutaOrigenRel = $prevFirmado['ruta_pdf'];
                } else {
                    if (trim((string)$pdfBase64) === '') {
                        responderJsonFp(["ok" => false, "mensaje" => "No se recibió el PDF consolidado del lote para firmar."]);
                    }
                    $nombreArchivo = 'lote_sol_' . $sol_id . '_tema_' . (int)$sol['tem_id'] . '_' . date('Ymd_His') . '.pdf';
                    $rutaOrigenRel = 'storage/firmas_pdf/pendientes/' . $nombreArchivo;
                    if (!guardarPdfBase64EnDisco($pdfBase64, $rootDir . '/' . $rutaOrigenRel)) {
                        responderJsonFp(["ok" => false, "mensaje" => "El archivo PDF del lote no es válido."]);
                    }
                    $fpModel->guardar_pdf_origen_solicitud($sol_id, $rutaOrigenRel);
                }
                $extension = 'pdf';
            }

            $paramToken = $fpModel->crear_sesion_firma(
                $sol_id,
                (int)$sol['tem_id'],
                $temdIds[0],
                $usuId,
                $usuNom,
                $cargo,
                $motivo,
                $rutaOrigenRel,
                $posX,
                $posY,
                $pagina,
                $extension,
                $temdIds
            );

            $baseUrl = rtrim(Conectar::ruta(), '/');
            $paramObj = [
                "param_url"          => $baseUrl . "/controller/firmaperu.php?op=parametros",
                "param_token"        => $paramToken,
                "document_extension" => $extension
            ];

            responderJsonFp([
                "ok"           => true,
                "port"         => (int)$cfg['local_port'],
                "extension"    => $extension,
                "total_docs"   => count($temdIds),
                "param_base64" => base64_encode(json_encode($paramObj, JSON_UNESCAPED_SLASHES)),
                "param_token"  => $paramToken
            ]);
            break;

        /* =====================================================================
           2B. FIRMA DIGITAL EN LOTE - PRUEBA PILOTO (FORMATO MINSA / HSJL)
           ===================================================================== */
        case "firmar_piloto_lote":
            Conectar::requerirSesion([2, 3], true);
            $sol_id = (int)($_POST["sol_id"] ?? 0);
            $cargo = trim((string)($_POST["cargo"] ?? ""));
            $motivo = trim((string)($_POST["motivo"] ?? "Soy el autor del documento"));
            $ubicacion = trim((string)($_POST["ubicacion_firma"] ?? "JEFE"));

            if ($sol_id <= 0) {
                responderJsonFp(["ok" => false, "mensaje" => "Solicitud de firma inválida."]);
            }
            $sol = $fpModel->obtener_solicitud($sol_id);
            if (!$sol) {
                responderJsonFp(["ok" => false, "mensaje" => "No se encontró la solicitud de firma."]);
            }
            if (!validarAccesoJefeASolicitud($sol)) {
                responderJsonFp(["ok" => false, "mensaje" => "Esta solicitud no corresponde a su cuenta de Jefatura."], 403);
            }

            $usuId = (int)$_SESSION["usu_id"];
            $usuNom = trim((string)($_SESSION["usu_nom"] ?? "Jefatura"));
            if ($cargo === "") {
                $cargo = !empty($sol['departamento_nom']) ? ("Jefe(a) - " . $sol['departamento_nom']) : "Jefe(a)";
            }

            $resPiloto = $fpModel->registrar_firma_piloto_lote($sol_id, $usuId, $usuNom, $cargo, $motivo, $ubicacion);
            if (!empty($resPiloto['ok'])) {
                Reporte::log(
                    'FIRMADO',
                    'Firma Digital (Piloto)',
                    "Lote de " . (int)$resPiloto['total_participantes'] . " documento(s) de Solicitud #{$sol_id} firmado en Prueba Piloto por {$usuNom}",
                    $sol_id,
                    ['ubicacion' => $resPiloto['ubicacion'], 'cargo' => $cargo, 'total' => $resPiloto['total_participantes']],
                    'success'
                );
            }
            responderJsonFp($resPiloto);
            break;

        /* =====================================================================
           3. ENDPOINTS INVOCADOS DIRECTAMENTE POR FIRMA PERÚ DESKTOP (POR TOKEN)
              (El cliente local de PCM no envía cookies de sesión PHP)
           ===================================================================== */
        case "parametros":
            $token = trim((string)($_POST["param_token"] ?? $_GET["param_token"] ?? ""));
            if ($token === "") {
                if (ob_get_length()) ob_clean();
                http_response_code(400);
                echo "param_token faltante";
                exit();
            }

            $ses = $fpModel->obtener_sesion_valida($token);
            if (!$ses) {
                if (ob_get_length()) ob_clean();
                http_response_code(403);
                echo "Sesión de firma inválida o expirada";
                exit();
            }

            $jwtRes = FirmaPeruConfig::solicitarJwtPcm();
            if (empty($jwtRes['ok'])) {
                if (ob_get_length()) ob_clean();
                http_response_code(502);
                echo $jwtRes['error'] ?? "No se pudo obtener token JWT de PCM";
                exit();
            }

            $cfg = FirmaPeruConfig::get();
            $baseUrl = rtrim(Conectar::ruta(), '/');
            $fpModel->marcar_parametros_enviados((int)$ses['ses_id']);
            $esLote7z = (strtolower((string)$ses['extension']) === '7z');

            // Esquema oficial fwParams de PCM Firma Perú
            $paramsFirmaPeru = [
                "signatureFormat"        => "PAdES",
                "signatureLevel"         => $cfg['signature_level'],
                "signaturePackaging"     => "enveloped",
                "documentToSign"         => $baseUrl . "/controller/firmaperu.php?op=descargar&token=" . urlencode($token),
                "certificateFilter"      => ".*",
                "webTsa"                 => (string)$cfg['tsa_url'],
                "userTsa"                => (string)$cfg['tsa_user'],
                "passwordTsa"            => (string)$cfg['tsa_pass'],
                "theme"                  => (string)$cfg['theme'],
                "visiblePosition"        => (bool)$cfg['visible_position'],
                "contactInfo"            => (string)$cfg['contact_info'],
                "signatureReason"        => (string)$ses['motivo'],
                "bachtOperation"         => $esLote7z,
                "oneByOne"               => true,
                "signatureStyle"         => (int)$cfg['signature_style'],
                "imageToStamp"           => FirmaPeruConfig::obtenerUrlSello($baseUrl),
                "stampTextSize"          => (int)$cfg['stamp_text_size'],
                "stampWordWrap"          => (int)$cfg['stamp_word_wrap'],
                "role"                   => (string)$ses['cargo'],
                "stampPage"              => (int)$ses['pagina'],
                "positionx"              => (string)(int)$ses['pos_x'],
                "positiony"              => (string)(int)$ses['pos_y'],
                "uploadDocumentSigned"   => $baseUrl . "/controller/firmaperu.php?op=subir&token=" . urlencode($token),
                "certificationSignature" => false,
                "token"                  => $jwtRes['token']
            ];

            if (ob_get_length()) ob_clean();
            header('Content-Type: text/plain; charset=utf-8');
            echo base64_encode(json_encode($paramsFirmaPeru, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            exit();

        case "descargar":
            $token = trim((string)($_GET["token"] ?? ""));
            $ses = $fpModel->obtener_sesion_valida($token);
            if (!$ses) {
                if (ob_get_length()) ob_clean();
                http_response_code(403);
                echo "Token inválido o expirado";
                exit();
            }

            $absPath = dirname(__DIR__) . '/' . ltrim($ses['archivo_origen'], '/');
            if (!file_exists($absPath)) {
                if (ob_get_length()) ob_clean();
                http_response_code(404);
                echo "Documento origen no encontrado";
                exit();
            }

            $es7z = (strtolower((string)$ses['extension']) === '7z');
            $mime = $es7z ? 'application/x-7z-compressed' : 'application/pdf';
            $fname = ($es7z ? 'lote_documentos_' : 'documento_') . (int)$ses['sol_id'] . ($es7z ? '.7z' : '.pdf');

            if (ob_get_length()) ob_clean();
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . $fname . '"');
            header('Content-Length: ' . filesize($absPath));
            readfile($absPath);
            exit();

        case "subir":
            $token = trim((string)($_GET["token"] ?? $_POST["token"] ?? ""));
            $ses = $fpModel->obtener_sesion_valida($token);
            if (!$ses) {
                responderJsonFp(["ok" => false, "error" => "Token inválido o expirado."], 403);
            }

            // Firma Perú sube el archivo firmado en $_FILES['signed_file']
            $fileField = null;
            foreach (['signed_file', 'file', 'documento'] as $k) {
                if (!empty($_FILES[$k]) && $_FILES[$k]['error'] === UPLOAD_ERR_OK) {
                    $fileField = $_FILES[$k];
                    break;
                }
            }
            if (!$fileField) {
                responderJsonFp(["ok" => false, "error" => "No se recibió el archivo signed_file."], 400);
            }

            $tmp = $fileField['tmp_name'];
            $baseDir = asegurarDirsFirmaPdf();
            $rootDir = dirname(__DIR__);
            $es7z = (strtolower((string)$ses['extension']) === '7z');

            if ($es7z) {
                $bin7z = detectarBinario7z();
                if ($bin7z === null) {
                    responderJsonFp(["ok" => false, "error" => "No se encontró el binario 7z para desempaquetar el lote firmado."], 500);
                }

                $ts = date('Ymd_His');
                $dest7zAbs = $baseDir . '/firmados/lote_firmado_sol_' . (int)$ses['sol_id'] . '_' . $ts . '.7z';
                if (!move_uploaded_file($tmp, $dest7zAbs)) {
                    responderJsonFp(["ok" => false, "error" => "No se pudo almacenar el lote .7z firmado."], 500);
                }

                $extractDir = $baseDir . '/tmp/extract_sol_' . (int)$ses['sol_id'] . '_' . $ts;
                @mkdir($extractDir, 0775, true);
                $cmd = escapeshellarg($bin7z) . ' e -y ' . escapeshellarg($dest7zAbs) . ' -o' . escapeshellarg($extractDir) . ' 2>&1';
                $out = [];
                $code = 1;
                @exec($cmd, $out, $code);

                if ($code !== 0) {
                    limpiarDirectorioRecursivo($extractDir);
                    responderJsonFp(["ok" => false, "error" => "Error al extraer el lote .7z firmado."], 500);
                }

                $archivosPorTemd = [];
                $primeraRutaRel = '';
                $pdfsExtraidos = glob($extractDir . '/*.pdf') ?: [];

                foreach ($pdfsExtraidos as $pdfAbs) {
                    $head = @file_get_contents($pdfAbs, false, null, 0, 8);
                    if ($head === false || strncmp($head, '%PDF-', 5) !== 0) continue;

                    $baseName = basename($pdfAbs);
                    $temdId = 0;
                    if (preg_match('/constancia_(\d+)/i', $baseName, $m)) {
                        $temdId = (int)$m[1];
                    }
                    $finalName = 'firmado_sol_' . (int)$ses['sol_id'] . '_temd_' . $temdId . '_' . $ts . '.pdf';
                    $finalRel = 'storage/firmas_pdf/firmados/' . $finalName;
                    $finalAbs = $rootDir . '/' . $finalRel;
                    if (@rename($pdfAbs, $finalAbs)) {
                        $sha = hash_file('sha256', $finalAbs);
                        if ($temdId > 0) {
                            $archivosPorTemd[$temdId] = ['ruta' => $finalRel, 'sha256' => $sha];
                        }
                        if ($primeraRutaRel === '') {
                            $primeraRutaRel = $finalRel;
                        }
                    }
                }
                limpiarDirectorioRecursivo($extractDir);

                if (empty($archivosPorTemd)) {
                    responderJsonFp(["ok" => false, "error" => "No se encontraron PDFs firmados válidos dentro del lote .7z."], 400);
                }

                $shaLote = hash_file('sha256', $dest7zAbs);
                $totalFirmados = $fpModel->registrar_lote_firmado($ses, $archivosPorTemd, $primeraRutaRel, $shaLote, 'Lote .7z individual');

                Reporte::log(
                    'FIRMADO',
                    'Firma Perú (DNIe)',
                    "Lote de {$totalFirmados} documento(s) de Solicitud #" . (int)$ses['sol_id'] . " firmado con Firma Perú (.7z) por " . $ses['usu_nom'],
                    (int)$ses['sol_id'],
                    ['sha256' => $shaLote, 'cargo' => $ses['cargo'], 'total_firmados' => $totalFirmados],
                    'success'
                );

                responderJsonFp([
                    "ok" => true,
                    "status" => "success",
                    "total_firmados" => $totalFirmados,
                    "sha256" => $shaLote
                ]);
            }

            // Modo PDF individual / consolidado multipágina
            $head = @file_get_contents($tmp, false, null, 0, 8);
            if ($head === false || strncmp($head, '%PDF-', 5) !== 0) {
                responderJsonFp(["ok" => false, "error" => "El archivo recibido no es un PDF válido."], 400);
            }

            $nombreDest = 'firmado_sol_' . (int)$ses['sol_id'] . '_tema_' . (int)$ses['tem_id'] . '_' . date('Ymd_His') . '.pdf';
            $rutaDestRel = 'storage/firmas_pdf/firmados/' . $nombreDest;
            $rutaDestAbs = $rootDir . '/' . $rutaDestRel;

            if (!move_uploaded_file($tmp, $rutaDestAbs)) {
                responderJsonFp(["ok" => false, "error" => "No se pudo almacenar el PDF firmado."], 500);
            }

            $sha256 = hash_file('sha256', $rutaDestAbs);
            $totalFirmados = $fpModel->registrar_pdf_firmado($ses, $rutaDestRel, $sha256);

            Reporte::log(
                'FIRMADO',
                'Firma Perú (DNIe)',
                "Lote de {$totalFirmados} documento(s) de Solicitud #" . (int)$ses['sol_id'] . " firmado con Firma Perú (PAdES) por " . $ses['usu_nom'],
                (int)$ses['sol_id'],
                ['sha256' => $sha256, 'cargo' => $ses['cargo'], 'total_firmados' => $totalFirmados],
                'success'
            );

            responderJsonFp([
                "ok" => true,
                "status" => "success",
                "total_firmados" => $totalFirmados,
                "sha256" => $sha256
            ]);
            break;

        /* =====================================================================
           4. VERIFICAR Y DESCARGAR PDF FIRMADO OFICIAL (SIN ALTERAR BYTES)
           ===================================================================== */
        case "verificar_firmado_temd":
            $temd_id = (int)($_POST["temd_id"] ?? $_GET["temd_id"] ?? 0);
            if ($temd_id <= 0) responderJsonFp(["ok" => true, "tiene_firmado" => false]);

            $con = Conectar::getPdo();
            $fpModel->ensureSchema($con);
            $stmt = $con->prepare("SELECT docf_id, ruta_pdf, sha256_hash, firmantes_count, ultimo_firmante, fech_firma
                                   FROM tm_documento_firmado
                                   WHERE temd_id = ? AND est = 1
                                   ORDER BY docf_id DESC LIMIT 1");
            $stmt->bindValue(1, $temd_id, PDO::PARAM_INT);
            $stmt->execute();
            $doc = $stmt->fetch(PDO::FETCH_ASSOC);

            $existe = $doc && file_exists(dirname(__DIR__) . '/' . ltrim($doc['ruta_pdf'], '/'));
            responderJsonFp([
                "ok" => true,
                "tiene_firmado" => $existe,
                "url" => $existe ? (rtrim(Conectar::ruta(), '/') . "/controller/firmaperu.php?op=descargar_firmado&temd_id=" . $temd_id) : null,
                "firmantes" => $existe ? (int)$doc['firmantes_count'] : 0,
                "sha256" => $existe ? $doc['sha256_hash'] : null
            ]);
            break;

        case "descargar_firmado":
            $sol_id = (int)($_GET["sol_id"] ?? 0);
            $temd_id = (int)($_GET["temd_id"] ?? 0);

            $tieneSesionAdminOJefe = isset($_SESSION["usu_id"]) && in_array((int)($_SESSION["rol_id"] ?? 0), [2, 3], true);
            $tieneSesionUsuario = isset($_SESSION["usu_id"]);
            $persAutorizadoConsulta = isset($_SESSION["consulta_autorizada_pers_id"]) ? (int)$_SESSION["consulta_autorizada_pers_id"] : 0;

            if (!$tieneSesionUsuario && $persAutorizadoConsulta <= 0) {
                if (ob_get_length()) ob_clean();
                http_response_code(401);
                echo "Acceso no autorizado.";
                exit();
            }

            $rutaRel = '';
            $nombreOut = 'Documento_Firmado_HSJL.pdf';

            if ($sol_id > 0 && $tieneSesionAdminOJefe) {
                $sol = $fpModel->obtener_solicitud($sol_id);
                if ($sol && !empty($sol['pdf_firmado_path'])) {
                    $rutaRel = $sol['pdf_firmado_path'];
                    $nombreOut = 'Constancia_Firmada_Sol_' . $sol_id . '.pdf';
                }
            } elseif ($temd_id > 0) {
                $con = Conectar::getPdo();
                $fpModel->ensureSchema($con);

                // Validar titularidad si viene desde Consulta Pública
                if (!$tieneSesionAdminOJefe && $persAutorizadoConsulta > 0) {
                    $stOwn = $con->prepare("SELECT pers_id FROM td_tema_personal WHERE temd_id = ? LIMIT 1");
                    $stOwn->bindValue(1, $temd_id, PDO::PARAM_INT);
                    $stOwn->execute();
                    if ((int)$stOwn->fetchColumn() !== $persAutorizadoConsulta) {
                        if (ob_get_length()) ob_clean();
                        http_response_code(403);
                        echo "No autorizado para descargar este documento.";
                        exit();
                    }
                }

                $stDoc = $con->prepare("SELECT ruta_pdf FROM tm_documento_firmado WHERE temd_id = ? AND est = 1 ORDER BY docf_id DESC LIMIT 1");
                $stDoc->bindValue(1, $temd_id, PDO::PARAM_INT);
                $stDoc->execute();
                $rutaRel = (string)$stDoc->fetchColumn();
                $nombreOut = 'Constancia_Firmada_' . $temd_id . '.pdf';
            }

            $absPath = $rutaRel !== '' ? (dirname(__DIR__) . '/' . ltrim($rutaRel, '/')) : '';
            if ($absPath === '' || !file_exists($absPath)) {
                if (ob_get_length()) ob_clean();
                http_response_code(404);
                echo "Documento firmado no disponible.";
                exit();
            }

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . $nombreOut . '"');
            header('Content-Length: ' . filesize($absPath));
            readfile($absPath);
            exit();

        default:
            responderJsonFp(["ok" => false, "error" => "Operación no válida."], 400);
    }
} catch (Throwable $e) {
    responderJsonFp(["ok" => false, "error" => "Error interno en Firma Perú: " . $e->getMessage()], 500);
}
?>
