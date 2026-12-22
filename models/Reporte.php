<?php
    class Reporte extends Conectar {

        private static $auditoriaTableReady = false;

        /* ========================================================
           0. INICIALIZAR TABLA DE AUDITORÍA DE CAMBIOS (SI NO EXISTE)
           ======================================================== */
        private static function ensureAuditoriaTable($con) {
            if (self::$auditoriaTableReady) {
                return;
            }
            $sql = "CREATE TABLE IF NOT EXISTS tm_auditoria (
                        aud_id INT AUTO_INCREMENT PRIMARY KEY,
                        usu_id INT NULL,
                        usu_nombre VARCHAR(180) NULL,
                        accion VARCHAR(30) NOT NULL,
                        modulo VARCHAR(80) NOT NULL,
                        registro_id VARCHAR(60) NULL,
                        descripcion TEXT NOT NULL,
                        datos_detalle TEXT NULL,
                        ip_address VARCHAR(45) NULL,
                        fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                        INDEX idx_aud_fecha (fech_crea),
                        INDEX idx_aud_modulo (modulo),
                        INDEX idx_aud_accion (accion)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $con->exec($sql);
            self::$auditoriaTableReady = true;
        }

        /* ========================================================
           0B. REGISTRAR CAMBIO EN BITÁCORA DEL SISTEMA (USO GLOBAL)
           ======================================================== */
        public static function log($accion, $modulo, $descripcion, $registro_id = null, $datos_detalle = null, $notificar_tipo = null) {
            try {
                $inst = new self();
                $con = $inst->conexion();
                $con->query("SET NAMES 'utf8mb4'");
                self::ensureAuditoriaTable($con);

                $usuId = isset($_SESSION["usu_id"]) ? (int)$_SESSION["usu_id"] : null;
                $nom = isset($_SESSION["usu_nom"]) ? trim($_SESSION["usu_nom"]) : '';
                $ape = isset($_SESSION["usu_ape"]) ? trim($_SESSION["usu_ape"]) : '';
                $usuNombre = trim($nom . ' ' . $ape);
                if ($usuNombre === '') {
                    $usuNombre = $usuId ? ('Usuario #' . $usuId) : 'Sistema';
                }

                $ip = $_SERVER['REMOTE_ADDR'] ?? 'Sistema';
                $detalleStr = null;
                if ($datos_detalle !== null) {
                    $detalleStr = is_string($datos_detalle) ? $datos_detalle : json_encode($datos_detalle, JSON_UNESCAPED_UNICODE);
                }

                $sql = "INSERT INTO tm_auditoria (usu_id, usu_nombre, accion, modulo, registro_id, descripcion, datos_detalle, ip_address, fech_crea)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $con->prepare($sql);
                $stmt->bindValue(1, $usuId, $usuId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(2, $usuNombre, PDO::PARAM_STR);
                $stmt->bindValue(3, strtoupper(trim($accion)), PDO::PARAM_STR);
                $stmt->bindValue(4, trim($modulo), PDO::PARAM_STR);
                $stmt->bindValue(5, $registro_id !== null ? (string)$registro_id : null, $registro_id === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(6, $descripcion, PDO::PARAM_STR);
                $stmt->bindValue(7, $detalleStr, $detalleStr === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(8, $ip, PDO::PARAM_STR);
                $stmt->execute();

                if ($notificar_tipo !== null) {
                    $msgNotif = '<strong>[' . htmlspecialchars($usuNombre, ENT_QUOTES, 'UTF-8') . ']</strong> ' . $descripcion;
                    $sqlNotif = "INSERT INTO tm_notificaciones (tipo, mensaje, modulo, estado_lectura, fech_crea) VALUES (?, ?, ?, 0, NOW())";
                    $stmtN = $con->prepare($sqlNotif);
                    $stmtN->bindValue(1, $notificar_tipo, PDO::PARAM_STR);
                    $stmtN->bindValue(2, $msgNotif, PDO::PARAM_STR);
                    $stmtN->bindValue(3, trim($modulo), PDO::PARAM_STR);
                    $stmtN->execute();
                }
            } catch (Throwable $e) {
                error_log("Error en Reporte::log: " . $e->getMessage());
            }
        }

        /* ========================================================
           1. LISTAR BITÁCORA DE AUDITORÍA CON FILTROS Y RESUMEN
           ======================================================== */
        public function get_auditoria($modulo = '', $accion = '', $fecha_inicio = '', $fecha_fin = '') {
            try {
                $con = parent::conexion();
                $con->query("SET NAMES 'utf8mb4'");
                self::ensureAuditoriaTable($con);

                $where = " WHERE 1=1";
                $params = [];

                if (!empty($modulo)) {
                    $where .= " AND modulo = ?";
                    $params[] = $modulo;
                }
                if (!empty($accion)) {
                    $where .= " AND accion = ?";
                    $params[] = strtoupper($accion);
                }
                if (!empty($fecha_inicio) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_inicio)) {
                    $where .= " AND DATE(fech_crea) >= ?";
                    $params[] = $fecha_inicio;
                }
                if (!empty($fecha_fin) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_fin)) {
                    $where .= " AND DATE(fech_crea) <= ?";
                    $params[] = $fecha_fin;
                }

                $sql = "SELECT aud_id, usu_id, usu_nombre, accion, modulo, registro_id, descripcion, datos_detalle, ip_address, fech_crea
                        FROM tm_auditoria
                        $where
                        ORDER BY aud_id DESC
                        LIMIT 500";
                $stmt = $con->prepare($sql);
                foreach ($params as $i => $val) {
                    $stmt->bindValue($i + 1, $val, PDO::PARAM_STR);
                }
                $stmt->execute();
                $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $sqlHoy = "SELECT COUNT(*) FROM tm_auditoria WHERE DATE(fech_crea) = CURDATE()";
                $cambiosHoy = (int)$con->query($sqlHoy)->fetchColumn();

                $sqlTotal = "SELECT COUNT(*) FROM tm_auditoria";
                $totalAuditoria = (int)$con->query($sqlTotal)->fetchColumn();

                $sqlModulos = "SELECT DISTINCT modulo FROM tm_auditoria ORDER BY modulo ASC";
                $modulos = $con->query($sqlModulos)->fetchAll(PDO::FETCH_COLUMN);

                return [
                    "registros" => $registros,
                    "resumen" => [
                        "cambios_hoy" => $cambiosHoy,
                        "total_auditoria" => $totalAuditoria,
                        "modulos" => $modulos
                    ]
                ];
            } catch (Exception $e) {
                return ["error" => $e->getMessage()];
            }
        }

        /* ========================================================
           2. MOTOR DE AUDITORÍA: DETECTA INCIDENCIAS EN TIEMPO REAL
           ======================================================== */
        public function get_notificaciones_reportes(){
            try {
                $conectar = parent::conexion();
                $conectar->query("SET NAMES 'utf8'");

                // Si es Usuario Estándar (rol_id = 1), mostrar capacitaciones programadas como notificaciones
                if (isset($_SESSION["rol_id"]) && (int)$_SESSION["rol_id"] === 1) {
                    $sqlUser = "SELECT 
                                    tem_id,
                                    tem_nom,
                                    modalidad,
                                    fecha_inicio,
                                    fech_crea
                                FROM tm_tema
                                WHERE est = 1 AND fase_estado = 'PLANIFICADO'
                                ORDER BY COALESCE(fecha_inicio, fech_crea) DESC
                                LIMIT 20";
                    $stmtU = $conectar->prepare($sqlUser);
                    $stmtU->execute();
                    $rowsU = $stmtU->fetchAll(PDO::FETCH_ASSOC);

                    $notifsUsuario = [];
                    foreach ($rowsU as $r) {
                        $fechaProg = (!empty($r['fecha_inicio']) && $r['fecha_inicio'] !== '0000-00-00')
                            ? date('d/m/Y', strtotime($r['fecha_inicio']))
                            : 'Por confirmar';
                        $notifsUsuario[] = [
                            'notif_id' => 'PROG-' . $r['tem_id'],
                            'tipo' => 'info',
                            'mensaje' => 'Nueva capacitación programada: <strong>' . htmlspecialchars($r['tem_nom'], ENT_QUOTES, 'UTF-8') . '</strong> (' . htmlspecialchars($r['modalidad'] ?: 'Presencial', ENT_QUOTES, 'UTF-8') . ' - Inicio: ' . $fechaProg . ').',
                            'modulo' => 'Programación Académica',
                            'estado_lectura' => 0,
                            'fecha' => $r['fech_crea'] ?? date('Y-m-d H:i:s')
                        ];
                    }
                    return $notifsUsuario;
                }
                
                $alertas_dinamicas = [];
                $hoy = date('Y-m-d H:i:s');

                // AUDITORÍA 1: PDP Finalizado pero sin Ejecución Presupuestal
                $sql1 = "SELECT pdp_id, nombre_formacion, fech_crea 
                         FROM tm_pdp 
                         WHERE estado_pdp = 'Finalizado' 
                         AND (CAST(IFNULL(costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(costos_indirectos, 0) AS DECIMAL(10,2))) = 0 
                         AND est = 1";
                $stmt1 = $conectar->prepare($sql1);
                $stmt1->execute();
                $res1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($res1 as $row) {
                    $alertas_dinamicas[] = [
                        'notif_id' => 'AUDIT-P-' . $row['pdp_id'],
                        'tipo' => 'warning',
                        'mensaje' => 'El PDP <strong>' . htmlspecialchars($row['nombre_formacion'], ENT_QUOTES, 'UTF-8') . '</strong> ha sido finalizado con <strong>S/ 0.00</strong> de ejecución presupuestal.',
                        'modulo' => 'Presupuesto PDP',
                        'estado_lectura' => 0,
                        'fecha' => $row['fech_crea']
                    ];
                }

                // AUDITORÍA 2: Temas Concluidos con Asistencias en Blanco ("No definido")
                $sql2 = "SELECT t.tem_id, t.tem_nom, COUNT(tp.temd_id) as total_vacios 
                         FROM tm_tema t 
                         INNER JOIN td_tema_personal tp ON t.tem_id = tp.tem_id 
                         WHERE t.fase_estado = 'CONCLUIDO' 
                         AND tp.pon_ds = 'No definido' 
                         AND tp.est = 1 AND t.est = 1
                         GROUP BY t.tem_id, t.tem_nom";
                $stmt2 = $conectar->prepare($sql2);
                $stmt2->execute();
                $res2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($res2 as $row) {
                    $alertas_dinamicas[] = [
                        'notif_id' => 'AUDIT-A-' . $row['tem_id'],
                        'tipo' => 'danger',
                        'mensaje' => 'El curso <strong>' . htmlspecialchars($row['tem_nom'], ENT_QUOTES, 'UTF-8') . '</strong> está CONCLUIDO, pero tiene <strong>' . $row['total_vacios'] . ' participantes</strong> sin fechas de asistencia registradas.',
                        'modulo' => 'Asistencias',
                        'estado_lectura' => 0,
                        'fecha' => $hoy
                    ];
                }

                // AUDITORÍA 3: Temas Planificados sin Ningún Participante Registrado
                $sql3 = "SELECT t.tem_id, t.tem_nom, t.fech_crea 
                         FROM tm_tema t 
                         LEFT JOIN td_tema_personal tp ON t.tem_id = tp.tem_id AND tp.est = 1
                         WHERE t.est = 1 
                         GROUP BY t.tem_id, t.tem_nom, t.fech_crea 
                         HAVING COUNT(tp.temd_id) = 0";
                $stmt3 = $conectar->prepare($sql3);
                $stmt3->execute();
                $res3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($res3 as $row) {
                    $alertas_dinamicas[] = [
                        'notif_id' => 'AUDIT-V-' . $row['tem_id'],
                        'tipo' => 'info',
                        'mensaje' => 'El tema <strong>' . htmlspecialchars($row['tem_nom'], ENT_QUOTES, 'UTF-8') . '</strong> fue creado en el portafolio pero <strong>no tiene ningún participante</strong> asignado.',
                        'modulo' => 'Portafolio de Temas',
                        'estado_lectura' => 0,
                        'fecha' => $row['fech_crea']
                    ];
                }

                // AUDITORÍA 4: Temas Concluidos sin Fecha de Inicio o sin Duración en Horas
                $sql4 = "SELECT tem_id, tem_nom, fech_crea
                         FROM tm_tema
                         WHERE est = 1 AND fase_estado = 'CONCLUIDO'
                         AND (
                             fecha_inicio IS NULL
                             OR CAST(fecha_inicio AS CHAR) IN ('', '0000-00-00')
                             OR CAST(IFNULL(duracion_horas, 0) AS DECIMAL(10,2)) <= 0
                         )";
                $stmt4 = $conectar->prepare($sql4);
                $stmt4->execute();
                $res4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);

                foreach($res4 as $row) {
                    $alertas_dinamicas[] = [
                        'notif_id' => 'AUDIT-F-' . $row['tem_id'],
                        'tipo' => 'warning',
                        'mensaje' => 'El curso <strong>' . htmlspecialchars($row['tem_nom'], ENT_QUOTES, 'UTF-8') . '</strong> está CONCLUIDO pero carece de <strong>fecha de inicio o duración en horas</strong> válidas.',
                        'modulo' => 'Portafolio de Temas',
                        'estado_lectura' => 0,
                        'fecha' => $row['fech_crea'] ?? $hoy
                    ];
                }

                // AUDITORÍA 5: Personal Activo sin Unidad Orgánica o sin Condición Laboral
                $sql5 = "SELECT COUNT(*) as total_incompletos
                         FROM tm_personal
                         WHERE est = 1
                         AND (
                             pers_unidad_organica IS NULL OR TRIM(pers_unidad_organica) = ''
                             OR pers_condicion IS NULL OR TRIM(pers_condicion) = ''
                         )";
                $incompletos = (int)$conectar->query($sql5)->fetchColumn();
                if ($incompletos > 0) {
                    $alertas_dinamicas[] = [
                        'notif_id' => 'AUDIT-D-PERS',
                        'tipo' => 'warning',
                        'mensaje' => 'Existen <strong>' . $incompletos . ' trabajadores activos</strong> sin Unidad Orgánica o Condición Laboral asignada (impacta en las brechas del Dashboard).',
                        'modulo' => 'Personal',
                        'estado_lectura' => 0,
                        'fecha' => $hoy
                    ];
                }

                // Juntar con las Notificaciones de la tabla tm_notificaciones
                $sql_manual = "SELECT notif_id, tipo, mensaje, modulo, estado_lectura, fech_crea AS fecha FROM tm_notificaciones ORDER BY fech_crea DESC LIMIT 300";
                $stmt_manual = $conectar->prepare($sql_manual);
                $stmt_manual->execute();
                $res_manual = $stmt_manual->fetchAll(PDO::FETCH_ASSOC);

                $todas_las_alertas = array_merge($alertas_dinamicas, $res_manual);

                usort($todas_las_alertas, function($a, $b) {
                    return strtotime($b['fecha'] ?? '1970-01-01') - strtotime($a['fecha'] ?? '1970-01-01');
                });

                return $todas_las_alertas;

            } catch (Exception $e) {
                return array("error" => $e->getMessage());
            }
        }   

        /* ========================================================
           3. OBTENER DETALLE DE ALERTA / NOTIFICACIÓN
           ======================================================== */
        public function get_reporte_id($notif_id){
            try {
                if (strpos($notif_id, 'AUDIT-') === 0) {
                    return [[
                        "notif_id" => $notif_id,
                        "modulo" => "Auditoría Automática del Sistema",
                        "mensaje" => "Esta es una alerta generada automáticamente por el motor de auditoría al detectar una inconsistencia en los registros. Por favor, revise el módulo correspondiente para subsanar el error.",
                        "fecha" => date('Y-m-d H:i:s')
                    ]];
                }

                $conectar = parent::conexion();
                $conectar->query("SET NAMES 'utf8'");
                
                $sql_update = "UPDATE tm_notificaciones SET estado_lectura = 1 WHERE notif_id = ?";
                $stmt_update = $conectar->prepare($sql_update);
                $stmt_update->bindValue(1, $notif_id, PDO::PARAM_INT);
                $stmt_update->execute();

                $sql = "SELECT notif_id, tipo, mensaje, modulo, estado_lectura, fech_crea AS fecha FROM tm_notificaciones WHERE notif_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $notif_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            } catch (Exception $e) {
                return array("error" => $e->getMessage());
            }
        }

        /* ========================================================
           4. MARCAR TODAS LAS NOTIFICACIONES COMO LEÍDAS
           ======================================================== */
        public function marcar_todas_leidas() {
            try {
                $conectar = parent::conexion();
                $conectar->query("SET NAMES 'utf8'");
                $sql = "UPDATE tm_notificaciones SET estado_lectura = 1 WHERE estado_lectura = 0";
                $stmt = $conectar->prepare($sql);
                return $stmt->execute();
            } catch (Exception $e) {
                error_log("Error en marcar_todas_leidas: " . $e->getMessage());
                return false;
            }
        }
    }
?>
