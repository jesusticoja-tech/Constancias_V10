<?php
class Trazabilidad extends Conectar {

    private function asegurarTablaDescargas($con) {
        $sql = "CREATE TABLE IF NOT EXISTS tm_descarga_documento (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $con->exec($sql);
    }

    public function listar_trazabilidad($anio = 'TODOS', $estadoDescarga = 'TODOS', $unidad = 'TODOS') {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $this->asegurarTablaDescargas($con);

        $where = " WHERE tp.est = 1 AND p.est = 1 AND tma.est = 1
                   AND (
                       UPPER(IFNULL(tma.fase_estado, '')) IN ('FINALIZADO', 'CONCLUIDO')
                       OR UPPER(IFNULL(t.estado_pdp, '')) IN ('FINALIZADO', 'CONCLUIDO')
                   ) ";
        $params = [];

        if ($anio !== '' && $anio !== 'TODOS' && preg_match('/^\d{4}$/', (string)$anio)) {
            $where .= " AND IFNULL(tma.tem_year, IFNULL(t.anio, YEAR(tma.fech_crea))) = ? ";
            $params[] = (int)$anio;
        }
        if ($unidad !== '' && $unidad !== 'TODOS') {
            $where .= " AND UPPER(TRIM(IFNULL(p.pers_unidad_organica, ''))) = UPPER(TRIM(?)) ";
            $params[] = (string)$unidad;
        }

        $docTypeExpr = "CASE
            WHEN UPPER(CONCAT_WS(' ', IFNULL(tma.tipo_capacitacion, ''), IFNULL(tma.tipo_accion, ''), IFNULL(t.tipo_accion_formacion, ''))) LIKE '%CERTIFICAD%'
              OR UPPER(CONCAT_WS(' ', IFNULL(tma.tipo_capacitacion, ''), IFNULL(tma.tipo_accion, ''), IFNULL(t.tipo_accion_formacion, ''))) LIKE '%DIPLOMADO%'
              OR UPPER(IFNULL(tma.tipo_capacitacion, '')) LIKE '%PROFESIONAL%'
              OR CAST(IFNULL(tma.duracion_horas, 0) AS DECIMAL(10,2)) >= 24
            THEN 'Certificado'
            ELSE 'Constancia'
        END";

        $sql = "SELECT
                    tp.temd_id,
                    p.pers_id,
                    p.pers_dni,
                    p.pers_nom,
                    IFNULL(NULLIF(TRIM(p.pers_unidad_organica), ''), 'SIN UNIDAD ASIGNADA') AS unidad,
                    IFNULL(p.pers_correo, '') AS correo,
                    IFNULL(NULLIF(TRIM(tma.tem_nom), ''), IFNULL(t.nombre_formacion, 'Sin título')) AS curso,
                    ($docTypeExpr) AS tipo_doc,
                    IFNULL(tma.tem_year, IFNULL(t.anio, YEAR(tma.fech_crea))) AS anio,
                    IFNULL(tp.tip_part, 'Asistente') AS rol_part,
                    COUNT(cd.desc_id) AS total_descargas,
                    MAX(cd.fech_descarga) AS ultima_descarga
                FROM td_tema_personal tp
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id AND t.est = 1
                LEFT JOIN tm_descarga_documento cd ON cd.temd_id = tp.temd_id
                $where
                GROUP BY
                    tp.temd_id, p.pers_id, p.pers_dni, p.pers_nom, p.pers_unidad_organica,
                    p.pers_correo, tma.tem_nom, t.nombre_formacion, tma.tipo_capacitacion,
                    tma.tipo_accion, t.tipo_accion_formacion, tma.duracion_horas,
                    tma.tem_year, t.anio, tma.fech_crea, tp.tip_part
                ORDER BY tp.temd_id DESC
                LIMIT 2000";

        $stmt = $con->prepare($sql);
        $stmt->execute($params);
        $allRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalEmitidos = count($allRows);
        $totalDescargados = 0;
        $totalAcumulado = 0;
        $filtered = [];

        foreach ($allRows as $r) {
            $desc = (int)$r['total_descargas'];
            $r['total_descargas'] = $desc;
            $anioCorto = substr((string)($r['anio'] ?? date('Y')), -2);
            $r['codigo_qr'] = "EGCAR-" . $anioCorto . "-" . str_pad((string)$r['temd_id'], 4, "0", STR_PAD_LEFT);
            if (!empty($r['ultima_descarga'])) {
                $ts = strtotime($r['ultima_descarga']);
                if ($ts) $r['ultima_descarga'] = date('d/m/Y H:i', $ts);
            }

            if ($desc > 0) $totalDescargados++;
            $totalAcumulado += $desc;

            if ($estadoDescarga === 'DESCARGADO' && $desc <= 0) continue;
            if ($estadoDescarga === 'PENDIENTE' && $desc > 0) continue;
            $filtered[] = $r;
        }

        $totalPendientes = max(0, $totalEmitidos - $totalDescargados);
        $tasa = $totalEmitidos > 0 ? round(($totalDescargados / $totalEmitidos) * 100, 1) : 0;

        return [
            "kpis" => [
                "emitidos" => $totalEmitidos,
                "descargados" => $totalDescargados,
                "pendientes" => $totalPendientes,
                "tasa" => $tasa,
                "acumulado" => $totalAcumulado
            ],
            "rows" => $filtered
        ];
    }

    public function listar_anios_y_unidades() {
        $con = parent::conexion();
        $con->query("SET NAMES 'utf8mb4'");
        $sqlAnios = "SELECT DISTINCT anio FROM (
                        SELECT IFNULL(tem_year, YEAR(fech_crea)) AS anio FROM tm_tema WHERE est = 1
                        UNION
                        SELECT CAST(anio AS UNSIGNED) AS anio FROM tm_pdp WHERE est = 1 AND anio IS NOT NULL AND anio != ''
                     ) x
                     WHERE anio IS NOT NULL AND anio > 0
                     ORDER BY anio DESC";
        $anios = $con->query($sqlAnios)->fetchAll(PDO::FETCH_COLUMN);
        $unidades = $con->query("SELECT DISTINCT UPPER(TRIM(pers_unidad_organica)) AS u FROM tm_personal WHERE est = 1 AND pers_unidad_organica IS NOT NULL AND TRIM(pers_unidad_organica) != '' ORDER BY u ASC")->fetchAll(PDO::FETCH_COLUMN);
        return ["anios" => $anios, "unidades" => $unidades];
    }
}
?>
