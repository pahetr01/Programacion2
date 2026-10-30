<?php 

$a= 15;
$b= 15;
$c= 15;

if ($a==$b && $a==$c && $c==$b) {
    echo "Són la misma cantidad: $a";
}
if ($a>$b && $a>$c) {
    echo "$a es el mayor";
}
if ($b>$a && $b>$c) {
    echo "$b es el mayor";
}
if ($c>$b && $c>$a) {
    echo "$c es el mayor";
}

?>