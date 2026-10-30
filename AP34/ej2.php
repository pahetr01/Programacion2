<?php 

 
$a = 0;
$b = 1;
$i = 0;

while ($i < 50) {
    echo "<br> $a";

    $siguiente = $a + $b;
    $a = $b;
    $b = $siguiente;

    $i++;
}


?>