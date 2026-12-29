<?php
class FirmaPeru extends Conectar {

    private static $schemaReady = false;

    public function ensureSchema($con = null) {
        if (self::$schemaReady && $con !== null) return;
        $con = $con ?: parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");

        // Asegurar tablas base de solicitudes de firma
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

        // Columnas adicionales para Firma Perú (PAdES / DNIe) en tm_solicitud_firma
        $colsExist = [];
        try {
            $stmtC = $con->query("SHOW COLUMNS FROM tm_solicitud_firma");
            foreach ($stmtC->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $colsExist[strtolower($c['Field'])] = true;
            }
        } catch (Throwable $e) {}

        $alters = [
            'pdf_origen_path'  => "ALTER TABLE tm_solicitud_firma ADD COLUMN pdf_origen_path VARCHAR(255) NULL AFTER firma_hash",
            'pdf_firmado_path' => "ALTER TABLE tm_solicitud_firma ADD COLUMN pdf_firmado_path VARCHAR(255) NULL AFTER pdf_origen_path",
            'firma_metodo'     => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_metodo VARCHAR(30) NOT NULL DEFAULT 'PENDIENTE' AFTER pdf_firmado_path",
            'firmante_cargo'   => "ALTER TABLE tm_solicitud_firma ADD COLUMN firmante_cargo VARCHAR(120) NULL AFTER firma_metodo",
            'firma_ubicacion'  => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_ubicacion VARCHAR(20) NOT NULL DEFAULT 'JEFE' AFTER firmante_cargo",
            'firma_motivo'     => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_motivo VARCHAR(200) NULL DEFAULT 'Soy el autor del documento' AFTER firma_ubicacion",
            'firma_pos_x'      => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_pos_x INT NOT NULL DEFAULT 510 AFTER firma_motivo",
            'firma_pos_y'      => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_pos_y INT NOT NULL DEFAULT 475 AFTER firma_pos_x",
            'firma_pagina'     => "ALTER TABLE tm_solicitud_firma ADD COLUMN firma_pagina INT NOT NULL DEFAULT 1 AFTER firma_pos_y"
        ];
        foreach ($alters as $col => $ddl) {
            if (!isset($colsExist[$col])) {
                try { $con->exec($ddl); } catch (Throwable $e) {}
            }
        }

        // Sesiones efímeras de un solo uso para comunicación con el agente local Firma Perú (puerto 48596)
        $con->exec("CREATE TABLE IF NOT EXISTS tm_firmaperu_sesion (
            ses_id INT AUTO_INCREMENT PRIMARY KEY,
            param_token VARCHAR(96) NOT NULL UNIQUE,
            sol_id INT NOT NULL,
            tem_id INT NOT NULL,
            temd_id INT NULL,
            temd_ids_json LONGTEXT NULL,
            usu_id INT NOT NULL,
            usu_nom VARCHAR(180) NOT NULL,
            cargo VARCHAR(120) NOT NULL DEFAULT 'Jefe(a)',
            motivo VARCHAR(200) NOT NULL DEFAULT 'Soy el autor del documento',
            archivo_origen VARCHAR(255) NOT NULL,
            archivo_destino VARCHAR(255) NULL,
            extension VARCHAR(10) NOT NULL DEFAULT 'pdf',
            pos_x INT NOT NULL DEFAULT 510,
            pos_y INT NOT NULL DEFAULT 475,
            pagina INT NOT NULL DEFAULT 1,
            estado VARCHAR(30) NOT NULL DEFAULT 'PENDIENTE',
            expira_en DATETIME NOT NULL,
            fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            fech_uso DATETIME NULL,
            INDEX idx_fp_sol (sol_id),
            INDEX idx_fp_exp (expira_en)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Asegurar columna temd_ids_json en instalaciones existentes
        try {
            $colsSes = [];
            foreach ($con->query("SHOW COLUMNS FROM tm_firmaperu_sesion")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $colsSes[strtolower($c['Field'])] = true;
            }
            if (!isset($colsSes['temd_ids_json'])) {
                $con->exec("ALTER TABLE tm_firmaperu_sesion ADD COLUMN temd_ids_json LONGTEXT NULL AFTER temd_id");
            }
        } catch (Throwable $e) {}

        // Registro de documentos PDF firmados criptográficamente (PAdES) listos para entrega oficial
        $con->exec("CREATE TABLE IF NOT EXISTS tm_documento_firmado (
            docf_id INT AUTO_INCREMENT PRIMARY KEY,
            temd_id INT NULL,
            tem_id INT NOT NULL,
            sol_id INT NOT NULL,
            ruta_pdf VARCHAR(255) NOT NULL,
            sha256_hash VARCHAR(64) NOT NULL,
            firmantes_count INT NOT NULL DEFAULT 1,
            ultimo_firmante VARCHAR(180) NOT NULL,
            fech_firma DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            est TINYINT(1) NOT NULL DEFAULT 1,
            INDEX idx_df_temd (temd_id),
            INDEX idx_df_tem (tem_id),
            INDEX idx_df_sol (sol_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        self::$schemaReady = true;
    }

    public function obtener_solicitud($sol_id) {
        $con = parent::conexion();
        $this->ensureSchema($con);
        $stmt = $con->prepare("SELECT s.*, t.tem_nom, t.modalidad, t.duracion_horas, t.tem_ds, t.fecha_inicio, t.fecha_fin
                               FROM tm_solicitud_firma s
                               INNER JOIN tm_tema t ON s.tem_id = t.tem_id
                               WHERE s.sol_id = ? LIMIT 1");
        $stmt->bindValue(1, (int)$sol_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lista TODOS los participantes activos de la capacitación (Asistentes, Ponentes y Comité)
     * para que el Jefe los visualice y firme el lote completo en una sola operación.
     */
    public function listar_participantes_por_tema($tem_id) {
        $con = parent::conexion();
        $this->ensureSchema($con);
        $sql = "SELECT
                    tp.temd_id,
                    tp.tem_id,
                    tp.pers_id,
                    COALESCE(NULLIF(TRIM(tp.tip_part), ''), 'Asistente') AS tip_part,
                    COALESCE(NULLIF(TRIM(tp.pon_ds), ''), NULLIF(TRIM(t.tem_ds), ''), '') AS sesiones_txt,
                    p.pers_dni,
                    p.pers_nom,
                    COALESCE(NULLIF(TRIM(p.pers_unidad_organica), ''), 'Sin unidad') AS unidad_organica,
                    (SELECT df.ruta_pdf FROM tm_documento_firmado df WHERE df.temd_id = tp.temd_id AND df.est = 1 ORDER BY df.docf_id DESC LIMIT 1) AS ruta_pdf_firmado,
                    (SELECT df.firmantes_count FROM tm_documento_firmado df WHERE df.temd_id = tp.temd_id AND df.est = 1 ORDER BY df.docf_id DESC LIMIT 1) AS firmantes_count
                FROM td_tema_personal tp
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                WHERE tp.tem_id = ? AND tp.est = 1
                ORDER BY
                    CASE
                        WHEN UPPER(COALESCE(tp.tip_part, '')) LIKE '%ASIST%' THEN 1
                        WHEN UPPER(COALESCE(tp.tip_part, '')) LIKE '%PONEN%' THEN 2
                        ELSE 3
                    END ASC,
                    p.pers_nom ASC";
        $stmt = $con->prepare($sql);
        $stmt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca si el programa (tem_id) o un participante (temd_id) ya cuenta con un PDF firmado previamente
     * para soportar co-firma incremental PAdES (Ej: primero Jefe URH, luego Director Ejecutivo).
     */
    public function obtener_ultimo_pdf_firmado_tema($tem_id, $temd_id = null) {
        $con = parent::conexion();
        $this->ensureSchema($con);

        if ($temd_id !== null && (int)$temd_id > 0) {
            $stmt = $con->prepare("SELECT * FROM tm_documento_firmado WHERE temd_id = ? AND est = 1 ORDER BY docf_id DESC LIMIT 1");
            $stmt->bindValue(1, (int)$temd_id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) return $row;
        }

        $stmt = $con->prepare("SELECT * FROM tm_documento_firmado WHERE tem_id = ? AND est = 1 ORDER BY docf_id DESC LIMIT 1");
        $stmt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar_pdf_origen_solicitud($sol_id, $rutaRel) {
        $con = parent::conexion();
        $this->ensureSchema($con);
        $stmt = $con->prepare("UPDATE tm_solicitud_firma SET pdf_origen_path = ? WHERE sol_id = ?");
        $stmt->bindValue(1, $rutaRel, PDO::PARAM_STR);
        $stmt->bindValue(2, (int)$sol_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function crear_sesion_firma($sol_id, $tem_id, $temd_id, $usu_id, $usu_nom, $cargo, $motivo, $archivoOrigen, $posX, $posY, $pagina = 1, $extension = 'pdf', array $temdIds = []) {
        $con = parent::conexion();
        $this->ensureSchema($con);

        // Expirar sesiones antiguas del mismo usuario/solicitud
        $upd = $con->prepare("UPDATE tm_firmaperu_sesion SET estado = 'EXPIRADO' WHERE sol_id = ? AND usu_id = ? AND estado IN ('PENDIENTE', 'PARAMETROS_ENVIADOS')");
        $upd->bindValue(1, (int)$sol_id, PDO::PARAM_INT);
        $upd->bindValue(2, (int)$usu_id, PDO::PARAM_INT);
        $upd->execute();

        $token = bin2hex(random_bytes(32));
        $temdIdsClean = array_values(array_unique(array_filter(array_map('intval', $temdIds), function($v) { return $v > 0; })));
        if (empty($temdIdsClean) && $temd_id && (int)$temd_id > 0) {
            $temdIdsClean = [(int)$temd_id];
        }
        $temdIdsJson = !empty($temdIdsClean) ? json_encode($temdIdsClean) : null;

        $ins = $con->prepare("INSERT INTO tm_firmaperu_sesion
            (param_token, sol_id, tem_id, temd_id, temd_ids_json, usu_id, usu_nom, cargo, motivo, archivo_origen, extension, pos_x, pos_y, pagina, estado, expira_en, fech_crea)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDIENTE', DATE_ADD(NOW(), INTERVAL 20 MINUTE), NOW())");
        $ins->bindValue(1, $token, PDO::PARAM_STR);
        $ins->bindValue(2, (int)$sol_id, PDO::PARAM_INT);
        $ins->bindValue(3, (int)$tem_id, PDO::PARAM_INT);
        $ins->bindValue(4, $temd_id ? (int)$temd_id : null, $temd_id ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $ins->bindValue(5, $temdIdsJson, $temdIdsJson !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $ins->bindValue(6, (int)$usu_id, PDO::PARAM_INT);
        $ins->bindValue(7, $usu_nom, PDO::PARAM_STR);
        $ins->bindValue(8, substr($cargo, 0, 120), PDO::PARAM_STR);
        $ins->bindValue(9, substr($motivo, 0, 200), PDO::PARAM_STR);
        $ins->bindValue(10, $archivoOrigen, PDO::PARAM_STR);
        $ins->bindValue(11, $extension, PDO::PARAM_STR);
        $ins->bindValue(12, (int)$posX, PDO::PARAM_INT);
        $ins->bindValue(13, (int)$posY, PDO::PARAM_INT);
        $ins->bindValue(14, max(1, (int)$pagina), PDO::PARAM_INT);
        $ins->execute();

        return $token;
    }

    public function obtener_sesion_valida($token) {
        $con = parent::conexion();
        $this->ensureSchema($con);

        $stmt = $con->prepare("SELECT *, TIMESTAMPDIFF(SECOND, NOW(), expira_en) AS seg_restantes
                               FROM tm_firmaperu_sesion
                               WHERE param_token = ? LIMIT 1");
        $stmt->bindValue(1, trim((string)$token), PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;
        if ((int)$row['seg_restantes'] <= 0) return null;
        if (!in_array($row['estado'], ['PENDIENTE', 'PARAMETROS_ENVIADOS'], true)) return null;
        return $row;
    }

    public function marcar_parametros_enviados($ses_id) {
        $con = parent::conexion();
        $this->ensureSchema($con);
        $stmt = $con->prepare("UPDATE tm_firmaperu_sesion SET estado = 'PARAMETROS_ENVIADOS' WHERE ses_id = ?");
        $stmt->bindValue(1, (int)$ses_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * Registra el resultado de una firma en lote (tanto .7z con PDF individual por participante
     * como PDF consolidado multipágina que cubre a todos los participantes del programa).
     *
     * @param array  $ses              Fila de tm_firmaperu_sesion
     * @param array  $archivosPorTemd  Mapa [ temd_id => ['ruta' => string, 'sha256' => string] ]
     * @param string $rutaResumenRel   Ruta principal a mostrar en la solicitud (PDF firmado representativo o consolidado)
     * @param string $sha256General    SHA-256 de evidencia general de la solicitud
     * @param string $modoLabel        Descripción del modo ('Lote .7z individual' o 'Lote consolidado PDF')
     */
    public function registrar_lote_firmado(array $ses, array $archivosPorTemd, $rutaResumenRel, $sha256General, $modoLabel = 'Lote Firma Perú') {
        $con = parent::conexion();
        $this->ensureSchema($con);

        // 1. Cerrar sesión Firma Perú
        $stmtS = $con->prepare("UPDATE tm_firmaperu_sesion
                                SET estado = 'FIRMADO', archivo_destino = ?, fech_uso = NOW()
                                WHERE ses_id = ?");
        $stmtS->bindValue(1, $rutaResumenRel, PDO::PARAM_STR);
        $stmtS->bindValue(2, (int)$ses['ses_id'], PDO::PARAM_INT);
        $stmtS->execute();

        // 2. Actualizar solicitud de firma con evidencia PAdES real
        $stmtU = $con->prepare("UPDATE tm_solicitud_firma
                                SET estado = 'FIRMADO',
                                    firma_hash = ?,
                                    pdf_firmado_path = ?,
                                    firma_metodo = 'FIRMA_PERU',
                                    firmante_cargo = ?,
                                    firma_pos_x = ?,
                                    firma_pos_y = ?,
                                    firma_pagina = ?,
                                    jefe_usu_id = ?,
                                    jefe_nombre = ?,
                                    fech_respuesta = NOW()
                                WHERE sol_id = ?");
        $stmtU->bindValue(1, $sha256General, PDO::PARAM_STR);
        $stmtU->bindValue(2, $rutaResumenRel, PDO::PARAM_STR);
        $stmtU->bindValue(3, $ses['cargo'], PDO::PARAM_STR);
        $stmtU->bindValue(4, (int)$ses['pos_x'], PDO::PARAM_INT);
        $stmtU->bindValue(5, (int)$ses['pos_y'], PDO::PARAM_INT);
        $stmtU->bindValue(6, (int)$ses['pagina'], PDO::PARAM_INT);
        $stmtU->bindValue(7, (int)$ses['usu_id'], PDO::PARAM_INT);
        $stmtU->bindValue(8, $ses['usu_nom'], PDO::PARAM_STR);
        $stmtU->bindValue(9, (int)$ses['sol_id'], PDO::PARAM_INT);
        $stmtU->execute();

        // 3. Contar firmantes acumulados del programa
        $stmtCnt = $con->prepare("SELECT COUNT(*) FROM tm_solicitud_firma WHERE tem_id = ? AND estado = 'FIRMADO' AND firma_metodo = 'FIRMA_PERU'");
        $stmtCnt->bindValue(1, (int)$ses['tem_id'], PDO::PARAM_INT);
        $stmtCnt->execute();
        $firmantesCount = max(1, (int)$stmtCnt->fetchColumn());

        // 4. Registrar cada participante firmado en tm_documento_firmado
        $insDf = $con->prepare("INSERT INTO tm_documento_firmado
            (temd_id, tem_id, sol_id, ruta_pdf, sha256_hash, firmantes_count, ultimo_firmante, fech_firma, est)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 1)");

        $totalRegistrados = 0;
        if (!empty($archivosPorTemd)) {
            foreach ($archivosPorTemd as $tid => $info) {
                $tidInt = (int)$tid;
                $insDf->bindValue(1, $tidInt > 0 ? $tidInt : null, $tidInt > 0 ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $insDf->bindValue(2, (int)$ses['tem_id'], PDO::PARAM_INT);
                $insDf->bindValue(3, (int)$ses['sol_id'], PDO::PARAM_INT);
                $insDf->bindValue(4, $info['ruta'], PDO::PARAM_STR);
                $insDf->bindValue(5, $info['sha256'], PDO::PARAM_STR);
                $insDf->bindValue(6, $firmantesCount, PDO::PARAM_INT);
                $insDf->bindValue(7, $ses['usu_nom'], PDO::PARAM_STR);
                $insDf->execute();
                $totalRegistrados++;
            }
        } else {
            $insDf->bindValue(1, !empty($ses['temd_id']) ? (int)$ses['temd_id'] : null, !empty($ses['temd_id']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $insDf->bindValue(2, (int)$ses['tem_id'], PDO::PARAM_INT);
            $insDf->bindValue(3, (int)$ses['sol_id'], PDO::PARAM_INT);
            $insDf->bindValue(4, $rutaResumenRel, PDO::PARAM_STR);
            $insDf->bindValue(5, $sha256General, PDO::PARAM_STR);
            $insDf->bindValue(6, $firmantesCount, PDO::PARAM_INT);
            $insDf->bindValue(7, $ses['usu_nom'], PDO::PARAM_STR);
            $insDf->execute();
            $totalRegistrados = 1;
        }

        // 5. Registrar en línea de tiempo institucional
        $detalle = "Lote de {$totalRegistrados} documento(s) firmado en una sola operación con Firma Perú (DNIe / PAdES — {$modoLabel}) por {$ses['usu_nom']} (Cargo: {$ses['cargo']}). SHA-256: " . substr($sha256General, 0, 16) . "...";
        $insTl = $con->prepare("INSERT INTO tm_solicitud_firma_timeline
            (sol_id, tem_id, evento, actor_usu_id, actor_nombre, detalle, fech_crea)
            VALUES (?, ?, 'FIRMADO', ?, ?, ?, NOW())");
        $insTl->bindValue(1, (int)$ses['sol_id'], PDO::PARAM_INT);
        $insTl->bindValue(2, (int)$ses['tem_id'], PDO::PARAM_INT);
        $insTl->bindValue(3, (int)$ses['usu_id'], PDO::PARAM_INT);
        $insTl->bindValue(4, $ses['usu_nom'], PDO::PARAM_STR);
        $insTl->bindValue(5, $detalle, PDO::PARAM_STR);
        $insTl->execute();

        return $totalRegistrados;
    }

    public function registrar_pdf_firmado(array $ses, $rutaFirmadoRel, $sha256) {
        $map = [];
        $ids = [];
        if (!empty($ses['temd_ids_json'])) {
            $dec = @json_decode($ses['temd_ids_json'], true);
            if (is_array($dec)) $ids = $dec;
        }
        if (empty($ids) && !empty($ses['temd_id'])) {
            $ids = [(int)$ses['temd_id']];
        }
        foreach ($ids as $tid) {
            $map[(int)$tid] = ['ruta' => $rutaFirmadoRel, 'sha256' => $sha256];
        }
        return $this->registrar_lote_firmado($ses, $map, $rutaFirmadoRel, $sha256, count($ids) > 1 ? 'PDF consolidado multipágina' : 'PDF individual');
    }

    /**
     * Registra una firma digital en modo Prueba Piloto (formato institucional MINSA/HSJL)
     * para TODOS los participantes de la capacitación en una sola operación.
     */
    public function registrar_firma_piloto_lote($sol_id, $usu_id, $usu_nom, $cargo, $motivo, $ubicacion = 'JEFE') {
        $con = parent::conexion();
        $this->ensureSchema($con);

        $sol = $this->obtener_solicitud($sol_id);
        if (!$sol) {
            return ["ok" => false, "mensaje" => "Solicitud de firma no encontrada."];
        }

        $temId = (int)$sol['tem_id'];
        $stmtCnt = $con->prepare("SELECT COUNT(*) FROM td_tema_personal WHERE tem_id = ? AND est = 1");
        $stmtCnt->bindValue(1, $temId, PDO::PARAM_INT);
        $stmtCnt->execute();
        $totalPart = (int)$stmtCnt->fetchColumn();

        if ($totalPart <= 0) {
            return ["ok" => false, "mensaje" => "Esta capacitación no tiene participantes registrados para firmar."];
        }

        $ubicNorm = strtoupper(trim((string)$ubicacion)) === 'DIRECTOR' ? 'DIRECTOR' : 'JEFE';
        $posX = ($ubicNorm === 'DIRECTOR') ? 140 : 510;
        $posY = 475;
        $cargoClean = trim((string)$cargo) !== '' ? substr(trim((string)$cargo), 0, 120) : ($ubicNorm === 'DIRECTOR' ? 'Directora Ejecutiva' : 'Jefe(a)');
        $motivoClean = trim((string)$motivo) !== '' ? substr(trim((string)$motivo), 0, 200) : 'Soy el autor del documento';
        $sha256 = hash('sha256', 'PILOTO_HSJL|' . $sol_id . '|' . $temId . '|' . $usu_id . '|' . $ubicNorm . '|' . microtime(true));

        $stmtU = $con->prepare("UPDATE tm_solicitud_firma
                                SET estado = 'FIRMADO',
                                    firma_hash = ?,
                                    firma_metodo = 'PILOTO_DIGITAL',
                                    firmante_cargo = ?,
                                    firma_ubicacion = ?,
                                    firma_motivo = ?,
                                    firma_pos_x = ?,
                                    firma_pos_y = ?,
                                    firma_pagina = 1,
                                    jefe_usu_id = ?,
                                    jefe_nombre = ?,
                                    fech_respuesta = NOW()
                                WHERE sol_id = ?");
        $stmtU->bindValue(1, $sha256, PDO::PARAM_STR);
        $stmtU->bindValue(2, $cargoClean, PDO::PARAM_STR);
        $stmtU->bindValue(3, $ubicNorm, PDO::PARAM_STR);
        $stmtU->bindValue(4, $motivoClean, PDO::PARAM_STR);
        $stmtU->bindValue(5, $posX, PDO::PARAM_INT);
        $stmtU->bindValue(6, $posY, PDO::PARAM_INT);
        $stmtU->bindValue(7, (int)$usu_id, PDO::PARAM_INT);
        $stmtU->bindValue(8, $usu_nom, PDO::PARAM_STR);
        $stmtU->bindValue(9, (int)$sol_id, PDO::PARAM_INT);
        $stmtU->execute();

        $slotTxt = ($ubicNorm === 'DIRECTOR') ? 'Firma Izquierda (Dirección Ejecutiva)' : 'Firma Derecha (Jefatura / RRHH)';
        $detalle = "Lote de {$totalPart} documento(s) firmado en modo Prueba Piloto (Sello Digital MINSA/HSJL — {$slotTxt}) por {$usu_nom} (Cargo: {$cargoClean}). Hash: " . substr($sha256, 0, 16) . "...";

        $insTl = $con->prepare("INSERT INTO tm_solicitud_firma_timeline
            (sol_id, tem_id, evento, actor_usu_id, actor_nombre, detalle, fech_crea)
            VALUES (?, ?, 'FIRMADO', ?, ?, ?, NOW())");
        $insTl->bindValue(1, (int)$sol_id, PDO::PARAM_INT);
        $insTl->bindValue(2, $temId, PDO::PARAM_INT);
        $insTl->bindValue(3, (int)$usu_id, PDO::PARAM_INT);
        $insTl->bindValue(4, $usu_nom, PDO::PARAM_STR);
        $insTl->bindValue(5, $detalle, PDO::PARAM_STR);
        $insTl->execute();

        return [
            "ok" => true,
            "sol_id" => (int)$sol_id,
            "tem_id" => $temId,
            "total_participantes" => $totalPart,
            "ubicacion" => $ubicNorm,
            "sha256" => $sha256,
            "fecha_firma" => date('d.m.Y H:i:s') . ' -05:00'
        ];
    }

    /**
     * Devuelve las firmas digitales aprobadas (Piloto Digital o Firma Perú) asociadas a una capacitación
     * para estamparlas sobre las líneas de firma al visualizar o descargar cualquier documento del programa.
     */
    public function obtener_firmas_digitales_tema($tem_id) {
        $con = parent::conexion();
        $this->ensureSchema($con);

        $stmt = $con->prepare("SELECT sol_id, jefe_nombre, firmante_cargo, firma_ubicacion, firma_motivo,
                                      firma_metodo, firma_pos_x, firma_hash, fech_respuesta
                               FROM tm_solicitud_firma
                               WHERE tem_id = ? AND estado = 'FIRMADO'
                               ORDER BY sol_id DESC");
        $stmt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $porSlot = [];
        foreach ($rows as $r) {
            $metodo = strtoupper(trim((string)($r['firma_metodo'] ?? '')));
            // Solo estampar sello formato MINSA/HSJL para PILOTO_DIGITAL o FIRMA_PERU
            if (!in_array($metodo, ['PILOTO_DIGITAL', 'FIRMA_PERU'], true)) {
                continue;
            }
            $ubic = strtoupper(trim((string)($r['firma_ubicacion'] ?? '')));
            if ($ubic !== 'DIRECTOR' && $ubic !== 'JEFE') {
                $posX = (int)($r['firma_pos_x'] ?? 510);
                $ubic = ($posX < 350) ? 'DIRECTOR' : 'JEFE';
            }
            if (isset($porSlot[$ubic])) continue; // Mantener la más reciente por posición

            $ts = !empty($r['fech_respuesta']) ? strtotime($r['fech_respuesta']) : time();
            $porSlot[$ubic] = [
                'sol_id'          => (int)$r['sol_id'],
                'ubicacion'       => $ubic,
                'firmante_nombre' => trim((string)($r['jefe_nombre'] ?? 'Jefatura HSJL')),
                'cargo'           => trim((string)($r['firmante_cargo'] ?? ($ubic === 'DIRECTOR' ? 'Directora Ejecutiva' : 'Jefe(a)'))),
                'motivo'          => trim((string)($r['firma_motivo'] ?? 'Soy el autor del documento')),
                'ruc'             => '20512311122',
                'fecha'           => date('d.m.Y H:i:s', $ts) . ' -05:00',
                'metodo'          => $metodo,
                'hash'            => (string)($r['firma_hash'] ?? '')
            ];
        }

        return array_values($porSlot);
    }
}
?>
