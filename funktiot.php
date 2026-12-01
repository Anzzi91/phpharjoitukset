<?php


function tervehdi ($nimi) {
    return "Terveterve tervaperse $nimi!";
}

echo tervehdi('En kerro');
echo "<br>";
echo tervehdi('Anssi');

echo "<br>";
echo "<br>";

function summa ($luku1, $luku2){

$lukujen_summa = $luku1 + $luku2;

return $lukujen_summa;
}


function summa2 ($luku1, $luku2){
    return $luku1 + $luku2;
}


echo summa(1,2);

echo "<br>";

$valisumma = summa(1,2);

echo "<br>";

echo "Lukujen 1 + 2 summa on: " . $valisumma;

echo "<br>";
echo kuvaileLampotila(-5);
echo "<br>";
echo kuvaileLampotila(10);
echo "<br>";
echo kuvaileLampotila(20);
echo "<br>";

function kuvaileLampotila($asteet){

     if ($asteet < 0){
        return 'Pakkasta';

     } elseif ($asteet < 15){
        return 'Viileää';

     } else {
        return 'Lämmintä';
     }
}



$mittaukset = [-111, -23, 6, 11, 15, 20, 26];

foreach ($mittaukset as $mittaus){
    echo "$mittaus °C " . kuvaileLampotila($mittaus) . "<br>";
}



?>