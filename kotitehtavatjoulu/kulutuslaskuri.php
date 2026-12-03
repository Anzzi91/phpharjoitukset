<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kulutuslaskuri</title>
</head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $polttoaine = $_POST["polttoaine"];
    $kulutus = (float)str_replace(",", ".", $_POST["kulutus"]);
    $matka = (float)str_replace(",", ".", $_POST["matka"]);
    $hinta = (float)str_replace(",", ".", $_POST["hinta"]);

    $kulutetutLitrat = ($matka / 100) * $kulutus;
    $kustannus = $kulutetutLitrat * $hinta;
    $kulutusPerKm = $kulutus / 100;

    echo "<p>Polttoaine: " . $polttoaine . "</p>";
    echo "<p>Kulutettu polttoaine: " . number_format($kulutetutLitrat, 2) . " l</p>";
    echo "<h2>Kustannus: " . number_format($kustannus, 2) . " €</h2>";
    echo "<p>Kulutus per kilometri: " . number_format($kulutusPerKm, 3) . " l/km</p>";
}
?>
</html>