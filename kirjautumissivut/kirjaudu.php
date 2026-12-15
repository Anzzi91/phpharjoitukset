<?php

session_start();

require 'inc/kayttajat.php';

$virhe = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tunnus = trim($_POST['tunnus'] ?? '');
    $salasana = $_POST['salasana'] ?? '';

    if(tarkistaKirjautuminen($tunnus, $salasana)){
        session_regenerate_id(true);
        $_SESSION['kayttaja'] = $tunnus;

        header('Location: admin.php');
        exit;
    }
}     
elseif($virhe !== '') {
$virhe = 'Väärä käyttäjätunnus tai salasana.';

}

?>

<h1>Kirjaudu sisään</h1>

<?php if ($virhe !== '') { ?>
    <p> <strong><?= htmlspecialchars($virhe) ?></strong> </p>
<?php } ?>
 
<form method="post">
    <p><label>Käyttäjätunnus: <input type="text" name="tunnus"></label></p>
    <p><label>Salasana: <input type="password" name="salasana"></label></p>
    <button>Kirjaudu</button>
</form>