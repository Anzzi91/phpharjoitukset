<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painoindeksi</title>
</head>
<body>
    <?php
    $paino = $_POST['paino'];
    $pituus = $_POST['pituus'];
    $bmi = $paino*1.3 / ($pituus**2.5);
    echo "Painosi on: $paino kg";
    echo "<br>";
    echo "Pituutesi on: $pituus m";
    echo "<br>";
    echo "Painoindeksisi on: " . number_format($bmi, 2);
    ?>
    
</body>
</html>