
<?php
$resultados = array();
$ganadas1 = 0;
$ganadas2 = 0;
$empates = 0;

for ($i = 0; $i < 5; $i++) {
    $dado1 = rand(1, 6);
    $dado2 = rand(1, 6);

    echo "Tirada " . ($i + 1) . ":<br>";
    echo "Jugador 1: " . $dado1 . "<br>";
    echo "Jugador 2: " . $dado2 . "<br>";

    if ($dado1 > $dado2) {
        $resultados[] = "Gana jugador 1";
        $ganadas1++;
    } elseif ($dado2 > $dado1) {
        $resultados[] = "Gana jugador 2";
        $ganadas2++;
    } else {
        $resultados[] = "Empate";
        $empates++;
    }

    echo $resultados[$i] . "<br><br>";
}

echo "Resultados de las tiradas:<br>";
print_r($resultados);

echo "<br><br>Porcentaje de victorias:<br>";
echo "Jugador 1: " . ($ganadas1 / 5 * 100) . "%<br>";
echo "Jugador 2: " . ($ganadas2 / 5 * 100) . "%<br>";
echo "Empates: " . ($empates / 5 * 100) . "%<br>";
?>
