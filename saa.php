<?php

$osoite = 'https://api.open-meteo.com/v1/forecast'
           . '?latitude=62.89&longitude=27.68'
           . '&current=temperature_2m,windspeed_10m'
           . '&wind_speed_unit=ms';


$vastaus = file_get_contents($osoite);

$data = json_decode($vastaus, true);


$lampotila = $data['current']['temperature_2m'];
$tuuli = $data['current']['windspeed_10m'];
?>

<h1>Sää Kuopiossa</h1>
<p>Lämpötila: <?= $lampotila ?> °C</p>
<p>Tuuli: <?= $tuuli ?> m/s</p>

