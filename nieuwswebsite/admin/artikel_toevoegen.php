<?php
session_start();

if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titel        = trim($_POST['titel']         ?? '');
    $inhoud       = trim($_POST['inhoud']        ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if ($titel === '' || $inhoud === '' || $categorie_id === 0) {
        $fout = 'Vul alle velden in.';
    } else {
        $pdo->prepare("
            INSERT INTO artikelen (titel, inhoud, categorie_id)
            VALUES                (?,     ?,      ?)
        ")->execute([$titel, $inhoud, $categorie_id]);

        header("Location: index.php?bericht=opgeslagen");
        exit;
    }
}

// Haal categorieën op voor het dropdown-menu
$categorieen = $pdo->query("
    SELECT *
    FROM   categorieen
    ORDER  BY naam
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Artikel toevoegen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        input,
        select,
        textarea {
            display: block;
            margin-bottom: 10px;
            padding: 6px;
            width: 400px;
        }

        textarea {
            height: 200px;
        }

        input[type=submit] {
            width: auto;
            background: #c0392b;
            color: white;
            border: none;
            cursor: pointer;
            padding: 8px 16px;
        }

        a {
            color: #c0392b;
        }
    </style>
</head>
<body>

<h1>Nieuw artikel toevoegen</h1>
<p><a href="index.php">← Terug</a></p>

<?php if ($fout): ?>
    <p style="color: red;"><?= htmlspecialchars($fout) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Titel</label>
    <input type="text"
           name="titel"
           value="<?= htmlspecialchars($_POST['titel'] ?? '') ?>"
           required>

    <label>Categorie</label>
    <select name="categorie_id" required>
        <option value="">-- Kies een categorie --</option>
        <?php foreach ($categorieen as $cat): ?>
            <option value="<?= $cat['id'] ?>">
                <?= htmlspecialchars($cat['naam']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Inhoud</label>
    <textarea name="inhoud" required><?= htmlspecialchars($_POST['inhoud'] ?? '') ?></textarea>

    <input type="submit" value="Opslaan">
</form>

</body>
</html>
