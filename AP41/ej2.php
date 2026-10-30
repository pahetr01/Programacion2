<?php
    $notas=[10,9,10,8];
    $personas=["Ana","Pedro","Maria","juan"];
    $excelentes=[];

    for ($i=0; $i < count($notas) ; $i++) { 

            if ($notas[$i]==10) {
        
            $excelentes[]=$personas[$i];    
            
            }
            
        }
var_dump($excelentes);
?>