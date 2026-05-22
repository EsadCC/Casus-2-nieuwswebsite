<?php
session_start();

if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Haal het artikel op via id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM   artikelen
    WHERE  id = ?
");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) {
    die("Niet gevonden. <a href='index.php'>Terug</a>");
}

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titel        = trim($_POST['titel']         ?? '');
    $inhoud       = trim($_POST['inhoud']        ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if ($titel === '' || $inhoud === '' || $categorie_id === 0) {
        $fout = 'Vul alle velden in.';
    } else {
        $pdo->prepare("
            UPDATE artikelen
            SET    titel        = ?,
                   inhoud       = ?,
                   categorie_id = ?
            WHERE  id = ?
        ")->execute([$titel, $inhoud, $categorie_id, $id]);

        header("Location: index.php?bericht=opgeslagen");
        exit;
    }

    // Bij een fout: gebruik de ingevoerde waarden
    $artikel['titel']        = $_POST['titel'];
    $artikel['inhoud']       = $_POST['inhoud'];
    $artikel['categorie_id'] = $_POST['categorie_id'];
}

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
    <title>Artikel bewerken</title>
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

<h1>Artikel bewerken (ID: <?= $id ?>)</h1>
<p><a href="index.php">← Terug</a></p>

<?php if ($fout): ?>
    <p style="color: red;"><?= htmlspecialchars($fout) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Titel</label>
    <input type="text"
           name="titel"
           value="<?= htmlspecialchars($artikel['titel']) ?>"
           required>

    <label>Categorie</label>
    <select name="categorie_id" required>
        <?php foreach ($categorieen as $cat): ?>
            <option value="<?= $cat['id'] ?>"
                <?= $cat['id'] == $artikel['categorie_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['naam']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Inhoud</label>
    <textarea name="inhoud" required><?= htmlspecialchars($artikel['inhoud']) ?></textarea>

    <input type="submit" value="Opslaan">
</form>

</body>
</html>
