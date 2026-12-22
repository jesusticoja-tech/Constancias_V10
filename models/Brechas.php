<?php
class Brechas extends Conectar {
    public function obtener_filtros() {
        $con = parent::conexion();
        parent::set_names();
        $anios = $con->query("SELECT DISTINCT anio FROM tm_pdp WHERE est = 1 AND anio IS NOT NULL ORDER BY anio DESC")->fetchAll(PDO::FETCH_COLUMN);
        $unidades = $con->query("SELECT DISTINCT UPPER(TRIM(pers_unidad_organica)) AS u FROM tm_personal WHERE est = 1 AND pers_unidad_organica IS NOT NULL AND TRIM(pers_unidad_organica) != '' ORDER BY u ASC")->fetchAll(PDO::FETCH_COLUMN);
        $condiciones = $con->query("SELECT DISTINCT TRIM(pers_condicion) AS c FROM tm_personal WHERE est = 1 AND pers_condicion IS NOT NULL AND TRIM(pers_condicion) != '' ORDER BY c ASC")->fetchAll(PDO::FETCH_COLUMN);
        return ["anios" => $anios, "unidades" => $unidades, "condiciones" => $condiciones];
    }

    public function listar_brechas($anio = 'TODOS', $unidad = 'TODOS', $condicion = 'TODOS', $estado = 'TODOS') {
        $con = parent::conexion();
        parent::set_names();

        $joinAnio = "";
        $params = [];
        if ($anio !== '' && $anio !== 'TODOS' && preg_match('/^\d{4}$/', (string)$anio)) {
            $joinAnio = " AND t.anio = ? ";
            $params[] = (string)$anio;
        }

        $where = " WHERE p.est = 1 ";
        if ($unidad !== '' && $unidad !== 'TODOS') {
            $where .= " AND UPPER(TRIM(IFNULL(p.pers_unidad_organica, ''))) = UPPER(TRIM(?)) ";
            $params[] = (string)$unidad;
        }
        if ($condicion !== '' && $condicion !== 'TODOS') {
            $where .= " AND TRIM(IFNULL(p.pers_condicion, '')) = TRIM(?) ";
            $params[] = (string)$condicion;
        }

        $having = "";
        if ($estado === 'BRECHA') {
            $having = " HAVING cursos_concluidos = 0 ";
        } elseif ($estado === 'CAPACITADO') {
            $having = " HAVING cursos_concluidos > 0 ";
        }

        $sql = "SELECT
                    p.pers_id,
                    p.pers_dni,
                    p.pers_nom,
                    IFNULL(NULLIF(TRIM(p.pers_unidad_organica), ''), 'SIN UNIDAD ASIGNADA') AS unidad,
                    IFNULL(p.pers_condicion, '---') AS condicion,
                    IFNULL(p.pers_cargo, '---') AS cargo,
                    IFNULL(p.pers_correo, '') AS correo,
                    COUNT(DISTINCT CASE WHEN t.est = 1 AND UPPER(t.estado_pdp) IN ('FINALIZADO', 'CONCLUIDO') $joinAnio THEN tp.tem_id END) AS cursos_concluidos,
                    IFNULL(SUM(CASE WHEN t.est = 1 AND UPPER(t.estado_pdp) IN ('FINALIZADO', 'CONCLUIDO') $joinAnio THEN CAST(IFNULL(NULLIF(TRIM(tp.pon_hrs), ''), IFNULL(tma.duracion_horas, 0)) AS DECIMAL(10,2)) ELSE 0 END), 0) AS horas_acumuladas
                FROM tm_personal p
                LEFT JOIN td_tema_personal tp ON tp.pers_id = p.pers_id AND tp.est = 1
                LEFT JOIN tm_tema tma ON tp.tem_id = tma.tem_id AND tma.est = 1
                LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                $where
                GROUP BY p.pers_id, p.pers_dni, p.pers_nom, p.pers_unidad_organica, p.pers_condicion, p.pers_cargo, p.pers_correo
                $having
                ORDER BY cursos_concluidos ASC, p.pers_unidad_organica ASC, p.pers_nom ASC";

        $stmt = $con->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
