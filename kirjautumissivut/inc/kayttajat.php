<?php

$kayttajatiedosto = __DIR__ . '/../data/kayttajat.csv';


function lueKayttajat() {

global $kayttajatiedosto;

$kayttajat = [];
$rivit = file($kayttajatiedosto, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($rivit as $rivi){
        $osat = explode(';', $rivi);
        $kayttajat[$osat[0]] = $osat[1];
     }

    return $kayttajat;
}

function tarkistaKirjautuminen($tunnus, $salasana) {
    $kayttajat = lueKayttajat();

    if (!isset($kayttajat[$tunnus])) {
        return false;

    }
     
    return hash('sha256', $salasana) === $kayttajat[$tunnus];
}

function lisaaKayttaja($tunnus, $salasana) {
    global $kayttajatiedosto;

    $sisalto = file_exists($kayttajatiedosto) ? file_get_contents($kayttajatiedosto) : '';

    if ($sisalto !== '' && substr($sisalto, -1) !== "\n") {
        file_put_contents($kayttajatiedosto, "\n", FILE_APPEND);
    }

    $rivi = $tunnus . ';' . hash('sha256', $salasana) . "\n";
    file_put_contents($kayttajatiedosto, $rivi, FILE_APPEND);
}