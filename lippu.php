<?php

$ika = $_GET['ika'] ?? '';
$virhe = '';
$tulos = '';

if(isset($_GET['ika'])){
    $ika = trim($ika);
    if($ika === ''|| $ika < 0){
        $virhe = 'Kirjoita ikäsi';
    }elseif(!is_numeric($ika)){
        $virhe = 'Iän pitää olla numero';
        }elseif($ika < 18){
            $tulos = 'Lippu maksaa 6€';
        } else {
            $tulos = 'Lippu maksaa 12€';
        }


    }
    ?>

<?php

require 'apu.php';
$otsikko = 'Lippusivu';
require 'head.php';
?>

<h1>Lipun hinta</h1>

<form method="get">
    <label for="ika">Ikäsi:</label>
    <input type= "text" id="ika" name="ika" value=" <?=htmlspecialchars($ika); ?>">
    <button type="submit">Laske lipun hinta</button>
</form>

<?php if ($virhe !== '') { ?>
     <p><strong>Virhe: <?= $virhe ?></strong></p>
<?php } ?>

<?php if ($tulos !== '') { ?>
    
    <p> <?= $tulos ?></p>
<?php } ?>
<?php require 'footer.php'; ?>
