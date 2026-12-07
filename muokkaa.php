<?php

require 'apu2.php';
require 'varasto.php';

$tuotteet = lueTuotteet();


$nro = (int) ($_GET['nro'] ?? -1);

if (!isset($tuotteet[$nro])){
    echo '<p>Tuotetta ei löytynyt.</p><p><a href="tuotteet.php">Takaisin tuotelistaan</a></p>';
    exit;
}

$virhe = '';
$nimi = $tuotteet[$nro]['nimi'];
$hinta = $tuotteet[$nro]['hinta'];

if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $nimi = trim($_POST['nimi'] ?? '');
        $hinta = trim($_POST['hinta'] ?? '');
        $hinta = str_replace(',', '.', $hinta); // Muutetaan pilkku pisteeksi 12,50 => 12.50

        $virhe = tarkistaTuote($nimi, $hinta);

        if ($virhe === '') {
            $tuotteet[$nro] = ['nimi' => $nimi, 'hinta' => $hinta];
            tallennaTuotteet($tuotteet);

            header('Location: tuotteet.php');
            exit;
        }
    }
    ?>

<h1>Muokkaa tuotetta</h1>

<?php if ($virhe !== '') { ?>
    <p><strong> <?= e($virhe) ?> </strong></p>
<?php } ?>

<form method="post">
    <p><label>Nimi: <input type="text" name="nimi" value="<?= e($nimi) ?>"></label></p>
    <p><label>Hinta: <input type="text" name="hinta" value="<?= e($hinta) ?>"></label></p>
    <button>Tallenna muutokset</button>
</form>
