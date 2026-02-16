<?php
// Arreglos para cálculo de puntuaciones de factores de segundo orden de la prueba 16PF
// Cada arreglo está conformado por los cuatro factores de segundo orden: Extroversion, Ansiedad, Tenacidad e Independencia
// Además, cada factor contiene un valor constante que se suma o resta al resultado final de la puntuación del factor

//Puntuaciones masculinas de los factores secundarios
$factoresSecundarios_M = [

    'Extroversion' => [
        'constante' => ['valor' => 17],
        'factores' => [
            'A'  =>  1,
            'E'  =>  2,
            'F'  =>  4,
            'G'  =>  1,
            'H'  =>  3,
            'I'  => -1,
            'N'  => -1,
            'O'  => -1,
            'Q2' => -2,
            'Q4' =>  1
        ]
    ],

    'Ansiedad' => [
        'constante' => ['valor' => 33],
        'factores' => [
            'C'  => -2,
            'G'  =>  1,
            'H'  => -1,
            'L'  =>  1,
            'M'  => -1,
            'O'  =>  3,
            'Q3' => -1,
            'Q4' =>  4
        ]
    ],

    'Tenacidad' => [
        'constante' => ['valor' => 110],
        'factores' => [
            'A'  => -6,
            'B'  =>  1,
            'C'  =>  1,
            'E'  =>  1,
            'F'  =>  3,
            'G'  => -1,
            'H'  =>  1,
            'I'  => -5,
            'L'  => -2,
            'M'  =>  1,
            'N'  => -2,
            'O'  => -1,
            'Q1' => -1,
            'Q2' =>  1,
            'Q3' => -2,
            'Q4' =>  1
        ]
    ],

    'Independencia' => [
        'constante' => ['valor' => -6],
        'factores' => [
            'B'  =>  1,
            'E'  =>  4,
            'G'  => -1,
            'H'  =>  1,
            'L'  =>  2,
            'M'  =>  3,
            'N'  => -1,
            'O'  => -2,
            'Q1' =>  2,
            'Q2' =>  2,
            'Q3' =>  1,
            'Q4' => -1
        ]
    ]
];

//Puntuaciones femeninas de los factores secundarios
$factoresSecundarios_F = [

    'Extroversion' => [
        'constante' => ['valor' => 11],
        'factores' => [
            'A'  =>  3,
            'E'  =>  2,
            'F'  =>  3,
            'G'  =>  1,
            'H'  =>  3,
            'L'  => 1,
            'M'  => -1,
            'N'  => -1,
            'O' => -1,
            'Q2' =>  3,
            'Q4' =>  -1
        ]
    ],

    'Ansiedad' => [
        'constante' => ['valor' => 28],
        'factores' => [
            'A'  => 1,
            'C'  => -3,
            'G'  =>  1,
            'H'  => -1,
            'I'  =>  1,
            'L'  =>  1,
            'M'  => -1,
            'O'  =>  3,
            'Q3' => -1,
            'Q4' =>  4
        ]
    ],

    'Tenacidad' => [
        'constante' => ['valor' => 11],
        'factores' => [
            'A'  => -2,
            'B'  => -1,
            'E'  => 3,
            'F'  => 2,
            'H'  => 4,
            'I'  => -2,
            'L'  => 5,
            'M'  => -2,
            'O'  => -1,
            'Q1' => -1,
            'Q3' => 2,
            'Q4' => 1
        ]
    ],

    'Independencia' => [
        'constante' => ['valor' => +6],
        'factores' => [
            'C'  =>  -1,
            'E'  =>  4,
            'G'  => -1,
            'I'  =>  1,
            'L'  =>  1,
            'M'  =>  3,
            'N'  => -1,
            'O'  => -2,
            'Q1' =>  3,
            'Q2' =>  2
        ]
    ]
];

// Funcion para calcular los factores secundarios del aspirante segun su sexo (recibido por su id)
function calcularFactoresSecundarios(string $sexo, array $stens) {

    // Arreglos descritos en la parte superior
    global $factoresSecundarios_M, $factoresSecundarios_F;

    // Elegir el arreglo según sexo
    if ($sexo === 'M') {
        $config = $factoresSecundarios_M;
    } else {
        $config = $factoresSecundarios_F;
    }

    $resultados = [];

    // Recorrer cada factor secundario
    foreach ($config as $nombreFactor => $datos) {

        // Arreglos para sumas
        $sumaPositiva = 0;
        $sumaNegativa = 0;

        // Recorrer los factores primarios
        foreach ($datos['factores'] as $factor => $multiplicador) {

            $sten = $stens[$factor] ?? 0;
            $resMult = $sten * abs($multiplicador);

            if ($multiplicador >= 0) {
                $sumaPositiva += $resMult;
            } else {
                $sumaNegativa += $resMult;
            }
        }

        // Aplicar constante 
        if (isset($datos['constante']['valor'])) {
            $constante = (float)$datos['constante']['valor'];

            if ($constante >= 0) {
                $sumaPositiva += $constante;
            } else {
                $sumaNegativa += abs($constante);
            }
        }

        // División entre 10 para graficado
        $positivo = $sumaPositiva / 10;
        $negativo = $sumaNegativa / 10;

        // Resultado final
        $resultadoFinal = round($positivo - $negativo, 1);

        $resultados[$nombreFactor] = [
            'resultado' => $resultadoFinal
        ];
    }

    return $resultados;
}

?>


