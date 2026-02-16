<!--
    Este archivo contiene las funciones que permiten hacer la conversion de los resultados
    obtenidos por el aspirante a puntajes que se puedan graficar segun el manual de la prueba
    16PF

    Para poder obtener la equivalencia en estén, se utiliza la tabla conversion_estenes que contiene
    este proceso en rangos, si el resultado cae entre el valor mínimo y máximo se asigna su valor en
    esten. Esta tabla contiene esas equivalencias dependiendo su factor y el sexo del aspirante.
-->

<?php
//Obtener esten uno a uno
function obtener_esten($conn, $factor, $sexo, $puntajebruto)
{
    //Consulta a la tabla de conversiones
    $query = "SELECT esten FROM conversion_estenes WHERE factor = ? AND sexo = ? AND 
        ? BETWEEN valor_min AND valor_max
        LIMIT 1";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Error en prepare: " . $conn->error);
    }
    $stmt->bind_param("ssi", $factor, $sexo, $puntajebruto);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row ? (int)$row['esten'] : 0;
}

//Funcion que obtiene la descripcion del aspirante dependiendo el nivel que este obtuvo
//segun el rango en que cayó su resultado en esten

function obtener_descripcion($conn, $factor, $nivel){
    $sql = "SELECT descripcion 
            FROM descripciones_16pf 
            WHERE factor = ? AND nivel = ? 
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $factor, $nivel);
    $stmt->execute();

    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    return $row ? $row['descripcion'] : 'Sin descripción';
}

//Funcion que obtiene el nivel de cada factor
function obtener_nivel($esten){
    if ($esten >= 1 && $esten <= 3) return 'bajo';
    if ($esten >= 4 && $esten <= 7) return 'medio';
    if ($esten >= 8 && $esten <= 10) return 'alto';
    return null;
}


?>