<?php
/**
 * Configuración centralizada de Firma Perú (PCM - SGTD) para firma digital PAdES con DNIe / Certificado Digital.
 *
 * Orden de prioridad de credenciales:
 *   1) Archivo oficial PCM: config/fwAuthorization.json
 *   2) Archivo de ajustes del panel AdminConfiguracion: config/firmaperu_config.json
 *   3) Variables de entorno (ideal para Railway / contenedores):
 *      FIRMAPERU_CLIENT_ID, FIRMAPERU_CLIENT_SECRET, FIRMAPERU_TOKEN_URL, etc.
 */
class FirmaPeruConfig {

    public static function rutaFwJson() {
        return __DIR__ . '/fwAuthorization.json';
    }

    public static function rutaConfigJson() {
        return __DIR__ . '/firmaperu_config.json';
    }

    public static function defaults() {
        return [
            'enabled'         => true,
            'client_id'       => '',
            'client_secret'   => '',
            'token_url'       => 'https://apps.firmaperu.gob.pe/admin/api/security/generate-token',
            'client_js_url'   => 'https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js',
            'local_port'      => 48596,
            'signature_level' => 'B', // B (Básica PAdES), T (Timestamp), LTA (Largo plazo)
            'signature_style' => 1,   // 1 = Gráfico institucional + glosa horizontal (estándar MINSA/HSJL)
            'theme'           => 'claro',
            'stamp_image'     => 'public/img/sello_firmaperu_hsjl.png',
            'stamp_text_size' => 10,
            'stamp_word_wrap' => 37,
            'contact_info'    => 'capacitacion@hospitalsjl.gob.pe',
            'location'        => 'San Juan de Lurigancho, Lima, Perú',
            'default_reason'  => 'Soy el autor del documento',
            'tsa_url'         => '',
            'tsa_user'        => '',
            'tsa_pass'        => '',
            'pos_x_jefe'      => 510,
            'pos_y_jefe'      => 475,
            'pos_x_director'  => 140,
            'pos_y_director'  => 475,
            'visible_position'=> false
        ];
    }

    private static function leerJsonArchivo($path) {
        if (!file_exists($path)) return [];
        $raw = @file_get_contents($path);
        if (!$raw) return [];
        $dec = @json_decode($raw, true);
        return is_array($dec) ? $dec : [];
    }

    /**
     * Extrae client_id, client_secret y token_url de cualquier variante del archivo oficial fwAuthorization.json de PCM.
     */
    public static function extraerCredencialesFw(array $json) {
        $out = [];
        $candidates = [$json];
        foreach (['fwAuthorization', 'authorization', 'credentials', 'data'] as $k) {
            if (isset($json[$k]) && is_array($json[$k])) {
                $candidates[] = $json[$k];
            }
        }
        foreach ($candidates as $c) {
            if (empty($out['client_id'])) {
                foreach (['client_id', 'clientId', 'id'] as $k) {
                    if (!empty($c[$k]) && is_string($c[$k])) { $out['client_id'] = trim($c[$k]); break; }
                }
            }
            if (empty($out['client_secret'])) {
                foreach (['client_secret', 'clientSecret', 'secret'] as $k) {
                    if (!empty($c[$k]) && is_string($c[$k])) { $out['client_secret'] = trim($c[$k]); break; }
                }
            }
            if (empty($out['token_url'])) {
                foreach (['token_url', 'tokenUrl', 'url_token', 'url'] as $k) {
                    if (!empty($c[$k]) && is_string($c[$k])) { $out['token_url'] = trim($c[$k]); break; }
                }
            }
        }
        return $out;
    }

    public static function get() {
        $cfg = self::defaults();

        // 1. Variables de entorno (Railway / Docker / Apache SetEnv)
        $envMap = [
            'client_id'       => 'FIRMAPERU_CLIENT_ID',
            'client_secret'   => 'FIRMAPERU_CLIENT_SECRET',
            'token_url'       => 'FIRMAPERU_TOKEN_URL',
            'local_port'      => 'FIRMAPERU_PORT',
            'signature_level' => 'FIRMAPERU_LEVEL',
            'contact_info'    => 'FIRMAPERU_CONTACT',
            'tsa_url'         => 'FIRMAPERU_TSA_URL',
            'tsa_user'        => 'FIRMAPERU_TSA_USER',
            'tsa_pass'        => 'FIRMAPERU_TSA_PASS',
            'stamp_image'     => 'FIRMAPERU_STAMP_IMG'
        ];
        foreach ($envMap as $key => $envVar) {
            $val = getenv($envVar);
            if ($val !== false && trim((string)$val) !== '') {
                $cfg[$key] = ($key === 'local_port') ? (int)$val : trim((string)$val);
            }
        }

        // 2. Archivo de configuración guardado desde el panel AdminConfiguracion
        $saved = self::leerJsonArchivo(self::rutaConfigJson());
        if (!empty($saved)) {
            foreach ($saved as $k => $v) {
                if (array_key_exists($k, $cfg) && $v !== null) {
                    $cfg[$k] = $v;
                }
            }
        }

        // 3. Archivo oficial PCM fwAuthorization.json (si existe en config/, tiene prioridad en credenciales)
        $fwRaw = self::leerJsonArchivo(self::rutaFwJson());
        if (!empty($fwRaw)) {
            $fwCreds = self::extraerCredencialesFw($fwRaw);
            foreach ($fwCreds as $k => $v) {
                if ($v !== '') $cfg[$k] = $v;
            }
        }

        $cfg['local_port'] = (int)($cfg['local_port'] ?: 48596);
        $cfg['signature_style'] = (int)($cfg['signature_style'] ?? 1);
        $cfg['stamp_text_size'] = (int)($cfg['stamp_text_size'] ?: 10);
        $cfg['stamp_word_wrap'] = (int)($cfg['stamp_word_wrap'] ?: 37);
        $cfg['pos_x_jefe'] = (int)($cfg['pos_x_jefe'] ?? 510);
        $cfg['pos_y_jefe'] = (int)($cfg['pos_y_jefe'] ?? 475);
        $cfg['pos_x_director'] = (int)($cfg['pos_x_director'] ?? 140);
        $cfg['pos_y_director'] = (int)($cfg['pos_y_director'] ?? 475);
        $cfg['visible_position'] = !empty($cfg['visible_position']);

        return $cfg;
    }

