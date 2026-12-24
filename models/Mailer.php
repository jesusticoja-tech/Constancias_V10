<?php
require_once(__DIR__ . "/../config/mail.php");

class Mailer {

    public static function obtenerConfigActual() {
        return [
            'enabled'    => defined('SMTP_ENABLED') && SMTP_ENABLED === true,
            'host'       => defined('SMTP_HOST') ? trim((string)SMTP_HOST) : 'smtp.office365.com',
            'port'       => defined('SMTP_PORT') ? (int)SMTP_PORT : 587,
            'secure'     => defined('SMTP_SECURE') ? strtolower(trim((string)SMTP_SECURE)) : 'tls',
            'user'       => defined('SMTP_USER') ? trim((string)SMTP_USER) : '',
            'pass'       => defined('SMTP_PASS') ? trim((string)SMTP_PASS) : '',
            'from_email' => defined('SMTP_FROM_EMAIL') ? trim((string)SMTP_FROM_EMAIL) : '',
            'from_name'  => defined('SMTP_FROM_NAME') ? trim((string)SMTP_FROM_NAME) : 'Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL',
        ];
    }

    public static function estaConfigurado($configOverride = null) {
        $cfg = is_array($configOverride) ? array_merge(self::obtenerConfigActual(), $configOverride) : self::obtenerConfigActual();
        return !empty($cfg['enabled']) && trim((string)$cfg['host']) !== '' && trim((string)$cfg['user']) !== '' && trim((string)$cfg['pass']) !== '';
    }

    private static function rutaLogoInstitucional() {
        $logo = __DIR__ . '/../public/img/logo.png';
        return file_exists($logo) ? $logo : null;
    }

