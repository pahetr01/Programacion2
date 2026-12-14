<?php

$edad1= rand(1,100);

$edad2= rand(1,100);
echo "La diferencia de edad entre ambos hermanos es: ";
echo diferenciaEdad($edad1, $edad2);

function diferenciaEdad($edad1, $edad2){


if ($edad1>$edad2) {
    $diferencia= $edad1 - $edad2;
}
else {
    $diferencia= $edad2 - $edad1;
}

return $diferencia;

}



?>
