
<?php
$yhteensa = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tuote1 = $_POST["tuote1"];
    $hinta1 = $_POST["hinta1"];

    $tuote2 = $_POST["tuote2"];
    $hinta2 = $_POST["hinta2"];

    $tuote3 = $_POST["tuote3"];
    $hinta3 = $_POST["hinta3"];

    $tuote4 = $_POST["tuote4"];
    $hinta4 = $_POST["hinta4"];

    $yhteensa = $hinta1 + $hinta2 + $hinta3 + $hinta4;
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ostoslista</title>
</head>
<body>

    <h1>Ostoslista</h1>

    <form action="ostoslista.php" method="post">

        <label>Tuote 1:</label>
        <input type="text" name="tuote1">

        <label>Hinta:</label>
        <input type="number" name="hinta1" step="0.01">

        <br><br>

        <label>Tuote 2:</label>
        <input type="text" name="tuote2">

        <label>Hinta:</label>
        <input type="number" name="hinta2" step="0.01">

        <br><br>

        <label>Tuote 3:</label>
        <input type="text" name="tuote3">

        <label>Hinta:</label>
        <input type="number" name="hinta3" step="0.01">

        <br><br>

        <label>Tuote 4:</label>
        <input type="text" name="tuote4">

        <label>Hinta:</label>
        <input type="number" name="hinta4" step="0.01">

        <br><br>

        <input type="submit" value="Laske yhteensä">

    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h2>Ostoslista</h2>";

        echo "<p>$tuote1: $hinta1 €</p>";
        echo "<p>$tuote2: $hinta2 €</p>";
        echo "<p>$tuote3: $hinta3 €</p>";
        echo "<p>$tuote4: $hinta4 €</p>";

        echo "<h3>Yhteensä: " . number_format($yhteensa, 2, ",", " ") . " €</h3>";
    }
    ?>

</body>
</html>