    /**
     * Plantilla institucional formal y elegante del Hospital San Juan de Lurigancho
     * Paleta oficial del emblema: Azul Institucional (#005EA8 / #00447C), Rojo Cruz (#C8102E) y Blanco
     */
    public static function plantillaInstitucional($tituloBanner, $contenidoHtml, $notaPie = '') {
        $anio = date('Y');
        $tituloEsc = htmlspecialchars($tituloBanner, ENT_QUOTES, 'UTF-8');
        $tieneLogo = self::rutaLogoInstitucional() !== null;

        $logoHtml = $tieneLogo
            ? '<td width="84" valign="middle" align="left" style="padding-right:16px;">
                 <div style="width:74px;height:74px;border-radius:50%;background-color:#ffffff;padding:4px;box-sizing:border-box;border:2px solid #93c5fd;text-align:center;">
                   <img src="cid:logo_hsjl" alt="Hospital San Juan de Lurigancho" width="62" height="62" style="display:block;width:62px;height:62px;border-radius:50%;border:0;outline:none;text-decoration:none;margin:0 auto;">
                 </div>
               </td>'
            : '';

        $notaPieHtml = $notaPie !== ''
            ? '<p style="margin:0 0 8px 0;font-size:12px;color:#475569;line-height:1.55;">' . $notaPie . '</p>'
            : '';

        return '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>' . $tituloEsc . '</title>
</head>
<body style="margin:0;padding:0;background-color:#edf2f7;font-family:\'Segoe UI\',Roboto,Arial,Helvetica,sans-serif;color:#1e293b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#edf2f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;width:100%;background-color:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #d5e1ee;">

          <!-- FRANJA SUPERIOR ROJO INSTITUCIONAL (CRUZ / MINSA) -->
          <tr>
            <td style="height:5px;line-height:5px;font-size:1px;background-color:#c8102e;">&nbsp;</td>
          </tr>

          <!-- CABECERA INSTITUCIONAL CON ESCUDO OFICIAL -->
          <tr>
            <td style="background:linear-gradient(135deg,#003d73 0%,#005ea8 65%,#0a74c4 100%);background-color:#005ea8;padding:24px 28px;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  ' . $logoHtml . '
                  <td valign="middle" align="left" style="color:#ffffff;">
                    <div style="font-size:10px;letter-spacing:1.8px;text-transform:uppercase;color:#cfe7fb;font-weight:700;margin-bottom:4px;">
                      MINISTERIO DE SALUD &middot; PER&Uacute;
                    </div>
                    <div style="font-size:20px;line-height:1.2;font-weight:800;color:#ffffff;letter-spacing:0.3px;margin-bottom:8px;">
                      HOSPITAL SAN JUAN DE LURIGANCHO
                    </div>
                    <div style="width:56px;height:2px;background-color:#c8102e;margin-bottom:8px;"></div>
                    <div style="font-size:12px;line-height:1.45;color:#e8f4fd;font-weight:600;">
                      Unidad de Recursos Humanos<br>
                      <span style="font-weight:400;color:#d6ebfb;">Equipo de Gesti&oacute;n de la Capacitaci&oacute;n y Rendimiento</span>
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- BANDA DE ASUNTO INSTITUCIONAL -->
          <tr>
            <td style="background-color:#f5f9fd;padding:13px 28px;border-top:1px solid #d6e7f7;border-bottom:1px solid #d6e7f7;text-align:center;">
              <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background-color:#c8102e;vertical-align:middle;margin-right:8px;"></span>
              <span style="font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#00447c;vertical-align:middle;">
                ' . $tituloEsc . '
              </span>
            </td>
          </tr>

          <!-- CONTENIDO PRINCIPAL -->
          <tr>
            <td style="padding:30px 32px 24px 32px;font-size:14px;line-height:1.7;color:#334155;background-color:#ffffff;">
              ' . $contenidoHtml . '
            </td>
          </tr>

          <!-- FIRMA INSTITUCIONAL -->
          <tr>
            <td style="padding:0 32px 28px 32px;background-color:#ffffff;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid #e2e8f0;padding-top:18px;">
                <tr>
                  <td style="border-left:3px solid #005ea8;padding-left:14px;font-size:13px;line-height:1.55;color:#334155;">
                    <p style="margin:0 0 6px 0;color:#64748b;font-style:italic;">Atentamente,</p>
                    <p style="margin:0;font-weight:800;color:#00447c;font-size:14px;">Equipo de Gesti&oacute;n de la Capacitaci&oacute;n y Rendimiento</p>
                    <p style="margin:2px 0 0 0;font-weight:700;color:#c8102e;font-size:12.5px;letter-spacing:0.2px;">Unidad de Recursos Humanos</p>
                    <p style="margin:2px 0 0 0;color:#475569;font-size:12px;">Hospital San Juan de Lurigancho &mdash; Ministerio de Salud</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- PIE INSTITUCIONAL -->
          <tr>
            <td style="background-color:#f8fafc;padding:18px 28px;border-top:1px solid #e2e8f0;text-align:center;">
              ' . $notaPieHtml . '
              <p style="margin:0;font-size:11px;color:#94a3b8;line-height:1.5;">
                &copy; ' . $anio . ' Hospital San Juan de Lurigancho &middot; Unidad de Recursos Humanos.<br>
                Correo oficial generado por el Sistema de Gesti&oacute;n de Capacitaciones y Constancias Digitales.
              </p>
            </td>
          </tr>

          <!-- FRANJA INFERIOR AZUL INSTITUCIONAL -->
          <tr>
            <td style="height:4px;line-height:4px;font-size:1px;background-color:#005ea8;">&nbsp;</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';
    }

