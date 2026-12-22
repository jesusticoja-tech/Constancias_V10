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

            $codigo = $consulta->generar_y_guardar_otp((int)$persona["pers_id"], $correoReal);

            $asunto = "Código de acceso - Constancias HSJL";
            $cuerpoHtml = "<div style='font-family: Arial, sans-serif; color: #1e293b;'>"
                        . "<h3 style='color:#005c97;'>Hospital San Juan de Lurigancho</h3>"
                        . "<p>Hola <strong>" . htmlspecialchars($persona["pers_nom"], ENT_QUOTES, 'UTF-8') . "</strong>,</p>"
                        . "<p>Tu contraseña temporal para consultar y descargar tus constancias y certificados es:</p>"
                        . "<div style='font-size: 26px; font-weight: bold; letter-spacing: 4px; color: #005c97; padding: 12px 20px; background: #f0f7ff; border: 1px solid #bae6fd; display: inline-block; border-radius: 8px;'>$codigo</div>"
                        . "<p style='margin-top: 15px; font-size: 13px; color: #64748b;'>Este código es válido por 10 minutos.</p>"
                        . "</div>";

            $envio = Mailer::enviar($correoReal, $asunto, $cuerpoHtml);
            $enviadoMail = $envio["ok"] ?? false;
            $esLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']);

            if (!$enviadoMail && !$esLocal) {
                echo json_encode(["ok" => false, "mensaje" => $envio["error"] ?? "No se pudo enviar el correo. Contacte a Recursos Humanos."]);
                exit();
            }

            echo json_encode([
                "ok" => true,
                "enviado_correo" => (bool)$enviadoMail,
                "codigo_local" => (!$enviadoMail && $esLocal) ? $codigo : null,
                "mensaje" => $enviadoMail
                    ? "Se envió una contraseña temporal a su correo electrónico (" . enmascararCorreoServidor($correoReal) . ")."
                    : "SMTP no configurado en config/mail.php (modo local): use este código temporal para acceder."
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
                "from_email" => SMTP_FROM_EMAIL
            ]);
            exit();

        case "guardar_smtp":
            Conectar::requerirSesion([2], true);
            $cfgPath = __DIR__ . "/../config/mail_config.json";
            $prev = file_exists($cfgPath) ? (@json_decode(@file_get_contents($cfgPath), true) ?: []) : [];
            require_once("../config/mail.php");
            $newPass = trim($_POST["pass"] ?? "");
            $dataSave = [
                "enabled" => ($_POST["enabled"] ?? "0") === "1",
                "host" => trim($_POST["host"] ?? "smtp.office365.com"),
                "port" => (int)($_POST["port"] ?? 587),
                "secure" => trim($_POST["secure"] ?? "tls"),
                "user" => trim($_POST["user"] ?? ""),
                "pass" => $newPass !== "" ? $newPass : (SMTP_PASS !== "" ? SMTP_PASS : ($prev["pass"] ?? "")),
                "from_email" => trim($_POST["from_email"] ?? ($_POST["user"] ?? "")),
                "from_name" => "Capacitacion - Hospital San Juan de Lurigancho"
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
            echo json_encode(["ok" => ($okDb || $okFile)]);
            exit();
    }
?>
