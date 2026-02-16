<!--
    La lógica de eliminacion no elimina la pregunta, unicamente oculta la pregunta marcando se bandera de
    activo como 0, esto hará que no se muestre en el crud de preguntas ni mucho menos en la prueba Cleaver
-->

<?php
session_start();
include("conexion.php");

$id = (int)$_POST['id_bloque'];

$sql = "UPDATE preguntas_cleaver SET activo = 0 WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['icono'] = "success";
    $_SESSION['titulo'] = "Correcto";
    $_SESSION['mensaje'] = "Pregunta desactivada";
} else {
    $_SESSION['icono'] = "error";
    $_SESSION['titulo'] = "Error";
    $_SESSION['mensaje'] = "No se pudo desactivar";
}

header("Location: crud_preguntas2.php");
exit;
