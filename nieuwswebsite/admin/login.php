<?php
session_start();

if (isset($_POST['inloggen'])) {
    if ($_POST['gebruikersnaam'] == 'admin' && $_POST['wachtwoord'] == 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $fout = 'Verkeerde gegevens.';
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
</head>
<body>

<h1>Inloggen</h1>
<?php if (isset($fout)): ?>
    <p style="color:red"><?= $fout ?></p>
<?php endif; ?>

<form method="POST">
    Gebruikersnaam: <input type="text"     name="gebruikersnaam"><br>
    Wachtwoord:     <input type="password" name="wachtwoord"><br>
    <input type="submit" name="inloggen" value="Inloggen">
</form>

<a href="../index.php">← Terug naar website</a>

</body>
</html>
