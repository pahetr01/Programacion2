<?php 
$lap= 1200;
define("LIMITE",1000);

if ($lap >= LIMITE) {
    echo "El resultado es: " . ($lap * 0.85);
}
else {

    echo "El resultado es: " . ($lap * 0.90);
}

?>