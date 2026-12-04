<?php
function laskeTilavuus ($sade) {
    return (4 / 3) * 3.1415927 * pow($sade, 3);
    }
    
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sade = $_POST["radius"];
    $tilavuus = laskeTilavuus($sade);
    echo "Pallon tilavuus on " . number_format($tilavuus, 2) . " cm³";
}
