<!-- 
    Archivo que contiene la lógica de actualizacion de una pregunta Cleaver
-->

<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    //Obtenemos los campos del modal de actualización
    $id_bloque = (int)$_POST['id_bloque'];

    $opciones = [];

    for ($i = 1; $i <= 4; $i++) {
        $id = (int)$_POST["id_opcion$i"];
        $texto = trim($_POST["opcion$i"]);
        $fm = trim($_POST["factor_m$i"]);
        $fl = trim($_POST["factor_l$i"]);

        //Validaciones
        if ($texto === "") {
            $_SESSION['icono'] = "error";
            $_SESSION['titulo'] = "Error";
            $_SESSION['mensaje'] = "Todas las opciones deben tener texto";
            header("Location: crud_preguntas2.php");
            exit;
        }

        if ($fm === "" && $fl === "") {
            $_SESSION['icono'] = "error";
            $_SESSION['titulo'] = "Error";
            $_SESSION['mensaje'] = "Cada opción debe tener al menos un factor";
            header("Location: crud_preguntas2.php");
            exit;
        }

        $opciones[] = [
            'id' => $id,
            'texto' => $texto,
            'fm' => $fm ?: null,
            'fl' => $fl ?: null
        ];
    }

    mysqli_begin_transaction($conn);

    try {
        /* Actualizar las opciones */
        $sqlUpd = "UPDATE opciones_cleaver
                   SET texto_opcion = ?, factor_m = ?, factor_l = ?
                   WHERE id = ?";

        $stmtUpd = mysqli_prepare($conn, $sqlUpd);

        foreach ($opciones as $op) {
            mysqli_stmt_bind_param(
                $stmtUpd,
                "sssi",
                $op['texto'],
                $op['fm'],
                $op['fl'],
                $op['id']
            );
            mysqli_stmt_execute($stmtUpd);
        }

        mysqli_stmt_close($stmtUpd);
        mysqli_commit($conn);

        $_SESSION['icono'] = "success";
        $_SESSION['titulo'] = "Correcto";
        $_SESSION['mensaje'] = "Bloque Cleaver actualizado correctamente";

    } catch (Exception $e) {

        mysqli_rollback($conn);
        $_SESSION['icono'] = "error";
        $_SESSION['titulo'] = "Error";
        $_SESSION['mensaje'] = "Error al actualizar el bloque";
        error_log($e->getMessage());
    }

    mysqli_close($conn);
    header("Location: crud_preguntas2.php");
    exit;
}