    /**
     * Correo formal de entrega oficial de Constancia o Certificado Digital
     */
    public static function plantillaEntregaDocumento($params) {
        $tipoDoc      = trim((string)($params['tipo_doc'] ?? 'Constancia'));
        $esCert       = stripos($tipoDoc, 'certific') !== false;
        $articulo     = $esCert ? 'del' : 'de la';
        $artPosesivo  = $esCert ? 'su Certificado Digital' : 'su Constancia Digital';
        $participante = htmlspecialchars(mb_strtoupper((string)($params['participante'] ?? ''), 'UTF-8'), ENT_QUOTES, 'UTF-8');
        $curso        = htmlspecialchars(mb_strtoupper((string)($params['curso'] ?? 'Capacitación Institucional'), 'UTF-8'), ENT_QUOTES, 'UTF-8');
        $rol          = htmlspecialchars(ucwords(mb_strtolower((string)($params['rol'] ?? 'Asistente'), 'UTF-8')), ENT_QUOTES, 'UTF-8');
        $organizador  = htmlspecialchars((string)($params['organizador'] ?? 'Unidad de Recursos Humanos'), ENT_QUOTES, 'UTF-8');
        $modalidad    = htmlspecialchars(ucwords(mb_strtolower((string)($params['modalidad'] ?? 'Presencial'), 'UTF-8')), ENT_QUOTES, 'UTF-8');
        $duracion     = trim((string)($params['duracion'] ?? ''));
        $duracionTxt  = ($duracion !== '' && is_numeric($duracion) && (float)$duracion > 0)
            ? htmlspecialchars($duracion . ' horas cronológicas', ENT_QUOTES, 'UTF-8')
            : htmlspecialchars($duracion !== '' ? $duracion : 'Según programación', ENT_QUOTES, 'UTF-8');
        $codigo       = htmlspecialchars((string)($params['codigo_registro'] ?? ''), ENT_QUOTES, 'UTF-8');
        $fechaEmision = htmlspecialchars((string)($params['fecha_emision'] ?? date('d/m/Y')), ENT_QUOTES, 'UTF-8');
        $verifUrl     = trim((string)($params['verif_url'] ?? ''));
        $consultaUrl  = trim((string)($params['consulta_url'] ?? ''));

        $filaCodigo = $codigo !== ''
            ? '<tr><td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;width:36%;">C&oacute;digo de Registro</td><td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:800;color:#c8102e;">' . $codigo . '</td></tr>'
            : '';

        $botonesHtml = '';
        if ($verifUrl !== '') {
            $verifEsc = htmlspecialchars($verifUrl, ENT_QUOTES, 'UTF-8');
            $botonesHtml .= '<a href="' . $verifEsc . '" target="_blank" style="display:inline-block;background-color:#005ea8;color:#ffffff;text-decoration:none;font-weight:700;font-size:13px;padding:12px 22px;border-radius:6px;margin:4px 6px;">Verificar Autenticidad del Documento</a>';
        }
        if ($consultaUrl !== '') {
            $consEsc = htmlspecialchars($consultaUrl, ENT_QUOTES, 'UTF-8');
            $botonesHtml .= '<a href="' . $consEsc . '" target="_blank" style="display:inline-block;background-color:#ffffff;color:#c8102e;text-decoration:none;font-weight:700;font-size:13px;padding:11px 20px;border-radius:6px;border:1.5px solid #c8102e;margin:4px 6px;">Consultar Mis Constancias</a>';
        }

        $bloqueBotones = $botonesHtml !== ''
            ? '<div style="text-align:center;margin:24px 0 20px 0;">' . $botonesHtml . '</div>'
            : '';

        $contenido = '
            <div style="border-left:3px solid #c8102e;padding-left:14px;margin-bottom:20px;">
              <p style="margin:0 0 3px 0;font-size:12.5px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;font-weight:600;">Estimado(a) servidor(a):</p>
              <p style="margin:0;font-size:17px;font-weight:800;color:#00447c;letter-spacing:0.2px;">' . $participante . '</p>
            </div>

            <p style="margin:0 0 14px 0;text-align:justify;">
              Es grato dirigirnos a usted para expresarle nuestro cordial saludo institucional en nombre de la <strong>Unidad de Recursos Humanos &mdash; Equipo de Gesti&oacute;n de la Capacitaci&oacute;n y Rendimiento del Hospital San Juan de Lurigancho</strong>.
            </p>
            <p style="margin:0 0 20px 0;text-align:justify;">
              Por medio de la presente, hacemos entrega oficial en archivo adjunto (formato PDF) de <strong>' . htmlspecialchars($artPosesivo, ENT_QUOTES, 'UTF-8') . '</strong>, emitido(a) en m&eacute;rito a su valiosa participaci&oacute;n en la siguiente actividad acad&eacute;mica:
            </p>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;margin-bottom:20px;">
              <tr>
                <td colspan="2" style="background-color:#00447c;padding:11px 16px;font-size:11.5px;font-weight:800;color:#ffffff;text-transform:uppercase;letter-spacing:0.9px;border-bottom:2px solid #c8102e;">
                  Resumen del Documento Emitido
                </td>
              </tr>
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;width:36%;">Tipo de Documento</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#0f172a;">' . htmlspecialchars($tipoDoc, ENT_QUOTES, 'UTF-8') . ' Digital</td>
              </tr>
              ' . $filaCodigo . '
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;">Actividad / Programa</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#005ea8;">&ldquo;' . $curso . '&rdquo;</td>
              </tr>
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;">Calidad de Participaci&oacute;n</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#334155;">' . $rol . '</td>
              </tr>
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;">Unidad Organizadora</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#334155;">' . $organizador . '</td>
              </tr>
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;">Modalidad y Duraci&oacute;n</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#334155;">' . $modalidad . ' &middot; ' . $duracionTxt . '</td>
              </tr>
              <tr>
                <td style="padding:10px 14px;background-color:#f8fafc;font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.3px;">Fecha de Emisi&oacute;n</td>
                <td style="padding:10px 14px;font-size:13px;color:#334155;">' . $fechaEmision . '</td>
              </tr>
            </table>

            <div style="background-color:#f5f9fd;border:1px solid #cfe2f5;border-left:4px solid #005ea8;border-radius:6px;padding:13px 16px;margin-bottom:18px;font-size:13px;color:#1e3a5f;line-height:1.55;">
              <strong style="color:#00447c;">Documento con Validez Oficial:</strong> El archivo PDF adjunto incorpora un c&oacute;digo QR institucional que permite verificar su autenticidad en l&iacute;nea en cualquier momento.
            </div>

            ' . $bloqueBotones . '

            <p style="margin:0;text-align:justify;font-size:13px;color:#475569;">
              Agradecemos su participaci&oacute;n y permanente compromiso con el fortalecimiento de competencias en beneficio de la salud p&uacute;blica y los usuarios del Hospital San Juan de Lurigancho.
            </p>';

        $banner = 'Entrega Oficial ' . $articulo . ' ' . $tipoDoc . ' Digital';
        $notaPie = 'Conserve el archivo PDF adjunto para su legajo personal. Ante cualquier consulta, comun&iacute;quese con el Equipo de Gesti&oacute;n de la Capacitaci&oacute;n y Rendimiento (URH).';

        return self::plantillaInstitucional($banner, $contenido, $notaPie);
    }

