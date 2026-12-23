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

        $asunto = "Recuperación de contraseña - CertiWeb HSJL";
        $html = "<div style='font-family:Arial,sans-serif;color:#1e293b;'>"
              . "<h3 style='color:#005c97;'>Hospital San Juan de Lurigancho</h3>"
              . "<p>Hola <strong>" . htmlspecialchars($usu["usu_nom"], ENT_QUOTES, 'UTF-8') . "</strong>,</p>"
              . "<p>Tu código para restablecer tu contraseña es:</p>"
              . "<div style='font-size:24px;font-weight:bold;letter-spacing:4px;color:#005c97;padding:10px 18px;background:#f0f7ff;border:1px solid #bae6fd;display:inline-block;border-radius:8px;'>$codigo</div>"
              . "<p style='margin-top:12px;font-size:13px;color:#64748b;'>Válido por 15 minutos.</p></div>";

        $envio = Mailer::enviar($usu["usu_correo"], $asunto, $html);
        $enviado = $envio["ok"] ?? false;
        $esLocal = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']);

        ob_clean();
        echo json_encode([
            "ok" => true,
            "codigo_local" => (!$enviado && $esLocal) ? $codigo : null,
            "mensaje" => $enviado
                ? "Se envió el código de recuperación a su correo."
                : ($esLocal ? "Modo local (SMTP no configurado): use este código temporal." : "Si el correo está registrado, recibirá un código de recuperación.")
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
