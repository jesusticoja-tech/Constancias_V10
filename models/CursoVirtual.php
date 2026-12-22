<?php
class CursoVirtual extends Conectar {

    private function asegurarTablas($con) {
        $con->exec("CREATE TABLE IF NOT EXISTS tm_curso_virtual (
            curv_id INT AUTO_INCREMENT PRIMARY KEY,
            tem_id INT NULL,
            titulo VARCHAR(255) NOT NULL,
            descripcion TEXT NULL,
            unidad_organica VARCHAR(180) NULL,
            ponente VARCHAR(180) NULL,
            horas DECIMAL(6,2) NOT NULL DEFAULT 2.00,
            video_tipo ENUM('ARCHIVO','URL') NOT NULL DEFAULT 'URL',
            video_ruta VARCHAR(500) NOT NULL,
            duracion_seg INT NOT NULL DEFAULT 60,
            nota_minima DECIMAL(5,2) NOT NULL DEFAULT 14.00,
            est TINYINT(1) NOT NULL DEFAULT 1,
            fech_crea DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS tm_curso_virtual_pregunta (
            preg_id INT AUTO_INCREMENT PRIMARY KEY,
            curv_id INT NOT NULL,
            enunciado TEXT NOT NULL,
            opcion_a VARCHAR(255) NOT NULL,
            opcion_b VARCHAR(255) NOT NULL,
            opcion_c VARCHAR(255) NOT NULL,
            opcion_d VARCHAR(255) NOT NULL,
            respuesta_correcta ENUM('A','B','C','D') NOT NULL,
            puntaje DECIMAL(5,2) NOT NULL DEFAULT 5.00,
            est TINYINT(1) NOT NULL DEFAULT 1,
            INDEX idx_curv (curv_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $con->exec("CREATE TABLE IF NOT EXISTS td_curso_virtual_progreso (
            prog_id INT AUTO_INCREMENT PRIMARY KEY,
            curv_id INT NOT NULL,
            usu_id INT NOT NULL,
            nota_pretest DECIMAL(5,2) NULL,
            pretest_fecha DATETIME NULL,
            video_progreso_pct TINYINT NOT NULL DEFAULT 0,
            video_completado TINYINT(1) NOT NULL DEFAULT 0,
            nota_final DECIMAL(5,2) NULL,
            aprobado TINYINT(1) NOT NULL DEFAULT 0,
            codigo_constancia VARCHAR(40) NULL,
            fech_aprobacion DATETIME NULL,
            fech_act DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_curv_usu (curv_id, usu_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function listar_cursos_admin() {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);

        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM tm_curso_virtual_pregunta q WHERE q.curv_id = c.curv_id AND q.est = 1) AS total_preguntas,
                       (SELECT IFNULL(SUM(q.puntaje), 0) FROM tm_curso_virtual_pregunta q WHERE q.curv_id = c.curv_id AND q.est = 1) AS puntaje_total,
                       (SELECT COUNT(*) FROM td_curso_virtual_progreso p WHERE p.curv_id = c.curv_id AND p.aprobado = 1) AS total_aprobados
                FROM tm_curso_virtual c
                WHERE c.est = 1
                ORDER BY c.curv_id DESC";
        return $con->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener_curso($curvId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $stmt = $con->prepare("SELECT * FROM tm_curso_virtual WHERE curv_id = ? AND est = 1 LIMIT 1");
        $stmt->execute([(int)$curvId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardar_curso($data) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);

        $curvId = (int)($data['curv_id'] ?? 0);
        $temId = !empty($data['tem_id']) ? (int)$data['tem_id'] : null;
        $titulo = trim((string)($data['titulo'] ?? ''));
        $desc = trim((string)($data['descripcion'] ?? ''));
        $uni = strtoupper(trim((string)($data['unidad_organica'] ?? 'UNIDAD DE RECURSOS HUMANOS')));
        $ponente = trim((string)($data['ponente'] ?? ''));
        $horas = max(0.5, (float)($data['horas'] ?? 2));
        $videoTipo = ($data['video_tipo'] ?? 'URL') === 'ARCHIVO' ? 'ARCHIVO' : 'URL';
        $videoRuta = trim((string)($data['video_ruta'] ?? ''));
        $duracionSeg = max(10, (int)($data['duracion_seg'] ?? 60));
        $notaMin = max(1, (float)($data['nota_minima'] ?? 14));

        if ($curvId > 0) {
            $sql = "UPDATE tm_curso_virtual
                    SET tem_id = ?, titulo = ?, descripcion = ?, unidad_organica = ?, ponente = ?, horas = ?,
                        video_tipo = ?, video_ruta = ?, duracion_seg = ?, nota_minima = ?
                    WHERE curv_id = ?";
            $stmt = $con->prepare($sql);
            $stmt->execute([$temId, $titulo, $desc, $uni, $ponente, $horas, $videoTipo, $videoRuta, $duracionSeg, $notaMin, $curvId]);
            return $curvId;
        } else {
            $sql = "INSERT INTO tm_curso_virtual (tem_id, titulo, descripcion, unidad_organica, ponente, horas, video_tipo, video_ruta, duracion_seg, nota_minima)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $con->prepare($sql);
            $stmt->execute([$temId, $titulo, $desc, $uni, $ponente, $horas, $videoTipo, $videoRuta, $duracionSeg, $notaMin]);
            return (int)$con->lastInsertId();
        }
    }

    public function eliminar_curso($curvId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $stmt = $con->prepare("UPDATE tm_curso_virtual SET est = 0 WHERE curv_id = ?");
        return $stmt->execute([(int)$curvId]);
    }

    public function listar_preguntas($curvId, $ocultarCorrecta = false) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $cols = $ocultarCorrecta
            ? "preg_id, curv_id, enunciado, opcion_a, opcion_b, opcion_c, opcion_d, puntaje"
            : "preg_id, curv_id, enunciado, opcion_a, opcion_b, opcion_c, opcion_d, respuesta_correcta, puntaje";
        $stmt = $con->prepare("SELECT $cols FROM tm_curso_virtual_pregunta WHERE curv_id = ? AND est = 1 ORDER BY preg_id ASC");
        $stmt->execute([(int)$curvId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar_pregunta($data) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);

        $pregId = (int)($data['preg_id'] ?? 0);
        $curvId = (int)($data['curv_id'] ?? 0);
        $resp = strtoupper(trim((string)($data['respuesta_correcta'] ?? 'A')));
        if (!in_array($resp, ['A', 'B', 'C', 'D'], true)) $resp = 'A';
        $puntaje = max(0.5, (float)($data['puntaje'] ?? 5));

        if ($pregId > 0) {
            $sql = "UPDATE tm_curso_virtual_pregunta
                    SET enunciado = ?, opcion_a = ?, opcion_b = ?, opcion_c = ?, opcion_d = ?, respuesta_correcta = ?, puntaje = ?
                    WHERE preg_id = ? AND curv_id = ?";
            return $con->prepare($sql)->execute([
                trim($data['enunciado']), trim($data['opcion_a']), trim($data['opcion_b']),
                trim($data['opcion_c']), trim($data['opcion_d']), $resp, $puntaje, $pregId, $curvId
            ]);
        } else {
            $sql = "INSERT INTO tm_curso_virtual_pregunta (curv_id, enunciado, opcion_a, opcion_b, opcion_c, opcion_d, respuesta_correcta, puntaje)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            return $con->prepare($sql)->execute([
                $curvId, trim($data['enunciado']), trim($data['opcion_a']), trim($data['opcion_b']),
                trim($data['opcion_c']), trim($data['opcion_d']), $resp, $puntaje
            ]);
        }
    }

    public function eliminar_pregunta($pregId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        return $con->prepare("UPDATE tm_curso_virtual_pregunta SET est = 0 WHERE preg_id = ?")->execute([(int)$pregId]);
    }

    public function listar_cursos_usuario($usuId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);

        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM tm_curso_virtual_pregunta q WHERE q.curv_id = c.curv_id AND q.est = 1) AS total_preguntas,
                       (SELECT IFNULL(SUM(q.puntaje), 0) FROM tm_curso_virtual_pregunta q WHERE q.curv_id = c.curv_id AND q.est = 1) AS puntaje_total,
                       p.nota_pretest, p.video_progreso_pct, p.video_completado, p.nota_final, p.aprobado, p.codigo_constancia, p.fech_aprobacion
                FROM tm_curso_virtual c
                LEFT JOIN td_curso_virtual_progreso p ON p.curv_id = c.curv_id AND p.usu_id = ?
                WHERE c.est = 1
                ORDER BY c.curv_id DESC";
        $stmt = $con->prepare($sql);
        $stmt->execute([(int)$usuId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener_progreso_usuario($curvId, $usuId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $stmt = $con->prepare("SELECT * FROM td_curso_virtual_progreso WHERE curv_id = ? AND usu_id = ? LIMIT 1");
        $stmt->execute([(int)$curvId, (int)$usuId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function asegurarFilaProgreso($con, $curvId, $usuId) {
        $con->prepare("INSERT IGNORE INTO td_curso_virtual_progreso (curv_id, usu_id) VALUES (?, ?)")->execute([(int)$curvId, (int)$usuId]);
    }

    public function calificar_y_guardar($curvId, $usuId, $respuestas, $esPretest = true) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $this->asegurarFilaProgreso($con, $curvId, $usuId);

        $preguntas = $this->listar_preguntas($curvId, false);
        $curso = $this->obtener_curso($curvId);
        if (!$curso) return null;

        $nota = 0.0;
        $puntajeMax = 0.0;
        foreach ($preguntas as $q) {
            $puntajeMax += (float)$q['puntaje'];
            $pid = (string)$q['preg_id'];
            $respUsu = strtoupper(trim((string)($respuestas[$pid] ?? '')));
            if ($respUsu === strtoupper($q['respuesta_correcta'])) {
                $nota += (float)$q['puntaje'];
            }
        }
        $nota = round($nota, 2);

        if ($esPretest) {
            $stmt = $con->prepare("UPDATE td_curso_virtual_progreso SET nota_pretest = ?, pretest_fecha = NOW() WHERE curv_id = ? AND usu_id = ?");
            $stmt->execute([$nota, (int)$curvId, (int)$usuId]);
            return ["nota" => $nota, "max" => $puntajeMax, "aprobado" => null];
        } else {
            $prog = $this->obtener_progreso_usuario($curvId, $usuId);
            if (!$prog || (int)$prog['video_completado'] !== 1) {
                return ["error" => "Debe completar el 100% del video antes de rendir la evaluación."];
            }

            $notaMin = (float)$curso['nota_minima'];
            $aprobado = ($nota >= $notaMin) ? 1 : 0;
            $codigo = $prog['codigo_constancia'] ?? null;

            if ($aprobado === 1 && empty($codigo)) {
                $codigo = "CURV-" . date('y') . "-" . str_pad((string)$prog['prog_id'], 4, "0", STR_PAD_LEFT);
                $stmt = $con->prepare("UPDATE td_curso_virtual_progreso
                                       SET nota_final = ?, aprobado = 1, codigo_constancia = ?, fech_aprobacion = NOW()
                                       WHERE curv_id = ? AND usu_id = ?");
                $stmt->execute([$nota, $codigo, (int)$curvId, (int)$usuId]);
                $this->vincularParticipacionOficial($con, $curso, $usuId);
            } else {
                $stmt = $con->prepare("UPDATE td_curso_virtual_progreso SET nota_final = ?, aprobado = GREATEST(aprobado, ?) WHERE curv_id = ? AND usu_id = ?");
                $stmt->execute([$nota, $aprobado, (int)$curvId, (int)$usuId]);
            }

            return [
                "nota" => $nota,
                "max" => $puntajeMax,
                "nota_minima" => $notaMin,
                "aprobado" => ($aprobado === 1),
                "codigo_constancia" => $codigo
            ];
        }
    }

    private function vincularParticipacionOficial($con, $curso, $usuId) {
        if (empty($curso['tem_id'])) return;
        $stmtU = $con->prepare("SELECT usu_correo FROM tm_usuario WHERE usu_id = ? LIMIT 1");
        $stmtU->execute([(int)$usuId]);
        $correo = $stmtU->fetchColumn();
        if (!$correo) return;

        $stmtP = $con->prepare("SELECT pers_id FROM tm_personal WHERE LOWER(TRIM(pers_correo)) = LOWER(TRIM(?)) AND est = 1 LIMIT 1");
        $stmtP->execute([$correo]);
        $persId = $stmtP->fetchColumn();
        if (!$persId) return;

        $stmtChk = $con->prepare("SELECT temd_id FROM td_tema_personal WHERE tem_id = ? AND pers_id = ? AND est = 1 LIMIT 1");
        $stmtChk->execute([(int)$curso['tem_id'], (int)$persId]);
        if (!$stmtChk->fetchColumn()) {
            $hoy = date('d/m/Y');
            $con->prepare("INSERT INTO td_tema_personal (tem_id, pers_id, tip_part, pon_ds, pon_hrs, est, fech_crea) VALUES (?, ?, 'Asistente', ?, ?, 1, NOW())")
                ->execute([(int)$curso['tem_id'], (int)$persId, $hoy, (string)$curso['horas']]);
        }
    }

    public function actualizar_progreso_video($curvId, $usuId, $pct) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);
        $this->asegurarFilaProgreso($con, $curvId, $usuId);

        $pct = max(0, min(100, (int)$pct));
        $comp = ($pct >= 98) ? 1 : 0;
        if ($comp === 1) $pct = 100;

        $stmt = $con->prepare("UPDATE td_curso_virtual_progreso
                               SET video_progreso_pct = GREATEST(video_progreso_pct, ?),
                                   video_completado = GREATEST(video_completado, ?)
                               WHERE curv_id = ? AND usu_id = ?");
        $stmt->execute([$pct, $comp, (int)$curvId, (int)$usuId]);
        return ["pct" => $pct, "completado" => ($comp === 1)];
    }

    public function listar_progreso_admin($curvId) {
        $con = parent::conexion();
        parent::set_names();
        $this->asegurarTablas($con);

        $sql = "SELECT p.*, u.usu_nom, u.usu_correo
                FROM td_curso_virtual_progreso p
                INNER JOIN tm_usuario u ON p.usu_id = u.usu_id
                WHERE p.curv_id = ?
                ORDER BY p.fech_act DESC";
        $stmt = $con->prepare($sql);
        $stmt->execute([(int)$curvId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
