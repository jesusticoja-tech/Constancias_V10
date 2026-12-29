<?php
class UsuPortal extends Conectar {

    public function get_datos_portal($usu_correo, $usu_nom) {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8mb4'");

            // 1. Buscar perfil en tm_personal por correo o nombre completo
            $sqlPers = "SELECT pers_id, pers_nom, pers_dni, pers_unidad_organica, pers_condicion, pers_grupo, pers_cargo
                        FROM tm_personal
                        WHERE est = 1
                        AND (
                            (pers_correo IS NOT NULL AND TRIM(pers_correo) != '' AND LOWER(TRIM(pers_correo)) = LOWER(TRIM(?)))
                            OR UPPER(TRIM(pers_nom)) = UPPER(TRIM(?))
                        )
                        LIMIT 1";
            $stmtP = $con->prepare($sqlPers);
            $stmtP->bindValue(1, trim((string)$usu_correo), PDO::PARAM_STR);
            $stmtP->bindValue(2, trim((string)$usu_nom), PDO::PARAM_STR);
            $stmtP->execute();
            $personal = $stmtP->fetch(PDO::FETCH_ASSOC);

            $misCursos = [];
            $porMesMap = array_fill(1, 12, 0);
            $porModalidad = [];
            $porRol = [];
            $totalHoras = 0.0;
            $constanciasDisponibles = 0;

            if ($personal) {
                try {
                    $stColPub = $con->query("SHOW COLUMNS FROM tm_tema LIKE 'publicado_consulta'");
                    if ($stColPub->rowCount() === 0) {
                        $con->exec("ALTER TABLE tm_tema ADD COLUMN publicado_consulta TINYINT(1) NOT NULL DEFAULT 0");
                    }
                } catch (Throwable $e) {}

                $persId = (int)$personal['pers_id'];
                $sqlMis = "SELECT
                                tp.temd_id,
                                t.tem_id,
                                t.tem_nom,
                                IFNULL(NULLIF(TRIM(tp.tip_part), ''), 'Asistente') AS tip_part,
                                IFNULL(NULLIF(TRIM(t.tipo_accion), ''), 'Curso') AS tipo_accion,
                                IFNULL(NULLIF(TRIM(t.modalidad), ''), 'Presencial') AS modalidad,
                                IFNULL(t.tem_year, YEAR(t.fech_crea)) AS anio,
                                t.fecha_inicio,
                                t.fecha_fin,
                                t.fase_estado,
                                IFNULL(t.publicado_consulta, 0) AS publicado_consulta,
                                CAST(IFNULL(t.duracion_horas, 0) AS DECIMAL(10,2)) AS duracion_horas,
                                tp.pon_ds,
                                CASE
                                    WHEN UPPER(IFNULL(pdp.tipo_accion_formacion, IFNULL(t.tipo_accion, ''))) LIKE '%CERTIFICAD%'
                                      OR UPPER(IFNULL(pdp.tipo_accion_formacion, '')) LIKE '%DIPLOMADO%'
                                      OR IFNULL(pdp.tipo_capacitacion, IFNULL(t.tipo_capacitacion, '')) LIKE '%Profesional%'
                                    THEN 'CERTIFICADO'
                                    ELSE 'CONSTANCIA'
                                END AS tipo_doc
                            FROM td_tema_personal tp
                            INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                            LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                            WHERE tp.pers_id = ? AND tp.est = 1 AND t.est = 1
                            ORDER BY anio DESC, t.fecha_inicio DESC, tp.temd_id DESC";
                $stmtM = $con->prepare($sqlMis);
                $stmtM->bindValue(1, $persId, PDO::PARAM_INT);
                $stmtM->execute();
                $misCursos = $stmtM->fetchAll(PDO::FETCH_ASSOC);

                foreach ($misCursos as $row) {
                    $hrs = (float)($row['duracion_horas'] ?? 0);
                    if (strtoupper($row['fase_estado'] ?? '') === 'CONCLUIDO') {
                        $totalHoras += $hrs;
                        if ((int)($row['publicado_consulta'] ?? 0) === 1) {
                            $constanciasDisponibles++;
                        }
                    }

                    $mod = $row['modalidad'] ?: 'Presencial';
                    $porModalidad[$mod] = ($porModalidad[$mod] ?? 0) + 1;

                    $rol = $row['tip_part'] ?: 'Asistente';
                    $porRol[$rol] = ($porRol[$rol] ?? 0) + 1;

                    $fIni = $row['fecha_inicio'] ?? '';
                    if (!empty($fIni) && $fIni !== '0000-00-00') {
                        $m = (int)date('n', strtotime($fIni));
                        if ($m >= 1 && $m <= 12) {
                            $porMesMap[$m]++;
                        }
                    }
                }
            }

            // 2. Capacitaciones Programadas por el Administrador (para conocimiento y calendario)
            $sqlProg = "SELECT
                            tem_id,
                            tem_nom,
                            IFNULL(NULLIF(TRIM(unidad_organica), ''), 'Unidad de Recursos Humanos') AS unidad_organica,
                            IFNULL(NULLIF(TRIM(tipo_accion), ''), 'Capacitación') AS tipo_accion,
                            IFNULL(NULLIF(TRIM(modalidad), ''), 'Presencial') AS modalidad,
                            fecha_inicio,
                            fecha_fin,
                            hora_inicio,
                            hora_fin,
                            CAST(IFNULL(duracion_horas, 0) AS DECIMAL(10,2)) AS duracion_horas,
                            IFNULL(lugar_ejecucion, 'Por definir') AS lugar_ejecucion,
                            IFNULL(ente_ejecutor, 'Hospital SJL') AS ente_ejecutor,
                            fase_estado,
                            tem_ds
                        FROM tm_tema
                        WHERE est = 1 AND fase_estado IN ('PLANIFICADO', 'CONCLUIDO')
                        ORDER BY (fase_estado = 'PLANIFICADO') DESC, COALESCE(fecha_inicio, fech_crea) DESC
                        LIMIT 200";
            $stmtProg = $con->prepare($sqlProg);
            $stmtProg->execute();
            $todasProgramadas = $stmtProg->fetchAll(PDO::FETCH_ASSOC);

            $proximasProgramadas = [];
            $calendarioEventos = [];

            foreach ($todasProgramadas as $t) {
                $esPlanificado = strtoupper($t['fase_estado'] ?? '') === 'PLANIFICADO';
                if ($esPlanificado) {
                    $proximasProgramadas[] = $t;
                }

                $fIni = $t['fecha_inicio'] ?? '';
                if (!empty($fIni) && $fIni !== '0000-00-00') {
                    $fFin = (!empty($t['fecha_fin']) && $t['fecha_fin'] !== '0000-00-00') ? $t['fecha_fin'] : $fIni;
                    // FullCalendar end date is exclusive for all-day events; add +1 day if multi-day
                    $endExclusive = date('Y-m-d', strtotime($fFin . ' +1 day'));
                    $calendarioEventos[] = [
                        "id" => (int)$t['tem_id'],
                        "title" => $t['tem_nom'],
                        "start" => $fIni,
                        "end" => $endExclusive,
                        "color" => $esPlanificado ? "#005c97" : "#10b981",
                        "extendedProps" => [
                            "estado" => $t['fase_estado'],
                            "modalidad" => $t['modalidad'],
                            "unidad" => $t['unidad_organica'],
                            "horas" => (float)$t['duracion_horas'],
                            "lugar" => $t['lugar_ejecucion'],
                            "horario" => trim(($t['hora_inicio'] ?? '') . ' - ' . ($t['hora_fin'] ?? ''), ' -'),
                            "fecha_inicio" => $fIni,
                            "fecha_fin" => $fFin
                        ]
                    ];
                }
            }

            $nombresMeses = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

            return [
                "personal" => $personal ?: null,
                "kpis" => [
                    "total_cursos" => count($misCursos),
                    "total_horas" => round($totalHoras, 1),
                    "constancias_disponibles" => $constanciasDisponibles,
                    "proximas_programadas" => count($proximasProgramadas)
                ],
                "charts" => [
                    "por_mes" => [
                        "meses" => $nombresMeses,
                        "valores" => array_values($porMesMap)
                    ],
                    "por_modalidad" => [
                        "categorias" => array_keys($porModalidad),
                        "valores" => array_values($porModalidad)
                    ],
                    "por_rol" => [
                        "categorias" => array_keys($porRol),
                        "valores" => array_values($porRol)
                    ]
                ],
                "mis_cursos" => $misCursos,
                "programadas" => $proximasProgramadas,
                "calendario" => $calendarioEventos
            ];
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }
}
?>
