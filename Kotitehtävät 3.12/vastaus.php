<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vastaus</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nimi = htmlspecialchars($_POST["nimi"]);
        $ika = intval($_POST["ika"]);

        echo "<h1>Tervetuloa, $nimi!</h1>";
        echo "<p>Ikäsi on: $ika vuotta.</p>";
    } else {
        echo "<p>Ole hyvä ja täytä lomake ensin.</p>";
    }
    ?>
    
</body>
</html>