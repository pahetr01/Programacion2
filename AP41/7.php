<?php

$clasificacion = array("Ana", "Oswaldo", "Raúl", "Celia", "María", "Antonio");

echo "Clasificación inicial:<br>";
print_r($clasificacion);
echo "<br><br>";


$clasificacion[2] = "Celia";
$clasificacion[3] = "Raúl";



unset($clasificacion[5]);
$clasificacion = array_values($clasificacion);



array_splice($clasificacion, 1, 0, array("Roberto", "Amaya"));



array_unshift($clasificacion, "Marta");



echo "Clasificación actualizada:<br>";

for ($i = 0; $i < count($clasificacion); $i++) {
    echo ($i + 1) . "º. " . $clasificacion[$i] . "<br>";
}
?>