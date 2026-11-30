<?php

$lipunhinta = 8; // tämä on yhden lipun hinta euroina
?>
<style>
.parillinen { background: #f3EBE2; }
td { padding: 6px 16px; }
</style>

<h1>Lippujen hinnat</h1>
<table>
    <?php
        for($kpl = 1; $kpl <= 6; $kpl++){
            $yhteensa = $kpl * $lipunhinta;

            if($kpl % 2 === 0){
                $luokka = 'parillinen';
            }else{
                $luokka = '';
            }
            echo "<tr class=\"$luokka\"> <td>$kpl</td> <td>$yhteensa €</td> </tr>";


        }
        
    ?>
</table>
        