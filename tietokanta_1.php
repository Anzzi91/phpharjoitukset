<?php
require 'apu2.php';

$rivit = file('data/tuotteet.csv', FILE_IGNORE_NEW_LINES);
?>

<h1>Tuotteet</h1>
<ul>
<?php
     foreach ($rivit as $rivi)
        {
            $osat = explode(';', $rivi);
            
            ?>

            <li><?= e($osat[0]) ?>: <?= euro($osat[1]) ?></li>
            
            <?php } ?>
</ul>
        