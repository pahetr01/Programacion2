<?php

    $arr = [

    [1,12,4,8,0],
    [23,48,3,7,9,6]];


for ($i=0; $i < count($arr) ; $i++) { 
    for ($j=0; $j < count($arr[$i]) ; $j++) { 
        
    echo "{$arr[$i][$j]}";

    }

echo "<br>";
    
}


?>