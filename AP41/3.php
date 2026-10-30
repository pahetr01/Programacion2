<?php
$tam = $_GET['tam'];
$primos = array();
$num = 2;

while (count($primos) < $tam) {
    $primo = true;

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            $primo = false;
        }
    }

    if ($primo == true) {
        $primos[] = $num;
    }

    $num++;
}

print_r($primos);
?>
