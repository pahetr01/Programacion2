<?php
$usuario = [
     'nombre' => 'Pablo',
     'rol' => 'profesor',
     'assignatura' => 'programación'
];

foreach ($usuario as $key => $value) {
     echo "$key: $value <br>";
}


$vehiculo = [
     'nombre' => 'toyota yaris', 
     'km' => '5000',
     'compañia' => 'coches valencia'
];

foreach ($veiculos as $key => $value) {
     echo "$key: $value <br>";
}


$visita = [
     'nombre del sitio' => 'París',
     'país' => 'Francia',
     'nombre del Hotel' => 'Hotel Gustave'
];

foreach ($visita as $key => $value) {
     echo "$key: $value <br>";
}
