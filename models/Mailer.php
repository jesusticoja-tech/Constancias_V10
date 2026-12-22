<?php
require_once(__DIR__ . "/../config/mail.php");

class Mailer {

    public static function estaConfigurado() {
        return defined('SMTP_ENABLED') && SMTP_ENABLED === true && trim(SMTP_USER) !== '' && trim(SMTP_PASS) !== '';
    }

    public static function enviar($para, $asunto, $cuerpoHtml, $adjuntoPdfBinary = null, $nombreAdjunto = 'Documento.pdf') {
        if (!self::estaConfigurado()) {
            return ["ok" => false, "smtp_no_configurado" => true, "error" => "SMTP no configurado en config/mail.php"];
        }

        $host = SMTP_HOST;
        $port = (int)SMTP_PORT;
        $secure = strtolower(trim(SMTP_SECURE));
        $user = trim(SMTP_USER);
        $pass = trim(SMTP_PASS);
        $fromEmail = trim(SMTP_FROM_EMAIL) !== '' ? trim(SMTP_FROM_EMAIL) : $user;
        $fromName = trim(SMTP_FROM_NAME);

        $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);

        $fp = @stream_socket_client($remote, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
        if (!$fp) {
            return ["ok" => false, "error" => "No se pudo conectar al servidor SMTP ($errno): $errstr"];
        }
        stream_set_timeout($fp, 8);

        $readResp = function() use ($fp) {
            $resp = '';
            while ($line = fgets($fp, 515)) {
                $resp .= $line;
                if (isset($line[3]) && $line[3] === ' ') break;
            }
            return $resp;
        };

        $sendCmd = function($cmd) use ($fp, $readResp) {
            fwrite($fp, $cmd . "\r\n");
            return $readResp();
        };

        $greet = $readResp();
        if (substr($greet, 0, 3) !== '220') {
            fclose($fp);
            return ["ok" => false, "error" => "Respuesta inesperada SMTP: $greet"];
        }

        $ehlo = $sendCmd("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        if ($secure === 'tls' && stripos($ehlo, 'STARTTLS') !== false) {
            $tlsResp = $sendCmd("STARTTLS");
            if (substr($tlsResp, 0, 3) !== '220') {
                fclose($fp);
                return ["ok" => false, "error" => "No se pudo iniciar STARTTLS: $tlsResp"];
            }
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($fp);
                return ["ok" => false, "error" => "Fallo negociación TLS."];
            }
            $sendCmd("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
        }

        $authResp = $sendCmd("AUTH LOGIN");
        if (substr($authResp, 0, 3) !== '334') {
            fclose($fp);
            return ["ok" => false, "error" => "AUTH LOGIN rechazado: $authResp"];
        }
        $userResp = $sendCmd(base64_encode($user));
        if (substr($userResp, 0, 3) !== '334') {
            fclose($fp);
            return ["ok" => false, "error" => "Usuario SMTP rechazado: $userResp"];
        }
        $passResp = $sendCmd(base64_encode($pass));
        if (substr($passResp, 0, 3) !== '235') {
            fclose($fp);
            return ["ok" => false, "error" => "Credenciales SMTP inválidas: $passResp"];
        }

        $mailFrom = $sendCmd("MAIL FROM:<$fromEmail>");
        if (substr($mailFrom, 0, 3) !== '250') {
            fclose($fp);
            return ["ok" => false, "error" => "MAIL FROM rechazado: $mailFrom"];
        }
        $rcptTo = $sendCmd("RCPT TO:<$para>");
        if (substr($rcptTo, 0, 3) !== '250' && substr($rcptTo, 0, 3) !== '251') {
            fclose($fp);
            return ["ok" => false, "error" => "RCPT TO rechazado: $rcptTo"];
        }
        $dataCmd = $sendCmd("DATA");
        if (substr($dataCmd, 0, 3) !== '354') {
            fclose($fp);
            return ["ok" => false, "error" => "DATA rechazado: $dataCmd"];
        }

        $boundary = "=_Part_" . md5(uniqid((string)mt_rand(), true));
        $encodedSubject = '=?UTF-8?B?' . base64_encode($asunto) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

        $headers  = "From: $encodedFromName <$fromEmail>\r\n";
        $headers .= "To: <$para>\r\n";
        $headers .= "Subject: $encodedSubject\r\n";
        $headers .= "MIME-Version: 1.0\r\n";

        if ($adjuntoPdfBinary !== null) {
            $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n\r\n";
            $body  = "--$boundary\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($cuerpoHtml)) . "\r\n";
            $body .= "--$boundary\r\n";
            $body .= "Content-Type: application/pdf; name=\"$nombreAdjunto\"\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n";
            $body .= "Content-Disposition: attachment; filename=\"$nombreAdjunto\"\r\n\r\n";
            $body .= chunk_split(base64_encode($adjuntoPdfBinary)) . "\r\n";
            $body .= "--$boundary--\r\n";
        } else {
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body = chunk_split(base64_encode($cuerpoHtml)) . "\r\n";
        }

        fwrite($fp, $headers . $body . "\r\n.\r\n");
        $dataEnd = $readResp();
        $sendCmd("QUIT");
        fclose($fp);

        if (substr($dataEnd, 0, 3) !== '250') {
            return ["ok" => false, "error" => "Error al enviar mensaje: $dataEnd"];
        }

        return ["ok" => true];
    }
}
?>
