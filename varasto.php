<?php

$tiedosto =__DIR__ . '/data/tuotteet.csv';

function lueTuotteet() {
    global $tiedosto;

    $tuotteet = [];
    $rivit = file($tiedosto, FILE_IGNORE_NEW_LINES);

    foreach ($rivit as $rivi) 
        {
        $osat = explode(';', $rivi);
        $tuotteet[] = ['nimi' => $osat[0], 'hinta' => $osat[1]];
        }
        return $tuotteet;
}

function tallennaTuotteet($tuotteet) {
    global $tiedosto;
    $teksti = '';
    foreach ($tuotteet as $tuote) {
        $teksti .= $tuote['nimi'] . ';' . $tuote['hinta'] . "\n";
        }
        file_put_contents($tiedosto, $teksti);
    
    }

    function tarkistaTuote($nimi, $hinta)
     {
        if ($nimi === '') 
            {
            return 'Ei lyöytynyt. Kirjoita nimi uudelleen.';

            }
        if(str_contains($nimi, ';')) 
            {
            return 'Nimi ei saa sisältää puolipistettä.';
            }
        if (!is_numeric($hinta) || $hinta < 0) 
            {
            return 'Soo-Soo! Hinta pitää kirjoittaa numeroina, desimaalimerkkinä piste. Esim 12.50';
            }
           
            return '';
    }
