<!--
    Este archivo contiene la conversion a percentiles desde los puntajes brutos que se
    obtiene despúes de hacer el conteo de cada factor

    La conversión funciona pasando a la función convertir_resultados_a_percentiles el arreglo
    de puntajes brutos que hará la conversión por cada factor y por cada grafica que existe:
        - Comportamiento Diario
        - Motivación
        - Conducta Bajo Presión
    Para el cálculo de la grafica de Factor Humano, los puntajes brutos se convierten a porcentaje.

    El siguiente arreglo almacena la forma de graficación que está contenida en el manual de la prueba 
    Cleaver, donde cada puntaje bruto corresponde un puntaje en percentil dependiendo del factor 
    y de la grafica que se quiere crear.
-->

<?php

$percentiles = [
    'T' => [ // Comportamiento Diario
        'D' => [
            ['min' => -21, 'max' => -12, 'p' => 1],
            ['min' => -11, 'max' => -10, 'p' => 5],
            ['min' => -9,  'max' => -8,  'p' => 10],
            ['min' => -7,  'max' => -6,  'p' => 15],
            ['min' => -5,  'max' => -4,  'p' => 20],
            ['min' => -3,  'max' => -3,  'p' => 30],
            ['min' => -2,  'max' => 0,   'p' => 40],
            ['min' => 1,   'max' => 2,   'p' => 50],
            ['min' => 3,   'max' => 4,   'p' => 60],
            ['min' => 5,   'max' => 6,   'p' => 70],
            ['min' => 7,   'max' => 7,   'p' => 80],
            ['min' => 8,   'max' => 9,   'p' => 84],
            ['min' => 10,  'max' => 13,  'p' => 90],
            ['min' => 14,  'max' => 16,  'p' => 95],
            ['min' => 17,  'max' => 20,  'p' => 99],
        ],
        'I' => [
            ['min' => -19, 'max' => -8,  'p' => 1],
            ['min' => -7,  'max' => -7,  'p' => 5],
            ['min' => -6,  'max' => -5,  'p' => 10],
            ['min' => -4,  'max' => -3,  'p' => 20],
            ['min' => -2,  'max' => -2,  'p' => 30],
            ['min' => -1,  'max' => -1,  'p' => 40],
            ['min' => 0,   'max' => 0,   'p' => 50],
            ['min' => 1,   'max' => 1,   'p' => 60],
            ['min' => 2,   'max' => 3,   'p' => 70],
            ['min' => 4,   'max' => 5,   'p' => 84],
            ['min' => 6,   'max' => 7,   'p' => 90],
            ['min' => 8,   'max' => 17,  'p' => 95],
            ['min' => 18,  'max' => 99,  'p' => 99],
        ],
        'S' => [
            ['min' => -19, 'max' => -10, 'p' => 1],
            ['min' => -9,  'max' => -9,  'p' => 5],
            ['min' => -8,  'max' => -7,  'p' => 10],
            ['min' => -6,  'max' => -6,  'p' => 15],
            ['min' => -5,  'max' => -4,  'p' => 20],
            ['min' => -3,  'max' => -3,  'p' => 30],
            ['min' => -2,  'max' => -1,  'p' => 40],
            ['min' => 0,   'max' => 0,   'p' => 50],
            ['min' => 1,   'max' => 1,   'p' => 60],
            ['min' => 2,   'max' => 3,   'p' => 70],
            ['min' => 4,   'max' => 4,   'p' => 80],
            ['min' => 5,   'max' => 5,   'p' => 84],
            ['min' => 7,   'max' => 9,   'p' => 90],
            ['min' => 10,  'max' => 19,  'p' => 95],
            ['min' => 20,  'max' => 99,  'p' => 99],
        ],
        'C' => [
            ['min' => -16, 'max' => -10, 'p' => 1],
            ['min' => -9,  'max' => -8,  'p' => 5],
            ['min' => -7,  'max' => -7,  'p' => 10],
            ['min' => -6,  'max' => -6,  'p' => 15],
            ['min' => -5,  'max' => -5,  'p' => 20],
            ['min' => -4,  'max' => -4,  'p' => 30],
            ['min' => -3,  'max' => -3,  'p' => 40],
            ['min' => -2,  'max' => -2,  'p' => 50],
            ['min' => -1,  'max' => -1,  'p' => 60],
            ['min' => 0,   'max' => 1,   'p' => 70],
            ['min' => 2,   'max' => 3,   'p' => 84],
            ['min' => 5,   'max' => 15,  'p' => 95],
            ['min' => 16,  'max' => 99,  'p' => 99],
        ],
    ],
    
    'M' => [ // Motivación
        'D' => [
            ['min' => -99, 'max' => 0,   'p' => 1],
            ['min' => 1,   'max' => 1,   'p' => 5],
            ['min' => 2,   'max' => 2,   'p' => 10],
            ['min' => 3,   'max' => 3,   'p' => 20],
            ['min' => 4,   'max' => 5,   'p' => 30],
            ['min' => 6,   'max' => 6,   'p' => 40],
            ['min' => 7,   'max' => 7,   'p' => 50],
            ['min' => 8,   'max' => 8,   'p' => 60],
            ['min' => 9,   'max' => 9,   'p' => 70],
            ['min' => 10,  'max' => 10,  'p' => 84],
            ['min' => 12,  'max' => 13,  'p' => 90],
            ['min' => 14,  'max' => 20,  'p' => 95],
            ['min' => 21,  'max' => 99,  'p' => 99],
        ],
        'I' => [
            ['min' => -99, 'max' => 0,   'p' => 1],
            ['min' => 1,   'max' => 1,   'p' => 5],
            ['min' => 2,   'max' => 2,   'p' => 20],
            ['min' => 3,   'max' => 3,   'p' => 30],
            ['min' => 4,   'max' => 4,   'p' => 60],
            ['min' => 5,   'max' => 5,   'p' => 70],
            ['min' => 6,   'max' => 6,   'p' => 80],
            ['min' => 7,   'max' => 7,   'p' => 90],
            ['min' => 8,   'max' => 17,  'p' => 95],
            ['min' => 18,  'max' => 99,  'p' => 99],
        ],
        'S' => [
            ['min' => -99, 'max' => 0,   'p' => 1],
            ['min' => 1,   'max' => 1,   'p' => 10],
            ['min' => 2,   'max' => 2,   'p' => 15],
            ['min' => 3,   'max' => 4,   'p' => 30],
            ['min' => 5,   'max' => 5,   'p' => 50],
            ['min' => 6,   'max' => 6,   'p' => 60],
            ['min' => 7,   'max' => 7,   'p' => 70],
            ['min' => 8,   'max' => 9,   'p' => 84],
            ['min' => 10,  'max' => 10,  'p' => 90],
            ['min' => 11,  'max' => 19,  'p' => 95],
            ['min' => 20,  'max' => 99,  'p' => 99],
        ],
        'C' => [
            ['min' => -99, 'max' => 0,   'p' => 1],
            ['min' => 1,   'max' => 1,   'p' => 10],
            ['min' => 2,   'max' => 2,   'p' => 15],
            ['min' => 3,   'max' => 3,   'p' => 30],
            ['min' => 4,   'max' => 4,   'p' => 50],
            ['min' => 5,   'max' => 5,   'p' => 70],
            ['min' => 6,   'max' => 6,   'p' => 84],
            ['min' => 7,   'max' => 7,   'p' => 90],
            ['min' => 8,   'max' => 15,  'p' => 95],
            ['min' => 16,  'max' => 99,  'p' => 99],
        ],
    ],
    
    'L' => [ // Conducta bajo Presión
        'D' => [
            ['min' => 13,  'max' => 21,  'p' => 1],
            ['min' => 12,  'max' => 12,  'p' => 5],
            ['min' => 10,  'max' => 11,  'p' => 10],
            ['min' => 9,   'max' => 9,   'p' => 20],
            ['min' => 7,   'max' => 8,   'p' => 30],
            ['min' => 6,   'max' => 6,   'p' => 40],
            ['min' => 4,   'max' => 5,   'p' => 60],
            ['min' => 3,   'max' => 3,   'p' => 70],
            ['min' => 2,   'max' => 2,   'p' => 84],
            ['min' => 0,   'max' => 1,   'p' => 95],
            ['min' => -99, 'max' => -1,  'p' => 99],
        ],
        'I' => [
            ['min' => 10,  'max' => 19,  'p' => 1],
            ['min' => 9,   'max' => 9,   'p' => 5],
            ['min' => 8,   'max' => 8,   'p' => 10],
            ['min' => 7,   'max' => 7,   'p' => 15],
            ['min' => 6,   'max' => 6,   'p' => 30],
            ['min' => 5,   'max' => 5,   'p' => 40],
            ['min' => 4,   'max' => 4,   'p' => 60],
            ['min' => 3,   'max' => 3,   'p' => 80],
            ['min' => 2,   'max' => 2,   'p' => 84],
            ['min' => 0,   'max' => 1,   'p' => 95],
            ['min' => -99, 'max' => -1,  'p' => 99],
        ],
        'S' => [
            ['min' => 12,  'max' => 19,  'p' => 1],
            ['min' => 11,  'max' => 11,  'p' => 5],
            ['min' => 10,  'max' => 10,  'p' => 10],
            ['min' => 9,   'max' => 9,   'p' => 15],
            ['min' => 8,   'max' => 8,   'p' => 30],
            ['min' => 7,   'max' => 7,   'p' => 40],
            ['min' => 5,   'max' => 6,   'p' => 60],
            ['min' => 4,   'max' => 4,   'p' => 80],
            ['min' => 3,   'max' => 3,   'p' => 90],
            ['min' => 0,   'max' => 2,   'p' => 95],
            ['min' => -99, 'max' => -1,  'p' => 99],
        ],
        'C' => [
            ['min' => 12,  'max' => 16,  'p' => 1],
            ['min' => 11,  'max' => 11,  'p' => 5],
            ['min' => 10,  'max' => 10,  'p' => 10],
            ['min' => 9,   'max' => 9,   'p' => 20],
            ['min' => 8,   'max' => 8,   'p' => 30],
            ['min' => 7,   'max' => 7,   'p' => 40],
            ['min' => 6,   'max' => 6,   'p' => 60],
            ['min' => 5,   'max' => 5,   'p' => 70],
            ['min' => 3,   'max' => 3,   'p' => 90],
            ['min' => 0,   'max' => 2,   'p' => 95],
            ['min' => -99, 'max' => -1,  'p' => 99],
        ],
    ],
];

