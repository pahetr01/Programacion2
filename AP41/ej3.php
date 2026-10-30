<?php
$vacile=[2,3,5,0];
$humillada=[1,1,0,0];
$jugadoras=["Ana","Marta","Maria","Carol"];

for ($i=0; $i < count($vacile) ; $i++) { 

   $aura= $vacile[$i] - $humillada[$i];

   echo"$jugadoras[$i] tienen $aura aura <br>";
}
?>