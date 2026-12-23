<?php
/**
 * Inicializador automático e idempotente de la base de datos para contenedores (Railway / Render / Docker).
 * Solo se ejecuta por CLI al arrancar el contenedor y únicamente importa docs/bd_capa.sql si la BD está vacía.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

$sqlFile = dirname(__DIR__) . '/docs/bd_capa.sql';
if (!file_exists($sqlFile)) {
    fwrite(STDERR, "[DB-INIT] No se encontró docs/bd_capa.sql; se omite inicialización.\n");
    exit(0);
}

$mysqlUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
if ($mysqlUrl !== '') {
    $parts = parse_url($mysqlUrl);
    $host = $parts['host'] ?? '127.0.0.1';
    $port = (string)($parts['port'] ?? '3306');
    $db   = isset($parts['path']) ? ltrim($parts['path'], '/') : 'railway';
    $user = $parts['user'] ?? 'root';
    $pass = $parts['pass'] ?? '';
} else {
    $host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: '';
    $port = getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: '3306';
    $db   = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'bd_capa';
    $user = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
    $pass = getenv('DB_PASS') ?: getenv('MYSQLPASSWORD') ?: '';
}

if ($host === '') {
    fwrite(STDOUT, "[DB-INIT] Sin host MySQL configurado en variables de entorno; se omite.\n");
    exit(0);
}

// Esperar a que MySQL esté listo (hasta 30s)
$pdo = null;
$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
for ($attempt = 1; $attempt <= 15; $attempt++) {
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]);
        break;
    } catch (Throwable $e) {
        fwrite(STDOUT, "[DB-INIT] Esperando MySQL ({$attempt}/15): {$e->getMessage()}\n");
        sleep(2);
    }
}

if (!$pdo) {
    fwrite(STDERR, "[DB-INIT] No se pudo conectar a MySQL tras 15 intentos. Apache arrancará de todas formas.\n");
    exit(0);
}

$asegurarMigraciones = function (PDO $pdo, string $db) {
    try {
        $stmt = $pdo->prepare(
            "SELECT CHARACTER_MAXIMUM_LENGTH
             FROM information_schema.columns
             WHERE table_schema = ? AND table_name = 'tm_usuario' AND column_name = 'usu_pass'
             LIMIT 1"
        );
        $stmt->execute([$db]);
        $maxLen = (int)$stmt->fetchColumn();
        if ($maxLen > 0 && $maxLen < 255) {
            $pdo->exec("ALTER TABLE tm_usuario MODIFY COLUMN usu_pass VARCHAR(255) NOT NULL");
            fwrite(STDOUT, "[DB-INIT] Migración aplicada: tm_usuario.usu_pass ampliada de VARCHAR({$maxLen}) a VARCHAR(255).\n");
        }
    } catch (Throwable $e) {
        fwrite(STDERR, "[DB-INIT] Advertencia en migración de tm_usuario.usu_pass: {$e->getMessage()}\n");
    }
};

try {
    $exists = $pdo->query("SHOW TABLES LIKE 'tm_usuario'")->fetchColumn();
    if ($exists) {
        fwrite(STDOUT, "[DB-INIT] La base de datos '{$db}' ya está inicializada (tabla tm_usuario existe).\n");
        $asegurarMigraciones($pdo, $db);
        exit(0);
    }
} catch (Throwable $e) {
    fwrite(STDERR, "[DB-INIT] Error consultando tablas: {$e->getMessage()}\n");
    exit(0);
}

fwrite(STDOUT, "[DB-INIT] Base de datos '{$db}' vacía. Importando docs/bd_capa.sql...\n");

$runImport = function (array $extraFlags) use ($host, $port, $user, $pass, $db, $sqlFile) {
    $cmd = array_merge(
        ['mysql', '--default-character-set=utf8mb4', '--max_allowed_packet=64M', '-h', $host, '-P', $port, '-u', $user],
        $extraFlags,
        [$db]
    );
    $descriptors = [
        0 => ['file', $sqlFile, 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w']
    ];
    $env = $_ENV;
    $env['MYSQL_PWD'] = $pass;
    $env['PATH'] = getenv('PATH') ?: '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin';

    $proc = proc_open($cmd, $descriptors, $pipes, null, $env);
    if (!is_resource($proc)) {
        return [1, 'No se pudo iniciar el proceso mysql'];
    }
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($proc);
    return [$code, trim($stderr . "\n" . $stdout)];
};

// Intentar con TLS sin verificación de certificado (compatible con MySQL 9 + caching_sha2_password) y respaldo sin SSL
[$code, $out] = $runImport(['--ssl', '--skip-ssl-verify-server-cert']);
if ($code !== 0) {
    fwrite(STDERR, "[DB-INIT] Primer intento falló (código {$code}): {$out}\n[DB-INIT] Reintentando sin flags SSL...\n");
    [$code, $out] = $runImport(['--skip-ssl']);
}

if ($code === 0) {
    $asegurarMigraciones($pdo, $db);
    $count = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();
    fwrite(STDOUT, "[DB-INIT] Importación completada con éxito. Tablas creadas en '{$db}': {$count}.\n");
} else {
    fwrite(STDERR, "[DB-INIT] Error al importar SQL (código {$code}): {$out}\n");
}

exit(0);
