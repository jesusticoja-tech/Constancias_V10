<?php
require_once("../config/conexion.php");
require_once("../models/Mailer.php");
require_once("../models/Usuario.php");

$op = $_GET["op"] ?? "";
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $con = Conectar::getPdo();
    $con->exec("CREATE TABLE IF NOT EXISTS tm_usuario_recuperacion (
        rec_id INT AUTO_INCREMENT PRIMARY KEY,
        usu_id INT NOT NULL,
        usu_correo VARCHAR(150) NOT NULL,
        codigo_hash VARCHAR(255) NOT NULL,
        expira_en DATETIME NOT NULL,
        usado TINYINT(1) NOT NULL DEFAULT 0,
        fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_correo (usu_correo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ($op === "solicitar") {
        $correo = trim($_POST["correo"] ?? "");
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Ingrese un correo electrónico válido."]);
            exit();
        }
        if (!Conectar::verificarRateLimit('rec_clave_' . strtolower($correo), 5, 300)) {
            http_response_code(429);
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Demasiados intentos. Espere unos minutos."]);
            exit();
        }

        $stmt = $con->prepare("SELECT usu_id, usu_nom, usu_correo FROM tm_usuario WHERE LOWER(TRIM(usu_correo)) = LOWER(?) AND est = 1 LIMIT 1");
        $stmt->execute([$correo]);
        $usu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usu) {
            // Respuesta genérica para no enumerar cuentas
            ob_clean();
            echo json_encode(["ok" => true, "mensaje" => "Si el correo está registrado, recibirá un código de recuperación."]);
            exit();
        }

        $con->prepare("UPDATE tm_usuario_recuperacion SET usado = 1 WHERE usu_id = ? AND usado = 0")->execute([(int)$usu["usu_id"]]);
        $codigo = str_pad((string)random_int(0, 999999), 6, "0", STR_PAD_LEFT);
        $hash = password_hash($codigo, PASSWORD_DEFAULT);
        $expira = date('Y-m-d H:i:s', time() + 900);

        $con->prepare("INSERT INTO tm_usuario_recuperacion (usu_id, usu_correo, codigo_hash, expira_en) VALUES (?, ?, ?, ?)")
            ->execute([(int)$usu["usu_id"], $usu["usu_correo"], $hash, $expira]);

        $asunto = "Recuperación de Contraseña - Sistema de Capacitaciones | Hospital San Juan de Lurigancho";
        $contenidoRec = '<div style="border-left:3px solid #c8102e;padding-left:14px;margin-bottom:18px;">'
                      . '<p style="margin:0 0 3px 0;font-size:12.5px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;font-weight:600;">Estimado(a) usuario(a):</p>'
                      . '<p style="margin:0;font-size:17px;font-weight:800;color:#00447c;">' . htmlspecialchars(mb_strtoupper($usu["usu_nom"], 'UTF-8'), ENT_QUOTES, 'UTF-8') . '</p>'
                      . '</div>'
                      . '<p style="margin:0 0 16px 0;text-align:justify;">Recibimos una solicitud para restablecer la contrase&ntilde;a de su cuenta en el <strong>Sistema de Gesti&oacute;n de Capacitaciones</strong> del Hospital San Juan de Lurigancho. Ingrese el siguiente c&oacute;digo de verificaci&oacute;n:</p>'
                      . '<div style="text-align:center;margin:22px 0;">'
                      . '<div style="font-size:30px;font-weight:800;letter-spacing:8px;color:#00447c;padding:15px 32px;background:#f5f9fd;border:1.5px solid #005ea8;border-top:4px solid #c8102e;display:inline-block;border-radius:8px;">' . htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . '</div>'
                      . '</div>'
                      . '<p style="margin:0;font-size:13px;color:#64748b;text-align:center;">Este c&oacute;digo es v&aacute;lido por <strong>15 minutos</strong>.</p>';
        $html = Mailer::plantillaInstitucional('Recuperación de Acceso al Sistema', $contenidoRec, 'Si usted no realizó esta solicitud, ignore este correo y mantendrá su contraseña actual.');

        $envio = Mailer::enviar($usu["usu_correo"], $asunto, $html);
        $enviado = !empty($envio["ok"]);

        ob_clean();
        if (!$enviado) {
            echo json_encode([
                "ok" => false,
                "mensaje" => $envio["error"] ?? "No se pudo enviar el código de recuperación. Verifique la configuración SMTP."
            ]);
            exit();
        }
        echo json_encode([
            "ok" => true,
            "mensaje" => "Se envió el código de recuperación a su correo electrónico."
        ]);
        exit();
    }

    if ($op === "restablecer") {
        $correo = trim($_POST["correo"] ?? "");
        $codigo = trim($_POST["codigo"] ?? "");
        $nuevaPass = trim($_POST["nueva_pass"] ?? "");

        if (strlen($nuevaPass) < 6) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "La nueva contraseña debe tener al menos 6 caracteres."]);
            exit();
        }
        if (!Conectar::verificarRateLimit('rec_reset_' . strtolower($correo), 8, 300)) {
            http_response_code(429);
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Demasiados intentos. Espere unos minutos."]);
            exit();
        }

        $stmt = $con->prepare("SELECT rec_id, usu_id, codigo_hash, expira_en FROM tm_usuario_recuperacion WHERE LOWER(TRIM(usu_correo)) = LOWER(?) AND usado = 0 ORDER BY rec_id DESC LIMIT 1");
        $stmt->execute([$correo]);
        $rec = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$rec || strtotime($rec["expira_en"]) < time() || !password_verify($codigo, $rec["codigo_hash"])) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Código inválido o expirado."]);
            exit();
        }

        Usuario::asegurarColumnaPassword($con);
        $nuevoHash = password_hash($nuevaPass, PASSWORD_DEFAULT);
        $con->prepare("UPDATE tm_usuario SET usu_pass = ? WHERE usu_id = ?")->execute([$nuevoHash, (int)$rec["usu_id"]]);
        $con->prepare("UPDATE tm_usuario_recuperacion SET usado = 1 WHERE rec_id = ?")->execute([(int)$rec["rec_id"]]);

        ob_clean();
        echo json_encode(["ok" => true, "mensaje" => "Contraseña actualizada correctamente. Ya puede iniciar sesión."]);
        exit();
    }

    ob_clean();
    echo json_encode(["ok" => false, "mensaje" => "Operación no válida."]);
} catch (Exception $e) {
    error_log("Error recuperar.php: " . $e->getMessage());
    ob_clean();
    echo json_encode(["ok" => false, "mensaje" => "Error interno del servidor."]);
}
?>
