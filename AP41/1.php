<?php
$numeros = [5,6,3,0,5];
$suma = 0;



for ($i=0; $i < count($numeros) ; $i++) { 
    

            $suma= $suma + $numeros[$i];
            
}

    $media = $suma /  count($numeros);
 
    echo "La media es: $media"

?>