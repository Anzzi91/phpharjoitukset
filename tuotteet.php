<?php

require 'apu2.php';
require 'varasto.php';

$tuotteet = lueTuotteet();
?>

<h1>Tuotteet</h1>
<p><a href="lisaa.php">Lisää tuote</a></p>

<table border="1" cellpadding="6">
    <tr><th>Tuote</th><th>Hinta</th><th>Toiminnot</th></tr>

<?php 
foreach ($tuotteet as $nro => $tuote) {
    ?>
    <tr>
        <td><?= e($tuote['nimi']) ?></td>
        <td><?= euro($tuote['hinta']) ?></td>
        <td>
            <a href="muokkaa.php?nro=<?= $nro ?>">Muokkaa</a>
            <form method="post" action="poista.php" style="display:inline">
                <input type="hidden" name="nro" value="<?= $nro ?>">
                <button>Poista</button>
            </form>
        </td>
    </tr>
<?php } ?>
 </table>

 <p>Tuotteita yhteensä: <?= count($tuotteet) ?></p>


