<?php
session_start();

$kulunutAika = $_SESSION["lopetusaika"] - $_SESSION["aloitusaika"];
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulos</title>
</head>
<body>
    <h1>Ajastimen tulos</h1>
    <p>Ajastimen kulunut aika: <?php echo $kulunutAika; ?> sekuntia.</p>
    <h2>Ajastimen hyvät puolet</h2>
<p>Ajastin toimi hyvin ja antoi tarkan ajan.</p>

<h2>Ajastimen huonot puolet</h2>
<p>Käyttäjän täytyy muistaa itse aloittaa ja lopettaa ajastin.</p>
<p>Aikaa ei näe ajastimen aikana, vaan vasta lopetussivulla.</p>
</html>
    
</body>