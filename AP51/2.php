<?php

$num=rand(1,10);

echo"el numero romano es: ";
echo numerorom($num);

function numerorom($num){

if ($num==1) {
    $num= "I";
}
elseif ($num==2) {
    $num= "II";
}
elseif($num==3) {
    $num= "III";
}
elseif($num==4) {
    $num= "IV";
}
elseif ($num==5) {
    $num= "V";
}
elseif($num==6) {
    $num= "VI";
}
elseif($num==7) {
    $num= "VII";
}
elseif($num==8) {
    $num= "VIII";
}
elseif($num==9) {
    $num= "IX";
}
elseif($num==10) {
    $num= "X";
}
return $num;
}

?>