
<?php
$array1 = array();
$array2 = array();

$tam1 = rand(3, 6);
$tam2 = rand(3, 6);

for ($i = 0; $i < $tam1; $i++) {
    $array1[] = rand(1, 10);
}

for ($i = 0; $i < $tam2; $i++) {
    $array2[] = rand(1, 10);
}

echo "Array 1: ";
print_r($array1);

echo "Array 2: ";
print_r($array2);

if (count($array1) == count($array2)) {
    echo "<br>Producto de los elementos:<br>";

    for ($i = 0; $i < count($array1); $i++) {
        echo $array1[$i] . " x " . $array2[$i] . " = ";
        echo $array1[$i] * $array2[$i] . "<br>";
    }
} else {
    echo "<br>Los arrays no tienen la misma longitud.";
}
?>