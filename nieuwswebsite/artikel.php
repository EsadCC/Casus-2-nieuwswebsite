<?php
require 'db.php';

$id = $_GET['id'];

// Haal artikel op
$stmt = $pdo->prepare("SELECT * FROM artikelen WHERE id = ?");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

// Leesteller ophogen
$pdo->prepare("UPDATE artikelen SET leescount = leescount + 1 WHERE id = ?")->execute([$id]);

// Tip-een-vriend opslaan
$tip_ok = false;
if (isset($_POST['tip'])) {
    $pdo->prepare("INSERT INTO tips (artikel_id, naam_van, email_naar, bericht) VALUES (?,?,?,?)")
        ->execute([$id, $_POST['naam_van'], $_POST['email_naar'], $_POST['bericht']]);
    $tip_ok = true;
}

// Reactie opslaan (extra functie)
$reactie_ok = false;
if (isset($_POST['reactie'])) {
    $pdo->prepare("INSERT INTO reacties (artikel_id, naam, reactie) VALUES (?,?,?)")
        ->execute([$id, $_POST['naam'], $_POST['reactie']]);
    $reactie_ok = true;
}

// Haal reacties op
$stmt = $pdo->prepare("SELECT * FROM reacties WHERE artikel_id = ? ORDER BY datum DESC");
$stmt->execute([$id]);
$reacties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title><?= $artikel['titel'] ?></title>
</head>
<body>

<a href="index.php">← Terug</a>

<h1><?= $artikel['titel'] ?></h1>
<p>Gelezen: <?= $artikel['leescount'] + 1 ?>x | Datum: <?= date('d-m-Y', strtotime($artikel['datum'])) ?></p>
<p><?= nl2br($artikel['inhoud']) ?></p>

<hr>
<h2>Tip een vriend</h2>
<?php if ($tip_ok): ?>
    <p>Tip verstuurd!</p>
<?php else: ?>
    <form method="POST">
        Jouw naam:    <input type="text"  name="naam_van"><br>
        Email vriend: <input type="email" name="email_naar"><br>
        Bericht:      <textarea name="bericht"></textarea><br>
        <input type="submit" name="tip" value="Verstuur tip">
    </form>
<?php endif; ?>

<hr>
<h2>Reacties (extra functie)</h2>
<?php if ($reactie_ok): ?>
    <p>Reactie geplaatst!</p>
<?php endif; ?>
<form method="POST">
    Naam:    <input type="text" name="naam"><br>
    Reactie: <textarea name="reactie"></textarea><br>
    <input type="submit" name="reactie" value="Plaats reactie">
</form>

<?php foreach ($reacties as $r): ?>
    <p><strong><?= $r['naam'] ?></strong> - <?= date('d-m-Y', strtotime($r['datum'])) ?><br>
    <?= nl2br($r['reactie']) ?></p>
<?php endforeach; ?>

</body>
</html>