    public static function enviar($para, $asunto, $cuerpoHtml, $adjuntoPdfBinary = null, $nombreAdjunto = 'Documento.pdf', $configOverride = null) {
        $cfg = is_array($configOverride) ? array_merge(self::obtenerConfigActual(), $configOverride) : self::obtenerConfigActual();

        if (!self::estaConfigurado($cfg)) {
            return ["ok" => false, "smtp_no_configurado" => true, "error" => "Correo SMTP no configurado. Active y configure su cuenta remitente en Cuentas de Usuario → Configurar Correo (SMTP)."];
        }

        $para = trim((string)$para);
        if (!filter_var($para, FILTER_VALIDATE_EMAIL)) {
            return ["ok" => false, "error" => "Dirección de correo de destino inválida: $para"];
        }

        $host = trim((string)$cfg['host']);
        $port = (int)($cfg['port'] ?: 587);
        $secure = strtolower(trim((string)($cfg['secure'] ?: 'tls')));
        $user = trim((string)$cfg['user']);
        $pass = trim((string)$cfg['pass']);
        $fromEmail = trim((string)($cfg['from_email'] ?? '')) !== '' ? trim((string)$cfg['from_email']) : $user;
        $fromName = trim((string)($cfg['from_name'] ?? '')) !== ''
            ? trim((string)$cfg['from_name'])
            : 'Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL';

        $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);

