<?php
require 'db.php';

$categorie_id = $_GET['categorie'] ?? 0;

// Haal categorieën op voor de filterlinks
$categorieen = $pdo->query("SELECT * FROM categorieen")->fetchAll();

// Haal artikelen op, gefilterd als er een categorie gekozen is
if ($categorie_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM artikelen WHERE categorie_id = ? ORDER BY datum DESC");
    $stmt->execute([$categorie_id]);
} else {
    $stmt = $pdo->query("SELECT * FROM artikelen ORDER BY datum DESC");
}
$artikelen = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>NieuwsSite</title>
</head>
<body>

<h1>NieuwsSite</h1>
<a href="admin/index.php">Beheer</a>

<h2>Filter op categorie</h2>
<a href="index.php">Alle</a> |
<?php foreach ($categorieen as $cat): ?>
    <a href="index.php?categorie=<?= $cat['id'] ?>"><?= $cat['naam'] ?></a> |
<?php endforeach; ?>

<h2>Artikelen</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>Titel</th>
        <th>Datum</th>
        <th>Gelezen</th>
    </tr>
    <?php foreach ($artikelen as $artikel): ?>
        <tr>
            <td><a href="artikel.php?id=<?= $artikel['id'] ?>"><?= $artikel['titel'] ?></a></td>
            <td><?= date('d-m-Y', strtotime($artikel['datum'])) ?></td>
            <td><?= $artikel['leescount'] ?>x</td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
