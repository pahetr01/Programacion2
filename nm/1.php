<?php
$num = rand(1,100);

for ($i=1; $i<=100 ; $i++) { 
        
    if ($num/$i==10 && $num/1==1) {
        echo "$i es un numero primo";
    }
    else {
        echo" $i no es un numero primario";
    }

}

?>