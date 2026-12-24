<?php
    ob_start();
    require_once("../config/conexion.php");
    require_once("../models/Consulta.php");
    require_once("../models/Personal.php");
    require_once("../models/Reporte.php");
    require_once("../models/Mailer.php");

    $consulta = new Consulta();
    $op = $_GET["op"] ?? "";

    function enmascararCorreoServidor($correo) {
        $partes = explode('@', trim($correo));
        if (count($partes) !== 2) return '***';
        $u = $partes[0];
        $vis = strlen($u) > 2 ? substr($u, 0, 2) : substr($u, 0, 1);
        return $vis . '***@' . $partes[1];
    }

    switch ($op) {

        case "buscar_dni":
            $dni = trim($_POST["pers_dni"] ?? "");
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');

            if (!Conectar::verificarRateLimit('consulta_buscar_dni', 40, 300)) {
                http_response_code(429);
                echo json_encode(["error" => true, "mensaje" => "Demasiadas consultas seguidas. Intente en unos minutos."]);
                exit();
            }

            if ($dni === "") {
                echo json_encode(["error" => true, "mensaje" => "Ingrese un DNI válido."]);
                exit();
            }

            $persona = $consulta->buscar_por_dni($dni);
            if (!$persona) {
                echo json_encode(["encontrado" => false]);
                exit();
            }

            $correo = trim((string)($persona["pers_correo"] ?? ""));
            echo json_encode([
                "encontrado" => true,
                "pers_id" => (int)$persona["pers_id"],
                "pers_nom" => $persona["pers_nom"],
                "pers_dni" => $persona["pers_dni"],
                "tiene_correo" => ($correo !== ""),
                "correo_pista" => ($correo !== "" ? enmascararCorreoServidor($correo) : "")
            ]);
            exit();

        case "enviar_codigo_acceso":
            $dni = trim($_POST["pers_dni"] ?? "");
            $correoIngresado = trim($_POST["correo"] ?? "");

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');

            if (!Conectar::verificarRateLimit('consulta_enviar_otp_' . $dni, 8, 300)) {
                http_response_code(429);
                echo json_encode(["ok" => false, "mensaje" => "Límite de envíos alcanzado. Espere unos minutos antes de solicitar otro código."]);
                exit();
            }

            $persona = $consulta->buscar_por_dni($dni);
            if (!$persona) {
                echo json_encode(["ok" => false, "mensaje" => "DNI no encontrado en el sistema."]);
                exit();
            }

            $correoReal = trim((string)($persona["pers_correo"] ?? ""));
            if ($correoReal === "") {
                echo json_encode(["ok" => false, "sin_correo" => true, "mensaje" => "No posee ningún correo registrado. Solicite a Recursos Humanos ingresar su correo."]);
                exit();
            }

            if (mb_strtolower($correoIngresado, 'UTF-8') !== mb_strtolower($correoReal, 'UTF-8')) {
                echo json_encode(["ok" => false, "mensaje" => "El correo ingresado no coincide con el registrado en Recursos Humanos."]);
                exit();
            }

            if (!Mailer::estaConfigurado()) {
                echo json_encode([
                    "ok" => false,
                    "smtp_no_configurado" => true,
                    "mensaje" => "El servicio de correo institucional (SMTP) aún no está configurado. El administrador debe activarlo en Cuentas de Usuario → Configurar Correo (SMTP) para enviar la clave al correo del trabajador."
                ]);
                exit();
            }

            $codigo = $consulta->generar_y_guardar_otp((int)$persona["pers_id"], $correoReal);

            $asunto = "Clave Temporal de Acceso - Consulta de Constancias | Hospital San Juan de Lurigancho";
            $contenidoOtp = '<div style="border-left:3px solid #c8102e;padding-left:14px;margin-bottom:18px;">'
                          . '<p style="margin:0 0 3px 0;font-size:12.5px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;font-weight:600;">Estimado(a) servidor(a):</p>'
                          . '<p style="margin:0;font-size:17px;font-weight:800;color:#00447c;">' . htmlspecialchars(mb_strtoupper($persona["pers_nom"], 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</p>'
                          . '</div>'
                          . '<p style="margin:0 0 14px 0;text-align:justify;">Reciba un cordial saludo de la <strong>Unidad de Recursos Humanos &mdash; Equipo de Gesti&oacute;n de la Capacitaci&oacute;n y Rendimiento del Hospital San Juan de Lurigancho</strong>.</p>'
                          . '<p style="margin:0 0 18px 0;text-align:justify;">Para consultar y descargar sus constancias o certificados digitales, ingrese la siguiente <strong>clave temporal de acceso</strong> en el portal:</p>'
                          . '<div style="text-align:center;margin:22px 0;">'
                          . '<div style="font-size:30px;font-weight:800;letter-spacing:8px;color:#00447c;padding:15px 32px;background:#f5f9fd;border:1.5px solid #005ea8;border-top:4px solid #c8102e;display:inline-block;border-radius:8px;">' . htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . '</div>'
                          . '</div>'
                          . '<p style="margin:0;font-size:13px;color:#64748b;text-align:center;">Esta clave es de uso personal, v&aacute;lida para un solo acceso y expira en <strong>10 minutos</strong>.</p>';
            $cuerpoHtml = Mailer::plantillaInstitucional('Clave Temporal de Verificación de Acceso', $contenidoOtp, 'Si usted no solicitó esta clave, puede ignorar este mensaje con seguridad.');

            $envio = Mailer::enviar($correoReal, $asunto, $cuerpoHtml);
            $enviadoMail = !empty($envio["ok"]);

            if (!$enviadoMail) {
                echo json_encode([
                    "ok" => false,
                    "mensaje" => $envio["error"] ?? "No se pudo enviar la clave temporal a su correo electrónico. Contacte a Recursos Humanos."
                ]);
                exit();
            }

            echo json_encode([
                "ok" => true,
                "enviado_correo" => true,
                "correo_pista" => enmascararCorreoServidor($correoReal),
                "mensaje" => "Se envió una clave temporal de 6 dígitos a su correo electrónico (" . enmascararCorreoServidor($correoReal) . "). Revise su bandeja de entrada o correo no deseado (Spam) e ingrésela aquí."
            ]);
            exit();

        case "validar_codigo_acceso":
            $dni = trim($_POST["pers_dni"] ?? "");
            $codigo = trim($_POST["codigo"] ?? "");

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');

            $persona = $consulta->buscar_por_dni($dni);
            if (!$persona) {
                echo json_encode(["ok" => false, "mensaje" => "DNI no encontrado."]);
                exit();
            }

            $val = $consulta->validar_otp((int)$persona["pers_id"], $codigo);
            if (!$val["ok"]) {
                echo json_encode($val);
                exit();
            }

            $_SESSION["consulta_autorizada_pers_id"] = (int)$persona["pers_id"];
            echo json_encode([
                "ok" => true,
                "pers_id" => (int)$persona["pers_id"],
                "pers_unidad_organica" => $persona["pers_unidad_organica"] ?? "",
                "pers_condicion" => $persona["pers_condicion"] ?? ""
            ]);
            exit();

        case "registrar_descarga":
            $temd_id = (int)($_POST["temd_id"] ?? 0);
            $origen = $_POST["origen"] ?? "CONSULTA_PUBLICA";
            $ip = $_SERVER["REMOTE_ADDR"] ?? "";
            $ua = $_SERVER["HTTP_USER_AGENT"] ?? "";

            $info = $consulta->registrar_descarga($temd_id, $origen, $ip, $ua);
            if ($info) {
                Reporte::log(
                    'DESCARGA',
                    'Descarga de Documentos',
                    $info['pers_nom'] . ' descargó su documento del curso "' . $info['tem_nom'] . '" (' . $origen . ')',
                    $temd_id,
                    ['origen' => $origen, 'ip' => $ip]
                );
            }

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["ok" => (bool)$info]);
            exit();

        case "reporte_pendientes_emision":
            if (!isset($_SESSION["rol_id"]) || (int)$_SESSION["rol_id"] !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "Acceso restringido al Administrador."]);
                exit();
            }
            $anio = trim($_POST["anio"] ?? "TODOS");
            $tipoDoc = trim($_POST["tipo_doc"] ?? "TODOS");
            $estado = trim($_POST["estado"] ?? "PENDIENTES");
            $data = $consulta->get_reporte_pendientes_emision($anio, $tipoDoc, $estado);
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($data);
            exit();

        case "registrar_emision":
            if (!isset($_SESSION["rol_id"]) || (int)$_SESSION["rol_id"] !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["ok" => false, "error" => "Acceso restringido al Administrador."]);
                exit();
            }
            $temd_id = (int)($_POST["temd_id"] ?? 0);
            $medio = trim($_POST["medio"] ?? "MANUAL");
            $tipo_doc = trim($_POST["tipo_doc"] ?? "");
            $ok = $temd_id > 0 ? $consulta->registrar_emision($temd_id, $medio, $tipo_doc, (int)($_SESSION["usu_id"] ?? 0)) : false;
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["ok" => $ok]);
            exit();

        case "obtener_smtp":
            if (!isset($_SESSION["rol_id"]) || (int)$_SESSION["rol_id"] !== 2) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["error" => "Acceso restringido."]);
                exit();
            }
            require_once("../config/mail.php");
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "enabled" => SMTP_ENABLED,
                "host" => SMTP_HOST,
                "port" => SMTP_PORT,
                "secure" => SMTP_SECURE,
                "user" => SMTP_USER,
                "has_pass" => trim((string)SMTP_PASS) !== "",
                "from_email" => SMTP_FROM_EMAIL,
                "from_name" => SMTP_FROM_NAME
            ]);
            exit();

        case "guardar_smtp":
            Conectar::requerirSesion([2], true);
            $cfgPath = __DIR__ . "/../config/mail_config.json";
            $prev = file_exists($cfgPath) ? (@json_decode(@file_get_contents($cfgPath), true) ?: []) : [];
            require_once("../config/mail.php");
            $newPass = trim($_POST["pass"] ?? "");
            $finalPass = $newPass !== "" ? $newPass : (SMTP_PASS !== "" ? SMTP_PASS : ($prev["pass"] ?? ""));
            $enabled = ($_POST["enabled"] ?? "0") === "1";
            $userSave = trim($_POST["user"] ?? "");
            $hostSave = trim($_POST["host"] ?? "smtp.office365.com");
            $fromNameSave = trim($_POST["from_name"] ?? "");
            if ($fromNameSave === "") {
                $fromNameSave = "Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL";
            }

            if ($enabled && ($hostSave === "" || $userSave === "" || $finalPass === "")) {
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    "ok" => false,
                    "mensaje" => "Para activar el envío SMTP debe ingresar el Servidor SMTP, el Correo Remitente y su Contraseña de Aplicación."
                ]);
                exit();
            }

            $dataSave = [
                "enabled" => $enabled,
                "host" => $hostSave,
                "port" => (int)($_POST["port"] ?? 587),
                "secure" => trim($_POST["secure"] ?? "tls"),
                "user" => $userSave,
                "pass" => $finalPass,
                "from_email" => trim($_POST["from_email"] ?? "") !== "" ? trim($_POST["from_email"]) : $userSave,
                "from_name" => $fromNameSave
            ];
            $jsonSave = json_encode($dataSave, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            $okFile = @file_put_contents($cfgPath, $jsonSave) !== false;
            $okDb = false;
            try {
                $pdoSmtp = Conectar::getPdo();
                $pdoSmtp->exec("CREATE TABLE IF NOT EXISTS tm_configuracion (
                    cfg_clave VARCHAR(80) PRIMARY KEY,
                    cfg_valor MEDIUMTEXT NULL,
                    fech_act DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $stmtSmtp = $pdoSmtp->prepare("INSERT INTO tm_configuracion (cfg_clave, cfg_valor) VALUES ('smtp_config', ?) ON DUPLICATE KEY UPDATE cfg_valor = VALUES(cfg_valor)");
                $okDb = $stmtSmtp->execute([$jsonSave]);
            } catch (Exception $e) {}
            ob_clean();
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "ok" => ($okDb || $okFile),
                "has_pass" => ($finalPass !== ""),
                "mensaje" => ($okDb || $okFile) ? "Configuración SMTP guardada correctamente." : "No se pudo guardar la configuración SMTP."
            ]);
            exit();

        case "probar_smtp":
            Conectar::requerirSesion([2], true);
            require_once("../config/mail.php");
            $cfgPath = __DIR__ . "/../config/mail_config.json";
            $prev = file_exists($cfgPath) ? (@json_decode(@file_get_contents($cfgPath), true) ?: []) : [];

            $hostTest = trim($_POST["host"] ?? SMTP_HOST);
            $portTest = (int)($_POST["port"] ?? SMTP_PORT);
            $secureTest = trim($_POST["secure"] ?? SMTP_SECURE);
            $userTest = trim($_POST["user"] ?? SMTP_USER);
            $passInput = trim($_POST["pass"] ?? "");
            $passTest = $passInput !== "" ? $passInput : (SMTP_PASS !== "" ? SMTP_PASS : ($prev["pass"] ?? ""));
            $fromNameTest = trim($_POST["from_name"] ?? "");
            if ($fromNameTest === "") {
                $fromNameTest = SMTP_FROM_NAME;
            }
            $destinoTest = trim($_POST["destino"] ?? "");
            if ($destinoTest === "") {
                $destinoTest = $userTest;
            }

            ob_clean();
            header('Content-Type: application/json; charset=utf-8');

            if ($hostTest === "" || $userTest === "" || $passTest === "") {
                echo json_encode(["ok" => false, "mensaje" => "Complete el Servidor SMTP, Correo Remitente y Contraseña de Aplicación antes de probar el envío."]);
                exit();
            }
            if (!filter_var($destinoTest, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(["ok" => false, "mensaje" => "Ingrese un correo de destino válido para la prueba."]);
                exit();
            }

            $mesesPrueba = ["01"=>"enero", "02"=>"febrero", "03"=>"marzo", "04"=>"abril", "05"=>"mayo", "06"=>"junio", "07"=>"julio", "08"=>"agosto", "09"=>"setiembre", "10"=>"octubre", "11"=>"noviembre", "12"=>"diciembre"];
            $fechaPrueba = date('d') . ' de ' . $mesesPrueba[date('m')] . ' de ' . date('Y');
            $htmlPrueba = Mailer::plantillaEntregaDocumento([
                'tipo_doc'        => 'Constancia',
                'participante'    => 'DESTINATARIO DE PRUEBA INSTITUCIONAL',
                'curso'           => 'PRUEBA DE CONEXIÓN Y FORMATO FORMAL DE ENTREGA DE CONSTANCIAS',
                'rol'             => 'Asistente',
                'organizador'     => 'Unidad de Recursos Humanos',
                'modalidad'       => 'Presencial / Virtual',
                'duracion'        => '2',
                'codigo_registro' => 'EGCAR-' . date('y') . '-0001',
                'fecha_emision'   => $fechaPrueba,
                'verif_url'       => Conectar::ruta() . 'view/Consulta/',
                'consulta_url'    => Conectar::ruta() . 'view/Consulta/',
            ]);

            $resPrueba = Mailer::enviar(
                $destinoTest,
                'Prueba SMTP - Entrega Formal de Constancias | Hospital San Juan de Lurigancho',
                $htmlPrueba,
                null,
                'Prueba.pdf',
                [
                    'enabled'    => true,
                    'host'       => $hostTest,
                    'port'       => $portTest,
                    'secure'     => $secureTest,
                    'user'       => $userTest,
                    'pass'       => $passTest,
                    'from_email' => $userTest,
                    'from_name'  => $fromNameTest
                ]
            );

            echo json_encode([
                "ok" => !empty($resPrueba["ok"]),
                "mensaje" => !empty($resPrueba["ok"])
                    ? "Conexión exitosa. Se envió un correo de prueba con el formato formal del Hospital SJL a: $destinoTest"
                    : ($resPrueba["error"] ?? "No se pudo completar la prueba SMTP.")
            ]);
            exit();
    }
?>