    public static function estaConfigurado() {
        $c = self::get();
        return !empty($c['enabled'])
            && trim((string)$c['client_id']) !== ''
            && trim((string)$c['client_secret']) !== ''
            && trim((string)$c['token_url']) !== '';
    }

    public static function obtenerUrlSello($baseUrl) {
        $c = self::get();
        $rel = ltrim((string)($c['stamp_image'] ?? ''), '/');
        $root = dirname(__DIR__);
        if ($rel !== '' && file_exists($root . '/' . $rel)) {
            return rtrim($baseUrl, '/') . '/' . $rel;
        }
        if (file_exists($root . '/public/img/hsjl.png')) {
            return rtrim($baseUrl, '/') . '/public/img/hsjl.png';
        }
        return rtrim($baseUrl, '/') . '/public/img/logo.png';
    }

    public static function guardar(array $input) {
        $actual = self::get();
        $nuevo = $actual;

        $camposTexto = ['client_id', 'token_url', 'signature_level', 'theme', 'contact_info', 'location', 'default_reason', 'tsa_url', 'tsa_user', 'stamp_image'];
        foreach ($camposTexto as $k) {
            if (isset($input[$k])) {
                $nuevo[$k] = trim((string)$input[$k]);
            }
        }
        if (isset($input['client_secret']) && trim((string)$input['client_secret']) !== '') {
            $nuevo['client_secret'] = trim((string)$input['client_secret']);
        }
        if (isset($input['tsa_pass']) && trim((string)$input['tsa_pass']) !== '') {
            $nuevo['tsa_pass'] = trim((string)$input['tsa_pass']);
        }
        $camposInt = ['local_port', 'signature_style', 'stamp_text_size', 'stamp_word_wrap', 'pos_x_jefe', 'pos_y_jefe', 'pos_x_director', 'pos_y_director'];
        foreach ($camposInt as $k) {
            if (isset($input[$k]) && $input[$k] !== '') {
                $nuevo[$k] = (int)$input[$k];
            }
        }
        if (isset($input['enabled'])) {
            $nuevo['enabled'] = ($input['enabled'] === true || $input['enabled'] === '1' || $input['enabled'] === 1 || $input['enabled'] === 'true');
        }
        if (isset($input['visible_position'])) {
            $nuevo['visible_position'] = ($input['visible_position'] === true || $input['visible_position'] === '1' || $input['visible_position'] === 1 || $input['visible_position'] === 'true');
        }

        $ok = @file_put_contents(self::rutaConfigJson(), json_encode($nuevo, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $ok !== false;
    }

    /**
     * Importa directamente el archivo fwAuthorization.json entregado por PCM.
     */
    public static function importarFwAuthorizationJson($rawContent) {
        $dec = @json_decode($rawContent, true);
        if (!is_array($dec)) {
            return ['ok' => false, 'mensaje' => 'El archivo no es un JSON válido.'];
        }
        $creds = self::extraerCredencialesFw($dec);
        if (empty($creds['client_id']) || empty($creds['client_secret'])) {
            return ['ok' => false, 'mensaje' => 'El JSON no contiene client_id y client_secret válidos de Firma Perú (fwAuthorization.json).'];
        }
        @file_put_contents(self::rutaFwJson(), json_encode($dec, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        self::guardar($creds);
        return ['ok' => true, 'mensaje' => 'Archivo fwAuthorization.json importado y activado correctamente.'];
    }

    /**
     * Solicita el token JWT oficial al servidor de seguridad de Firma Perú (PCM).
     */
    public static function solicitarJwtPcm() {
        $cfg = self::get();
        if (!self::estaConfigurado()) {
            return ['ok' => false, 'error' => 'Firma Perú aún no cuenta con credenciales (fwAuthorization.json).'];
        }
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'error' => 'La extensión PHP cURL no está habilitada en el servidor.'];
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $cfg['token_url'],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'client_id'     => $cfg['client_id'],
                'client_secret' => $cfg['client_secret']
            ]),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 12,
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false || $curlErr !== '') {
            return ['ok' => false, 'error' => 'No se pudo conectar con PCM Firma Perú: ' . $curlErr];
        }

        $body = trim((string)$response);
        if ($httpCode < 200 || $httpCode >= 300 || $body === '') {
            return ['ok' => false, 'error' => "PCM devolvió HTTP $httpCode. Verifique sus credenciales fwAuthorization.json y que la IP/dominio del servidor esté autorizada."];
        }

        // PCM devuelve el JWT plano (eyJ...) o un JSON { token / access_token }
        $decoded = @json_decode($body, true);
        if (is_array($decoded)) {
            $jwt = $decoded['token'] ?? $decoded['access_token'] ?? '';
            if ($jwt !== '') {
                return ['ok' => true, 'token' => $jwt];
            }
            return ['ok' => false, 'error' => 'Respuesta inesperada de PCM: ' . substr($body, 0, 180)];
        }

        return ['ok' => true, 'token' => $body];
    }
}
?>
