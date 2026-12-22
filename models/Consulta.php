<?php
class Consulta extends Conectar {

    private static $tablesReady = false;

    private function ensureTables($con) {
        if (self::$tablesReady) return;

        $con->exec("CREATE TABLE IF NOT EXISTS tm_consulta_otp (
            otp_id INT AUTO_INCREMENT PRIMARY KEY,
            pers_id INT NOT NULL,
            correo VARCHAR(180) NOT NULL,
            codigo_hash VARCHAR(255) NOT NULL,
            intentos INT NOT NULL DEFAULT 0,
            usado TINYINT(1) NOT NULL DEFAULT 0,
            expira_en DATETIME NOT NULL,
            fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_otp_pers (pers_id),
            INDEX idx_otp_exp (expira_en)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS tm_descarga_documento (
            desc_id INT AUTO_INCREMENT PRIMARY KEY,
            temd_id INT NOT NULL,
            tem_id INT NOT NULL,
            pers_id INT NOT NULL,
            origen VARCHAR(30) NOT NULL DEFAULT 'CONSULTA_PUBLICA',
            ip_address VARCHAR(45) NULL,
            user_agent VARCHAR(255) NULL,
            fech_descarga DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_desc_temd (temd_id),
            INDEX idx_desc_tem (tem_id),
            INDEX idx_desc_pers (pers_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS tm_emision_documento (
            emi_id INT AUTO_INCREMENT PRIMARY KEY,
            temd_id INT NOT NULL,
            tem_id INT NOT NULL,
            tipo_doc VARCHAR(30) NOT NULL DEFAULT 'Constancia',
            medio VARCHAR(30) NOT NULL DEFAULT 'PDF',
            usu_id INT NULL,
            fech_emision DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_emi_temd (temd_id),
            INDEX idx_emi_tem (tem_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS tm_solicitud_firma (
            sol_id INT AUTO_INCREMENT PRIMARY KEY,
            tem_id INT NOT NULL,
            tipo_doc VARCHAR(30) NOT NULL DEFAULT 'CONSTANCIA',
            org_id INT NULL,
            departamento_nom VARCHAR(180) NULL,
            jefe_usu_id INT NULL,
            jefe_nombre VARCHAR(180) NULL,
            solicitado_por_id INT NOT NULL,
            solicitado_por_nom VARCHAR(180) NOT NULL,
            estado VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE',
            firma_imagen LONGTEXT NULL,
            firma_hash VARCHAR(128) NULL,
            observacion TEXT NULL,
            fech_solicitud DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            fech_respuesta DATETIME NULL,
            INDEX idx_sol_tem (tem_id),
            INDEX idx_sol_estado (estado)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        self::$tablesReady = true;
    }

    public function buscar_por_dni($dniRaw) {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        $dni = trim((string)$dniRaw);
        $sql = "SELECT pers_id, pers_nom, pers_dni, pers_unidad_organica, pers_condicion, pers_correo
                FROM tm_personal
                WHERE est = 1 AND (TRIM(pers_dni) = ? OR (LENGTH(?) = 8 AND LPAD(TRIM(pers_dni), 8, '0') = ?))
                LIMIT 1";
        $stmt = $con->prepare($sql);
        $stmt->bindValue(1, $dni, PDO::PARAM_STR);
        $stmt->bindValue(2, $dni, PDO::PARAM_STR);
        $stmt->bindValue(3, $dni, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function generar_y_guardar_otp($pers_id, $correo) {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        // Invalidar códigos previos sin usar
        $upd = $con->prepare("UPDATE tm_consulta_otp SET usado = 1 WHERE pers_id = ? AND usado = 0");
        $upd->bindValue(1, (int)$pers_id, PDO::PARAM_INT);
        $upd->execute();

        $codigo = (string)random_int(100000, 999999);
        $hash = password_hash($codigo, PASSWORD_DEFAULT);

        $ins = $con->prepare("INSERT INTO tm_consulta_otp (pers_id, correo, codigo_hash, intentos, usado, expira_en, fech_crea)
                              VALUES (?, ?, ?, 0, 0, DATE_ADD(NOW(), INTERVAL 10 MINUTE), NOW())");
        $ins->bindValue(1, (int)$pers_id, PDO::PARAM_INT);
        $ins->bindValue(2, trim($correo), PDO::PARAM_STR);
        $ins->bindValue(3, $hash, PDO::PARAM_STR);
        $ins->execute();

        return $codigo;
    }

    public function validar_otp($pers_id, $codigoIngresado) {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        $sql = "SELECT otp_id, codigo_hash, intentos, expira_en, TIMESTAMPDIFF(SECOND, NOW(), expira_en) AS seg_restantes
                FROM tm_consulta_otp
                WHERE pers_id = ? AND usado = 0
                ORDER BY otp_id DESC
                LIMIT 1";
        $stmt = $con->prepare($sql);
        $stmt->bindValue(1, (int)$pers_id, PDO::PARAM_INT);
        $stmt->execute();
        $otp = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$otp) {
            return ["ok" => false, "mensaje" => "No existe un código activo. Solicite uno nuevo."];
        }
        if ((int)$otp['seg_restantes'] <= 0) {
            return ["ok" => false, "mensaje" => "El código de acceso ha expirado. Solicite uno nuevo."];
        }
        if ((int)$otp['intentos'] >= 5) {
            return ["ok" => false, "mensaje" => "Superó el máximo de intentos permitidos. Solicite un nuevo código."];
        }

        if (!password_verify(trim((string)$codigoIngresado), $otp['codigo_hash'])) {
            $upd = $con->prepare("UPDATE tm_consulta_otp SET intentos = intentos + 1 WHERE otp_id = ?");
            $upd->bindValue(1, (int)$otp['otp_id'], PDO::PARAM_INT);
            $upd->execute();
            return ["ok" => false, "mensaje" => "La contraseña temporal ingresada es incorrecta."];
        }

        $updOk = $con->prepare("UPDATE tm_consulta_otp SET usado = 1 WHERE otp_id = ?");
        $updOk->bindValue(1, (int)$otp['otp_id'], PDO::PARAM_INT);
        $updOk->execute();

        return ["ok" => true];
    }

    public function registrar_descarga($temd_id, $origen = 'CONSULTA_PUBLICA', $ip = null, $ua = null) {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        $stmtInfo = $con->prepare("SELECT tp.tem_id, tp.pers_id, p.pers_nom, t.tem_nom
                                   FROM td_tema_personal tp
                                   INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                                   INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                                   WHERE tp.temd_id = ? LIMIT 1");
        $stmtInfo->bindValue(1, (int)$temd_id, PDO::PARAM_INT);
        $stmtInfo->execute();
        $info = $stmtInfo->fetch(PDO::FETCH_ASSOC);
        if (!$info) return false;

        $ins = $con->prepare("INSERT INTO tm_descarga_documento (temd_id, tem_id, pers_id, origen, ip_address, user_agent, fech_descarga)
                              VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $ins->bindValue(1, (int)$temd_id, PDO::PARAM_INT);
        $ins->bindValue(2, (int)$info['tem_id'], PDO::PARAM_INT);
        $ins->bindValue(3, (int)$info['pers_id'], PDO::PARAM_INT);
        $ins->bindValue(4, substr((string)$origen, 0, 30), PDO::PARAM_STR);
        $ins->bindValue(5, $ip, PDO::PARAM_STR);
        $ins->bindValue(6, substr((string)$ua, 0, 250), PDO::PARAM_STR);
        $ins->execute();

        return $info;
    }

    public function registrar_emision($temd_id, $medio = 'PDF', $tipo_doc = '', $usu_id = null) {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            $stmtInfo = $con->prepare("SELECT tp.tem_id, IFNULL(t.tipo_capacitacion, 'Constancia') AS tip_doc
                                       FROM td_tema_personal tp
                                       INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                                       WHERE tp.temd_id = ? LIMIT 1");
            $stmtInfo->bindValue(1, (int)$temd_id, PDO::PARAM_INT);
            $stmtInfo->execute();
            $info = $stmtInfo->fetch(PDO::FETCH_ASSOC);
            if (!$info) return false;

            $docFinal = trim((string)$tipo_doc) !== '' ? trim((string)$tipo_doc) : $info['tip_doc'];
            $ins = $con->prepare("INSERT INTO tm_emision_documento (temd_id, tem_id, tipo_doc, medio, usu_id, fech_emision)
                                  VALUES (?, ?, ?, ?, ?, NOW())");
            $ins->bindValue(1, (int)$temd_id, PDO::PARAM_INT);
            $ins->bindValue(2, (int)$info['tem_id'], PDO::PARAM_INT);
            $ins->bindValue(3, substr($docFinal, 0, 30), PDO::PARAM_STR);
            $ins->bindValue(4, substr((string)$medio, 0, 30), PDO::PARAM_STR);
            $ins->bindValue(5, $usu_id !== null ? (int)$usu_id : null, $usu_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $ins->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function get_reporte_pendientes_emision($anio = 'TODOS', $tipoDoc = 'TODOS', $estado = 'PENDIENTES') {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        // 1. Años disponibles en capacitaciones concluidas
        $sqlAnios = "SELECT DISTINCT IFNULL(tem_year, YEAR(fech_crea)) AS anio
                     FROM tm_tema
                     WHERE est = 1 AND UPPER(IFNULL(fase_estado, '')) = 'CONCLUIDO'
                     ORDER BY anio DESC";
        $anios = $con->query($sqlAnios)->fetchAll(PDO::FETCH_COLUMN);

        // 2. Expresión institucional para clasificar Constancia vs Certificado
        $docTypeExpr = "CASE
            WHEN UPPER(CONCAT_WS(' ', IFNULL(t.tipo_capacitacion, ''), IFNULL(t.tipo_accion, ''), IFNULL(pdp.tipo_accion_formacion, ''))) LIKE '%CERTIFICAD%'
              OR UPPER(CONCAT_WS(' ', IFNULL(t.tipo_capacitacion, ''), IFNULL(t.tipo_accion, ''), IFNULL(pdp.tipo_accion_formacion, ''))) LIKE '%DIPLOMADO%'
              OR UPPER(IFNULL(t.tipo_capacitacion, '')) LIKE '%PROFESIONAL%'
              OR CAST(IFNULL(t.duracion_horas, 0) AS DECIMAL(10,2)) >= 24
            THEN 'Certificado'
            ELSE 'Constancia'
        END";

        $where = " WHERE t.est = 1 AND UPPER(IFNULL(t.fase_estado, '')) = 'CONCLUIDO' ";
        $params = [];

        if ($anio !== '' && $anio !== 'TODOS' && preg_match('/^\d{4}$/', (string)$anio)) {
            $where .= " AND IFNULL(t.tem_year, YEAR(t.fech_crea)) = ? ";
            $params[] = (int)$anio;
        }

        // 3. Resumen por Capacitación Concluida
        $sqlProg = "SELECT
                        t.tem_id,
                        t.tem_nom,
                        IFNULL(NULLIF(TRIM(t.unidad_organica), ''), 'Sin unidad asignada') AS unidad_organica,
                        IFNULL(t.tem_year, YEAR(t.fech_crea)) AS anio,
                        t.fecha_fin,
                        CASE
                            WHEN t.fecha_fin IS NOT NULL AND t.fecha_fin != '0000-00-00'
                            THEN DATEDIFF(CURDATE(), t.fecha_fin)
                            ELSE NULL
                        END AS dias_desde_fin,
                        IFNULL(t.duracion_horas, 0) AS duracion_horas,
                        IFNULL(t.asistentes_planificados, 0) AS asistentes_planificados,
                        ($docTypeExpr) AS tipo_documento,
                        COUNT(DISTINCT tp.temd_id) AS total_integrantes,
                        COUNT(DISTINCT CASE
                            WHEN em.temd_id IS NOT NULL OR dd.temd_id IS NOT NULL THEN tp.temd_id
                        END) AS total_emitidos,
                        (
                            SELECT sf.estado
                            FROM tm_solicitud_firma sf
                            WHERE sf.tem_id = t.tem_id
                            ORDER BY FIELD(sf.estado, 'FIRMADO', 'OBSERVADO', 'PENDIENTE'), sf.sol_id DESC
                            LIMIT 1
                        ) AS firma_estado
                    FROM tm_tema t
                    LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                    LEFT JOIN td_tema_personal tp ON tp.tem_id = t.tem_id AND tp.est = 1
                    LEFT JOIN (SELECT DISTINCT temd_id FROM tm_emision_documento) em ON em.temd_id = tp.temd_id
                    LEFT JOIN (SELECT DISTINCT temd_id FROM tm_descarga_documento) dd ON dd.temd_id = tp.temd_id
                    $where
                    GROUP BY t.tem_id, t.tem_nom, t.unidad_organica, t.tem_year, t.fech_crea, t.fecha_fin, t.duracion_horas, t.asistentes_planificados, t.tipo_capacitacion, t.tipo_accion, pdp.tipo_accion_formacion
                    ORDER BY anio DESC, t.fecha_fin DESC, t.tem_id DESC";

        $stmtProg = $con->prepare($sqlProg);
        $stmtProg->execute($params);
        $rawProgs = $stmtProg->fetchAll(PDO::FETCH_ASSOC);

        $programas = [];
        $resumen = [
            "total_programas_concluidos" => 0,
            "programas_pendientes" => 0,
            "sin_integrantes" => 0,
            "constancias_pendientes" => 0,
            "certificados_pendientes" => 0,
            "total_emitidos" => 0
        ];

        $temIdsFiltrados = [];

        foreach ($rawProgs as $r) {
            $docTipo = $r['tipo_documento'];
            if ($tipoDoc !== 'TODOS' && strcasecmp($docTipo, $tipoDoc) !== 0) {
                continue;
            }

            $integrantes = (int)$r['total_integrantes'];
            $emitidos = (int)$r['total_emitidos'];
            $pendientes = max(0, $integrantes - $emitidos);

            if ($integrantes === 0) {
                $estEmision = 'SIN_INTEGRANTES';
            } elseif ($emitidos === 0) {
                $estEmision = 'PENDIENTE';
            } elseif ($pendientes > 0) {
                $estEmision = 'PARCIAL';
            } else {
                $estEmision = 'COMPLETO';
            }

            $resumen['total_programas_concluidos']++;
            $resumen['total_emitidos'] += $emitidos;
            if ($estEmision !== 'COMPLETO') {
                $resumen['programas_pendientes']++;
            }
            if ($estEmision === 'SIN_INTEGRANTES') {
                $resumen['sin_integrantes']++;
            }
            if ($docTipo === 'Certificado') {
                $resumen['certificados_pendientes'] += $pendientes;
            } else {
                $resumen['constancias_pendientes'] += $pendientes;
            }

            // Aplicar filtro de estado para la tabla
            $incluir = true;
            if ($estado === 'PENDIENTES') {
                $incluir = ($estEmision !== 'COMPLETO');
            } elseif ($estado === 'SIN_INTEGRANTES') {
                $incluir = ($estEmision === 'SIN_INTEGRANTES');
            } elseif ($estado === 'PENDIENTE_EMISION') {
                $incluir = ($estEmision === 'PENDIENTE' || $estEmision === 'PARCIAL');
            } elseif ($estado === 'COMPLETO') {
                $incluir = ($estEmision === 'COMPLETO');
            }

            if ($incluir) {
                $r['total_integrantes'] = $integrantes;
                $r['total_emitidos'] = $emitidos;
                $r['total_pendientes'] = $pendientes;
                $r['estado_emision'] = $estEmision;
                $r['firma_estado'] = $r['firma_estado'] ?: 'SIN_SOLICITAR';
                $r['fecha_fin_fmt'] = (!empty($r['fecha_fin']) && $r['fecha_fin'] !== '0000-00-00')
                    ? date('d/m/Y', strtotime($r['fecha_fin']))
                    : 'Sin fecha';
                $programas[] = $r;
                if ($pendientes > 0) {
                    $temIdsFiltrados[] = (int)$r['tem_id'];
                }
            }
        }

        // 4. Detalle de participantes con documento aún pendiente de emisión
        $participantesPendientes = [];
        if (!empty($temIdsFiltrados)) {
            $placeholders = implode(',', array_fill(0, count($temIdsFiltrados), '?'));
            $sqlDet = "SELECT
                            tp.temd_id,
                            t.tem_id,
                            t.tem_nom,
                            IFNULL(NULLIF(TRIM(t.unidad_organica), ''), 'Sin unidad') AS unidad_organica,
                            IFNULL(t.tem_year, YEAR(t.fech_crea)) AS anio,
                            ($docTypeExpr) AS tipo_documento,
                            p.pers_nom,
                            p.pers_dni,
                            IFNULL(p.pers_correo, '') AS pers_correo,
                            IFNULL(tp.tip_part, 'Asistente') AS tip_part
                        FROM td_tema_personal tp
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                        LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                        LEFT JOIN (SELECT DISTINCT temd_id FROM tm_emision_documento) em ON em.temd_id = tp.temd_id
                        LEFT JOIN (SELECT DISTINCT temd_id FROM tm_descarga_documento) dd ON dd.temd_id = tp.temd_id
                        WHERE tp.est = 1
                          AND tp.tem_id IN ($placeholders)
                          AND em.temd_id IS NULL
                          AND dd.temd_id IS NULL
                        ORDER BY anio DESC, t.tem_nom ASC, p.pers_nom ASC
                        LIMIT 1000";
            $stmtDet = $con->prepare($sqlDet);
            $stmtDet->execute($temIdsFiltrados);
            $participantesPendientes = $stmtDet->fetchAll(PDO::FETCH_ASSOC);
        }

        return [
            "anios" => $anios,
            "resumen" => $resumen,
            "programas" => $programas,
            "participantes_pendientes" => $participantesPendientes
        ];
    }
}
?>