/**
 * $puntaje_bruto El puntaje bruto obtenido
 * $tipo Tipo de gráfica: 'T' (Diario), 'M' (Motivación), 'L' (Presión)
 * $factor Factor DISC: 'D', 'I', 'S', 'C'
 * Devuelve => Percentil correspondiente (1-99)
 * 
 */
function convertir_a_percentil($puntaje_bruto, $tipo, $factor) {
    global $percentiles;
    
    // Validar que existan los parámetros en la tabla
    if (!isset($percentiles[$tipo][$factor])) {
        return 50; // Valor por defecto si no existe
    }
    
    $rangos = $percentiles[$tipo][$factor];
    
    // Buscar el rango correspondiente
    foreach ($rangos as $rango) {
        if ($puntaje_bruto >= $rango['min'] && $puntaje_bruto <= $rango['max']) {
            return $rango['p'];
        }
    }
    
    // Si no se encuentra en ningún rango, retornar el percentil más cercano
    return 50;
}

/**
 * Convierte todos los puntajes de un usuario a percentiles
 * 
 $puntajes_brutos Arreglo con las 4 gráficas y sus valores DISC
 Devuelve Arreglo con los percentiles convertidos
 */
function convertir_resultados_a_percentiles($puntajes_brutos) {
    $percentiles_resultado = [
        'factorHumano' => [],
        'diario' => [],
        'motivacion' => [],
        'presion' => []
    ];
    
    $factores = ['D', 'I', 'S', 'C'];
    
    foreach ($factores as $factor) {
        // Factor Humano (MORE) no necesita conversión, es el puntaje bruto directo
        $percentiles_resultado['factorHumano'][$factor] = $puntajes_brutos['factorHumano'][$factor];
        
        // Comportamiento Diario (T)
        $percentiles_resultado['diario'][$factor] = convertir_a_percentil(
            $puntajes_brutos['diario'][$factor],
            'T',
            $factor
        );
        
        // Motivación (M)
        $percentiles_resultado['motivacion'][$factor] = convertir_a_percentil(
            $puntajes_brutos['motivacion'][$factor],
            'M',
            $factor
        );
        
        // Conducta bajo Presión (L)
        $percentiles_resultado['presion'][$factor] = convertir_a_percentil(
            $puntajes_brutos['presion'][$factor],
            'L',
            $factor
        );
    }
    
    return $percentiles_resultado;
}

?>