        $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
        if (!$fp) {
            return ["ok" => false, "error" => "No se pudo conectar al servidor SMTP ($host:$port). Detalle ($errno): $errstr"];
        }
        stream_set_timeout($fp, 30);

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

        $serverName = preg_replace('/[^a-zA-Z0-9.-]/', '', (string)($_SERVER['SERVER_NAME'] ?? 'hospitalsjl.gob.pe'));
        if ($serverName === '') $serverName = 'hospitalsjl.gob.pe';

        $greet = $readResp();
        if (substr($greet, 0, 3) !== '220') {
            fclose($fp);
            return ["ok" => false, "error" => "Respuesta inesperada del servidor SMTP: " . trim($greet)];
        }

        $ehlo = $sendCmd("EHLO " . $serverName);
        if ($secure === 'tls') {
            if (stripos($ehlo, 'STARTTLS') === false) {
                fclose($fp);
                return ["ok" => false, "error" => "El servidor SMTP no anunció STARTTLS en el puerto $port."];
            }
            $tlsResp = $sendCmd("STARTTLS");
            if (substr($tlsResp, 0, 3) !== '220') {
                fclose($fp);
                return ["ok" => false, "error" => "No se pudo iniciar cifrado STARTTLS: " . trim($tlsResp)];
            }
            $cryptoMethod = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                $cryptoMethod = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
                if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                    $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
                }
            }
            if (!@stream_socket_enable_crypto($fp, true, $cryptoMethod)) {
                fclose($fp);
                return ["ok" => false, "error" => "Fallo la negociación TLS con $host:$port."];
            }
            $sendCmd("EHLO " . $serverName);
        }

        $authResp = $sendCmd("AUTH LOGIN");
        if (substr($authResp, 0, 3) !== '334') {
            fclose($fp);
            return ["ok" => false, "error" => "Autenticación SMTP (AUTH LOGIN) rechazada: " . trim($authResp)];
        }
        $userResp = $sendCmd(base64_encode($user));
        if (substr($userResp, 0, 3) !== '334') {
            fclose($fp);
            return ["ok" => false, "error" => "Usuario SMTP rechazado: " . trim($userResp)];
        }
        $passResp = $sendCmd(base64_encode($pass));
        if (substr($passResp, 0, 3) !== '235') {
            fclose($fp);
            return ["ok" => false, "error" => "Credenciales SMTP inválidas. Verifique el correo y su Contraseña de Aplicación. (" . trim($passResp) . ")"];
        }

        $mailFrom = $sendCmd("MAIL FROM:<$fromEmail>");
        if (substr($mailFrom, 0, 3) !== '250') {
            fclose($fp);
            return ["ok" => false, "error" => "Remitente MAIL FROM rechazado: " . trim($mailFrom)];
        }
        $rcptTo = $sendCmd("RCPT TO:<$para>");
        if (substr($rcptTo, 0, 3) !== '250' && substr($rcptTo, 0, 3) !== '251') {
            fclose($fp);
            return ["ok" => false, "error" => "Destinatario RCPT TO rechazado: " . trim($rcptTo)];
        }
        $dataCmd = $sendCmd("DATA");
        if (substr($dataCmd, 0, 3) !== '354') {
            fclose($fp);
            return ["ok" => false, "error" => "Comando DATA rechazado: " . trim($dataCmd)];
        }

        $boundaryMixed = "=_Mix_" . md5(uniqid((string)mt_rand(), true));
        $boundaryRel   = "=_Rel_" . md5(uniqid((string)mt_rand() . 'rel', true));
        $encodedSubject = '=?UTF-8?B?' . base64_encode($asunto) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
        $messageId = '<' . bin2hex(random_bytes(12)) . '@' . $serverName . '>';
        $safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreAdjunto);
        if ($safeFilename === '') $safeFilename = 'Documento.pdf';

        // Cargar logo institucional embebido (CID) solo si el HTML lo referencia
        $logoBinary = null;
        if (strpos($cuerpoHtml, 'cid:logo_hsjl') !== false) {
            $logoPath = self::rutaLogoInstitucional();
            if ($logoPath !== null) {
                $logoBinary = @file_get_contents($logoPath);
                if ($logoBinary === false || $logoBinary === '') {
                    $logoBinary = null;
                }
            }
        }

        $headers  = "Date: " . date('r') . "\r\n";
        $headers .= "Message-ID: $messageId\r\n";
        $headers .= "From: $encodedFromName <$fromEmail>\r\n";
        $headers .= "Reply-To: $encodedFromName <$fromEmail>\r\n";
        $headers .= "To: <$para>\r\n";
        $headers .= "Subject: $encodedSubject\r\n";
        $headers .= "MIME-Version: 1.0\r\n";

        $buildHtmlRelatedPart = function() use ($cuerpoHtml, $logoBinary, $boundaryRel) {
            $part  = "--$boundaryRel\r\n";
            $part .= "Content-Type: text/html; charset=UTF-8\r\n";
            $part .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $part .= chunk_split(base64_encode($cuerpoHtml)) . "\r\n";
            $part .= "--$boundaryRel\r\n";
            $part .= "Content-Type: image/png; name=\"logo_hsjl.png\"\r\n";
            $part .= "Content-Transfer-Encoding: base64\r\n";
            $part .= "Content-ID: <logo_hsjl>\r\n";
            $part .= "Content-Disposition: inline; filename=\"logo_hsjl.png\"\r\n\r\n";
            $part .= chunk_split(base64_encode($logoBinary)) . "\r\n";
            $part .= "--$boundaryRel--\r\n";
            return $part;
        };

        if ($adjuntoPdfBinary !== null && $logoBinary !== null) {
            $headers .= "Content-Type: multipart/mixed; boundary=\"$boundaryMixed\"\r\n\r\n";
            $body  = "--$boundaryMixed\r\n";
            $body .= "Content-Type: multipart/related; boundary=\"$boundaryRel\"\r\n\r\n";
            $body .= $buildHtmlRelatedPart() . "\r\n";
            $body .= "--$boundaryMixed\r\n";
            $body .= "Content-Type: application/pdf; name=\"$safeFilename\"\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n";
            $body .= "Content-Disposition: attachment; filename=\"$safeFilename\"\r\n\r\n";
            $body .= chunk_split(base64_encode($adjuntoPdfBinary)) . "\r\n";
            $body .= "--$boundaryMixed--\r\n";
        } elseif ($adjuntoPdfBinary !== null) {
            $headers .= "Content-Type: multipart/mixed; boundary=\"$boundaryMixed\"\r\n\r\n";
            $body  = "--$boundaryMixed\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($cuerpoHtml)) . "\r\n";
            $body .= "--$boundaryMixed\r\n";
            $body .= "Content-Type: application/pdf; name=\"$safeFilename\"\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n";
            $body .= "Content-Disposition: attachment; filename=\"$safeFilename\"\r\n\r\n";
            $body .= chunk_split(base64_encode($adjuntoPdfBinary)) . "\r\n";
            $body .= "--$boundaryMixed--\r\n";
        } elseif ($logoBinary !== null) {
            $headers .= "Content-Type: multipart/related; boundary=\"$boundaryRel\"\r\n\r\n";
            $body = $buildHtmlRelatedPart();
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
            return ["ok" => false, "error" => "Error al completar el envío SMTP: " . trim($dataEnd)];
        }

        return ["ok" => true];
    }
}
?>