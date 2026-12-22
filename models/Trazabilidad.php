<?php
class Trazabilidad extends Conectar {

    private function asegurarTablaDescargas($con) {
        $sql = "CREATE TABLE IF NOT EXISTS consulta_descargas (
                    desc_id INT AUTO_INCREMENT PRIMARY KEY,
                    temd_id INT NOT NULL,
                    pers_id INT NOT NULL,
                    pers_dni VARCHAR(20) NOT NULL,
                    origen VARCHAR(40) NOT NULL DEFAULT 'CONSULTA_PUBLICA',
                    ip_address VARCHAR(64) NULL,
                    user_agent VARCHAR(255) NULL,
                    fech_descarga DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_temd (temd_id),
                    INDEX idx_pers (pers_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $con->exec($sql);
    }

    public function listar_trazabilidad($anio = 'TODOS', $estadoDescarga = 'TODOS', $unidad = 'TODOS') {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablaDescargas($con);

        $where = " WHERE tp.est = 1 AND p.est = 1 AND tma.est = 1 AND t.est = 1
                   AND UPPER(t.estado_pdp) IN ('FINALIZADO', 'CONCLUIDO') ";
        $params = [];

        if ($anio !== '' && $anio !== 'TODOS' && preg_match('/^\d{4}$/', (string)$anio)) {
            $where .= " AND t.anio = ? ";
            $params[] = (string)$anio;
        }
        if ($unidad !== '' && $unidad !== 'TODOS') {
            $where .= " AND UPPER(TRIM(IFNULL(p.pers_unidad_organica, ''))) = UPPER(TRIM(?)) ";
            $params[] = (string)$unidad;
        }

        $having = "";
        if ($estadoDescarga === 'DESCARGADO') {
            $having = " HAVING total_descargas > 0 ";
        } elseif ($estadoDescarga === 'PENDIENTE') {
            $having = " HAVING total_descargas = 0 ";
        }

        $sql = "SELECT
                    tp.temd_id,
                    p.pers_id,
                    p.pers_dni,
                    p.pers_nom,
                    IFNULL(NULLIF(TRIM(p.pers_unidad_organica), ''), 'SIN UNIDAD ASIGNADA') AS unidad,
                    IFNULL(p.pers_correo, '') AS correo,
                    IFNULL(tma.tem_nom, t.nombre_formacion) AS curso,
                    IFNULL(tma.tip_doc, 'Constancia') AS tipo_doc,
                    t.anio,
                    IFNULL(tp.tip_part, 'Asistente') AS rol_part,
                    COUNT(cd.desc_id) AS total_descargas,
                    MAX(cd.fech_descarga) AS ultima_descarga
                FROM td_tema_personal tp
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                LEFT JOIN consulta_descargas cd ON cd.temd_id = tp.temd_id
                $where
                GROUP BY tp.temd_id, p.pers_id, p.pers_dni, p.pers_nom, p.pers_unidad_organica, p.pers_correo, tma.tem_nom, t.nombre_formacion, tma.tip_doc, t.anio, tp.tip_part
                $having
                ORDER BY tp.temd_id DESC
                LIMIT 2000";

        $stmt = $con->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $anioCorto = substr((string)($r['anio'] ?? date('Y')), -2);
            $r['codigo_qr'] = "EGCAR-" . $anioCorto . "-" . str_pad((string)$r['temd_id'], 4, "0", STR_PAD_LEFT);
            $r['total_descargas'] = (int)$r['total_descargas'];
        }
        unset($r);

        return $rows;
    }

    public function listar_anios_y_unidades() {
        $con = parent::conexion();
        parent::set_names();
        $anios = $con->query("SELECT DISTINCT anio FROM tm_pdp WHERE est = 1 AND anio IS NOT NULL ORDER BY anio DESC")->fetchAll(PDO::FETCH_COLUMN);
        $unidades = $con->query("SELECT DISTINCT UPPER(TRIM(pers_unidad_organica)) AS u FROM tm_personal WHERE est = 1 AND pers_unidad_organica IS NOT NULL AND TRIM(pers_unidad_organica) != '' ORDER BY u ASC")->fetchAll(PDO::FETCH_COLUMN);
        return ["anios" => $anios, "unidades" => $unidades];
    }
}
?>
