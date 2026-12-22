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

    public function get_monitor_descargas_tema($tem_id) {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->ensureTables($con);

        $sql = "SELECT
                    tp.temd_id,
                    p.pers_nom,
                    p.pers_dni,
                    p.pers_correo,
                    p.pers_unidad_organica,
                    tp.tip_part,
                    COUNT(d.desc_id) AS total_descargas,
                    MAX(d.fech_descarga) AS ultima_descarga,
                    MAX(d.ip_address) AS ultima_ip,
                    MAX(d.origen) AS ultimo_origen
                FROM td_tema_personal tp
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                LEFT JOIN tm_descarga_documento d ON tp.temd_id = d.temd_id
                WHERE tp.tem_id = ? AND tp.est = 1
                GROUP BY tp.temd_id, p.pers_nom, p.pers_dni, p.pers_correo, p.pers_unidad_organica, tp.tip_part
                ORDER BY total_descargas DESC, p.pers_nom ASC";
        $stmt = $con->prepare($sql);
        $stmt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
