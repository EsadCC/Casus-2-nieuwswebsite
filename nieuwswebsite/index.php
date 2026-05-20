<?php
require 'db.php';

// Haal alle categorieën op
$categorieen = $pdo->query("SELECT * FROM categorieen ORDER BY naam")->fetchAll();

// Welke categorie is geselecteerd? Standaard: alle
$geselecteerd = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

// Zoekterm (extra functie)
$zoekterm = isset($_GET['zoek']) ? trim($_GET['zoek']) : '';

// Haal artikelen op (gefilterd op categorie en/of zoekterm)
$sql    = "SELECT a.*, c.naam AS categorie_naam
           FROM artikelen a
           JOIN categorieen c ON a.categorie_id = c.id
           WHERE 1=1";
$params = [];

if ($geselecteerd > 0) {
    $sql      .= " AND a.categorie_id = ?";
    $params[]  = $geselecteerd;
}

if ($zoekterm !== '') {
    $sql      .= " AND (a.titel LIKE ? OR a.inhoud LIKE ?)";
    $params[]  = "%$zoekterm%";
    $params[]  = "%$zoekterm%";
}

$sql .= " ORDER BY a.datum DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artikelen = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NieuwsSite</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }

        /* === HEADER === */
        header {
            background: #c0392b;
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        header h1 { font-size: 1.6rem; }
        header a { color: white; text-decoration: none; }

        /* === ZOEKBALK === */
        .zoekbalk form {
            display: flex;
            gap: 6px;
        }
        .zoekbalk input {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            width: 200px;
        }
        .zoekbalk button {
            padding: 6px 12px;
            background: #922b21;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* === NAVIGATIE === */
        nav {
            background: #333;
            padding: 10px 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        nav span { color: #aaa; font-size: 0.85rem; margin-right: 6px; }
        nav a {
            color: #ddd;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        nav a:hover, nav a.actief { background: #c0392b; color: white; }

        /* === LAYOUT === */
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

        /* === ARTIKELKAARTEN === */
        .artikelen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .kaart {
            background: white;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.15s;
        }
        .kaart:hover { transform: translateY(-3px); }
        .kaart-header {
            background: #c0392b;
            color: white;
            padding: 6px 14px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kaart-body { padding: 16px; }
        .kaart-body h2 { font-size: 1rem; margin-bottom: 8px; }
        .kaart-body p  { font-size: 0.88rem; color: #666; line-height: 1.5; }
        .kaart-footer {
            padding: 10px 16px;
            background: #fafafa;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #999;
        }
        .kaart-footer a {
            background: #c0392b;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .kaart-footer a:hover { background: #922b21; }

        /* === LEEG === */
        .geen-resultaten {
            background: white;
            padding: 30px;
            border-radius: 6px;
            text-align: center;
            color: #888;
        }

        /* === ADMIN LINK === */
        .admin-link {
            text-align: right;
            margin-bottom: 14px;
        }
        .admin-link a {
            background: #333;
            color: white;
            padding: 7px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
        }
        .admin-link a:hover { background: #555; }

        footer {
            text-align: center;
            padding: 20px;
            color: #aaa;
            font-size: 0.8rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1><a href="index.php">📰 NieuwsSite</a></h1>
    <div class="zoekbalk">
        <form method="GET" action="index.php">
            <?php if ($geselecteerd > 0): ?>
                <input type="hidden" name="categorie" value="<?= $geselecteerd ?>">
            <?php endif; ?>
            <input type="text" name="zoek" placeholder="Zoek artikelen..."
                   value="<?= htmlspecialchars($zoekterm) ?>">
            <button type="submit">🔍</button>
        </form>
    </div>
</header>

<nav>
    <a href="index.php" class="<?= $geselecteerd === 0 ? 'actief' : '' ?>">Alles</a>
    <?php foreach ($categorieen as $cat): ?>
        <a href="index.php?categorie=<?= $cat['id'] ?>"
           class="<?= $geselecteerd === $cat['id'] ? 'actief' : '' ?>">
            <?= htmlspecialchars($cat['naam']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<div class="container">

    <div class="admin-link">
        <a href="admin/index.php">⚙️ Beheer</a>
    </div>

    <?php if ($zoekterm !== ''): ?>
        <p style="margin-bottom:16px; color:#555;">
            Zoekresultaten voor: <strong>"<?= htmlspecialchars($zoekterm) ?>"</strong>
            — <?= count($artikelen) ?> gevonden
            &nbsp;<a href="index.php" style="color:#c0392b; font-size:0.85rem;">Wis zoekopdracht</a>
        </p>
    <?php endif; ?>

    <?php if (empty($artikelen)): ?>
        <div class="geen-resultaten">
            <p>Geen artikelen gevonden.</p>
        </div>
    <?php else: ?>
        <div class="artikelen-grid">
            <?php foreach ($artikelen as $artikel): ?>
                <div class="kaart">
                    <div class="kaart-header"><?= htmlspecialchars($artikel['categorie_naam']) ?></div>
                    <div class="kaart-body">
                        <h2><?= htmlspecialchars($artikel['titel']) ?></h2>
                        <p><?= htmlspecialchars(mb_substr($artikel['inhoud'], 0, 120)) ?>...</p>
                    </div>
                    <div class="kaart-footer">
                        <span>
                            📅 <?= date('d-m-Y', strtotime($artikel['datum'])) ?>
                            &nbsp;|&nbsp; 👁️ <?= $artikel['leescount'] ?>x gelezen
                        </span>
                        <a href="artikel.php?id=<?= $artikel['id'] ?>">Lees meer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
