<?php

$tavoite = 100;
$saastot = 0;
$viikko = 0;


while($saastot < $tavoite){
    $viikko++;
    $saastot = $saastot + 20;

    echo "Viikko $viikko: koossa $saastot €<br>";
}

echo "Tavoite saavutettu $viikko viikossa";

?>