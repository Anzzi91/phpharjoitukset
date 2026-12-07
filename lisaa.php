<?php

require 'apu2.php';
require 'varasto.php';

$virhe = '';
$nimi = '';
$hinta = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nimi = trim($_POST['nimi'] ?? '');
    $hinta = trim($_POST['hinta'] ?? '');
    $hinta = str_replace(',', '.', $hinta); // Muutetaan pilkku pisteeksi 12,50 => 12.50

    $virhe = tarkistaTuote($nimi, $hinta);

    if ($virhe === '') {
        $tuotteet = lueTuotteet();
        $tuotteet[] = ['nimi' => $nimi, 'hinta' => $hinta];
        tallennaTuotteet($tuotteet);

        header('Location: tuotteet.php');
        exit;
    }
}
?>


<h1>Lisää tuote</h1>
<?php if ($virhe !== '') { ?>
    <p><strong> <?= e($virhe) ?> </strong></p>

<?php } ?>

<form method="post">
    <p><label>Nimi: <input type="text" name="nimi" value="<?= e($nimi) ?>"></label></p>
    <p><label>Hinta: <input type="text" name="hinta" value="<?= e($hinta) ?>"></label></p>
    <button>Tallenna</button>
</form>

<p><a href="tuotteet.php">Takaisin tuotelistaan</a></p>
<?php



