<?php
    date_default_timezone_set('America/Lima');
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }

    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    class Conectar {
        protected $dbh;

        private static function env($key, $default = null) {
            $val = getenv($key);
            if ($val !== false && $val !== '') return $val;
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') return $_ENV[$key];
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') return $_SERVER[$key];
            return $default;
        }

        protected function Conexion() {
            try {
                // Soporta variables estándar (Render/Docker) y variables nativas de Railway (MYSQL*)
                $mysqlUrl = self::env('MYSQL_URL', self::env('DATABASE_URL'));
                if ($mysqlUrl) {
                    $parts = parse_url($mysqlUrl);
                    $host = $parts['host'] ?? '127.0.0.1';
                    $port = $parts['port'] ?? 3306;
                    $db   = isset($parts['path']) ? ltrim($parts['path'], '/') : 'bd_capa';
                    $user = $parts['user'] ?? 'root';
                    $pass = $parts['pass'] ?? '';
                } else {
                    $host = self::env('DB_HOST', self::env('MYSQLHOST', 'localhost'));
                    $port = self::env('DB_PORT', self::env('MYSQLPORT', '3306'));
                    $db   = self::env('DB_NAME', self::env('MYSQLDATABASE', 'bd_capa'));
                    $user = self::env('DB_USER', self::env('MYSQLUSER', 'root'));
                    $pass = self::env('DB_PASS', self::env('MYSQLPASSWORD', ''));
                }

                $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
                $conectar = $this->dbh = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
                return $conectar;

            } catch (Exception $e) {
                error_log("Error de conexion con la base de datos: " . $e->getMessage());
                http_response_code(500);
                die("¡Error interno de conexión con la base de datos!");
            }
        }

        public static function getPdo() {
            $inst = new self();
            return $inst->Conexion();
        }

        public static function csrfToken() {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            return $_SESSION['csrf_token'];
        }

        public static function verificarCsrf() {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') return true;
            $sessionToken = $_SESSION['csrf_token'] ?? '';
            if ($sessionToken === '') return true;
            $reqToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
            if ($reqToken === '' || !hash_equals($sessionToken, (string)$reqToken)) {
                if (ob_get_length()) ob_clean();
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["ok" => false, "error" => "Token de seguridad (CSRF) inválido o expirado. Recargue la página."]);
                exit();
            }
            return true;
        }

        public static function verificarRateLimit($bucketKey, $maxAttempts = 15, $windowSeconds = 300) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'hsjl_rl_' . hash('sha256', $bucketKey . '|' . $ip) . '.json';
            $now = time();
            $data = ["count" => 0, "reset" => $now + $windowSeconds];

            if (file_exists($file)) {
                $parsed = @json_decode(@file_get_contents($file), true);
                if (is_array($parsed) && ($parsed["reset"] ?? 0) > $now) {
                    $data = $parsed;
                }
            }

            if ($data["count"] >= $maxAttempts) {
                return false;
            }

            $data["count"]++;
            @file_put_contents($file, json_encode($data), LOCK_EX);
            return true;
        }

        public static function requerirSesion($rolesPermitidos = [], $validarCsrf = false) {
            if (!isset($_SESSION["usu_id"]) || (int)$_SESSION["usu_id"] <= 0) {
                if (ob_get_length()) ob_clean();
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(["ok" => false, "error" => "Sesión no válida o expirada."]);
                exit();
            }
            if (!empty($rolesPermitidos)) {
                $rolActual = (int)($_SESSION["rol_id"] ?? 0);
                if (!in_array($rolActual, $rolesPermitidos, true)) {
                    if (ob_get_length()) ob_clean();
                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(["ok" => false, "error" => "No tiene permisos para realizar esta acción."]);
                    exit();
                }
            }
            if ($validarCsrf) {
                self::verificarCsrf();
            }
        }

        public static function requerirSesionOConsulta($persIdRequerido = null) {
            if (isset($_SESSION["usu_id"]) && (int)$_SESSION["usu_id"] > 0) {
                return;
            }
            $persAutorizado = (int)($_SESSION["consulta_autorizada_pers_id"] ?? 0);
            if ($persAutorizado > 0 && ($persIdRequerido === null || $persAutorizado === (int)$persIdRequerido)) {
                return;
            }
            if (ob_get_length()) ob_clean();
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["ok" => false, "error" => "Debe validar su código de acceso primero."]);
            exit();
        }

        public function set_names() {
            return $this->dbh->query("SET NAMES 'utf8mb4'");
        }

        public static function ruta() {
            $appUrl = self::env('APP_URL');
            if ($appUrl) {
                return rtrim($appUrl, '/') . '/';
            }

            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            $scheme = $isHttps ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

            // En XAMPP local conserva el subdirectorio /Constancias_V10/
            if (stripos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
                return "{$scheme}://{$host}/Constancias_V10/";
            }
            return "{$scheme}://{$host}/";
        }
    }
?>
