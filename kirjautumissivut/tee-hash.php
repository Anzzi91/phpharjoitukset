<?php 

$salasana = $_GET['salasana'] ?? '';
?>

<h1>Salasanan tiiviste</h1>

<form method="get">
    <label>Salasana: <input type="text" name="salasana" value="<?= htmlspecialchars($salasana) ?>"> </label>
    <button>Laske hash</button>
</form>

<?php if ($salasana !== '') { ?>
    <p>sha256-tiiviste:</p>
    <pre><?= hash('sha256', $salasana) ?></pre>
    
    <?php } ?>



