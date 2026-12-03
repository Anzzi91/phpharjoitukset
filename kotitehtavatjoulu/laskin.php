<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laskin</title>
</head>
<body>
    <?php
    $luku1 = $_POST['luku1'];
    $luku2 = $_POST['luku2'];
    $summa = $luku1 + $luku2;
    $keskiarvo = $summa / 2;
    echo "Lukujen $luku1 ja $luku2 summa on: $summa";
    echo "<br>";
    echo "Lukujen $luku1 ja $luku2 keskiarvo on: $keskiarvo";
    ?>
    
</body>
</html>