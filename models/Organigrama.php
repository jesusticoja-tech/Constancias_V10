<?php
class Organigrama extends Conectar {

    // 1. Listar Departamentos (Nivel 1)
    public function listar_padres() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_organigrama WHERE nivel = 1 AND est = 1 ORDER BY org_nom ASC";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Listar Equipos/Unidades Funcionales (Nivel 2)
    public function listar_hijos($padre_id) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_organigrama WHERE nivel = 2 AND padre_id = ? AND est = 1 ORDER BY org_nom ASC";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $padre_id);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2B. Listar TODAS las áreas activas (Nivel 1 y Nivel 2) para selects globales
    public function listar_todas_areas() {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT o.org_id, o.org_nom, o.nivel, o.padre_id, p.org_nom AS padre_nom
                FROM tm_organigrama o
                LEFT JOIN tm_organigrama p ON o.padre_id = p.org_id
                WHERE o.est = 1
                ORDER BY COALESCE(p.org_nom, o.org_nom) ASC, o.nivel ASC, o.org_nom ASC";
        $stmt = $conectar->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Mostrar un registro específico para Editar
    public function mostrar($org_id) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_organigrama WHERE org_id = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $org_id);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Insertar nuevo registro (Retornando el ID insertado al instante)
    public function insert_area($padre_id, $org_nom, $nivel) {
        $conectar = parent::conexion();
        parent::set_names();
        
        // Validación estricta para evitar que un ID vacío o 0 rompa la jerarquía
        $padre_id_val = ($padre_id === null || $padre_id === '' || $padre_id === 0) ? null : $padre_id;
        
        $sql = "INSERT INTO tm_organigrama (padre_id, org_nom, nivel, fech_crea, est) VALUES (?, ?, ?, NOW(), 1)";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $padre_id_val);
        $sql->bindValue(2, $org_nom);
        $sql->bindValue(3, $nivel);
        $sql->execute();

        // Retornamos el ID usando la misma conexión activa
        return $conectar->lastInsertId();
    }

    // 5. Actualizar registro existente
    public function update_area($org_id, $padre_id, $org_nom, $nivel) {
        $conectar = parent::conexion();
        parent::set_names();
        $padre_id_val = empty($padre_id) ? null : $padre_id;

        $sql = "UPDATE tm_organigrama SET padre_id = ?, org_nom = ?, nivel = ? WHERE org_id = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $padre_id_val);
        $sql->bindValue(2, $org_nom);
        $sql->bindValue(3, $nivel);
        $sql->bindValue(4, $org_id);
        $sql->execute();
    }

    // 6. Eliminar registro (Cambio de estado)
    public function delete_area($org_id) {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "UPDATE tm_organigrama SET est = 0 WHERE org_id = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $org_id);
        $sql->execute();
    }

    // =========================================================
    // FUNCIONES PARA LA CARGA MASIVA DE EXCEL
    // =========================================================

    // 7. Vaciar la tabla y reiniciar IDs para una importación limpia
    public function vaciar_tabla() {
        $conectar = parent::conexion();
        // Apagamos las llaves foráneas temporalmente para que MySQL nos deje limpiar
        $conectar->query("SET FOREIGN_KEY_CHECKS = 0");
        $conectar->query("TRUNCATE TABLE tm_organigrama");
        $conectar->query("SET FOREIGN_KEY_CHECKS = 1");
    }

    // 8. Mantener por compatibilidad (Ya no es requerida en la carga masiva)
    public function obtener_ultimo_id() {
        $conectar = parent::conexion();
        return $conectar->lastInsertId();
    }
}
?>