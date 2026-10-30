<?php
$dias = 5;
$horas = 6;
$eurosHora = 10;

$dinero = 0;

for ($i = 1; $i <= $dias; $i++) {

    $dinero = $dinero + ($horas * $eurosHora);

    echo "<br> Día $i : $dinero € " ;

}

 echo "<p> total: $dinero €";
?>