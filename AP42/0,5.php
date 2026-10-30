
<?php
//?filas=6&columnas=7
$filas = $_GET['filas'];
$columnas = $_GET['columnas'];

$matriz = [];

for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
        $matriz[$i][$j] = rand(1, 100);
    }
}

for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
        echo $matriz[$i][$j] . " ";
    }
    echo "<br>";
}

?>
