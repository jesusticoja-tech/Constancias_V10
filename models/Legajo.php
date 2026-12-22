<?php
class Legajo extends Conectar {
    public function buscar_personal($q) {
        $con = parent::conexion();
        parent::set_names();
        $like = '%' . trim((string)$q) . '%';
        $sql = "SELECT pers_id, pers_dni, pers_nom, pers_unidad_organica, pers_condicion, pers_grupo, pers_cargo, pers_correo
                FROM tm_personal
                WHERE est = 1 AND (pers_dni LIKE ? OR pers_nom LIKE ?)
                ORDER BY pers_nom ASC
                LIMIT 30";
        $stmt = $con->prepare($sql);
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener_legajo_por_persona($persId) {
        $con = parent::conexion();
        parent::set_names();

        $stmtP = $con->prepare("SELECT pers_id, pers_dni, pers_nom, pers_unidad_organica, pers_regimen, pers_condicion, pers_grupo, pers_cargo, pers_correo
                                FROM tm_personal WHERE pers_id = ? AND est = 1 LIMIT 1");
        $stmtP->execute([(int)$persId]);
        $persona = $stmtP->fetch(PDO::FETCH_ASSOC);
        if (!$persona) return null;

        $sql = "SELECT
                    tp.temd_id,
                    tma.tem_id,
                    IFNULL(tma.tem_nom, t.nombre_formacion) AS curso,
                    IFNULL(tma.tipo_capacitacion, 'Constancia') AS tipo_doc,
                    IFNULL(t.modalidad, IFNULL(tma.modalidad, 'Presencial')) AS modalidad,
                    IFNULL(tp.tip_part, 'Asistente') AS rol,
                    t.anio,
                    IFNULL(NULLIF(TRIM(tp.pon_ds), ''), IFNULL(NULLIF(TRIM(tma.tem_ds), ''), DATE_FORMAT(tma.fecha_inicio, '%d/%m/%Y'))) AS fechas,
                    CAST(
                        IF(
                            tp.pon_hrs IS NULL OR TRIM(tp.pon_hrs) = '' OR LOWER(TRIM(tp.pon_hrs)) = 'no definido' OR CAST(tp.pon_hrs AS DECIMAL(10,2)) = 0,
                            IFNULL(tma.duracion_horas, 0),
                            tp.pon_hrs
                        ) AS DECIMAL(10,2)
                    ) AS horas,
                    t.estado_pdp,
                    'OFICIAL' AS fuente
                FROM td_tema_personal tp
                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                WHERE tp.pers_id = ? AND tp.est = 1 AND tma.est = 1 AND t.est = 1
                ORDER BY t.anio DESC, tp.temd_id DESC";
        $stmtC = $con->prepare($sql);
        $stmtC->execute([(int)$persId]);
        $cursos = $stmtC->fetchAll(PDO::FETCH_ASSOC);

        foreach ($cursos as &$c) {
            $anioCorto = substr((string)($c['anio'] ?? date('Y')), -2);
            $c['codigo_qr'] = "EGCAR-" . $anioCorto . "-" . str_pad((string)$c['temd_id'], 4, "0", STR_PAD_LEFT);
            $c['horas'] = round((float)$c['horas'], 2);
            $c['creditos'] = round($c['horas'] / 16, 2);
        }
        unset($c);

        // Integrar Cursos Virtuales aprobados si el trabajador tiene cuenta con el mismo correo
        if (!empty($persona['pers_correo'])) {
            try {
                $sqlVirt = "SELECT cv.curv_id, cv.titulo AS curso, 'Aula Virtual' AS tipo_doc, 'Virtual' AS modalidad,
                                   'Participante' AS rol, YEAR(p.fech_aprobacion) AS anio,
                                   DATE_FORMAT(p.fech_aprobacion, '%d/%m/%Y') AS fechas,
                                   CAST(cv.horas AS DECIMAL(10,2)) AS horas,
                                   'Finalizado' AS estado_pdp,
                                   p.codigo_constancia AS codigo_qr,
                                   'AULA_VIRTUAL' AS fuente
                            FROM td_curso_virtual_progreso p
                            INNER JOIN tm_curso_virtual cv ON p.curv_id = cv.curv_id
                            INNER JOIN tm_usuario u ON p.usu_id = u.usu_id
                            WHERE LOWER(TRIM(u.usu_correo)) = LOWER(TRIM(?)) AND p.aprobado = 1 AND cv.est = 1";
                $stmtV = $con->prepare($sqlVirt);
                $stmtV->execute([$persona['pers_correo']]);
                $virtuales = $stmtV->fetchAll(PDO::FETCH_ASSOC);
                foreach ($virtuales as $v) {
                    $v['horas'] = round((float)$v['horas'], 2);
                    $v['creditos'] = round($v['horas'] / 16, 2);
                    $cursos[] = $v;
                }
            } catch (Exception $e) {
                // Silencioso si aún no existen tablas de aula virtual
            }
        }

        $totalHoras = 0;
        $totalCreditos = 0;
        $concluidos = 0;
        foreach ($cursos as $c) {
            if (in_array(strtoupper((string)$c['estado_pdp']), ['FINALIZADO', 'CONCLUIDO'], true)) {
                $concluidos++;
                $totalHoras += (float)$c['horas'];
                $totalCreditos += (float)$c['creditos'];
            }
        }

        return [
            "persona" => $persona,
            "resumen" => [
                "total_cursos" => count($cursos),
                "concluidos" => $concluidos,
                "total_horas" => round($totalHoras, 2),
                "total_creditos" => round($totalCreditos, 2)
            ],
            "cursos" => $cursos
        ];
    }
}
?>
