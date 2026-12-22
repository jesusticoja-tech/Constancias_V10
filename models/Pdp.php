<?php
    class Pdp extends Conectar {

        public function get_pdp() {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT * FROM tm_pdp WHERE est = 1 ORDER BY pdp_id DESC";
                $stmt = $conectar->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Error SQL en get_pdp: " . $e->getMessage());
                return false;
            }
        }

        public function get_pdp_x_id($pdp_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT * FROM tm_pdp WHERE pdp_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $pdp_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Error SQL en get_pdp_x_id: " . $e->getMessage());
                return false;
            }
        }

        public function insert_pdp($anio, $organo_unidad, $puesto, $nombres_beneficiario, $cantidad_beneficiarios, $materia_formacion, $nombre_formacion, $tipo_capacitacion, $tipo_accion_formacion, $prioridad, $nivel_evaluacion, $modalidad, $oportunidad, $costos_directos, $costos_indirectos) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "INSERT INTO tm_pdp (anio, organo_unidad, puesto, nombres_beneficiario, cantidad_beneficiarios, materia_formacion, nombre_formacion, tipo_capacitacion, tipo_accion_formacion, prioridad, nivel_evaluacion, modalidad, oportunidad, costos_directos, costos_indirectos, fech_crea, est) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, 1)";
                
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $anio, PDO::PARAM_STR);
                $stmt->bindValue(2, $organo_unidad, PDO::PARAM_STR);
                $stmt->bindValue(3, $puesto, PDO::PARAM_STR);
                $stmt->bindValue(4, $nombres_beneficiario, PDO::PARAM_STR);
                $stmt->bindValue(5, $cantidad_beneficiarios, PDO::PARAM_INT);
                $stmt->bindValue(6, $materia_formacion, PDO::PARAM_STR);
                $stmt->bindValue(7, $nombre_formacion, PDO::PARAM_STR);
                $stmt->bindValue(8, $tipo_capacitacion, PDO::PARAM_STR);
                $stmt->bindValue(9, $tipo_accion_formacion, PDO::PARAM_STR);
                $stmt->bindValue(10, $prioridad, PDO::PARAM_STR);
                $stmt->bindValue(11, $nivel_evaluacion, PDO::PARAM_STR);
                $stmt->bindValue(12, $modalidad, PDO::PARAM_STR);
                $stmt->bindValue(13, $oportunidad, PDO::PARAM_STR);
                $stmt->bindValue(14, $costos_directos, PDO::PARAM_STR);
                $stmt->bindValue(15, $costos_indirectos, PDO::PARAM_STR);
                $stmt->execute();
                return $conectar->lastInsertId();
            } catch (PDOException $e) {
                error_log("Error SQL en insert_pdp: " . $e->getMessage());
                return false;
            }
        }

        public function update_pdp($pdp_id, $anio, $organo_unidad, $puesto, $nombres_beneficiario, $cantidad_beneficiarios, $materia_formacion, $nombre_formacion, $tipo_capacitacion, $tipo_accion_formacion, $prioridad, $nivel_evaluacion, $modalidad, $oportunidad, $costos_directos, $costos_indirectos) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "UPDATE tm_pdp SET anio = ?, organo_unidad = ?, puesto = ?, nombres_beneficiario = ?, cantidad_beneficiarios = ?, materia_formacion = ?, nombre_formacion = ?, tipo_capacitacion = ?, tipo_accion_formacion = ?, prioridad = ?, nivel_evaluacion = ?, modalidad = ?, oportunidad = ?, costos_directos = ?, costos_indirectos = ? WHERE pdp_id = ?";
                
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $anio, PDO::PARAM_STR);
                $stmt->bindValue(2, $organo_unidad, PDO::PARAM_STR);
                $stmt->bindValue(3, $puesto, PDO::PARAM_STR);
                $stmt->bindValue(4, $nombres_beneficiario, PDO::PARAM_STR);
                $stmt->bindValue(5, $cantidad_beneficiarios, PDO::PARAM_INT);
                $stmt->bindValue(6, $materia_formacion, PDO::PARAM_STR);
                $stmt->bindValue(7, $nombre_formacion, PDO::PARAM_STR);
                $stmt->bindValue(8, $tipo_capacitacion, PDO::PARAM_STR);
                $stmt->bindValue(9, $tipo_accion_formacion, PDO::PARAM_STR);
                $stmt->bindValue(10, $prioridad, PDO::PARAM_STR);
                $stmt->bindValue(11, $nivel_evaluacion, PDO::PARAM_STR);
                $stmt->bindValue(12, $modalidad, PDO::PARAM_STR);
                $stmt->bindValue(13, $oportunidad, PDO::PARAM_STR);
                $stmt->bindValue(14, $costos_directos, PDO::PARAM_STR);
                $stmt->bindValue(15, $costos_indirectos, PDO::PARAM_STR);
                $stmt->bindValue(16, $pdp_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                error_log("Error SQL en update_pdp: " . $e->getMessage());
                return false;
            }
        }

        public function delete_pdp($pdp_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "UPDATE tm_pdp SET est = 0 WHERE pdp_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $pdp_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                error_log("Error SQL en delete_pdp: " . $e->getMessage());
                return false;
            }
        }

        // ==========================================
        // FINALIZAR PDP Y CREAR TEMA (FORMATO 1)
        // ==========================================
        public function finalizar_pdp($pdp_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                // 1. Obtener la información del registro del PDP antes de cambiar su estado
                $sql_select = "SELECT * FROM tm_pdp WHERE pdp_id = ?";
                $stmt_select = $conectar->prepare($sql_select);
                $stmt_select->bindValue(1, $pdp_id, PDO::PARAM_INT);
                $stmt_select->execute();
                $pdp_data = $stmt_select->fetch(PDO::FETCH_ASSOC);

                if ($pdp_data) {
                    // Calculamos el presupuesto sumando los costos
                    $presupuesto_total = floatval($pdp_data['costos_directos']) + floatval($pdp_data['costos_indirectos']);

                    // Determinamos los niveles de evaluación basados en el texto del PDP
                    $eval_reac = (stripos($pdp_data['nivel_evaluacion'], 'Reacción') !== false || stripos($pdp_data['nivel_evaluacion'], 'Reaccion') !== false) ? 1 : 0;
                    $eval_apren = (stripos($pdp_data['nivel_evaluacion'], 'Aprendizaje') !== false) ? 1 : 0;
                    $eval_apli = (stripos($pdp_data['nivel_evaluacion'], 'Aplicación') !== false || stripos($pdp_data['nivel_evaluacion'], 'Aplicacion') !== false) ? 1 : 0;
                    $eval_imp = (stripos($pdp_data['nivel_evaluacion'], 'Impacto') !== false) ? 1 : 0;

                    // 2. Marcar como Finalizado en la tabla PDP
                    $sql_update = "UPDATE tm_pdp SET estado_pdp = 'Finalizado' WHERE pdp_id = ?";
                    $stmt_update = $conectar->prepare($sql_update);
                    $stmt_update->bindValue(1, $pdp_id, PDO::PARAM_INT);
                    $stmt_update->execute();

                    // 3. Clonar la información e inyectarla en la nueva estructura de tm_tema
                    // CORRECCIÓN: Se añade 'tem_year'
                    $sql_insert = "INSERT INTO tm_tema (
                        pdp_id, tem_year, unidad_organica, tem_nom, materia_servir, tipo_capacitacion, 
                        tipo_accion, prioridad, puesto_dirigido, publico_objetivo, modalidad, 
                        asistentes_planificados, presupuesto_total, eval_reaccion, eval_aprendizaje, 
                        eval_aplicacion, eval_impacto, fase_estado, est, fech_crea
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PLANIFICADO', 1, NOW())";
                    
                    $stmt_insert = $conectar->prepare($sql_insert);
                    $stmt_insert->bindValue(1, $pdp_id, PDO::PARAM_INT);
                    $stmt_insert->bindValue(2, $pdp_data['anio'], PDO::PARAM_INT); // AÑO INYECTADO AQUÍ
                    $stmt_insert->bindValue(3, $pdp_data['organo_unidad'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(4, $pdp_data['nombre_formacion'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(5, $pdp_data['materia_formacion'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(6, $pdp_data['tipo_capacitacion'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(7, $pdp_data['tipo_accion_formacion'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(8, $pdp_data['prioridad'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(9, $pdp_data['puesto'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(10, $pdp_data['nombres_beneficiario'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(11, $pdp_data['modalidad'], PDO::PARAM_STR);
                    $stmt_insert->bindValue(12, $pdp_data['cantidad_beneficiarios'], PDO::PARAM_INT);
                    $stmt_insert->bindValue(13, $presupuesto_total, PDO::PARAM_STR);
                    $stmt_insert->bindValue(14, $eval_reac, PDO::PARAM_INT);
                    $stmt_insert->bindValue(15, $eval_apren, PDO::PARAM_INT);
                    $stmt_insert->bindValue(16, $eval_apli, PDO::PARAM_INT);
                    $stmt_insert->bindValue(17, $eval_imp, PDO::PARAM_INT);
                    $stmt_insert->execute();
                }
                return true;
            } catch (PDOException $e) {
                error_log("Error SQL en finalizar_pdp: " . $e->getMessage());
                return false;
            }
        }

        // ==========================================
        // REVERTIR PDP Y ELIMINAR TEMA
        // ==========================================
        public function revertir_pdp($pdp_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                // 1. Regresar el estado original a 'Pendiente' en el PDP
                $sql = "UPDATE tm_pdp SET estado_pdp = 'Pendiente' WHERE pdp_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $pdp_id, PDO::PARAM_INT);
                $stmt->execute();

                // 2. Eliminar lógicamente el registro de la tabla tm_tema para evitar duplicados
                $sql_del = "UPDATE tm_tema SET est = 0 WHERE pdp_id = ?";
                $stmt_del = $conectar->prepare($sql_del);
                $stmt_del->bindValue(1, $pdp_id, PDO::PARAM_INT);
                $stmt_del->execute();

                return true;
            } catch (PDOException $e) {
                error_log("Error SQL en revertir_pdp: " . $e->getMessage());
                return false;
            }
        }


        // =========================================================
        // BALANCE DE EJECUCIÓN Y PRESUPUESTO
        // =========================================================
        public function get_balance_ejecucion($anio) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                $sql = "SELECT 
                            t.organo_unidad as unidad_organica,
                            SUM(CASE WHEN t.estado_pdp = 'Finalizado' THEN 1 ELSE 0 END) as cursos_finalizados,
                            SUM(CAST(IFNULL(t.costos_directos, 0) AS DECIMAL(10,2))) as costo_directo,
                            SUM(CAST(IFNULL(t.costos_indirectos, 0) AS DECIMAL(10,2))) as costo_indirecto,
                            SUM(CAST(IFNULL(t.costos_directos, 0) AS DECIMAL(10,2)) + CAST(IFNULL(t.costos_indirectos, 0) AS DECIMAL(10,2))) as presupuesto_planificado,
                            MAX(IFNULL(pu.ajuste, 0.00)) as ajuste
                        FROM tm_pdp t
                        LEFT JOIN tm_presupuesto_unidad pu ON t.organo_unidad = pu.unidad_organica ";
                
                if ($anio != "TODOS" && $anio != "") {
                    $sql .= " AND pu.anio = ? WHERE t.est = 1 AND t.anio = ? ";
                } else {
                    $sql .= " AND pu.anio = YEAR(CURRENT_DATE) WHERE t.est = 1 ";
                }
                
                $sql .= " AND t.organo_unidad IS NOT NULL AND t.organo_unidad != '' 
                          GROUP BY t.organo_unidad 
                          ORDER BY t.organo_unidad ASC";
                
                $stmt = $conectar->prepare($sql);
                
                if ($anio != "TODOS" && $anio != "") {
                    $stmt->bindValue(1, $anio, PDO::PARAM_INT);
                    $stmt->bindValue(2, $anio, PDO::PARAM_INT);
                }
                
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            } catch (PDOException $e) {
                return array("error_sql" => $e->getMessage());
            }
        }

        public function guardar_ajuste_presupuesto($anio, $unidad_organica, $ajuste) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "INSERT INTO tm_presupuesto_unidad (anio, unidad_organica, ajuste) 
                        VALUES (?, ?, ?) 
                        ON DUPLICATE KEY UPDATE ajuste = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $anio, PDO::PARAM_INT);
                $stmt->bindValue(2, $unidad_organica, PDO::PARAM_STR);
                $stmt->bindValue(3, $ajuste, PDO::PARAM_STR);
                $stmt->bindValue(4, $ajuste, PDO::PARAM_STR);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        // =========================================================================
        // EXPORTACIÓN DE BASE DE PARTICIPANTES A EXCEL
        // =========================================================================
        public function get_participantes_excel($anio) {
            try {
                $conectar = parent::conexion();
                parent::set_names();

                $sql = "SELECT 
                            tma.tem_nom as tema,
                            IFNULL(tma.tem_ds, 'No definido') as fecha_programacion,
                            p.pers_nom as nombres,
                            p.pers_unidad_organica as departamento,
                            p.pers_condicion as condicion,
                            p.pers_grupo as grupo,
                            p.pers_cargo as cargo,
                            IFNULL(tp.tip_part, 'Asistente') as rol,
                            IFNULL(tp.pon_ds, 'No definido') as fechas_asistencia,
                            (CASE 
                                WHEN tp.pon_ds = 'Todas las sesiones' THEN 1
                                WHEN tp.pon_ds = 'No definido' THEN 0
                                WHEN tp.pon_ds IS NULL OR tp.pon_ds = '' THEN 0
                                ELSE LENGTH(tp.pon_ds) - LENGTH(REPLACE(tp.pon_ds, ',', '')) + 1 
                            END) as sesiones_asistidas,
                            (CASE 
                                WHEN tma.tem_ds IS NULL OR tma.tem_ds = '' THEN 1
                                ELSE LENGTH(tma.tem_ds) - LENGTH(REPLACE(tma.tem_ds, ',', '')) + 1
                            END) as total_sesiones
                        FROM td_tema_personal tp
                        INNER JOIN tm_tema tma ON tp.tem_id = tma.tem_id
                        INNER JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        WHERE t.est = 1 AND tp.est = 1 AND p.est = 1 AND tma.est = 1";
                
                if(!empty($anio) && $anio != "TODOS"){
                    $sql .= " AND t.anio = :anio";
                }
                $sql .= " ORDER BY tma.tem_nom ASC, p.pers_nom ASC";

                $stmt = $conectar->prepare($sql);
                if(!empty($anio) && $anio != "TODOS"){
                    $stmt->bindValue(':anio', $anio, PDO::PARAM_STR); 
                }
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Error SQL en get_participantes_excel: " . $e->getMessage());
                return array();
            }
        }
    }
?>