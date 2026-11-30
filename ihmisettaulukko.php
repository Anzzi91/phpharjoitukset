<?php

$oppilas = [
'nimi' => 'Aino',
'ika' => 18,
'kaupunki' => 'Kuopio',
];

echo $oppilas['nimi'];
echo "<br>";
echo $oppilas ['ika'];

$oppilas['ika'] = 19;
$oppilas['ryhma'] = 'TVT26JH2';

echo "<ul>";

foreach ($oppilas as $avain => $arvo) {
    echo "<li>$avain: $arvo</li>";
}

echo "</ul>";





?>