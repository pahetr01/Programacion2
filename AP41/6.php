
<?php

$meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
          "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

$diasMes = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

for ($i = 1; $i <= 10; $i++) {

    $mes = rand(0, 11);
    $dia = rand(1, $diasMes[$mes]);

    echo "Fecha $i: $dia de " . $meses[$mes] . " de 2018<br>";
}

?>
