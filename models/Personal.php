<?php
    class Personal extends Conectar{

        // ==========================================
        // FUNCIONES CRUD PRINCIPAL
        // ==========================================

        public function get_personal() {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT * FROM tm_personal WHERE est = 1 ORDER BY pers_nom ASC";
            $stmt = $conectar->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public function get_personal_id($pers_id) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT * FROM tm_personal WHERE pers_id = ? AND est = 1";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $pers_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function update_rol_jefe($pers_id, $estado_jefe) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "UPDATE tm_personal SET pers_jefe = ? WHERE pers_id = ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $estado_jefe, PDO::PARAM_INT);
            $stmt->bindValue(2, $pers_id, PDO::PARAM_INT);
            return $stmt->execute();
        }
        
        public function insert_personal($pers_unidad_organica, $pers_dni, $pers_nom, $pers_sex, $pers_nac, $pers_regimen, $pers_condicion, $pers_grupo, $pers_cargo, $pers_correo) {
            $conectar = parent::conexion();
            parent::set_names();
            
            $sql = "INSERT INTO tm_personal 
                    (pers_unidad_organica, pers_dni, pers_nom, pers_sex, pers_nac, pers_regimen, pers_condicion, pers_grupo, pers_cargo, pers_correo, fech_crea, est) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)";
            
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, empty($pers_unidad_organica) ? null : $pers_unidad_organica);
            $stmt->bindValue(2, $pers_dni);
            $stmt->bindValue(3, $pers_nom);
            $stmt->bindValue(4, empty($pers_sex) ? null : $pers_sex);
            $stmt->bindValue(5, empty($pers_nac) ? null : $pers_nac);
            $stmt->bindValue(6, empty($pers_regimen) ? null : $pers_regimen);
            $stmt->bindValue(7, empty($pers_condicion) ? null : $pers_condicion);
            $stmt->bindValue(8, empty($pers_grupo) ? null : $pers_grupo);
            $stmt->bindValue(9, empty($pers_cargo) ? null : $pers_cargo);
            $stmt->bindValue(10, empty($pers_correo) ? null : $pers_correo);
            $stmt->execute();
        }
        
        public function update_personal($pers_id, $pers_unidad_organica, $pers_dni, $pers_nom, $pers_sex, $pers_nac, $pers_regimen, $pers_condicion, $pers_grupo, $pers_cargo, $pers_correo) {
            $conectar = parent::conexion();
            parent::set_names();
        
            $sql = "UPDATE tm_personal SET 
                    pers_unidad_organica = ?, pers_dni = ?, pers_nom = ?, pers_sex = ?, pers_nac = ?, 
                    pers_regimen = ?, pers_condicion = ?, pers_grupo = ?, pers_cargo = ?, pers_correo = ? 
                    WHERE pers_id = ?";
        
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, empty($pers_unidad_organica) ? null : $pers_unidad_organica);
            $stmt->bindValue(2, $pers_dni);
            $stmt->bindValue(3, $pers_nom);
            $stmt->bindValue(4, empty($pers_sex) ? null : $pers_sex);
            $stmt->bindValue(5, empty($pers_nac) ? null : $pers_nac);
            $stmt->bindValue(6, empty($pers_regimen) ? null : $pers_regimen);
            $stmt->bindValue(7, empty($pers_condicion) ? null : $pers_condicion);
            $stmt->bindValue(8, empty($pers_grupo) ? null : $pers_grupo);
            $stmt->bindValue(9, empty($pers_cargo) ? null : $pers_cargo);
            $stmt->bindValue(10, empty($pers_correo) ? null : $pers_correo);
            $stmt->bindValue(11, $pers_id, PDO::PARAM_INT);
            $stmt->execute();
        }
        
        public function delete_personal($pers_id) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "UPDATE tm_personal SET est = 0 WHERE pers_id = ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $pers_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        // ==========================================
        // CONSULTAS PARA EMISIÓN Y MODAL
        // ==========================================

        public function get_personal_x_dni($pers_dni){
            $conectar = parent::conexion();
            parent::set_names();
            $dni = trim($pers_dni);
            $sql = "SELECT * FROM tm_personal WHERE est = 1 AND (TRIM(pers_dni) = ? OR (LENGTH(?) = 8 AND LPAD(TRIM(pers_dni), 8, '0') = ?))";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $dni);
            $stmt->bindValue(2, $dni);
            $stmt->bindValue(3, $dni);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        /* CONSULTA PÚBLICA: CAPACITACIONES / CONSTANCIAS DE UN SERVIDOR (SOLO PUBLICADAS) */
        public function get_temas_x_personal($pers_id) {
            $conectar = parent::conexion();
            parent::set_names();

            // Asegurar columna publicado_consulta (default 0: no visible hasta que Admin publique)
            try {
                $stCol = $conectar->query("SHOW COLUMNS FROM tm_tema LIKE 'publicado_consulta'");
                if ($stCol->rowCount() === 0) {
                    $conectar->exec("ALTER TABLE tm_tema ADD COLUMN publicado_consulta TINYINT(1) NOT NULL DEFAULT 0");
                }
            } catch (Throwable $e) {}

            $sql = "SELECT 
                        tp.temd_id,
                        tp.tem_id,
                        tp.tip_part,
                        CASE
                            WHEN tp.pon_ds IS NOT NULL
                                 AND TRIM(tp.pon_ds) != ''
                                 AND UPPER(TRIM(tp.pon_ds)) NOT IN ('TODAS LAS SESIONES', 'NO DEFINIDO')
                            THEN tp.pon_ds
                            WHEN t.tem_ds IS NOT NULL AND TRIM(t.tem_ds) != ''
                            THEN t.tem_ds
                            WHEN t.fecha_inicio IS NOT NULL AND t.fecha_fin IS NOT NULL AND t.fecha_inicio != t.fecha_fin
                            THEN CONCAT(DATE_FORMAT(t.fecha_inicio, '%d/%m/%Y'), ', ', DATE_FORMAT(t.fecha_fin, '%d/%m/%Y'))
                            WHEN t.fecha_inicio IS NOT NULL
                            THEN DATE_FORMAT(t.fecha_inicio, '%d/%m/%Y')
                            ELSE tp.pon_ds
                        END AS pon_ds,
                        t.tem_nom,
                        IFNULL(t.tipo_capacitacion, 'Constancia') AS tip_doc,
                        IFNULL(t.tipo_accion, 'Capacitación') AS tipo_accion,
                        IFNULL(t.tem_year, YEAR(t.fech_crea)) AS tem_year,
                        t.fase_estado
                    FROM td_tema_personal tp
                    INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                    WHERE tp.pers_id = ? AND tp.est = 1 AND t.est = 1 AND IFNULL(t.publicado_consulta, 0) = 1
                    ORDER BY tem_year DESC, t.tem_nom ASC";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $pers_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function get_participantes() {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT COUNT(*) as total FROM tm_personal WHERE est = 1";
            $stmt = $conectar->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        /* 1. PERSONAL NO INSCRITO (MODIFICADO PARA PERMITIR MÚLTIPLES FECHAS) */
        public function get_personal_x_tem_id($tem_id) {
            $conectar = parent::conexion();
            parent::set_names();
            
            // Se eliminó la subconsulta NOT IN para que el personal ya registrado
            // siga apareciendo en el modal, permitiendo su registro en nuevas fechas.
            $sql = "SELECT 
                        p.pers_id,
                        p.pers_nom,
                        p.pers_dni,
                        p.pers_unidad_organica,
                        p.pers_condicion,
                        p.pers_grupo
                    FROM tm_personal p
                    WHERE p.est = 1 
                    ORDER BY p.pers_nom ASC";
        
            $stmt = $conectar->prepare($sql);
            // Ya no vinculamos $tem_id porque quitamos la restricción
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        /* 2. PERSONAL YA INSCRITO (PARA LA TABLA PRINCIPAL DEL MÓDULO) */
        public function get_temas_personal($tem_id) {
            $conectar = parent::conexion();
            parent::set_names();
            
            $sql = "SELECT 
                        tp.temd_id,
                        tp.tem_id,
                        tp.pers_id,
                        tp.tip_part,
                        CASE
                            WHEN tp.pon_ds IS NOT NULL
                                 AND TRIM(tp.pon_ds) != ''
                                 AND UPPER(TRIM(tp.pon_ds)) NOT IN ('TODAS LAS SESIONES', 'NO DEFINIDO')
                            THEN tp.pon_ds
                            WHEN t.tem_ds IS NOT NULL AND TRIM(t.tem_ds) != ''
                            THEN t.tem_ds
                            WHEN t.fecha_inicio IS NOT NULL AND t.fecha_fin IS NOT NULL AND t.fecha_inicio != t.fecha_fin
                            THEN CONCAT(DATE_FORMAT(t.fecha_inicio, '%d/%m/%Y'), ', ', DATE_FORMAT(t.fecha_fin, '%d/%m/%Y'))
                            WHEN t.fecha_inicio IS NOT NULL
                            THEN DATE_FORMAT(t.fecha_inicio, '%d/%m/%Y')
                            ELSE tp.pon_ds
                        END AS pon_ds,
                        t.tem_nom,
                        IFNULL(t.tipo_capacitacion, 'Certificado') AS tip_doc,
                        CONCAT('San Juan de Lurigancho, ', DATE_FORMAT(IFNULL(t.fecha_fin, NOW()), '%d de %M de %Y')) AS tem_ems,
                        p.pers_nom,
                        p.pers_dni,
                        p.pers_unidad_organica,
                        p.pers_condicion,
                        p.pers_grupo
                    FROM td_tema_personal tp
                    INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                    INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                    WHERE tp.tem_id = ? AND tp.est = 1
                    ORDER BY p.pers_nom ASC";

            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $tem_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

       /* =======================================================
       OBTENER A TODOS LOS PARTICIPANTES A NIVEL GLOBAL
       ======================================================= */
        public function get_todos_participantes() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT 
                    t.tem_nom,
                    t.fecha_inicio,
                    t.fecha_fin,
                    t.tem_ds,
                    p.pers_nom,
                    p.pers_unidad_organica,
                    p.pers_condicion,
                    p.pers_grupo,
                    p.pers_cargo,
                    tp.tip_part,
                    tp.pon_ds
                FROM td_tema_personal tp
                INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                WHERE tp.est = 1";
        $stmt = $conectar->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    }
?>