<?php
require_once("../config/conexion.php");
Conectar::requerirSesion([1, 2, 3], true);
require_once("../models/CursoVirtual.php");

$cv = new CursoVirtual();
$op = $_GET["op"] ?? "";
ob_start();
header('Content-Type: application/json; charset=utf-8');

switch ($op) {
    // ==========================================
    // ENDPOINTS EXCLUSIVOS DE ADMINISTRADOR (ROL 2)
    // ==========================================
    case "listar_admin":
        Conectar::requerirSesion([2], true);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $cv->listar_cursos_admin()]);
        break;

    case "obtener_admin":
        Conectar::requerirSesion([2], true);
        $curso = $cv->obtener_curso($_POST["curv_id"] ?? 0);
        ob_clean();
        echo json_encode(["ok" => (bool)$curso, "data" => $curso]);
        break;

    case "subir_video":
        Conectar::requerirSesion([2], true);
        if (!isset($_FILES["video"]) || $_FILES["video"]["error"] !== UPLOAD_ERR_OK) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Error al recibir el archivo de video."]);
            break;
        }
        $file = $_FILES["video"];
        if ($file["size"] > 120 * 1024 * 1024) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "El video excede el límite máximo de 120 MB."]);
            break;
        }
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file["tmp_name"]) : "";
        if ($finfo) finfo_close($finfo);

        if (!in_array($ext, ["mp4", "webm", "ogg"], true) || strpos((string)$mime, "video/") !== 0) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Formato no permitido. Suba un video MP4, WebM u OGG."]);
            break;
        }

        $dir = "../public/videos_cursos/";
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $nombre = "curso_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
        if (move_uploaded_file($file["tmp_name"], $dir . $nombre)) {
            ob_clean();
            echo json_encode(["ok" => true, "ruta" => "../../public/videos_cursos/" . $nombre]);
        } else {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "No se pudo guardar el video en el servidor."]);
        }
        break;

    case "guardar_curso":
        Conectar::requerirSesion([2], true);
        $id = $cv->guardar_curso($_POST);
        ob_clean();
        echo json_encode(["ok" => $id > 0, "curv_id" => $id, "mensaje" => "Curso virtual guardado correctamente."]);
        break;

    case "eliminar_curso":
        Conectar::requerirSesion([2], true);
        $ok = $cv->eliminar_curso($_POST["curv_id"] ?? 0);
        ob_clean();
        echo json_encode(["ok" => (bool)$ok]);
        break;

    case "listar_preguntas_admin":
        Conectar::requerirSesion([2], true);
        $rows = $cv->listar_preguntas($_POST["curv_id"] ?? 0, false);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $rows]);
        break;

    case "guardar_pregunta":
        Conectar::requerirSesion([2], true);
        $ok = $cv->guardar_pregunta($_POST);
        ob_clean();
        echo json_encode(["ok" => (bool)$ok, "mensaje" => "Pregunta guardada."]);
        break;

    case "eliminar_pregunta":
        Conectar::requerirSesion([2], true);
        $ok = $cv->eliminar_pregunta($_POST["preg_id"] ?? 0);
        ob_clean();
        echo json_encode(["ok" => (bool)$ok]);
        break;

    case "listar_progreso_admin":
        Conectar::requerirSesion([2], true);
        $rows = $cv->listar_progreso_admin($_POST["curv_id"] ?? 0);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $rows]);
        break;

    // ==========================================
    // ENDPOINTS PARA USUARIO NORMAL (AULA VIRTUAL)
    // ==========================================
    case "listar_usuario":
        $rows = $cv->listar_cursos_usuario((int)$_SESSION["usu_id"]);
        ob_clean();
        echo json_encode(["ok" => true, "data" => $rows]);
        break;

    case "detalle_usuario":
        $curvId = (int)($_POST["curv_id"] ?? 0);
        $curso = $cv->obtener_curso($curvId);
        if (!$curso) {
            ob_clean();
            echo json_encode(["ok" => false, "mensaje" => "Curso no encontrado."]);
            break;
        }
        $preguntas = $cv->listar_preguntas($curvId, true);
        $prog = $cv->obtener_progreso_usuario($curvId, (int)$_SESSION["usu_id"]);
        ob_clean();
        echo json_encode(["ok" => true, "curso" => $curso, "preguntas" => $preguntas, "progreso" => $prog]);
        break;

    case "guardar_pretest":
        $curvId = (int)($_POST["curv_id"] ?? 0);
        $resp = $_POST["respuestas"] ?? [];
        if (is_string($resp)) $resp = json_decode($resp, true) ?: [];
        $res = $cv->calificar_y_guardar($curvId, (int)$_SESSION["usu_id"], $resp, true);
        ob_clean();
        echo json_encode(["ok" => (bool)$res, "resultado" => $res]);
        break;

    case "actualizar_video":
        $curvId = (int)($_POST["curv_id"] ?? 0);
        $pct = (int)($_POST["pct"] ?? 0);
        $res = $cv->actualizar_progreso_video($curvId, (int)$_SESSION["usu_id"], $pct);
        ob_clean();
        echo json_encode(["ok" => true, "progreso" => $res]);
        break;

    case "guardar_evaluacion":
        $curvId = (int)($_POST["curv_id"] ?? 0);
        $resp = $_POST["respuestas"] ?? [];
        if (is_string($resp)) $resp = json_decode($resp, true) ?: [];
        $res = $cv->calificar_y_guardar($curvId, (int)$_SESSION["usu_id"], $resp, false);
        ob_clean();
        echo json_encode([
            "ok" => empty($res["error"]),
            "mensaje" => $res["error"] ?? "",
            "resultado" => $res,
            "participante" => $_SESSION["usu_nom"] ?? ""
        ]);
        break;
}
?>
