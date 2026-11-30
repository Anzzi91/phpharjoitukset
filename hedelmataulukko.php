<?php

$hedelmat = ['omena', 'banaani', 'päärynä'];

echo "$hedelmat[0] ";
echo "<br> <br>" ;
echo "$hedelmat[2] ";
echo "<br>";

$hedelmat[] = 'appelsiini';
$hedelmat[] = 'kiivi';

echo "Hedelmiä on ". count($hedelmat) . " kpl<br>";
echo "<ul>";
foreach ($hedelmat as $hedelma){
    echo "<li>$hedelma</li>";
}
echo "</ul>";

?>