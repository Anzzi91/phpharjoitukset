<?php

require 'inc/suojaus.php';
require 'inc/kayttajat.php';

$virhe = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tunnus = trim($_POST['tunnus'] ?? '');
    $salasana = $_POST['salasana'] ?? '';
    $kayttajat = lueKayttajat();

    if($tunnus === '' || str_contains($tunnus, ';')) {
        $virhe = 'Anna käyttäjätunnus, missä ei ole puolipistettä.';
    
    } elseif (isset($kayttajat[$tunnus])) {
        $virhe = 'Käyttäjätunnus on jo käytössä.';
    } elseif (strlen($salasana) < 8) {
        $virhe = 'Salasana on liian lyhyt,pitää olla vähintään 8 merkkiä.';
    } else {
        lisaaKayttaja($tunnus, $salasana);
        header('Location: admin.php');
        exit;
    }

}
$kayttajat = lueKayttajat();

<?

<h1>Ylläpito</h1>
<p>Olet kirjautunut tunnuksella: <strong><?= htmlspecialchars($_SESSION['kayttaja']) ?> </strong>
< a href="ulos.php">Kirjaudu ulos</a></p>

<h2>Käyttäjät</h2>
<ul>
    <?php foreach ($kayttajat as $tunnus => $tiiviste) { ?>
    
    <li><?= htmlspecialchars($tunnus) ?> </li>
<?php } ?>
</ul>

<h2>Lisää käyttäjä </h2>

<?php if ($virhe !== '') { ?>
    <p> <strong><?= htmlspecialchars($virhe) ?> </strong> </p>


<?php } ?>

<form method="post">
    <p><label>Käyttäjätunnus: <input type="text" name="tunnus"></label></p>
    <p><label>Salasana: <input type="password" name="salasana"></label></p>
    <button>Lisää</button>
</form>
    
