<!--
    Contiene la logica del guardado de respuestas del usuario para la prueba 16PF
    También contiene el envío de correo de aviso hacia vinculación utilizando PHPMailer y las 
    licencias otorgadas para su procesado
    Las respuestas de cada usuario se almacenarán en la tabla "respuestas_16pf" y se actualizará su
    bandera de que ha realizado la prueba, prohibiendo dos respuestas por usuario
    Cabe destacar que la opcion elegida no se guarda textualmente, se guarda el id que apunta a la opcion
    seleccionada por el usuario, estas opciones están almacenadas en otra tabla.
-->

<?php
include 'conexion.php';
require 'src/PHPMailer/Exception.php';
require 'src/PHPMailer/PHPMailer.php';
require 'src/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'aspirante') {
    header("Location: index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['respuestas'])) {
    $_SESSION['icono'] = "error";
    $_SESSION['info'] = "Error";
    $_SESSION['mensaje'] = "No se recibieron respuestas válidas.";
    header("Location: panel_aspirante.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$respuestas = $_POST['respuestas'];

mysqli_begin_transaction($conn);
try {
    $sql = "INSERT INTO respuestas_16pf (id_usuario, id_pregunta, id_opcion) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    foreach ($respuestas as $id_pregunta => $resp) {
        $id_pregunta = (int)$id_pregunta;
        $id_opcion_resp = (int)$resp;

        if ($id_opcion_resp == '') {
            throw new Exception("Falta responder la pregunta ID: $id_pregunta");
        }

        mysqli_stmt_bind_param($stmt, "iii", $id_usuario, $id_pregunta, $id_opcion_resp);
        mysqli_stmt_execute($stmt);
    }
    $sql_update = "UPDATE usuarios SET 16pf_realizado = 1 WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "i", $id_usuario);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);

    mysqli_stmt_close($stmt);
    mysqli_commit($conn);

    $_SESSION['pf16_realizado'] = 1;
    $_SESSION['alerta_exito'] = [
        'icono' => 'success',
        'titulo' => 'Prueba enviada',
        'mensaje' => 'Tu evaluación fue enviada correctamente'
    ];

    $id_usuario = $_SESSION['id_usuario'];
    $sql_usuario = "SELECT nombre, apellidos, user FROM usuarios WHERE id = ?";
    $stmt_usuario = mysqli_prepare($conn, $sql_usuario);
    mysqli_stmt_bind_param($stmt_usuario, "i", $id_usuario);
    mysqli_stmt_execute($stmt_usuario);
    $resultado_usuario = mysqli_stmt_get_result($stmt_usuario);
    $usuario = mysqli_fetch_assoc($resultado_usuario);

    $nombre_aspirante = $usuario['nombre'] . ' ' . $usuario['apellidos'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'mail.savestudiomx.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'no-reply-vinculacion@savestudiomx.com';
        $mail->Password   = '_4i73v0,UdPPkb(_';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        // ================= DESTINATARIOS =================
        $mail->setFrom('no-reply-vinculacion@savestudiomx.com', 'Vinculación Save Studio');
        $mail->addAddress('gar.rimax11@gmail.com', 'Maximiliano García');
        // $mail->addAddress('vinculacion@savestudiomx.com', 'Vinculación Save Studio');

        // ================ CONTENIDO DEL EMAIL ================
        $mail->isHTML(true);
        $mail->Subject = 'Prueba 16PF completado — ' . $nombre_aspirante;

        // Sanitizar (evitar que un nombre con caracteres raros rompa el HTML)
        $nombreSafe  = htmlspecialchars($nombre_aspirante ?? '', ENT_QUOTES, 'UTF-8');
        $usuarioSafe = htmlspecialchars($usuario['user'] ?? '', ENT_QUOTES, 'UTF-8');

        $mail->Body = '
        <div style="background:#f6f7fb; padding:24px; font-family: Arial, Helvetica, sans-serif;">
        <div style="max-width:640px; margin:0 auto; background:#ffffff; border:1px solid #e6e8ef; border-radius:12px; overflow:hidden;">

            <div style="background:#111827; padding:18px 22px;">
            <div style="color:#ffffff; font-size:16px; font-weight:700; letter-spacing:.2px;">
                Vinculación Save Studio
            </div>
            <div style="color:#cbd5e1; font-size:12px; margin-top:4px;">
                Notificación automática
            </div>
            </div>

            <div style="padding:22px;">
            <div style="font-size:18px; font-weight:700; color:#111827; margin-bottom:8px;">
                Evaluación 16PF completada
            </div>

            <div style="font-size:14px; color:#374151; line-height:1.6;">
                El aspirante <strong style="color:#111827;">' . $nombreSafe . '</strong>
                (usuario: <strong style="color:#111827;">' . $usuarioSafe . '</strong>)
                ha completado la <strong>evaluación de 16 Factores de Personalidad</strong>.
            </div>

            <div style="margin-top:16px; padding:14px; background:#f3f4f6; border:1px solid #e5e7eb; border-radius:10px;">
                <div style="font-size:12px; color:#6b7280; margin-bottom:6px;">Acción requerida</div>
                <div style="font-size:14px; color:#111827; line-height:1.5;">
                Por favor, revisa sus resultados en el <strong>panel de administración</strong>.
                </div>
            </div>


            <div style="margin-top:18px; font-size:12px; color:#6b7280; line-height:1.5;">
                Si no reconoces esta acción, ignora este mensaje.
            </div>
            </div>

            <div style="padding:14px 22px; background:#fafafa; border-top:1px solid #e6e8ef; font-size:11px; color:#6b7280;">
            Este correo fue generado automáticamente. Por favor no respondas a este mensaje.
            </div>

        </div>
        </div>';

        // Versión texto plano (por compatibilidad)
        $mail->AltBody =
            "Vinculación Save Studio\n\n" .
            "Evaluación 16PF completada\n" .
            "El aspirante {$nombre_aspirante} (usuario: {$usuario['user']}) ha completado la evaluación 16PF.\n" .
            "Por favor, revisa sus resultados en el panel de administración.\n\n" .
            "Este correo fue generado automáticamente. No respondas a este mensaje.";

        $mail->send();
    } catch (Exception $e) {
        error_log('Error al enviar correo: ' . $mail->ErrorInfo);
    }
    header("Location: panel_aspirante.php");
    exit;
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['alerta_error'] = [
        'icono' => 'error',
        'titulo' => 'Error',
        'mensaje' => 'Error al guardar respuestas: ' . $e->getMessage()
    ];
    header("Location: panel_aspirante.php");
    exit;
}
