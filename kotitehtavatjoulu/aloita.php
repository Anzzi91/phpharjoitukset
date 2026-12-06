<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["aloitusaika"] = time();
    header("Location: lopeta.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aloita</title>
</head>
<body>
    <h1>Ajastin</h1>

<form action="aloita.php" method="post">
    <input type="submit" value="Aloita ajastin">
</form>
    
</body>
</html>