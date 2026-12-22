<?php
class Dashboard extends Conectar {

    private function sanitizeAnio($anio) {
        if (empty($anio) || $anio === "TODOS") return "TODOS";
        return preg_match('/^\d{4}$/', (string)$anio) ? (string)$anio : "TODOS";
    }

    private function sanitizeIntFilter($val, $min, $max) {
        if (empty($val) || $val === "TODOS") return "TODOS";
        $num = filter_var($val, FILTER_VALIDATE_INT);
        if ($num !== false && $num >= $min && $num <= $max) {
            return (string)$num;
        }
        return "TODOS";
    }

    private function getMesExprTema($aliasTema = 'tma', $aliasPdp = 'tm_pdp') {
        return "IF($aliasTema.fecha_inicio IS NOT NULL AND CAST($aliasTema.fecha_inicio AS CHAR) NOT IN ('', '0000-00-00'),
                    MONTH($aliasTema.fecha_inicio),
                    IF($aliasTema.tem_ds LIKE '%/%/%',
                        CAST(SUBSTRING_INDEX(SUBSTRING_INDEX($aliasTema.tem_ds, '/', 2), '/', -1) AS UNSIGNED),
                        MONTH($aliasPdp.fech_crea)
                    )
                )";
    }
    
    // 1. Filtro base para la matriz general de PDP
    private function buildWherePDP($con, $anio, $semestre, $mes, $condicion) {
        $anio = $this->sanitizeAnio($anio);
        $semestre = $this->sanitizeIntFilter($semestre, 1, 2);
        $mes = $this->sanitizeIntFilter($mes, 1, 12);
        $where = " WHERE 1=1 AND tm_pdp.est = 1";
        
        if ($anio !== "TODOS") { $where .= " AND tm_pdp.anio = " . $con->quote($anio); }
        
        $mesSub = $this->getMesExprTema('tma', 'tm_pdp');
        $mesReal = "IFNULL(
            (SELECT $mesSub
             FROM tm_tema tma 
             WHERE tma.pdp_id = tm_pdp.pdp_id AND tma.est = 1 LIMIT 1), 
            MONTH(tm_pdp.fech_crea)
        )";

        if ($semestre !== "TODOS") {
            $where .= ($semestre == "1") ? " AND $mesReal BETWEEN 1 AND 6" : " AND $mesReal BETWEEN 7 AND 12";
        }
        if ($mes !== "TODOS") { $where .= " AND $mesReal = $mes"; }
        
        if (!empty($condicion) && $condicion != "TODOS") {
            $condQ = $con->quote($condicion);
            $where .= " AND EXISTS (
                SELECT 1 FROM td_tema_personal tp 
                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id 
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id 
                WHERE tma.pdp_id = tm_pdp.pdp_id AND p.pers_condicion = $condQ AND tp.est = 1 AND p.est = 1 AND tma.est = 1
            )";
        }
        return $where;
    }

    // 2. Filtro para la tabla de Planificación Real (Cursos Programados)
    private function buildWhereTema($con, $anio, $semestre, $mes, $condicion) {
        $anio = $this->sanitizeAnio($anio);
        $semestre = $this->sanitizeIntFilter($semestre, 1, 2);
        $mes = $this->sanitizeIntFilter($mes, 1, 12);
        $where = " WHERE 1=1 AND t.est = 1 AND tma.est = 1";
        if ($anio !== "TODOS") { $where .= " AND t.anio = " . $con->quote($anio); }
        
        $mesRealTema = $this->getMesExprTema('tma', 't');

        if ($semestre !== "TODOS") {
            $where .= ($semestre == "1") ? " AND $mesRealTema BETWEEN 1 AND 6" : " AND $mesRealTema BETWEEN 7 AND 12";
        }
        if ($mes !== "TODOS") { $where .= " AND $mesRealTema = $mes"; }
        
        if (!empty($condicion) && $condicion != "TODOS") {
            $condQ = $con->quote($condicion);
            $where .= " AND EXISTS (
                SELECT 1 FROM td_tema_personal tp 
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id 
                WHERE tp.tem_id = tma.tem_id AND p.pers_condicion = $condQ AND tp.est = 1 AND p.est = 1
            )";
        }
        return $where;
    }

    // 3. Filtro cruzado para Participantes y Asistencias
    private function buildWhereJoin($con, $anio, $semestre, $mes, $condicion) {
        $anio = $this->sanitizeAnio($anio);
        $semestre = $this->sanitizeIntFilter($semestre, 1, 2);
        $mes = $this->sanitizeIntFilter($mes, 1, 12);
        $where = " WHERE 1=1 AND t.est = 1 AND tp.est = 1 AND p.est = 1 AND tma.est = 1";
        if ($anio !== "TODOS") { $where .= " AND t.anio = " . $con->quote($anio); }
        
        $mesRealTema = $this->getMesExprTema('tma', 't');
        $mesExpr = "IF(tp.pon_ds LIKE '%/%/%', CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(tp.pon_ds, '/', 2), '/', -1) AS UNSIGNED), $mesRealTema)";

        if ($semestre !== "TODOS") {
            $where .= ($semestre == "1") ? " AND $mesExpr BETWEEN 1 AND 6" : " AND $mesExpr BETWEEN 7 AND 12";
        }
        if ($mes !== "TODOS") { $where .= " AND $mesExpr = $mes"; }
        if (!empty($condicion) && $condicion != "TODOS") { $where .= " AND p.pers_condicion = " . $con->quote($condicion); }
        return $where;
    }

    private function runQuery($con, $sql, $params = []) {
        $stmt = $con->prepare($sql);
        if(!$stmt) {
            error_log("Error SQL Dashboard: " . print_r($con->errorInfo(), true));
            throw new Exception("Error interno al consultar los datos del dashboard.");
        }
        $stmt->execute($params);
        return $stmt;
    }

    // =========================================================================
    // CEREBRO DEL DASHBOARD
    // =========================================================================
    public function get_global_data($anio, $semestre, $mes, $condicion = "TODOS") {
        try {
            $con = parent::conexion();
            $con->query("SET NAMES 'utf8'");

            $anioClean = $this->sanitizeAnio($anio);
            $semClean = $this->sanitizeIntFilter($semestre, 1, 2);
            $mesClean = $this->sanitizeIntFilter($mes, 1, 12);
            
            $wherePDP = $this->buildWherePDP($con, $anioClean, $semClean, $mesClean, $condicion);
            $whereTema = $this->buildWhereTema($con, $anioClean, $semClean, $mesClean, $condicion);
            $whereJoin = $this->buildWhereJoin($con, $anioClean, $semClean, $mesClean, $condicion);

            $mesRealTema = $this->getMesExprTema('tma', 't');
            $mesExpr = "IF(tp.pon_ds LIKE '%/%/%', CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(tp.pon_ds, '/', 2), '/', -1) AS UNSIGNED), $mesRealTema)";

            // 1. KPIS Y PRESUPUESTOS
            $sqlKPI = "SELECT 
                        COUNT(pdp_id) as total_cursos,
                        SUM(CASE WHEN estado_pdp = 'Finalizado' THEN 1 ELSE 0 END) as ejecutados,
                        SUM(CASE WHEN estado_pdp != 'Finalizado' OR estado_pdp IS NULL THEN 1 ELSE 0 END) as pendientes,
                        SUM(CAST(IFNULL(costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(costos_indirectos, 0) AS DECIMAL(10,2))) as presupuesto_total,
                        SUM(CASE WHEN estado_pdp = 'Finalizado' THEN CAST(IFNULL(costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(costos_indirectos, 0) AS DECIMAL(10,2)) ELSE 0 END) as presupuesto_ejecutado
                       FROM tm_pdp" . $wherePDP;
            $kpis = $this->runQuery($con, $sqlKPI)->fetch(PDO::FETCH_ASSOC);

            // 1B. HORAS TOTALES Y ESTADO DE TEMAS (tm_tema)
            $sqlTemaStats = "SELECT 
                                SUM(CASE WHEN tma.fase_estado = 'CONCLUIDO' THEN CAST(IFNULL(tma.duracion_horas, 0) AS DECIMAL(10,2)) ELSE 0 END) as horas_ejecutadas,
                                SUM(CAST(IFNULL(tma.duracion_horas, 0) AS DECIMAL(10,2))) as horas_programadas,
                                SUM(CASE WHEN tma.fase_estado = 'CONCLUIDO' THEN 1 ELSE 0 END) as temas_concluidos,
                                SUM(CASE WHEN tma.fase_estado = 'PLANIFICADO' THEN 1 ELSE 0 END) as temas_planificados,
                                SUM(CASE WHEN tma.fase_estado = 'CANCELADO' THEN 1 ELSE 0 END) as temas_cancelados,
                                SUM(CASE WHEN t.estado_pdp = 'Finalizado' AND tma.eval_reaccion = 1 THEN 1 ELSE 0 END) as eval_reaccion,
                                SUM(CASE WHEN t.estado_pdp = 'Finalizado' AND tma.eval_aprendizaje = 1 THEN 1 ELSE 0 END) as eval_aprendizaje,
                                SUM(CASE WHEN t.estado_pdp = 'Finalizado' AND tma.eval_aplicacion = 1 THEN 1 ELSE 0 END) as eval_aplicacion,
                                SUM(CASE WHEN t.estado_pdp = 'Finalizado' AND tma.eval_impacto = 1 THEN 1 ELSE 0 END) as eval_impacto
                             FROM tm_tema tma
                             INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                             " . $whereTema;
            $temaStats = $this->runQuery($con, $sqlTemaStats)->fetch(PDO::FETCH_ASSOC);
            $kpis['horas_ejecutadas'] = round((float)($temaStats['horas_ejecutadas'] ?? 0), 1);
            $kpis['horas_programadas'] = round((float)($temaStats['horas_programadas'] ?? 0), 1);
            $kpis['cursos_pendientes'] = (int)($kpis['pendientes'] ?? 0);
            $kpis['temas_concluidos'] = (int)($temaStats['temas_concluidos'] ?? 0);
            $kpis['temas_planificados'] = (int)($temaStats['temas_planificados'] ?? 0);
            $kpis['temas_cancelados'] = (int)($temaStats['temas_cancelados'] ?? 0);

            // 2. ASISTENCIAS TOTALES
            $sqlPart = "SELECT SUM(
                            CASE 
                                WHEN tp.pon_ds = 'Todas las sesiones' THEN 1
                                WHEN tp.pon_ds = 'No definido' THEN 1
                                WHEN tp.pon_ds IS NULL OR tp.pon_ds = '' THEN 1
                                ELSE LENGTH(tp.pon_ds) - LENGTH(REPLACE(tp.pon_ds, ',', '')) + 1 
                            END
                        ) as participantes 
                        FROM td_tema_personal tp
                        INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                        INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id 
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id " . $whereJoin;
            $participantes = $this->runQuery($con, $sqlPart)->fetchColumn();
            $kpis['participantes'] = $participantes ? (int)$participantes : 0;

            // 3. BRECHA DE CAPACITACIÓN POR DEPARTAMENTO
            $joinFilterTime = "";
            if ($anioClean !== "TODOS") { $joinFilterTime .= " AND t.anio = " . $con->quote($anioClean); }
            if ($semClean !== "TODOS") { $joinFilterTime .= ($semClean == "1") ? " AND $mesExpr BETWEEN 1 AND 6" : " AND $mesExpr BETWEEN 7 AND 12"; }
            if ($mesClean !== "TODOS") { $joinFilterTime .= " AND $mesExpr = $mesClean"; }

            $condWhere = (!empty($condicion) && $condicion != "TODOS") ? " AND p.pers_condicion = " . $con->quote($condicion) : "";

            $sqlTime = "SELECT 
                            p.pers_unidad_organica as departamento,
                            COUNT(DISTINCT p.pers_id) as total_personal,
                            COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END) as capacitados,
                            (COUNT(DISTINCT p.pers_id) - COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END)) as no_capacitados
                        FROM tm_personal p
                        LEFT JOIN td_tema_personal tp ON p.pers_id = tp.pers_id AND tp.est = 1
                        LEFT JOIN tm_tema tma ON tp.tem_id = tma.tem_id AND tma.est = 1
                        LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id AND t.est = 1 $joinFilterTime
                        WHERE p.est = 1 AND p.pers_unidad_organica IS NOT NULL AND p.pers_unidad_organica != '' $condWhere
                        GROUP BY p.pers_unidad_organica ORDER BY total_personal DESC";
            $rsTime = $this->runQuery($con, $sqlTime)->fetchAll(PDO::FETCH_ASSOC);

            // 4. EMISIÓN DE CONSTANCIAS
            $sqlConst = "SELECT 
                            $mesExpr as mes, 
                            COUNT(DISTINCT tp.pers_id) as total 
                         FROM td_tema_personal tp
                         INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                         INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                         INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                         $whereJoin AND t.estado_pdp = 'Finalizado'
                         AND (t.tipo_accion_formacion LIKE '%CONSTANCIA%' OR t.tipo_accion_formacion LIKE '%CURSO%' OR t.tipo_accion_formacion LIKE '%TALLER%' OR t.tipo_accion_formacion IS NULL)
                         GROUP BY mes HAVING mes BETWEEN 1 AND 12 ORDER BY mes ASC";
            $rsConst = $this->runQuery($con, $sqlConst)->fetchAll(PDO::FETCH_ASSOC);

            // 5. EMISIÓN DE CERTIFICADOS
            $sqlCert = "SELECT 
                            $mesExpr as mes, 
                            COUNT(DISTINCT tp.pers_id) as total 
                        FROM td_tema_personal tp
                        INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                        INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        $whereJoin AND t.estado_pdp = 'Finalizado'
                        AND (t.tipo_accion_formacion LIKE '%CERTIFICAD%' OR t.tipo_accion_formacion LIKE '%DIPLOMADO%' OR t.tipo_capacitacion LIKE '%Profesional%')
                        GROUP BY mes HAVING mes BETWEEN 1 AND 12 ORDER BY mes ASC";
            $rsCert = $this->runQuery($con, $sqlCert)->fetchAll(PDO::FETCH_ASSOC);

            // 6. Modalidad
            $sqlMod = "SELECT IFNULL(NULLIF(TRIM(modalidad), ''), 'Sin Definir') as mod_nombre, COUNT(pdp_id) as cantidad 
                       FROM tm_pdp " . $wherePDP . " GROUP BY mod_nombre ORDER BY cantidad DESC";
            $rsMod = $this->runQuery($con, $sqlMod)->fetchAll(PDO::FETCH_ASSOC);

            // 7. CONDICIÓN LABORAL
            $sqlCond = "SELECT 
                            IFNULL(p.pers_condicion, 'No Especificado') as condicion, 
                            COUNT(DISTINCT p.pers_id) as total_personal,
                            COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END) as capacitados,
                            (COUNT(DISTINCT p.pers_id) - COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END)) as no_capacitados
                        FROM tm_personal p
                        LEFT JOIN td_tema_personal tp ON p.pers_id = tp.pers_id AND tp.est = 1
                        LEFT JOIN tm_tema tma ON tp.tem_id = tma.tem_id AND tma.est = 1
                        LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id AND t.est = 1 $joinFilterTime
                        WHERE p.est = 1 AND p.pers_condicion IS NOT NULL AND p.pers_condicion != '' $condWhere
                        GROUP BY p.pers_condicion ORDER BY total_personal DESC";
            $rsCond = $this->runQuery($con, $sqlCond)->fetchAll(PDO::FETCH_ASSOC);

            // 7B. NUEVO: GRUPO OCUPACIONAL (CAPACITADOS VS NO CAPACITADOS)
            $sqlGrupo = "SELECT 
                            IFNULL(NULLIF(TRIM(p.pers_grupo), ''), 'No Especificado') as grupo, 
                            COUNT(DISTINCT p.pers_id) as total_personal,
                            COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END) as capacitados,
                            (COUNT(DISTINCT p.pers_id) - COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' THEN tp.pers_id END)) as no_capacitados
                        FROM tm_personal p
                        LEFT JOIN td_tema_personal tp ON p.pers_id = tp.pers_id AND tp.est = 1
                        LEFT JOIN tm_tema tma ON tp.tem_id = tma.tem_id AND tma.est = 1
                        LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id AND t.est = 1 $joinFilterTime
                        WHERE p.est = 1 $condWhere
                        GROUP BY grupo ORDER BY total_personal DESC";
            $rsGrupo = $this->runQuery($con, $sqlGrupo)->fetchAll(PDO::FETCH_ASSOC);

            // 7C. NUEVO: TIPO DE ACCIÓN Y PRIORIDAD EN PDP
            $sqlTipoAccion = "SELECT IFNULL(NULLIF(TRIM(tipo_accion_formacion), ''), 'Sin Definir') as tipo_accion, COUNT(pdp_id) as cantidad
                              FROM tm_pdp " . $wherePDP . " GROUP BY tipo_accion ORDER BY cantidad DESC";
            $rsTipoAccion = $this->runQuery($con, $sqlTipoAccion)->fetchAll(PDO::FETCH_ASSOC);

            $sqlPrioridad = "SELECT IFNULL(NULLIF(TRIM(prioridad), ''), 'Sin Definir') as prioridad, COUNT(pdp_id) as cantidad
                             FROM tm_pdp " . $wherePDP . " GROUP BY prioridad ORDER BY cantidad DESC";
            $rsPrioridad = $this->runQuery($con, $sqlPrioridad)->fetchAll(PDO::FETCH_ASSOC);

            // 7D. NUEVO: TOP 5 CAPACITACIONES CON MAYOR PARTICIPACIÓN
            $sqlTopTemas = "SELECT 
                                tma.tem_nom as tema,
                                COUNT(DISTINCT tp.pers_id) as participantes_unicos,
                                COUNT(tp.temd_id) as registros
                            FROM td_tema_personal tp
                            INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                            INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                            INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                            $whereJoin
                            GROUP BY tma.tem_id, tma.tem_nom
                            ORDER BY participantes_unicos DESC, registros DESC
                            LIMIT 5";
            $rsTopTemas = $this->runQuery($con, $sqlTopTemas)->fetchAll(PDO::FETCH_ASSOC);

            // 7E. NUEVO: DISTRIBUCIÓN POR GÉNERO (PARTICIPANTES CAPACITADOS ÚNICOS)
            $sqlSexo = "SELECT 
                            CASE 
                                WHEN UPPER(TRIM(p.pers_sex)) IN ('M', 'MASCULINO', 'HOMBRE') THEN 'Masculino'
                                WHEN UPPER(TRIM(p.pers_sex)) IN ('F', 'FEMENINO', 'MUJER') THEN 'Femenino'
                                ELSE 'No Especificado'
                            END as sexo,
                            COUNT(DISTINCT tp.pers_id) as cantidad
                        FROM td_tema_personal tp
                        INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                        INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        $whereJoin
                        GROUP BY sexo ORDER BY cantidad DESC";
            $rsSexo = $this->runQuery($con, $sqlSexo)->fetchAll(PDO::FETCH_ASSOC);

            // 8. Departamentos por Inversión
            $sqlDep = "SELECT IFNULL(organo_unidad, 'Sin Definir') as organo_unidad, SUM(IFNULL(costos_directos, 0) + IFNULL(costos_indirectos, 0)) as inversion 
                       FROM tm_pdp " . $wherePDP . " 
                       GROUP BY organo_unidad 
                       HAVING inversion > 0
                       ORDER BY inversion DESC LIMIT 10";
            $rsDep = $this->runQuery($con, $sqlDep)->fetchAll(PDO::FETCH_ASSOC);

            // 8B. NUEVO: TABLA RESUMEN DE CUMPLIMIENTO POR DEPARTAMENTO
            $sqlPdpDep = "SELECT 
                            organo_unidad as departamento,
                            COUNT(pdp_id) as cursos_planificados,
                            SUM(CASE WHEN estado_pdp = 'Finalizado' THEN 1 ELSE 0 END) as cursos_ejecutados,
                            SUM(CAST(IFNULL(costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(costos_indirectos, 0) AS DECIMAL(10,2))) as presupuesto_total,
                            SUM(CASE WHEN estado_pdp = 'Finalizado' THEN CAST(IFNULL(costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(costos_indirectos, 0) AS DECIMAL(10,2)) ELSE 0 END) as presupuesto_ejecutado
                          FROM tm_pdp " . $wherePDP . "
                          AND organo_unidad IS NOT NULL AND organo_unidad != ''
                          GROUP BY organo_unidad";
            $rsPdpDep = $this->runQuery($con, $sqlPdpDep)->fetchAll(PDO::FETCH_ASSOC);

            $pdpDepMap = array();
            foreach ($rsPdpDep as $row) {
                $pdpDepMap[mb_strtoupper(trim($row['departamento']), 'UTF-8')] = $row;
            }

            $resumenDepartamentos = array();
            foreach ($rsTime as $row) {
                $depName = trim($row['departamento']);
                $key = mb_strtoupper($depName, 'UTF-8');
                $pdpRow = $pdpDepMap[$key] ?? null;
                $totalP = (int)$row['total_personal'];
                $capP = (int)$row['capacitados'];
                $resumenDepartamentos[] = array(
                    "departamento" => $depName,
                    "total_personal" => $totalP,
                    "capacitados" => $capP,
                    "cobertura_pct" => $totalP > 0 ? round(($capP / $totalP) * 100, 1) : 0,
                    "cursos_planificados" => (int)($pdpRow['cursos_planificados'] ?? 0),
                    "cursos_ejecutados" => (int)($pdpRow['cursos_ejecutados'] ?? 0),
                    "presupuesto_total" => (float)($pdpRow['presupuesto_total'] ?? 0),
                    "presupuesto_ejecutado" => (float)($pdpRow['presupuesto_ejecutado'] ?? 0)
                );
            }

            // =========================================================================
            // 9. METAS SERVIR Y GAUGES
            // =========================================================================
            $sqlTotalPers = "SELECT COUNT(*) FROM tm_personal p WHERE p.est = 1" . $condWhere;
            $total_trabajadores = $this->runQuery($con, $sqlTotalPers)->fetchColumn();
            $total_trabajadores = $total_trabajadores > 0 ? $total_trabajadores : 1;

            // COBERTURA DE PERSONAL GENERAL
            $sqlCapUnicos = "SELECT COUNT(DISTINCT tp.pers_id) FROM td_tema_personal tp
                             INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                             INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                             INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                             $whereJoin";
            $capacitados_unicos = $this->runQuery($con, $sqlCapUnicos)->fetchColumn();
            $kpis['participantes_unicos'] = (int)$capacitados_unicos;

            $gauges = array(
                "personal_total" => (int)$total_trabajadores,
                "personal_capacitado" => (int)$capacitados_unicos,
                "cursos_total" => (int)($kpis['total_cursos'] ?? 0),
                "cursos_ejecutados" => (int)($kpis['ejecutados'] ?? 0)
            );

            // META FÍSICA 1 (CON el filtro estricto de >= 6 horas)
            $sqlM1 = "SELECT COUNT(DISTINCT tp.pers_id) FROM td_tema_personal tp
                      INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                      INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                      INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                      $whereJoin AND t.estado_pdp = 'Finalizado' AND CAST(IFNULL(tma.duracion_horas, 0) AS DECIMAL(10,2)) >= 6";
            $meta1_val = $this->runQuery($con, $sqlM1)->fetchColumn();

            $sqlM2 = "SELECT COUNT(DISTINCT tp.pers_id) FROM td_tema_personal tp
                      INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                      INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                      INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                      $whereJoin AND t.estado_pdp = 'Finalizado' AND (t.tipo_capacitacion LIKE '%Profesional%' OR t.tipo_accion_formacion LIKE '%DIPLOMADO%')";
            $meta2_val = $this->runQuery($con, $sqlM2)->fetchColumn();

            $sqlM3 = "SELECT COUNT(DISTINCT tp.pers_id) FROM td_tema_personal tp
                      INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                      INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                      INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                      $whereJoin AND t.estado_pdp = 'Finalizado' AND t.tipo_accion_formacion LIKE '%PASANTIA%'";
            $meta3_val = $this->runQuery($con, $sqlM3)->fetchColumn();

            $metas = array(
                "total_personal" => (int)$total_trabajadores,
                "meta1_qty" => (int)$meta1_val,
                "meta1_pct" => round(((int)$meta1_val / $total_trabajadores) * 100, 1),
                "meta2_qty" => (int)$meta2_val,
                "meta2_pct" => round(((int)$meta2_val / $total_trabajadores) * 100, 1),
                "meta3_qty" => (int)$meta3_val,
                "meta3_pct" => round(((int)$meta3_val / $total_trabajadores) * 100, 1)
            );

            // =========================================================================
            // 10. GRÁFICAS DE ASISTENCIA: SEPARADAS EN TOTAL Y ÚNICAS
            // =========================================================================
            $sqlAsistMesTotal = "SELECT 
                                    $mesExpr as mes, 
                                    SUM(
                                        CASE 
                                            WHEN tp.pon_ds = 'Todas las sesiones' THEN 1
                                            WHEN tp.pon_ds = 'No definido' THEN 1
                                            WHEN tp.pon_ds IS NULL OR tp.pon_ds = '' THEN 1
                                            ELSE LENGTH(tp.pon_ds) - LENGTH(REPLACE(tp.pon_ds, ',', '')) + 1 
                                        END
                                    ) as total 
                                FROM td_tema_personal tp
                                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                                INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                                $whereJoin
                                GROUP BY mes 
                                HAVING mes BETWEEN 1 AND 12
                                ORDER BY mes ASC";
            $rsAsistMesTotal = $this->runQuery($con, $sqlAsistMesTotal)->fetchAll(PDO::FETCH_ASSOC);

            $sqlAsistMesUnico = "SELECT 
                                    $mesExpr as mes, 
                                    COUNT(DISTINCT tp.pers_id) as total 
                                FROM td_tema_personal tp
                                INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                                INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                                $whereJoin
                                GROUP BY mes 
                                HAVING mes BETWEEN 1 AND 12
                                ORDER BY mes ASC";
            $rsAsistMesUnico = $this->runQuery($con, $sqlAsistMesUnico)->fetchAll(PDO::FETCH_ASSOC);

            // =========================================================================
            // 11. CURSOS PROGRAMADOS POR MES
            // =========================================================================
            $sqlCursosMes = "SELECT 
                                $mesRealTema as mes, 
                                COUNT(DISTINCT tma.tem_id) as cantidad 
                             FROM tm_tema tma
                             INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id 
                             " . $whereTema . " 
                             GROUP BY mes
                             HAVING mes BETWEEN 1 AND 12 
                             ORDER BY mes ASC";
            $rsCursosMes = $this->runQuery($con, $sqlCursosMes)->fetchAll(PDO::FETCH_ASSOC);

            // =========================================================================
            // 12. CONDICIONES LABORALES DISPONIBLES (PARA EL SELECT DEL FILTRO)
            // =========================================================================
            $sqlCondList = "SELECT DISTINCT TRIM(pers_condicion) as condicion FROM tm_personal WHERE est = 1 AND pers_condicion IS NOT NULL AND TRIM(pers_condicion) != '' ORDER BY condicion ASC";
            $rsCondList = $this->runQuery($con, $sqlCondList)->fetchAll(PDO::FETCH_COLUMN);

            return array(
                "kpis" => $kpis,
                "timeline" => $rsTime,
                "constancias" => $rsConst,
                "certificados" => $rsCert,
                "modalidad" => $rsMod,
                "condicion" => $rsCond,
                "grupo_ocupacional" => $rsGrupo,
                "tipo_accion" => $rsTipoAccion,
                "prioridad" => $rsPrioridad,
                "evaluaciones" => array(
                    "reaccion" => (int)($temaStats['eval_reaccion'] ?? 0),
                    "aprendizaje" => (int)($temaStats['eval_aprendizaje'] ?? 0),
                    "aplicacion" => (int)($temaStats['eval_aplicacion'] ?? 0),
                    "impacto" => (int)($temaStats['eval_impacto'] ?? 0)
                ),
                "top_temas" => $rsTopTemas,
                "sexo" => $rsSexo,
                "departamentos" => $rsDep,
                "resumen_departamentos" => $resumenDepartamentos,
                "metas" => $metas,
                "gauges" => $gauges,
                "asistencias_mes_total" => $rsAsistMesTotal,
                "asistencias_mes_unico" => $rsAsistMesUnico,
                "cursos_mes" => $rsCursosMes,
                "condiciones_disponibles" => $rsCondList
            );

        } catch (Exception $e) {
            return array("error" => $e->getMessage());
        }
    }


    public function get_temas_condicion_excel($anio, $semestre, $mes, $condicion) {
            try {
                $conectar = parent::conexion();
                $conectar->query("SET NAMES 'utf8'");

                $sql = "SELECT 
                            IFNULL(MAX(CASE WHEN tp.pon_ds LIKE '%/%/%' THEN SUBSTRING(tp.pon_ds, 7, 4) ELSE NULL END), pdp.anio) as anio_prog,
                            MAX(CASE WHEN tp.pon_ds LIKE '%/%/%' THEN CAST(SUBSTRING(tp.pon_ds, 4, 2) AS UNSIGNED) ELSE NULL END) as mes_prog,
                            t.tem_nom as tema,
                            IFNULL(pdp.organo_unidad, 'NO ASIGNADO') as departamento_org,
                            MAX(CASE WHEN tp.pon_ds = 'No definido' OR tp.pon_ds IS NULL THEN 0 ELSE LENGTH(tp.pon_ds) - LENGTH(REPLACE(tp.pon_ds, ',', '')) + 1 END) as num_sesiones,
                            SUM(CASE WHEN p.pers_condicion = 'Nombrado' THEN 1 ELSE 0 END) as nombrado,
                            SUM(CASE WHEN p.pers_condicion LIKE '%indeterminado%' THEN 1 ELSE 0 END) as indeterminado,
                            SUM(CASE WHEN p.pers_condicion LIKE '%determinado%' AND p.pers_condicion NOT LIKE '%indeterminado%' THEN 1 ELSE 0 END) as determinado,
                            SUM(CASE WHEN p.pers_condicion LIKE '%fijo%' THEN 1 ELSE 0 END) as fijo,
                            COUNT(tp.pers_id) as total
                        FROM td_tema_personal tp
                        INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                        LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        WHERE tp.est = 1 
                          AND p.est = 1 "; 
                
                if ($anio != "TODOS") {
                    $sql .= " AND pdp.anio = '$anio' ";
                }

                $sql .= " GROUP BY t.tem_id, t.tem_nom, pdp.anio, pdp.organo_unidad
                          ORDER BY anio_prog DESC, mes_prog ASC, t.tem_nom ASC";
                        
                $stmt = $conectar->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                return array("error" => $e->getMessage());
            }
        }


        
    // =========================================================================
    // EXPORTACIÓN DE PERSONAL A EXCEL (CAPACITADOS VS NO CAPACITADOS)
    // =========================================================================
    public function get_personal_excel($anio, $semestre, $mes, $condicion = "TODOS") {
        try {
            $con = parent::conexion();
            parent::set_names();

            $anioClean = $this->sanitizeAnio($anio);
            $semClean = $this->sanitizeIntFilter($semestre, 1, 2);
            $mesClean = $this->sanitizeIntFilter($mes, 1, 12);

            $mesExpr = "IF(tp.pon_ds LIKE '%/%/%', CAST(SUBSTRING(tp.pon_ds, 4, 2) AS UNSIGNED), IF(tma.fecha_inicio IS NOT NULL AND tma.fecha_inicio != '0000-00-00', MONTH(tma.fecha_inicio), MONTH(t.fech_crea)))";

            $condFechas = "";
            if ($anioClean !== "TODOS") { $condFechas .= " AND t.anio = " . $con->quote($anioClean); }
            if ($semClean !== "TODOS") { $condFechas .= ($semClean == "1") ? " AND $mesExpr BETWEEN 1 AND 6" : " AND $mesExpr BETWEEN 7 AND 12"; }
            if ($mesClean !== "TODOS") { $condFechas .= " AND $mesExpr = " . (int)$mesClean; }

            $sql = "SELECT 
                        IFNULL(p.pers_dni, '---') as dni,
                        IFNULL(p.pers_nom, '---') as nombres,
                        IFNULL(p.pers_unidad_organica, '---') as departamento,
                        IFNULL(p.pers_condicion, '---') as condicion,
                        IFNULL(p.pers_grupo, '---') as grupo,
                        IFNULL(p.pers_cargo, '---') as cargo,
                        IF(COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' $condFechas THEN tp.tem_id END) > 0, 'CAPACITADO', 'NO CAPACITADO') as estado_capacitacion,
                        COUNT(DISTINCT CASE WHEN t.estado_pdp = 'Finalizado' $condFechas THEN tp.tem_id END) as cantidad_cursos
                    FROM tm_personal p
                    LEFT JOIN td_tema_personal tp ON p.pers_id = tp.pers_id AND tp.est = 1
                    LEFT JOIN tm_tema tma ON tp.tem_id = tma.tem_id AND tma.est = 1
                    LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id AND t.est = 1
                    WHERE p.est = 1 ";
            
            $params = [];
            if (!empty($condicion) && $condicion !== "TODOS") {
                $sql .= " AND p.pers_condicion = ?";
                $params[] = trim((string)$condicion);
            }
            
            $sql .= " GROUP BY p.pers_id, p.pers_dni, p.pers_nom, p.pers_unidad_organica, p.pers_condicion, p.pers_grupo, p.pers_cargo
                      ORDER BY estado_capacitacion ASC, p.pers_unidad_organica ASC, p.pers_nom ASC";

            $stmt = $this->runQuery($con, $sql, $params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en get_personal_excel: " . $e->getMessage());
            return array("error" => "Error interno al generar la exportación.");
        }
    }
}
?>