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

        /* CONSULTA PÚBLICA: CAPACITACIONES / CONSTANCIAS DE UN SERVIDOR */
        public function get_temas_x_personal($pers_id) {
            $conectar = parent::conexion();
            parent::set_names();
            $sql = "SELECT 
                        tp.temd_id,
                        tp.tem_id,
                        tp.tip_part,
                        tp.pon_ds,
                        t.tem_nom,
                        IFNULL(t.tipo_capacitacion, 'Constancia') AS tip_doc,
                        IFNULL(t.tipo_accion, 'Capacitación') AS tipo_accion,
                        IFNULL(t.tem_year, YEAR(t.fech_crea)) AS tem_year,
                        t.fase_estado
                    FROM td_tema_personal tp
                    INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                    WHERE tp.pers_id = ? AND tp.est = 1 AND t.est = 1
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
                        tp.pon_ds,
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

    /* =======================================================
       EMISIÓN INDIVIDUAL POR PERSONA: LISTADO DE SERVIDORES
       ======================================================= */
    public function get_personal_con_cursos() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT
                    p.pers_id,
                    p.pers_dni,
                    p.pers_nom,
                    IFNULL(p.pers_unidad_organica, '') AS pers_unidad_organica,
                    IFNULL(p.pers_condicion, '') AS pers_condicion,
                    IFNULL(p.pers_correo, '') AS pers_correo,
                    COUNT(DISTINCT CASE WHEN tp.est = 1 AND t.est = 1 THEN tp.temd_id END) AS total_cursos
                FROM tm_personal p
                LEFT JOIN td_tema_personal tp ON tp.pers_id = p.pers_id AND tp.est = 1
                LEFT JOIN tm_tema t ON t.tem_id = tp.tem_id AND t.est = 1
                WHERE p.est = 1
                GROUP BY p.pers_id, p.pers_dni, p.pers_nom, p.pers_unidad_organica, p.pers_condicion, p.pers_correo
                ORDER BY (COUNT(DISTINCT CASE WHEN tp.est = 1 AND t.est = 1 THEN tp.temd_id END) > 0) DESC, p.pers_nom ASC";
        $stmt = $conectar->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =======================================================
       EMISIÓN INDIVIDUAL POR PERSONA: TODOS SUS CURSOS
       ======================================================= */
    public function get_cursos_emision_x_personal($pers_id) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT
                    tp.temd_id,
                    tp.tem_id,
                    IFNULL(tp.tip_part, 'Asistente') AS tip_part,
                    IFNULL(NULLIF(TRIM(tp.pon_ds), ''), 'Todas las sesiones') AS pon_ds,
                    IFNULL(t.tem_nom, pdp.nombre_formacion) AS tem_nom,
                    IFNULL(t.tem_year, YEAR(t.fech_crea)) AS tem_year,
                    IFNULL(NULLIF(TRIM(t.unidad_organica), ''), IFNULL(pdp.organo_unidad, 'Unidad de Recursos Humanos')) AS unidad_organica,
                    IFNULL(NULLIF(TRIM(t.modalidad), ''), IFNULL(pdp.modalidad, 'Presencial')) AS modalidad,
                    IFNULL(t.duracion_horas, 0) AS duracion_horas,
                    IFNULL(t.fase_estado, 'CONCLUIDO') AS fase_estado,
                    CASE
                        WHEN UPPER(CONCAT_WS(' ', IFNULL(t.tipo_capacitacion, ''), IFNULL(t.tipo_accion, ''), IFNULL(pdp.tipo_accion_formacion, ''))) LIKE '%CERTIFICAD%'
                          OR UPPER(CONCAT_WS(' ', IFNULL(t.tipo_capacitacion, ''), IFNULL(t.tipo_accion, ''), IFNULL(pdp.tipo_accion_formacion, ''))) LIKE '%DIPLOMADO%'
                          OR UPPER(IFNULL(t.tipo_capacitacion, '')) LIKE '%PROFESIONAL%'
                          OR CAST(IFNULL(t.duracion_horas, 0) AS DECIMAL(10,2)) >= 24
                        THEN 'Certificado'
                        ELSE 'Constancia'
                    END AS tipo_documento
                FROM td_tema_personal tp
                INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                WHERE tp.pers_id = ? AND tp.est = 1 AND t.est = 1
                ORDER BY tem_year DESC, t.tem_nom ASC, tp.temd_id DESC";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, (int)$pers_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    }
?>