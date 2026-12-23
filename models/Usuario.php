<?php
    class Usuario extends Conectar{

        private static $columnaPassVerificada = false;

        /**
         * Garantiza que tm_usuario.usu_pass tenga longitud suficiente (>= 255) para almacenar hashes bcrypt/argon2
         * sin truncarse en local ni lanzar error 1406 (Data too long) en MySQL estricto de producción.
         */
        public static function asegurarColumnaPassword(PDO $conectar) {
            if (self::$columnaPassVerificada) {
                return;
            }
            try {
                $stmt = $conectar->query(
                    "SELECT CHARACTER_MAXIMUM_LENGTH
                     FROM information_schema.columns
                     WHERE table_schema = DATABASE()
                       AND table_name = 'tm_usuario'
                       AND column_name = 'usu_pass'
                     LIMIT 1"
                );
                $maxLen = (int)$stmt->fetchColumn();
                if ($maxLen > 0 && $maxLen < 255) {
                    $conectar->exec("ALTER TABLE tm_usuario MODIFY COLUMN usu_pass VARCHAR(255) NOT NULL");
                }
                self::$columnaPassVerificada = true;
            } catch (Throwable $e) {
                error_log("Advertencia al verificar columna tm_usuario.usu_pass: " . $e->getMessage());
            }
        }

        /*TODO: Funcion para login de acceso del usuario */
        public function login(){
            $conectar=parent::conexion();
            parent::set_names();
            if(isset($_POST["enviar"])){
                $correo = trim($_POST["usu_correo"]);
                $pass = trim($_POST["usu_pass"]);
                
                if(empty($correo) || empty($pass)){
                    header("Location:".Conectar::ruta()."index.php?m=2");
                    exit();
                }else{
                    if (!Conectar::verificarRateLimit('login_' . strtolower($correo), 12, 300)) {
                        header("Location:".Conectar::ruta()."index.php?m=3");
                        exit();
                    }
                    $sql = "SELECT * FROM tm_usuario WHERE LOWER(TRIM(usu_correo)) = LOWER(?) AND est = 1";
                    $stmt=$conectar->prepare($sql);
                    $stmt->bindValue(1, $correo, PDO::PARAM_STR);
                    $stmt->execute();
                    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $resultado = null;
                    $loginValido = false;
                    foreach ($filas as $fila) {
                        $hashGuardado = trim((string)($fila["usu_pass"] ?? ""));
                        if ($hashGuardado === '') continue;

                        if (password_verify($pass, $hashGuardado)) {
                            $loginValido = true;
                            $resultado = $fila;
                            if (password_needs_rehash($hashGuardado, PASSWORD_DEFAULT)) {
                                try {
                                    self::asegurarColumnaPassword($conectar);
                                    $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);
                                    $upd = $conectar->prepare("UPDATE tm_usuario SET usu_pass = ? WHERE usu_id = ?");
                                    $upd->execute([$nuevoHash, (int)$fila["usu_id"]]);
                                } catch (Throwable $e) {
                                    error_log("Error al rehashear contraseña en login: " . $e->getMessage());
                                }
                            }
                            break;
                        } elseif (hash_equals($hashGuardado, $pass) || (strlen($hashGuardado) === 32 && hash_equals(strtolower($hashGuardado), md5($pass)))) {
                            // Migración transparente de contraseña heredada (texto plano o MD5) a hash seguro
                            $loginValido = true;
                            $resultado = $fila;
                            try {
                                self::asegurarColumnaPassword($conectar);
                                $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);
                                $upd = $conectar->prepare("UPDATE tm_usuario SET usu_pass = ? WHERE usu_id = ?");
                                $upd->execute([$nuevoHash, (int)$fila["usu_id"]]);
                            } catch (Throwable $e) {
                                error_log("Error al migrar contraseña heredada en login: " . $e->getMessage());
                            }
                            break;
                        }
                    }
                    
                    if ($loginValido){
                        session_regenerate_id(true);
                        // Guardar datos básicos en la sesión
                        $_SESSION["usu_id"]=$resultado["usu_id"];
                        $_SESSION["usu_nom"]=$resultado["usu_nom"];
                        $_SESSION["usu_correo"]=$resultado["usu_correo"];
                        
                        // Guardar el Rol, ID del Departamento (Organigrama) y Firma
                        $_SESSION["rol_id"] = isset($resultado["rol_id"]) ? $resultado["rol_id"] : 1; 
                        $_SESSION["org_id"] = isset($resultado["org_id"]) ? $resultado["org_id"] : null;
                        $_SESSION["usu_firma"] = isset($resultado["usu_firma"]) ? $resultado["usu_firma"] : null;

                        /* RUTEO INTELIGENTE POR ROLES */
                        if ($_SESSION["rol_id"] == 2) {
                            header("Location:".Conectar::ruta()."view/Dashboard/");
                        } else if ($_SESSION["rol_id"] == 3) {
                            header("Location:".Conectar::ruta()."view/UsuJefe/");
                        } else {
                            header("Location:".Conectar::ruta()."view/UsuPortal/");
                        }
                        exit();
                    }else{
                        header("Location:".Conectar::ruta()."index.php?m=1");
                        exit();
                    }
                }
            }
        }

        /*TODO: Actualizar la informacion del perfil del usuario segun ID */
        public function update_usuario_perfil($usu_id, $usu_nom, $usu_correo, $usu_pass) {
            $conectar = parent::conexion();
            parent::set_names();
            $passTrim = trim((string)$usu_pass);
            if ($passTrim !== '') {
                self::asegurarColumnaPassword($conectar);
                $hash = password_hash($passTrim, PASSWORD_DEFAULT);
                $sql = "UPDATE tm_usuario SET usu_nom = ?, usu_correo = ?, usu_pass = ? WHERE usu_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $usu_nom, PDO::PARAM_STR);
                $stmt->bindValue(2, $usu_correo, PDO::PARAM_STR);
                $stmt->bindValue(3, $hash, PDO::PARAM_STR);
                $stmt->bindValue(4, (int)$usu_id, PDO::PARAM_INT);
            } else {
                $sql = "UPDATE tm_usuario SET usu_nom = ?, usu_correo = ? WHERE usu_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $usu_nom, PDO::PARAM_STR);
                $stmt->bindValue(2, $usu_correo, PDO::PARAM_STR);
                $stmt->bindValue(3, (int)$usu_id, PDO::PARAM_INT);
            }
            return $stmt->execute();
        }

        /*TODO: Mostrar los datos del usuario dentro del perfil o para editar */
        public function get_usuario_x_id($usu_id) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT usu_id, usu_nom, rol_id, org_id, usu_correo, est FROM tm_usuario WHERE usu_id = ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        /*TODO: Funcion para insertar usuario con Departamento (org_id) */
        public function insert_usuario($usu_nom, $rol_id, $org_id, $usu_correo, $usu_pass) {
            $conectar = parent::conexion();
            parent::set_names();
            self::asegurarColumnaPassword($conectar);
            $org_id = ($org_id == "") ? null : (int)$org_id;
            $hash = password_hash(trim((string)$usu_pass), PASSWORD_DEFAULT);

            $sql = "INSERT INTO tm_usuario (usu_nom, rol_id, org_id, usu_correo, usu_pass, fech_crea, est) VALUES (?, ?, ?, ?, ?, NOW(), 1)";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $stmt->bindValue(2, (int)$rol_id, PDO::PARAM_INT);
            $stmt->bindValue(3, $org_id, $org_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $stmt->bindValue(4, $usu_correo, PDO::PARAM_STR);
            $stmt->bindValue(5, $hash, PDO::PARAM_STR);
            return $stmt->execute();
        }

        /*TODO: Funcion para actualizar usuario con Departamento (org_id) */
        public function update_usuario($usu_id, $usu_nom, $rol_id, $org_id, $usu_correo, $usu_pass) {
            $conectar = parent::conexion();
            parent::set_names();
            $org_id = ($org_id == "") ? null : (int)$org_id;
            $passTrim = trim((string)$usu_pass);

            if ($passTrim !== '' && $passTrim !== '********') {
                self::asegurarColumnaPassword($conectar);
                $hash = password_hash($passTrim, PASSWORD_DEFAULT);
                $sql = "UPDATE tm_usuario SET usu_nom = ?, rol_id = ?, org_id = ?, usu_correo = ?, usu_pass = ? WHERE usu_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $usu_nom, PDO::PARAM_STR);
                $stmt->bindValue(2, (int)$rol_id, PDO::PARAM_INT);
                $stmt->bindValue(3, $org_id, $org_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(4, $usu_correo, PDO::PARAM_STR);
                $stmt->bindValue(5, $hash, PDO::PARAM_STR);
                $stmt->bindValue(6, (int)$usu_id, PDO::PARAM_INT);
            } else {
                $sql = "UPDATE tm_usuario SET usu_nom = ?, rol_id = ?, org_id = ?, usu_correo = ? WHERE usu_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $usu_nom, PDO::PARAM_STR);
                $stmt->bindValue(2, (int)$rol_id, PDO::PARAM_INT);
                $stmt->bindValue(3, $org_id, $org_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(4, $usu_correo, PDO::PARAM_STR);
                $stmt->bindValue(5, (int)$usu_id, PDO::PARAM_INT);
            }
            return $stmt->execute();
        }

        /*TODO: Eliminar usuarios (Borrado Lógico) */
        public function delete_usuario($usu_id) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "UPDATE tm_usuario SET est = 0 WHERE usu_id = ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $usu_id, PDO::PARAM_INT);
            return $stmt->execute();
        }

        /*TODO: Listar todos los usuarios cruzando con tm_organigrama */
        public function get_usuario() {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT 
                        u.usu_id,
                        u.usu_nom,
                        u.usu_correo,
                        u.rol_id,
                        u.org_id,
                        IFNULL(o.org_nom, 'General / Sin Asignar') AS departamento
                    FROM tm_usuario u
                    LEFT JOIN tm_organigrama o ON u.org_id = o.org_id
                    WHERE u.est = 1
                    ORDER BY u.usu_id DESC";
            $stmt = $conectar->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

    }
?>