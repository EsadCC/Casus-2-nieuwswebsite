<?php
session_start();
if(!isset($_SESSION['admin'])) die("Geen toegang");
include '../db.php';

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $pdo->prepare("UPDATE artikelen SET titel=?, inhoud=? WHERE id=?")
        ->execute([$_POST['titel'], $_POST['inhoud'], $id]);
    echo "Bijgewerkt!";
}

$stmt = $pdo->prepare("SELECT * FROM artikelen WHERE id=?");
$stmt->execute([$id]);
$nieuws = $stmt->fetch();
?>
<h1>Nieuws bewerken</h1>
<form method="POST">
    <input type="text" name="titel" value="<?= $nieuws['titel'] ?>"><br><br>
    <textarea name="inhoud"><?= $nieuws['inhoud'] ?></textarea><br><br>
    <button type="submit" name="update">Opslaan</button>
</form>
