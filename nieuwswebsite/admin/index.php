<?php
// ============================================
// admin/index.php - Beheerpaneel overzicht
// Toont alle artikelen + beheeropties
// ============================================

session_start();

// Controleer of beheerder is ingelogd
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Haal alle artikelen op (nieuwste eerst)
$artikelen = $pdo->query("
    SELECT a.*, c.naam AS categorie_naam
    FROM artikelen a
    JOIN categorieen c ON a.categorie_id = c.id
    ORDER BY a.datum DESC
")->fetchAll();

// Succesbericht na actie
$bericht = $_GET['bericht'] ?? '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beheer - NieuwsSite</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }

        header {
            background: #333;
            color: white;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 1.2rem; }
        header a { color: #ddd; text-decoration: none; font-size: 0.85rem; }
        header a:hover { color: white; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

        /* === KNOPPEN === */
        .acties { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
        .btn { display: inline-block; padding: 9px 18px; border-radius: 4px; text-decoration: none; font-size: 0.9rem; cursor: pointer; border: none; }
        .btn-groen  { background: #27ae60; color: white; }
        .btn-blauw  { background: #2980b9; color: white; }
        .btn-rood   { background: #c0392b; color: white; }
        .btn:hover  { opacity: 0.85; }

        /* === TABEL === */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th { background: #333; color: white; padding: 12px 14px; text-align: left; font-size: 0.85rem; }
        td { padding: 11px 14px; border-bottom: 1px solid #eee; font-size: 0.88rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .acties-cel { display: flex; gap: 6px; }

        /* === BERICHT === */
        .succes { background: #eafaea; color: green; padding: 10px 16px; border-radius: 4px; margin-bottom: 16px; }

        /* === TIPS TELLER === */
        .badge-grijs { background: #eee; color: #555; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; }
    </style>
</head>
<body>

<header>
    <h1>⚙️ Beheerpaneel - NieuwsSite</h1>
    <div>
        <a href="../index.php">← Naar website</a>
        &nbsp;|&nbsp;
        <a href="uitloggen.php">Uitloggen</a>
    </div>
</header>

<div class="container">

    <?php if ($bericht === 'verwijderd'): ?>
        <p class="succes">✅ Artikel is verwijderd.</p>
    <?php elseif ($bericht === 'opgeslagen'): ?>
        <p class="succes">✅ Artikel is opgeslagen.</p>
    <?php endif; ?>

    <div class="acties">
        <a href="artikel_toevoegen.php" class="btn btn-groen">➕ Nieuw artikel</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Titel</th>
                <th>Categorie</th>
                <th>Datum</th>
                <th>👁️ Gelezen</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($artikelen)): ?>
                <tr><td colspan="6" style="text-align:center; color:#aaa;">Geen artikelen gevonden.</td></tr>
            <?php else: ?>
                <?php foreach ($artikelen as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td><?= htmlspecialchars(mb_substr($a['titel'], 0, 60)) ?></td>
                        <td><span class="badge-grijs"><?= htmlspecialchars($a['categorie_naam']) ?></span></td>
                        <td><?= date('d-m-Y', strtotime($a['datum'])) ?></td>
                        <td><?= $a['leescount'] ?>x</td>
                        <td>
                            <div class="acties-cel">
                                <a href="../artikel.php?id=<?= $a['id'] ?>" class="btn btn-blauw" target="_blank">👁 Bekijk</a>
                                <a href="artikel_bewerken.php?id=<?= $a['id'] ?>" class="btn btn-groen">✏️ Bewerk</a>
                                <a href="artikel_verwijderen.php?id=<?= $a['id'] ?>"
                                   class="btn btn-rood"
                                   onclick="return confirm('Weet je zeker dat je dit artikel wil verwijderen?')">🗑 Verwijder</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</div>
</body>
</html>
