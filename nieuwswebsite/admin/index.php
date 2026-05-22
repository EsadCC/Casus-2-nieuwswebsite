<?php
session_start();
if (!$_SESSION['admin']) { header("Location: login.php"); exit; }

require '../db.php';

$artikelen = $pdo->query("SELECT * FROM artikelen ORDER BY datum DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beheer</title>
</head>
<body>

<h1>Beheerpaneel</h1>
<a href="../index.php">← Naar website</a> |
<a href="uitloggen.php">Uitloggen</a>

<?php if (isset($_GET['bericht'])): ?>
    <p><?= $_GET['bericht'] ?></p>
<?php endif; ?>

<p><a href="toevoegen.php">+ Nieuw artikel</a></p>

<table border="1" cellpadding="6">
    <tr>
        <th>Titel</th>
        <th>Datum</th>
        <th>Gelezen</th>
        <th>Acties</th>
    </tr>
    <?php foreach ($artikelen as $a): ?>
        <tr>
            <td><?= $a['titel'] ?></td>
            <td><?= date('d-m-Y', strtotime($a['datum'])) ?></td>
            <td><?= $a['leescount'] ?>x</td>
            <td>
                <a href="bewerken.php?id=<?= $a['id'] ?>">Bewerken</a> |
                <a href="verwijderen.php?id=<?= $a['id'] ?>"
                   onclick="return confirm('Zeker weten?')">Verwijderen</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
