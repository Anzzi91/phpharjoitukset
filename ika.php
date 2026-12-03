<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ika</title>
</head>
<body>
    <form action="vastaus.php" method="post">
        <label for="nimi">Syötä nimesi:</label>
        <input type="text" id="nimi" name="nimi" required>
        <label for="ika">Syötä ikäsi:</label>
        <input type="number" id="ika" name="ika" required>
        <input type="submit" value="Lähetä">
    </form>
    
</body>
</html>