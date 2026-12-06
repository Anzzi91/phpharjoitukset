<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$lampotila = $_POST['lampotila'];
$suunta = $_POST['suunta'];
}
if (is_numeric($lampotila)) {
    if ($suunta === 'c_f') {
        if ($lampotila >= -40 && $lampotila <= 40) {
            $muunnos = ($lampotila * 9 / 5) + 32;
            echo "<p>$lampotila °C on yhtä kuin $muunnos °F.</p>";
        } else {
            echo "<p>Lämpötilan pitää olla välillä -40 ja 40 °C.</p>";
        }

    } elseif ($suunta === 'f_c') {
        $celsius = ($lampotila - 32) * 5 / 9;

        if ($celsius >= -40 && $celsius <= 40) {
            $muunnos = $celsius;
            echo "<p>$lampotila °F on yhtä kuin $muunnos °C.</p>";
        } else {
            echo "<p>Lämpötilan pitää olla välillä -40 ja 40 °C.</p>";
        }

    } else {
        echo "<p>Virheellinen suunta. Valitse muunnossuunta.</p>";
    }
} else {
    echo "<p>Virheellinen lämpötila. Syötä numeerinen arvo.</p>";
}