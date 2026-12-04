<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tunnit_viikossa = $_POST["tunnit_viikossa"];
    $tuntipalkka = $_POST["tuntipalkka"];
    $veroprosentti = $_POST["veroprosentti"];

    // Laske bruttopalkka
    $bruttopalkka = $tunnit_viikossa * $tuntipalkka*4;

    // Laske verot
    $verot = ($veroprosentti / 100) * $bruttopalkka;

    // Laske nettopalkka
    $nettopalkka = $bruttopalkka - $verot;

}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palkkalaskuri</title>
</head>
<body>
    <h1>Palkkalaskuri</h1>
    <form method= "post"
    >
        <label for= "tunnit_viikossa">Tunnit viikossa:</label>
        <input type= "number" step= "0.01" id= "tunnit_viikossa" name= "tunnit_viikossa" required>
        
        <br>
       
        <label for= "tuntipalkka">Tuntipalkka:</label>
        <input type= "number" step= "0.01" id= "tuntipalkka" name= "tuntipalkka" required>
       
        <br> 
        <label for= "veroprosentti">Veroprosentti:</label>
        <input type= "number" id= "veroprosentti" name= "veroprosentti" min="0" max="100" step="0.01" required>
        
        <br>
        <input type= "submit" value= "Laske palkka">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h2>Laskelma:</h2>";
        echo "<p>Bruttopalkka: " . number_format($bruttopalkka, 2) . " €</p>";
        echo "<p>Verot: " . number_format($verot, 2) . " €</p>";
        echo "<p>Nettopalkka: " . number_format($nettopalkka, 2) . " €</p>";
    }
    ?>



    
</body>
</html>