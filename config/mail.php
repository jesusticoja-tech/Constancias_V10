<?php
$cfg = [];

// 1. Intentar leer configuración persistida en MySQL (ideal para Render/Railway/Docker)
if (class_exists('Conectar')) {
    try {
        $pdoMail = Conectar::getPdo();
        $pdoMail->exec("CREATE TABLE IF NOT EXISTS tm_configuracion (
            cfg_clave VARCHAR(80) PRIMARY KEY,
            cfg_valor MEDIUMTEXT NULL,
            fech_act DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $stmtCfg = $pdoMail->prepare("SELECT cfg_valor FROM tm_configuracion WHERE cfg_clave = 'smtp_config' LIMIT 1");
        $stmtCfg->execute();
        $rowCfg = $stmtCfg->fetch(PDO::FETCH_ASSOC);
        if ($rowCfg && !empty($rowCfg['cfg_valor'])) {
            $parsedDb = @json_decode($rowCfg['cfg_valor'], true);
            if (is_array($parsedDb)) $cfg = $parsedDb;
        }
    } catch (Exception $e) {
        // Fallback silencioso a archivo local
    }
}

// 2. Fallback a archivo JSON local si no hay registro en BD
if (empty($cfg)) {
    $cfgJsonPath = __DIR__ . '/mail_config.json';
    if (file_exists($cfgJsonPath)) {
        $raw = @file_get_contents($cfgJsonPath);
        $parsed = @json_decode($raw, true);
        if (is_array($parsed)) $cfg = $parsed;
    }
}

$envOrCfg = function($envKey, $cfgKey, $default) use ($cfg) {
    $v = getenv($envKey);
    if ($v !== false && $v !== '') return $v;
    return $cfg[$cfgKey] ?? $default;
};

$smtpEnabledEnv = getenv('SMTP_ENABLED');
$smtpEnabled = ($smtpEnabledEnv !== false && $smtpEnabledEnv !== '')
    ? filter_var($smtpEnabledEnv, FILTER_VALIDATE_BOOLEAN)
    : !empty($cfg['enabled']);

if (!defined('SMTP_ENABLED'))    define('SMTP_ENABLED', $smtpEnabled);
if (!defined('SMTP_HOST'))       define('SMTP_HOST', $envOrCfg('SMTP_HOST', 'host', 'smtp.office365.com'));
if (!defined('SMTP_PORT'))       define('SMTP_PORT', (int)$envOrCfg('SMTP_PORT', 'port', 587));
if (!defined('SMTP_SECURE'))     define('SMTP_SECURE', $envOrCfg('SMTP_SECURE', 'secure', 'tls'));
if (!defined('SMTP_USER'))       define('SMTP_USER', $envOrCfg('SMTP_USER', 'user', ''));
if (!defined('SMTP_PASS'))       define('SMTP_PASS', $envOrCfg('SMTP_PASS', 'pass', ''));
if (!defined('SMTP_FROM_EMAIL')) define('SMTP_FROM_EMAIL', $envOrCfg('SMTP_FROM_EMAIL', 'from_email', 'no-reply@hospitalsjl.gob.pe'));
if (!defined('SMTP_FROM_NAME'))  define('SMTP_FROM_NAME', $envOrCfg('SMTP_FROM_NAME', 'from_name', 'Unidad de Recursos Humanos - Equipo de Gestión de la Capacitación y Rendimiento | Hospital SJL'));
?>
