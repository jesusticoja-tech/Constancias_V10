<?php
class FirmaSolicitud extends Conectar {

    private static $tablesReady = false;

    private function ensureTables($con) {
        if (self::$tablesReady) return;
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
            INDEX idx_sol_jefe (jefe_usu_id),
            INDEX idx_sol_org (org_id),
            INDEX idx_sol_estado (estado)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS tm_solicitud_firma_timeline (
            tl_id INT AUTO_INCREMENT PRIMARY KEY,
            sol_id INT NULL,
            tem_id INT NOT NULL,
            evento VARCHAR(60) NOT NULL,
            actor_usu_id INT NULL,
            actor_nombre VARCHAR(180) NOT NULL,
            detalle TEXT NOT NULL,
            fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_tl_tem (tem_id),
            INDEX idx_tl_sol (sol_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Asegurar columnas Firma Perú (PAdES / DNIe)
        $colsExist = [];
        try {
            $stmtC = $con->query("SHOW COLUMNS FROM tm_solicitud_firma");
            foreach ($stmtC->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $colsExist[strtolower($c['Field'])] = true;
            }
        } catch (Throwable $e) {}
        foreach ([
            'pdf_origen_path'  => "ALTER TABLE tm_solicitud_firma ADD COLUMN pdf_origen_path VARCHAR(255) NULL AFTER firma_hash",
            'pdf_firmado_path' => "ALTER TABLE tm_solicitud_firma ADD COLUMN pdf_firmado_path VARCHAR(255) NULL AFTER pdf_origen_path",
            'firma_metodo'     => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_metodo VARCHAR(30) NOT NULL DEFAULT 'PENDIENTE' AFTER pdf_firmado_path",
            'firmante_cargo'   => "ALTER TABLE tm_solicitud_firma ADD COLUMN firmante_cargo VARCHAR(120) NULL AFTER firma_metodo"
        ] as $col => $ddl) {
            if (!isset($colsExist[$col])) {
                try { $con->exec($ddl); } catch (Throwable $e) {}
            }
        }

        self::$tablesReady = true;
    }

    public function get_jefes_disponibles() {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            $sql = "SELECT 
                        u.usu_id,
                        u.usu_nom,
                        u.usu_correo,
                        u.org_id,
                        IFNULL(o.org_nom, 'Unidad / Departamento General') AS departamento_nom
                    FROM tm_usuario u
                    LEFT JOIN tm_organigrama o ON u.org_id = o.org_id
                    WHERE u.est = 1 AND u.rol_id = 3
                    ORDER BY departamento_nom ASC, u.usu_nom ASC";
            $stmt = $con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public function crear_solicitudes($tem_id, $tipo_doc, $destinos, $solicitado_por_id, $solicitado_por_nom, $observacion = '') {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            // Verificar que el curso tenga participantes registrados para el envío en lote
            $stmtCnt = $con->prepare("SELECT COUNT(*) FROM td_tema_personal WHERE tem_id = ? AND est = 1");
            $stmtCnt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
            $stmtCnt->execute();
            $totalPart = (int)$stmtCnt->fetchColumn();
            if ($totalPart <= 0) {
                return ["error" => "Esta capacitación aún no cuenta con participantes registrados para solicitar firma en lote."];
            }

            $sqlIns = "INSERT INTO tm_solicitud_firma
                        (tem_id, tipo_doc, org_id, departamento_nom, jefe_usu_id, jefe_nombre, solicitado_por_id, solicitado_por_nom, estado, observacion, fech_solicitud)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PENDIENTE', ?, NOW())";
            $stmtIns = $con->prepare($sqlIns);

            $sqlTl = "INSERT INTO tm_solicitud_firma_timeline
                        (sol_id, tem_id, evento, actor_usu_id, actor_nombre, detalle, fech_crea)
                      VALUES (?, ?, 'SOLICITUD_ENVIADA', ?, ?, ?, NOW())";
            $stmtTl = $con->prepare($sqlTl);

            $creadas = 0;
            foreach ($destinos as $d) {
                $orgId = !empty($d['org_id']) ? (int)$d['org_id'] : null;
                $depNom = trim((string)($d['departamento_nom'] ?? 'Departamento'));
                $jefeId = !empty($d['jefe_usu_id']) ? (int)$d['jefe_usu_id'] : null;
                $jefeNom = trim((string)($d['jefe_nombre'] ?? 'Jefe de Departamento'));

                $stmtIns->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
                $stmtIns->bindValue(2, strtoupper(trim($tipo_doc)), PDO::PARAM_STR);
                $stmtIns->bindValue(3, $orgId, $orgId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmtIns->bindValue(4, $depNom, PDO::PARAM_STR);
                $stmtIns->bindValue(5, $jefeId, $jefeId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmtIns->bindValue(6, $jefeNom, PDO::PARAM_STR);
                $stmtIns->bindValue(7, (int)$solicitado_por_id, PDO::PARAM_INT);
                $stmtIns->bindValue(8, $solicitado_por_nom, PDO::PARAM_STR);
                $stmtIns->bindValue(9, $observacion, PDO::PARAM_STR);
                $stmtIns->execute();

                $solId = (int)$con->lastInsertId();
                $detalle = "Solicitud de firma digital en lote ($tipo_doc — {$totalPart} participantes) enviada a $jefeNom ($depNom)." . (!empty($observacion) ? " Nota: $observacion" : "");

                $stmtTl->bindValue(1, $solId, PDO::PARAM_INT);
                $stmtTl->bindValue(2, (int)$tem_id, PDO::PARAM_INT);
                $stmtTl->bindValue(3, (int)$solicitado_por_id, PDO::PARAM_INT);
                $stmtTl->bindValue(4, $solicitado_por_nom, PDO::PARAM_STR);
                $stmtTl->bindValue(5, $detalle, PDO::PARAM_STR);
                $stmtTl->execute();

                $creadas++;
            }

            return ["status" => "ok", "creadas" => $creadas, "total_participantes" => $totalPart];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public function get_solicitudes_y_timeline_por_tema($tem_id) {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            $sqlSol = "SELECT sol_id, tem_id, tipo_doc, org_id, departamento_nom, jefe_usu_id, jefe_nombre,
                              solicitado_por_nom, estado, firma_imagen, firma_hash, pdf_firmado_path, firma_metodo,
                              firmante_cargo, observacion, fech_solicitud, fech_respuesta
                       FROM tm_solicitud_firma
                       WHERE tem_id = ?
                       ORDER BY sol_id DESC";
            $stmtS = $con->prepare($sqlSol);
            $stmtS->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
            $stmtS->execute();
            $solicitudes = $stmtS->fetchAll(PDO::FETCH_ASSOC);

            $sqlTl = "SELECT tl_id, sol_id, tem_id, evento, actor_nombre, detalle, fech_crea
                      FROM tm_solicitud_firma_timeline
                      WHERE tem_id = ?
                      ORDER BY tl_id DESC";
            $stmtT = $con->prepare($sqlTl);
            $stmtT->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
            $stmtT->execute();
            $timeline = $stmtT->fetchAll(PDO::FETCH_ASSOC);

            return [
                "solicitudes" => $solicitudes,
                "timeline" => $timeline
            ];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public function get_bandeja_jefe($usu_id, $org_id = null) {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            $sql = "SELECT
                        s.sol_id,
                        s.tem_id,
                        s.tipo_doc,
                        s.org_id,
                        s.departamento_nom,
                        s.jefe_usu_id,
                        s.jefe_nombre,
                        s.solicitado_por_nom,
                        s.estado,
                        s.firma_imagen,
                        s.firma_hash,
                        s.pdf_firmado_path,
                        s.firma_metodo,
                        s.firmante_cargo,
                        s.observacion,
                        s.fech_solicitud,
                        s.fech_respuesta,
                        t.tem_nom,
                        t.modalidad,
                        t.duracion_horas,
                        t.fecha_inicio,
                        t.fecha_fin,
                        (SELECT COUNT(*) FROM td_tema_personal tp WHERE tp.tem_id = t.tem_id AND tp.est = 1) AS total_participantes,
                        (SELECT tp2.temd_id FROM td_tema_personal tp2 WHERE tp2.tem_id = t.tem_id AND tp2.est = 1 LIMIT 1) AS sample_temd_id
                    FROM tm_solicitud_firma s
                    INNER JOIN tm_tema t ON s.tem_id = t.tem_id
                    WHERE (s.jefe_usu_id = ? " . ($org_id ? "OR (s.jefe_usu_id IS NULL AND s.org_id = ?)" : "") . ")
                    ORDER BY (s.estado = 'PENDIENTE') DESC, s.sol_id DESC";
            $stmt = $con->prepare($sql);
            $stmt->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
            if ($org_id) {
                $stmt->bindValue(2, (int)$org_id, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    public function responder_solicitud($sol_id, $usu_id, $usu_nom, $estado, $firma_imagen = null, $observacion = '') {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");
            $this->ensureTables($con);

            $stmtGet = $con->prepare("SELECT tem_id, tipo_doc, departamento_nom FROM tm_solicitud_firma WHERE sol_id = ?");
            $stmtGet->bindValue(1, (int)$sol_id, PDO::PARAM_INT);
            $stmtGet->execute();
            $sol = $stmtGet->fetch(PDO::FETCH_ASSOC);
            if (!$sol) {
                return ["error" => "Solicitud no encontrada."];
            }

            $estadoNorm = strtoupper(trim($estado)) === 'OBSERVADO' ? 'OBSERVADO' : 'FIRMADO';
            $hash = ($estadoNorm === 'FIRMADO')
                ? hash('sha256', $sol_id . '|' . $sol['tem_id'] . '|' . $usu_id . '|' . microtime(true))
                : null;

            $sqlUpd = "UPDATE tm_solicitud_firma
                       SET estado = ?,
                           firma_imagen = ?,
                           firma_hash = ?,
                           observacion = CASE WHEN ? != '' THEN ? ELSE observacion END,
                           jefe_usu_id = ?,
                           jefe_nombre = ?,
                           fech_respuesta = NOW()
                       WHERE sol_id = ?";
            $stmtU = $con->prepare($sqlUpd);
            $stmtU->bindValue(1, $estadoNorm, PDO::PARAM_STR);
            $stmtU->bindValue(2, $firma_imagen, $firma_imagen === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmtU->bindValue(3, $hash, $hash === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmtU->bindValue(4, $observacion, PDO::PARAM_STR);
            $stmtU->bindValue(5, $observacion, PDO::PARAM_STR);
            $stmtU->bindValue(6, (int)$usu_id, PDO::PARAM_INT);
            $stmtU->bindValue(7, $usu_nom, PDO::PARAM_STR);
            $stmtU->bindValue(8, (int)$sol_id, PDO::PARAM_INT);
            $stmtU->execute();

            $evento = ($estadoNorm === 'FIRMADO') ? 'FIRMADO' : 'OBSERVADO';
            $detalle = ($estadoNorm === 'FIRMADO')
                ? "Documento (" . $sol['tipo_doc'] . ") firmado digitalmente por $usu_nom (" . $sol['departamento_nom'] . "). Hash: " . substr($hash, 0, 12) . "..."
                : "Solicitud observada por $usu_nom (" . $sol['departamento_nom'] . "): $observacion";

            $sqlTl = "INSERT INTO tm_solicitud_firma_timeline
                        (sol_id, tem_id, evento, actor_usu_id, actor_nombre, detalle, fech_crea)
                      VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmtT = $con->prepare($sqlTl);
            $stmtT->bindValue(1, (int)$sol_id, PDO::PARAM_INT);
            $stmtT->bindValue(2, (int)$sol['tem_id'], PDO::PARAM_INT);
            $stmtT->bindValue(3, $evento, PDO::PARAM_STR);
            $stmtT->bindValue(4, (int)$usu_id, PDO::PARAM_INT);
            $stmtT->bindValue(5, $usu_nom, PDO::PARAM_STR);
            $stmtT->bindValue(6, $detalle, PDO::PARAM_STR);
            $stmtT->execute();

            return ["status" => "ok", "estado" => $estadoNorm, "firma_hash" => $hash];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }
}
?>
