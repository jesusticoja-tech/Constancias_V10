<?php
class Encuesta extends Conectar {
    private function asegurarTabla($con) {
        $con->exec("CREATE TABLE IF NOT EXISTS tm_encuesta_respuesta (
            enc_id INT AUTO_INCREMENT PRIMARY KEY,
            tem_id INT NOT NULL,
            pers_dni VARCHAR(20) NOT NULL DEFAULT '',
            calificacion TINYINT NOT NULL,
            utilidad TINYINT NOT NULL,
            ponente TINYINT NOT NULL,
            comentario TEXT NULL,
            fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_tem (tem_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function guardar($temId, $dni, $calif, $utilidad, $ponente, $comentario) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTabla($con);

        $stmt = $con->prepare("INSERT INTO tm_encuesta_respuesta (tem_id, pers_dni, calificacion, utilidad, ponente, comentario) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            (int)$temId,
            trim((string)$dni),
            max(1, min(5, (int)$calif)),
            max(1, min(5, (int)$utilidad)),
            max(1, min(5, (int)$ponente)),
            trim((string)$comentario)
        ]);
    }

    public function resumen_admin() {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTabla($con);

        $sql = "SELECT e.*, IFNULL(tma.tem_nom, 'Capacitación') AS curso, t.anio
                FROM tm_encuesta_respuesta e
                LEFT JOIN tm_tema tma ON e.tem_id = tma.tem_id
                LEFT JOIN tm_pdp t ON tma.pdp_id = t.pdp_id
                ORDER BY e.enc_id DESC
                LIMIT 500";
        $rows = $con->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $total = count($rows);
        $sumCalif = 0; $sumUtil = 0; $sumPon = 0;
        foreach ($rows as $r) {
            $sumCalif += (int)$r['calificacion'];
            $sumUtil += (int)$r['utilidad'];
            $sumPon += (int)$r['ponente'];
        }

        return [
            "kpis" => [
                "total" => $total,
                "prom_general" => $total > 0 ? round($sumCalif / $total, 2) : 0,
                "prom_utilidad" => $total > 0 ? round($sumUtil / $total, 2) : 0,
                "prom_ponente" => $total > 0 ? round($sumPon / $total, 2) : 0
            ],
            "data" => $rows
        ];
    }
}
?>
