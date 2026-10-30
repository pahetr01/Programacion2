<?php 
$numpers=rand(0,1000);

if ($numpers>300) {
    echo "el numero de personas es $numpers, osea que el precio por persona es de 75.00€";

}elseif ($numpers>200 && $numpers<=300) {
    echo "el numero de personas es $numpers, osea que el precio por persona es de 85.00€";

}else {
echo "el numero de personas es $numpers, osea que el precio por persona es de 95.00€";
}

?>