<?php

$pisteet = [12, 99, 51, 111, 1123, 1,2,55, -1];

echo count($pisteet);
echo "<br>";
echo array_sum($pisteet);
echo "<br>";
echo max($pisteet);
echo "<br>";
echo min($pisteet);

echo "<br>";
echo "<br>";
echo "<br>";

echo "Keskiarvo taulukon luvuille:";
echo "<br>";

$keskiarvo = array_sum($pisteet) / count($pisteet);
echo number_format($keskiarvo, 1,',',' ');

echo "<br>";


sort($pisteet);

foreach ($pisteet as $piste){
echo $piste; echo ",";
}

echo "<br>";




echo implode(', ', $pisteet);

echo "<br>";

if (in_array(111, $pisteet)){
    echo "Löytyy!!!!";
} else {
    echo "Eipä ollu."; 
}


?>