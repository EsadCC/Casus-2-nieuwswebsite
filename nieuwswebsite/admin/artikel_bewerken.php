<?php
// ============================================
// admin/artikel_bewerken.php
// Formulier om een bestaand artikel te bewerken
// ============================================

session_start();
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

require '../db.php';

// Haal het artikel op via id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM artikelen WHERE id = ?");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) { die("Artikel niet gevonden. <a href='index.php'>Terug</a>"); }

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titel        = trim($_POST['titel']        ?? '');
    $inhoud       = trim($_POST['inhoud']       ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if ($titel === '' || $inhoud === '' || $categorie_id === 0) {
        $fout = 'Vul alle verplichte velden in.';
    } else {
        $stmt = $pdo->prepare("UPDATE artikelen SET titel = ?, inhoud = ?, categorie_id = ? WHERE id = ?");
        $stmt->execute([$titel, $inhoud, $categorie_id, $id]);
        header("Location: index.php?bericht=opgeslagen");
        exit;
    }
    // Bij fout: gebruik de ingevoerde waarden
    $artikel['titel']        = $_POST['titel'];
    $artikel['inhoud']       = $_POST['inhoud'];
    $artikel['categorie_id'] = $_POST['categorie_id'];
}

$categorieen = $pdo->query("SELECT * FROM categorieen ORDER BY naam")->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Artikel bewerken - Beheer</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }
        header { background: #333; color: white; padding: 14px 30px; }
        header a { color: #ddd; text-decoration: none; font-size: 0.85rem; }
        .container { max-width: 700px; margin: 30px auto; padding: 0 20px; }
        .kaart { background: white; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 28px; }
        .kaart h2 { margin-bottom: 20px; font-size: 1.2rem; border-bottom: 2px solid #2980b9; padding-bottom: 10px; }
        .form-rij { margin-bottom: 16px; }
        .form-rij label { display: block; font-size: 0.85rem; font-weight: bold; margin-bottom: 5px; }
        .form-rij input, .form-rij select, .form-rij textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;
            font-size: 0.9rem; font-family: inherit;
        }
        .form-rij textarea { height: 250px; resize: vertical; }
        .fout { color: #c0392b; background: #fdecea; padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        .knoppen { display: flex; gap: 10px; }
        .btn { padding: 10px 22px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.9rem; text-decoration: none; }
        .btn-blauw { background: #2980b9; color: white; }
        .btn-grijs { background: #aaa; color: white; }
        .btn:hover { opacity: 0.85; }
        .meta { font-size: 0.8rem; color: #aaa; margin-bottom: 20px; }
    </style>
</head>
<body>
<header><a href="index.php">← Terug naar beheerpaneel</a></header>
<div class="container">
    <div class="kaart">
        <h2>✏️ Artikel bewerken (ID: <?= $id ?>)</h2>
        <p class="meta">Aangemaakt op <?= date('d-m-Y H:i', strtotime($artikel['datum'])) ?>
            &nbsp;|&nbsp; <?= $artikel['leescount'] ?>× gelezen</p>
        <?php if ($fout): ?><p class="fout">⚠️ <?= htmlspecialchars($fout) ?></p><?php endif; ?>
        <form method="POST">
            <div class="form-rij">
                <label>Titel *</label>
                <input type="text" name="titel" value="<?= htmlspecialchars($artikel['titel']) ?>" required>
            </div>
            <div class="form-rij">
                <label>Categorie *</label>
                <select name="categorie_id" required>
                    <option value="">-- Kies een categorie --</option>
                    <?php foreach ($categorieen as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= $cat['id'] == $artikel['categorie_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['naam']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-rij">
                <label>Inhoud *</label>
                <textarea name="inhoud" required><?= htmlspecialchars($artikel['inhoud']) ?></textarea>
            </div>
            <div class="knoppen">
                <button type="submit" class="btn btn-blauw">💾 Wijzigingen opslaan</button>
                <a href="index.php" class="btn btn-grijs">Annuleren</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
