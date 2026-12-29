<?php

    class Tema extends Conectar {

        // ==========================================
        // 1. ACTUALIZAR TEMA (FORMATO 1 Y FORMATO 2)
        // ==========================================
        public function update_tema($tem_id, $tem_nom, $unidad_organica, $materia_servir, $publico_objetivo, $puesto_dirigido, $tipo_capacitacion, $tipo_accion, $modalidad, $prioridad, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $duracion_horas, $asistentes_planificados, $presupuesto_total, $lugar_ejecucion, $ente_ejecutor, $req_logistica, $eval_reaccion, $eval_aprendizaje, $eval_aplicacion, $eval_impacto, $fase_estado, $ponente_nombre, $ponente_doc, $asistentes_reales, $resultados_esperados, $conclusiones, $recomendaciones, $tem_ds){
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql="UPDATE tm_tema
                    SET
                        tem_nom = ?, unidad_organica = ?, materia_servir = ?, publico_objetivo = ?, puesto_dirigido = ?, 
                        tipo_capacitacion = ?, tipo_accion = ?, modalidad = ?, prioridad = ?, 
                        fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, hora_fin = ?, duracion_horas = ?, 
                        asistentes_planificados = ?, presupuesto_total = ?, lugar_ejecucion = ?, ente_ejecutor = ?, req_logistica = ?, 
                        eval_reaccion = ?, eval_aprendizaje = ?, eval_aplicacion = ?, eval_impacto = ?, 
                        fase_estado = ?, ponente_nombre = ?, ponente_doc = ?, asistentes_reales = ?, 
                        resultados_esperados = ?, conclusiones = ?, recomendaciones = ?, tem_ds = ?
                    WHERE
                        tem_id = ?";

                $stmt = $conectar->prepare($sql);
                
                $stmt->bindValue(1, $tem_nom, PDO::PARAM_STR);
                $stmt->bindValue(2, $unidad_organica, PDO::PARAM_STR);
                $stmt->bindValue(3, $materia_servir, PDO::PARAM_STR);
                $stmt->bindValue(4, $publico_objetivo, PDO::PARAM_STR);
                $stmt->bindValue(5, $puesto_dirigido, PDO::PARAM_STR);
                $stmt->bindValue(6, $tipo_capacitacion, PDO::PARAM_STR);
                $stmt->bindValue(7, $tipo_accion, PDO::PARAM_STR);
                $stmt->bindValue(8, $modalidad, PDO::PARAM_STR);
                $stmt->bindValue(9, $prioridad, PDO::PARAM_STR);
                
                $stmt->bindValue(10, empty($fecha_inicio) ? null : $fecha_inicio, empty($fecha_inicio) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(11, empty($fecha_fin) ? null : $fecha_fin, empty($fecha_fin) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(12, empty($hora_inicio) ? null : $hora_inicio, empty($hora_inicio) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(13, empty($hora_fin) ? null : $hora_fin, empty($hora_fin) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                
                $stmt->bindValue(14, empty($duracion_horas) ? null : $duracion_horas, empty($duracion_horas) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $stmt->bindValue(15, empty($asistentes_planificados) ? null : $asistentes_planificados, empty($asistentes_planificados) ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(16, empty($presupuesto_total) ? null : $presupuesto_total, empty($presupuesto_total) ? PDO::PARAM_NULL : PDO::PARAM_STR);
                
                $stmt->bindValue(17, $lugar_ejecucion, PDO::PARAM_STR);
                $stmt->bindValue(18, $ente_ejecutor, PDO::PARAM_STR);
                $stmt->bindValue(19, $req_logistica, PDO::PARAM_STR);
                
                $stmt->bindValue(20, $eval_reaccion, PDO::PARAM_INT);
                $stmt->bindValue(21, $eval_aprendizaje, PDO::PARAM_INT);
                $stmt->bindValue(22, $eval_aplicacion, PDO::PARAM_INT);
                $stmt->bindValue(23, $eval_impacto, PDO::PARAM_INT);
                
                $stmt->bindValue(24, $fase_estado, PDO::PARAM_STR);
                $stmt->bindValue(25, $ponente_nombre, PDO::PARAM_STR);
                $stmt->bindValue(26, $ponente_doc, PDO::PARAM_STR);
                $stmt->bindValue(27, empty($asistentes_reales) ? null : $asistentes_reales, empty($asistentes_reales) ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(28, $resultados_esperados, PDO::PARAM_STR);
                $stmt->bindValue(29, $conclusiones, PDO::PARAM_STR);
                $stmt->bindValue(30, $recomendaciones, PDO::PARAM_STR);
                
                // NUEVO PARÁMETRO DE FECHAS ESPECÍFICAS
                $stmt->bindValue(31, $tem_ds, PDO::PARAM_STR);
                
                $stmt->bindValue(32, $tem_id, PDO::PARAM_INT);
                
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                error_log("Error SQL en update_tema: " . $e->getMessage());
                return false;
            }
        }

        // ==========================================
        // 2. LISTAR TEMAS PARA LA TABLA PRINCIPAL
        // ==========================================
        public function get_tema(){
            try {
                $conectar = parent::conexion();
                parent::set_names();
                // AÑADIDO: hora_inicio, hora_fin, tem_ds
                $sql="SELECT 
                        tem_id, pdp_id, tem_year, tem_nom, unidad_organica, 
                        modalidad, fecha_inicio, fecha_fin, hora_inicio, hora_fin, tem_ds, fase_estado 
                      FROM tm_tema 
                      WHERE est = 1 ORDER BY tem_id DESC";
                $stmt = $conectar->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        // ==========================================
        // 3. MOSTRAR DATOS DE UN TEMA POR ID
        // ==========================================
        public function get_tema_id($tem_id){
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql="SELECT * FROM tm_tema WHERE est = 1 AND tem_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        // ==========================================
        // 4. OBTENER DETALLE COMPLETO DE CAPACITACIÓN (FICHA TÉCNICA)
        // ==========================================
        public function ensurePublicacionSchema($con = null) {
            static $checked = false;
            if ($checked) return;
            $con = $con ?: parent::conexion();
            try {
                $cols = [];
                foreach ($con->query("SHOW COLUMNS FROM tm_tema")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                    $cols[strtolower($c['Field'])] = true;
                }
                if (!isset($cols['publicado_consulta'])) {
                    $con->exec("ALTER TABLE tm_tema ADD COLUMN publicado_consulta TINYINT(1) NOT NULL DEFAULT 0");
                }
                if (!isset($cols['fech_publicacion'])) {
                    $con->exec("ALTER TABLE tm_tema ADD COLUMN fech_publicacion DATETIME NULL");
                }
            } catch (Throwable $e) {}
            $checked = true;
        }

        public function cambiar_publicacion_consulta($tem_id, $publicado) {
            $con = parent::conexion();
            parent::set_names();
            $this->ensurePublicacionSchema($con);

            $pub = ((int)$publicado === 1) ? 1 : 0;
            if ($pub === 1) {
                $stmtCnt = $con->prepare("SELECT COUNT(*) FROM td_tema_personal WHERE tem_id = ? AND est = 1");
                $stmtCnt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
                $stmtCnt->execute();
                if ((int)$stmtCnt->fetchColumn() <= 0) {
                    return ["ok" => false, "mensaje" => "No puede publicar esta capacitación porque aún no tiene participantes registrados."];
                }
            }

            $sql = $pub === 1
                ? "UPDATE tm_tema SET publicado_consulta = 1, fech_publicacion = NOW() WHERE tem_id = ?"
                : "UPDATE tm_tema SET publicado_consulta = 0, fech_publicacion = NULL WHERE tem_id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
            $stmt->execute();

            return [
                "ok" => true,
                "publicado_consulta" => $pub,
                "fech_publicacion" => $pub === 1 ? date('d/m/Y H:i') : null
            ];
        }

        public function get_detalle_capacitacion($tem_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $this->ensurePublicacionSchema($conectar);
                $sql = "SELECT 
                            t.tem_id, t.tem_nom,
                            IFNULL(t.tipo_capacitacion, 'Certificado') AS tip_doc,
                            IFNULL(t.tipo_accion, 'Capacitación') AS tem_tip,
                            IFNULL(t.modalidad, 'Presencial') AS tem_modal,
                            t.duracion_horas AS tem_hrs,
                            t.unidad_organica AS uni_nom,
                            t.unidad_organica AS uni_id,
                            IFNULL(t.tem_year, YEAR(t.fech_crea)) AS tem_year,
                            t.fecha_inicio, t.fecha_fin,
                            IFNULL(t.publicado_consulta, 0) AS publicado_consulta,
                            IF(t.fech_publicacion IS NOT NULL, DATE_FORMAT(t.fech_publicacion, '%d/%m/%Y %H:%i'), '') AS fech_publicacion,
                            CONCAT(
                                DATE_FORMAT(t.fecha_inicio, '%d/%m/%Y'),
                                IF(t.fecha_fin IS NOT NULL AND t.fecha_fin != t.fecha_inicio, CONCAT(' al ', DATE_FORMAT(t.fecha_fin, '%d/%m/%Y')), '')
                            ) AS tem_ds,
                            CONCAT('San Juan de Lurigancho, ', DATE_FORMAT(IFNULL(t.fecha_fin, NOW()), '%d de %M de %Y')) AS tem_ems
                        FROM tm_tema t
                        WHERE t.tem_id = ? AND t.est = 1";

                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    $firmasAprobadas = 0;
                    try {
                        $stF = $conectar->prepare("SELECT COUNT(*) FROM tm_solicitud_firma WHERE tem_id = ? AND estado = 'FIRMADO'");
                        $stF->bindValue(1, (int)$tem_id, PDO::PARAM_INT);
                        $stF->execute();
                        $firmasAprobadas = (int)$stF->fetchColumn();
                    } catch (Throwable $e) {}
                    $row['firmas_aprobadas'] = $firmasAprobadas;
                }
                return $row;
            } catch (PDOException $e) {
                return false;
            }
        }

        // ==========================================
        // 5. FUNCIONES DE PARTICIPANTES (td_tema_personal)
        // ==========================================
        public function get_participacion_por_id($temd_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT 
                            tp.temd_id, tp.tem_id, tp.pers_id, tp.tip_part, tp.pon_tem, tp.pon_ds, tp.pon_hrs,
                            CONCAT(IFNULL(p.pers_nom, ''), ' ', IFNULL(p.pers_apep, ''), ' ', IFNULL(p.pers_apem, '')) AS pers_nom,
                            p.pers_dni, t.tem_nom
                        FROM td_tema_personal tp
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                        INNER JOIN tm_tema t ON tp.tem_id = t.tem_id  
                        WHERE tp.temd_id = ? AND tp.est = 1";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $temd_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        // --- LÓGICA ESTRICTA DE INSERCIÓN Y DUPLICADOS ---
        public function insert_tema_personal($tem_id, $pers_id, $tip_part, $pon_tem, $pon_ds, $pon_hrs) {
            $conectar = parent::conexion();
            parent::set_names();

            // 1. Verificamos si existe en el curso CON EL MISMO ROL
            $sql_check = "SELECT temd_id, pon_ds FROM td_tema_personal WHERE tem_id = ? AND pers_id = ? AND tip_part = ? AND est = 1";
            $stmt_check = $conectar->prepare($sql_check);
            $stmt_check->bindValue(1, $tem_id, PDO::PARAM_INT);
            $stmt_check->bindValue(2, $pers_id, PDO::PARAM_INT);
            $stmt_check->bindValue(3, $tip_part, PDO::PARAM_STR);
            $stmt_check->execute();
            $existe = $stmt_check->fetch(PDO::FETCH_ASSOC);

            if ($existe) {
                // 2. Si ya existe bajo el mismo rol, evaluamos las fechas de forma estricta
                $fechas_existentes = $existe['pon_ds'];
                
                $arr_existentes = array_filter(array_map('trim', explode(',', $fechas_existentes)));
                $arr_nuevas = array_filter(array_map('trim', explode(',', $pon_ds)));
                
                // Filtramos textos basuras
                $limpiar = function($v) { return $v !== 'No definido' && $v !== 'Todas las sesiones' && $v !== ''; };
                $arr_existentes = array_filter($arr_existentes, $limpiar);
                $arr_nuevas = array_filter($arr_nuevas, $limpiar);

                // REGLA A: Si no se enviaron fechas nuevas -> Rechazo (false)
                if (empty($arr_nuevas)) {
                    return false; 
                }

                // REGLA B: Verificamos si TODAS las fechas que se intentan insertar ya existen
                $es_duplicado = true;
                foreach ($arr_nuevas as $nueva) {
                    if (!in_array($nueva, $arr_existentes)) {
                        $es_duplicado = false;
                        break;
                    }
                }

                if ($es_duplicado) {
                    return false; // Rechazo absoluto porque las fechas ya están registradas
                }

                // REGLA C: Hay fechas que sí son nuevas, las unimos sin duplicados
                $combinadas = array_unique(array_merge($arr_existentes, $arr_nuevas));
                $nuevas_fechas_texto = implode(', ', $combinadas);

                $sql_update = "UPDATE td_tema_personal SET pon_tem = ?, pon_ds = ?, pon_hrs = ? WHERE temd_id = ?";
                $stmt_update = $conectar->prepare($sql_update);
                $stmt_update->bindValue(1, $pon_tem);
                $stmt_update->bindValue(2, $nuevas_fechas_texto);
                $stmt_update->bindValue(3, $pon_hrs);
                $stmt_update->bindValue(4, $existe['temd_id'], PDO::PARAM_INT);
                $stmt_update->execute();
                
                return $existe['temd_id'];
            } else {
                // 3. Si NO existe con este rol, insertamos un registro TOTALMENTE NUEVO
                // (Permitiendo que la misma persona tenga una fila como Asistente y otra como Ponente)
                $sql_insert = "INSERT INTO td_tema_personal 
                               (tem_id, pers_id, tip_part, pon_tem, pon_ds, pon_hrs, fech_crea, est) 
                               VALUES (?, ?, ?, ?, ?, ?, NOW(), 1)";
                $stmt_insert = $conectar->prepare($sql_insert);
                $stmt_insert->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt_insert->bindValue(2, $pers_id, PDO::PARAM_INT);
                $stmt_insert->bindValue(3, $tip_part);
                $stmt_insert->bindValue(4, $pon_tem);
                $stmt_insert->bindValue(5, $pon_ds);
                $stmt_insert->bindValue(6, $pon_hrs);
                $stmt_insert->execute();
                
                return $conectar->lastInsertId();
            }
        }

        public function update_participacion($temd_id, $tip_part, $pon_tem, $pon_ds, $pon_hrs) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "UPDATE td_tema_personal 
                        SET tip_part = ?, pon_tem = ?, pon_ds = ?, pon_hrs = ? 
                        WHERE temd_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tip_part, PDO::PARAM_STR);
                $stmt->bindValue(2, $pon_tem, PDO::PARAM_STR);
                $stmt->bindValue(3, $pon_ds, PDO::PARAM_STR);
                $stmt->bindValue(4, $pon_hrs, PDO::PARAM_STR);
                $stmt->bindValue(5, $temd_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete_tema_personal($temd_id){
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql="UPDATE td_tema_personal SET est = 0 WHERE temd_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $temd_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        // ==========================================
        // 6. FUNCIONES PARA EL DASHBOARD / GRÁFICOS
        // ==========================================
        public function get_temas(){
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql="SELECT COUNT(*) as TOTAL FROM tm_tema WHERE est = 1";
                $stmt = $conectar->prepare($sql);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function obtenerDatosParaMorrisBar() {
            try {
                $conexion = $this->Conexion(); 
                $query = "SELECT unidad_organica, IFNULL(tem_year, YEAR(fech_crea)) AS año, COUNT(tem_id) AS cantidad_temas 
                          FROM tm_tema 
                          WHERE est = 1 AND unidad_organica IS NOT NULL AND unidad_organica != ''
                          GROUP BY unidad_organica, IFNULL(tem_year, YEAR(fech_crea)) 
                          ORDER BY unidad_organica, IFNULL(tem_year, YEAR(fech_crea))";
                
                $statement = $conexion->prepare($query);
                $statement->execute();
        
                $data = array();
                while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
                    $data[] = array(
                        'unidad_organica' => $row['unidad_organica'],
                        'año' => $row['año'],
                        'cantidad_temas' => intval($row['cantidad_temas'])
                    );
                }
                return $data;
            } catch (PDOException $e) {
                return false; 
            }
        }

        // =========================================================
        // 7. FUNCIONES DE CASCADA (AÑO -> DEPARTAMENTO -> TEMA)
        // =========================================================
        
        public function get_unidades_x_year($year) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                $sql = "SELECT DISTINCT unidad_organica 
                        FROM tm_tema 
                        WHERE (tem_year = ? OR (tem_year IS NULL AND YEAR(fech_crea) = ?))
                        AND unidad_organica IS NOT NULL 
                        AND unidad_organica != '' 
                        AND est = 1
                        ORDER BY unidad_organica ASC";
                        
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $year);
                $stmt->bindValue(2, $year);
                $stmt->execute();
                
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete_all_tema_personal($tem_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "UPDATE td_tema_personal SET est = 0 WHERE tem_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete_all_tema_personal_rol($tem_id, $rol_tipo) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                // Aplicamos la misma regla de segmentación que usa tu JavaScript
                if ($rol_tipo === 'PONENTE') {
                    $sql = "UPDATE td_tema_personal SET est = 0 WHERE tem_id = ? AND (UPPER(tip_part) LIKE '%PONENTE%' OR UPPER(tip_part) LIKE '%EXPOSITOR%')";
                } else if ($rol_tipo === 'COMITE') {
                    $sql = "UPDATE td_tema_personal SET est = 0 WHERE tem_id = ? AND (UPPER(tip_part) LIKE '%COMITE%' OR UPPER(tip_part) LIKE '%ORGANIZADOR%' OR UPPER(tip_part) LIKE '%COMITÉ%')";
                } else {
                    // Si es Asistente, borramos a todos los que NO sean Ponentes ni Comité
                    $sql = "UPDATE td_tema_personal SET est = 0 WHERE tem_id = ? AND UPPER(tip_part) NOT LIKE '%PONENTE%' AND UPPER(tip_part) NOT LIKE '%EXPOSITOR%' AND UPPER(tip_part) NOT LIKE '%COMITE%' AND UPPER(tip_part) NOT LIKE '%ORGANIZADOR%' AND UPPER(tip_part) NOT LIKE '%COMITÉ%'";
                }

                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        public function get_temas_x_unidad($unidad, $year) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                
                $sql = "SELECT tem_id, tem_nom 
                        FROM tm_tema 
                        WHERE unidad_organica = ? 
                        AND (tem_year = ? OR (tem_year IS NULL AND YEAR(fech_crea) = ?))
                        AND est = 1
                        ORDER BY tem_nom ASC";
                        
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $unidad);
                $stmt->bindValue(2, $year);
                $stmt->bindValue(3, $year);
                $stmt->execute();
                
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        // =========================================================
        // 8. NUEVAS FUNCIONES PARA LA MATRIZ SERVIR
        // =========================================================

        public function mostrar_servir($tem_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT horas_fuera_jornada, modificacion_pdp, nro_informe_acta, prov_sector, prov_ruc, prov_nombre, financiamiento_exclusivo, monto_cofinanciado, cofinanciamiento_entidad FROM tm_tema WHERE tem_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function guardar_servir($tem_id, $horas_fuera_jornada, $modificacion_pdp, $nro_informe_acta, $prov_sector, $prov_ruc, $prov_nombre, $financiamiento_exclusivo, $monto_cofinanciado, $cofinanciamiento_entidad) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "UPDATE tm_tema SET 
                        horas_fuera_jornada = ?, modificacion_pdp = ?, nro_informe_acta = ?, 
                        prov_sector = ?, prov_ruc = ?, prov_nombre = ?, 
                        financiamiento_exclusivo = ?, monto_cofinanciado = ?, cofinanciamiento_entidad = ? 
                        WHERE tem_id = ?";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $horas_fuera_jornada, PDO::PARAM_INT);
                $stmt->bindValue(2, $modificacion_pdp, PDO::PARAM_STR);
                $stmt->bindValue(3, $nro_informe_acta, PDO::PARAM_STR);
                $stmt->bindValue(4, $prov_sector, PDO::PARAM_STR);
                $stmt->bindValue(5, $prov_ruc, PDO::PARAM_STR);
                $stmt->bindValue(6, $prov_nombre, PDO::PARAM_STR);
                $stmt->bindValue(7, $financiamiento_exclusivo, PDO::PARAM_STR);
                $stmt->bindValue(8, $monto_cofinanciado, PDO::PARAM_STR);
                $stmt->bindValue(9, $cofinanciamiento_entidad, PDO::PARAM_STR);
                $stmt->bindValue(10, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        public function get_temas_servir($anio) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT * FROM tm_tema 
                        WHERE fase_estado = 'CONCLUIDO' 
                        AND est = 1
                        AND (tem_year = ? OR (tem_year IS NULL AND YEAR(fech_crea) = ?))";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $anio, PDO::PARAM_INT);
                $stmt->bindValue(2, $anio, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function get_participantes_tema($tem_id) {
            try {
                $conectar = parent::conexion();
                parent::set_names();
                $sql = "SELECT tp.*, p.* 
                        FROM td_tema_personal tp 
                        INNER JOIN tm_personal p ON tp.pers_id = p.pers_id 
                        WHERE tp.tem_id = ? AND tp.est = 1";
                $stmt = $conectar->prepare($sql);
                $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }
    }
?>