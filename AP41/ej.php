<?php
$numeros=[5,6,8,1,4,9,10,3,10];
$dieces=0;

for ($i=0; $i <count($numeros) ; $i++) { 

    if ($numeros[$i]==10) {
        $dieces++;
    }
}

echo"$dieces dieces"

?>
