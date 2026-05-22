<?php
session_start();
if(!isset($_SESSION['admin'])) die("Geen toegang");
include '../db.php';

if(isset($_POST['submit'])) {
    $pdo->prepare("INSERT INTO artikelen (titel, inhoud, categorie_id) VALUES (?,?,?)")
        ->execute([$_POST['titel'], $_POST['inhoud'], $_POST['categorie']]);
    echo "Toegevoegd!";
}

$categorieen = $pdo->query("SELECT * FROM categorieen");
?>
<h1>Nieuws toevoegen</h1>
<form method="POST">
    <input type="text" name="titel" placeholder="Titel" required><br><br>
    <textarea name="inhoud" placeholder="Inhoud" required></textarea><br><br>
    <select name="categorie">
        <?php while($cat = $categorieen->fetch()): ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['naam'] ?></option>
        <?php endwhile; ?>
    </select><br><br>
    <button type="submit" name="submit">Toevoegen</button>
</form>
