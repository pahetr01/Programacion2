<?php

/**
 * Proyecto PHP: La Batalla de Aura
 * Archivo base para el alumnado.
 */

// Mapa original del Pabellón Skibidi
// "0" -> Terreno neutro (Pasillos comunes)
// "~" -> Zonas de Chill (Patios)
// "G" -> Zona habitada (Grupos de Gymbros / Sigmas)

$mapaOriginal = [
    ['~', '~', '~', '~', '~', '0', '0', 'G', '0', 'G', '0', '0', 'G', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', 'G', '0', '0', '0', '0', 'G', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'G', 'G', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', '0', 'G', '0', '0', 'G', 'G', 'G', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '0', '0', '0', 'G', '0', 'G', 'G', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'G', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', 'G', '0', '0', '0', 'G', '0', '0', '0', '0', '0', '0', 'G', '0', '0', '0', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'G', '0', '0', '0', '0', '0', 'G', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', '0', 'G', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', 'G', 'G', 'G', '0', '0', 'G', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '0', 'G', 'G', '0', '0', 'G', '0', '0', '0', 'G', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'G', '0', '0', '0', '0', '0', 'G', '0', 'G', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', 'G', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', 'G', '0', '0', '0', '0', '0', '0', '0', '0', 'G', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'G', '0', '0', 'G', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', 'G', '0', '0', '0', '0', 'G', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
];

// Coordenadas de los impactos de cringe [fila, columna]
$impactos = [
    [2, 9], [3, 10], [5, 4], [11, 15], [14, 4], [17, 4], [1, 5], [3, 8], [6, 12], [8, 14], 
    [10, 3], [0, 2], [1, 20], [8, 2], [21, 5], [22, 10], [0, 0], [0, 1], [0, 3], [0, 4], 
    [0, 14], [0, 15], [0, 16], [0, 17], [0, 18], [0, 19], [0, 20], [0, 21], [0, 22], [0, 23], 
    [1, 0], [1, 1], [1, 2], [1, 13], [1, 14], [1, 15], [1, 16], [1, 17], [1, 18], [1, 19], 
    [1, 21], [1, 22], [1, 23], [2, 0], [2, 1], [2, 2], [2, 16], [2, 17], [2, 18], [2, 19], 
    [2, 20], [2, 21]
];


function mostrarmapa($mapa) {
    for ($i = 0; $i < count($mapa); $i++) { 
        for ($j = 0; $j < count($mapa[$i]); $j++) { 
            echo $mapa[$i][$j]. " ";
        }
        echo "<br>"; 
    }
}

function zonasAfectadas($mapa, $impactos) {
    for ($i = 0; $i < count($impactos); $i++) { 
        $fila = $impactos[$i][0];
        $columna = $impactos[$i][1];

        if ($mapa[$fila][$columna] == 'G') {
            $mapa[$fila][$columna] = 'S';
        }
    }
    return $mapa;
}

function calcularSigmasAfectados($mapa) {
    $contadorS = 0;
    for ($i = 0; $i < count($mapa); $i++) {
        for ($j = 0; $j < count($mapa[$i]); $j++) {
            if ($mapa[$i][$j] == 'S') {
                $contadorS++;
            }
        }
    }
    return $contadorS * 3000;
}

function calcularLitrosBebida($sigmas) {
    $ml = $sigmas * 10;
    return $ml / 1000;
}

function mapaDanosTotales($mapa, $impactos) {
    for ($i = 0; $i < count($impactos); $i++) {
        $f = $impactos[$i][0];
        $c = $impactos[$i][1];
        
        if ($mapa[$f][$c] == 'G') {
            $mapa[$f][$c] = 'S';
        } elseif ($mapa[$f][$c] == '0') {
            $mapa[$f][$c] = 'X';
        } elseif ($mapa[$f][$c] == '~') {
            $mapa[$f][$c] = 'W';
        }
    }
    return $mapa;
}

function calcularCostes($mapaDanos) {
    $coste = 0;
    for ($i = 0; $i < count($mapaDanos); $i++) {
        for ($j = 0; $j < count($mapaDanos[$i]); $j++) {
            if ($mapaDanos[$i][$j] == 'X') {
                $coste = $coste + 75000;
            }
            if ($mapaDanos[$i][$j] == 'S') {
                $coste = $coste + 250000;
            }
        }
    }
    return $coste;
}

function totalChill($mapa) {
    $total = 0;
    for ($i = 0; $i < count($mapa); $i++) {
        for ($j = 0; $j < count($mapa[$i]); $j++) {
            if ($mapa[$i][$j] == '~') {
                $total++;
            }
        }
    }
    return $total;
}

function totalChillAfectada($mapaDanos) {
    $afectadas = 0;
    for ($i = 0; $i < count($mapaDanos); $i++) {
        for ($j = 0; $j < count($mapaDanos[$i]); $j++) {
            if ($mapaDanos[$i][$j] == 'W') {
                $afectadas++;
            }
        }
    }
    return $afectadas;
}

function calcularRecaudacion($totalChill, $chillAfectada) {
    $horas = ($chillAfectada / $totalChill) * 10000;
    $minutos = $horas * 60;
    return $minutos * 20;
}



echo "<h3>1. MAPA ORIGINAL:</h3>";
mostrarMapa($mapaOriginal);

echo "<h3>2. MAPA ZONAS AFECTADAS:</h3>";
$mapaHabitadas = zonasAfectadas($mapaOriginal, $impactos);
mostrarMapa($mapaHabitadas);

echo "<h3>3. POBLACIÓN Y BEBIDA:</h3>";
$sigmas = calcularSigmasAfectados($mapaHabitadas);
echo "Sigmas afectados: " . $sigmas . "<br>";
echo "Litros necesarios: " . calcularLitrosBebida($sigmas) . " L<br>";

echo "<h3>4. MAPA DE DAÑOS TOTALES:</h3>";
$mapaDanos = mapaDanosTotales($mapaOriginal, $impactos);
mostrarMapa($mapaDanos);

echo "<h3>5. COSTES:</h3>";
$coste = calcularCostes($mapaDanos);
echo "Coste total: " . $coste . " €<br>";

echo "<h3>6. RECURSOS CHILL:</h3>";
$chillTotales = totalChill($mapaOriginal);
$chillAfectada = totalChillAfectada($mapaDanos);
echo "Chill total: " . $chillTotales . " m2<br>";
echo "Chill afectada: " . $chillAfectada . " m2<br>";

echo "<h3>7. RECAUDACIÓN Y BALANCE:</h3>";
$recaudacion = calcularRecaudacion($chillTotales, $chillAfectada);
$diferencia = $recaudacion - $coste;
echo "Recaudacion: " . $recaudacion . " €<br>";
echo "Diferencia: " . $diferencia . " €<br>";
?>