<?php
$uva=rand(1,2);
$precio1=2.80;
$precio2=2.90;
$tamaño=rand(1,2);

if ($uva==1 && $tamaño==1) {
    $preciokg1=2.90-0.20;
    echo "el precio/kg es $preciokg1 €";
}
if ($uva==1 && $tamaño==2) {
    $preciokg2=2.90-0.30;
    echo "el precio/kg es $preciokg2 €";
}
if ($uva==2 && $tamaño==1) {
    $preciokg3=2.90-0.30;
    echo "el precio/kg es $preciokg3 €";
}
if ($uva==2 && $tamaño==2) {
    $preciokg4=2.90-0.50;
    echo "el precio/kg es $preciokg4 €";
}

?>  