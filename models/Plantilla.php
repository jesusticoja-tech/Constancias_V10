<?php
class Plantilla extends Conectar {

    /* =========================================================================================
       1. CREAR NUEVA PLANTILLA
    ========================================================================================= */
    public function insert_plantilla($tem_id, $plant_nom, $plant_tipo, $bg_anverso, $bg_reverso, $plant_json, $usu_id) {
        $conectar = parent::conexion();
        parent::set_names();
        
        $sql = "INSERT INTO tm_plantilla (tem_id, plant_nom, plant_tipo, bg_anverso, bg_reverso, plant_json, fech_crea, usu_crea, est) 
                VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, ?, 1)";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $tem_id);
        $stmt->bindValue(2, $plant_nom);
        $stmt->bindValue(3, $plant_tipo);
        $stmt->bindValue(4, $bg_anverso);
        $stmt->bindValue(5, $bg_reverso);
        $stmt->bindValue(6, $plant_json);
        $stmt->bindValue(7, $usu_id);
        $stmt->execute();
        
        return $conectar->lastInsertId();
    }

    /* =========================================================================================
       2. ACTUALIZAR PLANTILLA EXISTENTE
    ========================================================================================= */
    public function update_plantilla($plant_id, $tem_id, $plant_nom, $plant_tipo, $bg_anverso, $bg_reverso, $plant_json, $usu_id) {
        $conectar = parent::conexion();
        parent::set_names();
        
        $sql = "UPDATE tm_plantilla 
                SET tem_id = ?, 
                    plant_nom = ?, 
                    plant_tipo = ?, 
                    bg_anverso = ?, 
                    bg_reverso = ?, 
                    plant_json = ?, 
                    fech_modi = CURRENT_TIMESTAMP, 
                    usu_modi = ? 
                WHERE plant_id = ?";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $tem_id);
        $stmt->bindValue(2, $plant_nom);
        $stmt->bindValue(3, $plant_tipo);
        $stmt->bindValue(4, $bg_anverso);
        $stmt->bindValue(5, $bg_reverso);
        $stmt->bindValue(6, $plant_json);
        $stmt->bindValue(7, $usu_id);
        $stmt->bindValue(8, $plant_id);
        $stmt->execute();
        
        return $plant_id;
    }

    /* =========================================================================================
       3. OBTENER PLANTILLA POR ID DEL TEMA
    ========================================================================================= */
    public function get_plantilla_x_tem_id($tem_id) {
        $conectar = parent::conexion();
        parent::set_names();
        
        $sql = "SELECT * FROM tm_plantilla WHERE tem_id = ? AND est = 1";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $tem_id);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function get_plantillas(){
        $conectar = parent::conexion();
        parent::set_names();
        $sql="SELECT p.plant_id, p.plant_nom, p.plant_tipo, t.tem_nom, p.fech_crea 
              FROM tm_plantilla p
              INNER JOIN tm_tema t ON p.tem_id = t.tem_id
              WHERE p.est = 1 
              ORDER BY p.plant_id DESC";
        $stmt = $conectar->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_plantilla_id($plant_id){
        $conectar = parent::conexion();
        parent::set_names();
        $sql="SELECT * FROM tm_plantilla WHERE plant_id = ?";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $plant_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function get_plantilla_maestra($tipo_doc) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_plantilla WHERE plant_tipo = ? AND tem_id = 0 AND est = 1 LIMIT 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $tipo_doc);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function delete_plantilla($plant_id){
        $conectar = parent::conexion();
        parent::set_names();
        $sql="UPDATE tm_plantilla SET est = 0 WHERE plant_id = ?";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $plant_id);
        $stmt->execute();
        return true;
    }

    /* =========================================================================================
       4. OBTENER DATOS EXACTOS PARA LA EMISIÓN DEL DOCUMENTO (UNIVERSAL)
    ========================================================================================= */
    public function get_datos_emision_documento($temd_id) {
        $conectar = parent::conexion();
        parent::set_names();
        
        // Cruzamos las 4 tablas clave para obtener el participante, rol, tema, departamento, modalidad, horas y fechas
        // CORRECCIÓN: Se cambió t.tem_hrs por t.duracion_horas según la estructura de BD.
        $sql = "SELECT 
                    tp.temd_id,
                    tp.tem_id,
                    IFNULL(t.tem_year, YEAR(t.fech_crea)) AS tem_year,
                    p.pers_nom AS participante,
                    p.pers_dni,
                    p.pers_correo,
                    tp.tip_part AS rol,
                    IFNULL(t.tem_nom, pdp.nombre_formacion) AS curso,
                    IFNULL(pdp.organo_unidad, IFNULL(t.unidad_organica, 'Unidad de Recursos Humanos')) AS depto_organi,
                    IFNULL(pdp.modalidad, IFNULL(t.modalidad, 'Presencial')) AS modalidad,
                    IFNULL(t.ente_ejecutor, 'Hospital San Juan de Lurigancho') AS auspicio,
                    tp.pon_ds AS fechas_brutas,
                    t.tem_ds AS fechas_curso,
                    t.fecha_inicio,
                    t.fecha_fin,
                    IF(tp.pon_hrs = 'No definido' OR tp.pon_hrs IS NULL OR tp.pon_hrs = '', t.duracion_horas, tp.pon_hrs) AS duracion
                FROM td_tema_personal tp
                INNER JOIN tm_personal p ON tp.pers_id = p.pers_id
                INNER JOIN tm_tema t ON tp.tem_id = t.tem_id
                LEFT JOIN tm_pdp pdp ON t.pdp_id = pdp.pdp_id
                WHERE tp.temd_id = ?";
                
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $temd_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>