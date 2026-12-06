<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["lopetusaika"] = time();
    header("Location: tulos.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lopeta</title>
</head>
<body>
    <h1>Lopeta ajastin</h1>

<form action="lopeta.php" method="post">
    <input type="submit" value="Lopeta ajastin">
</form>
    
</body>
</html>