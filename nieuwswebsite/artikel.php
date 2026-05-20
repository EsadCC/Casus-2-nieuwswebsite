<?php
// ============================================
// artikel.php - Volledig artikel weergeven
// - Verhoogt leesteller bij elk bezoek
// - Tip-een-vriend formulier
// - Reageren (extra functie)
// ============================================

require 'db.php';

// Controleer of er een geldig id meegegeven is
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// Haal artikel op (inclusief categorienaam)
$stmt = $pdo->prepare("
    SELECT a.*, c.naam AS categorie_naam
    FROM artikelen a
    JOIN categorieen c ON a.categorie_id = c.id
    WHERE a.id = ?
");
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) {
    die("<p>Artikel niet gevonden. <a href='index.php'>Terug naar home</a></p>");
}

// === Leesteller verhogen ===
$pdo->prepare("UPDATE artikelen SET leescount = leescount + 1 WHERE id = ?")
    ->execute([$id]);
$artikel['leescount']++; // ook in de weergave bijwerken

// ============================================
// Verwerk Tip-een-vriend formulier
// ============================================
$tip_bericht = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actie']) && $_POST['actie'] === 'tip') {
    $naam_van   = trim($_POST['naam_van']   ?? '');
    $email_naar = trim($_POST['email_naar'] ?? '');
    $bericht    = trim($_POST['bericht']    ?? '');

    if ($naam_van === '' || $email_naar === '') {
        $tip_bericht = '<p class="fout">⚠️ Vul je naam en het e-mailadres in.</p>';
    } elseif (!filter_var($email_naar, FILTER_VALIDATE_EMAIL)) {
        $tip_bericht = '<p class="fout">⚠️ Dat e-mailadres ziet er niet geldig uit.</p>';
    } else {
        // Sla tip op in database
        $stmt = $pdo->prepare("INSERT INTO tips (artikel_id, naam_van, email_naar, bericht) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $naam_van, $email_naar, $bericht]);

        // In een echte app zou je hier mail() gebruiken.
        // Voor de schoolopdracht slaan we de tip alleen op in de database.
        $tip_bericht = '<p class="succes">✅ Je tip is verstuurd naar ' . htmlspecialchars($email_naar) . '!</p>';
    }
}

// ============================================
// Verwerk Reageren formulier (extra functie)
// ============================================
$reactie_bericht = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actie']) && $_POST['actie'] === 'reactie') {
    $naam    = trim($_POST['naam']    ?? '');
    $reactie = trim($_POST['reactie'] ?? '');

    if ($naam === '' || $reactie === '') {
        $reactie_bericht = '<p class="fout">⚠️ Vul je naam en reactie in.</p>';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reacties (artikel_id, naam, reactie) VALUES (?, ?, ?)");
        $stmt->execute([$id, $naam, $reactie]);
        $reactie_bericht = '<p class="succes">✅ Je reactie is geplaatst!</p>';
    }
}

// Haal alle reacties op voor dit artikel
$reacties = $pdo->prepare("SELECT * FROM reacties WHERE artikel_id = ? ORDER BY datum DESC");
$reacties->execute([$id]);
$reacties = $reacties->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($artikel['titel']) ?> – NieuwsSite</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }

        header {
            background: #c0392b;
            color: white;
            padding: 14px 30px;
        }
        header a { color: white; text-decoration: none; font-size: 1.2rem; font-weight: bold; }

        .container { max-width: 820px; margin: 30px auto; padding: 0 20px; }

        /* === BREADCRUMB === */
        .breadcrumb { font-size: 0.85rem; margin-bottom: 16px; color: #888; }
        .breadcrumb a { color: #c0392b; text-decoration: none; }

        /* === ARTIKEL === */
        .artikel {
            background: white;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 28px;
            margin-bottom: 24px;
        }
        .artikel-meta {
            font-size: 0.8rem;
            color: #999;
            margin-bottom: 14px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        .badge {
            background: #c0392b;
            color: white;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
        }
        .artikel h1 { font-size: 1.5rem; margin-bottom: 10px; }
        .artikel-inhoud { line-height: 1.8; font-size: 0.95rem; }

        /* === BLOK (tip/reactie) === */
        .blok {
            background: white;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 22px;
            margin-bottom: 24px;
        }
        .blok h2 { font-size: 1.05rem; margin-bottom: 14px; border-bottom: 2px solid #c0392b; padding-bottom: 8px; }

        /* === FORMULIER === */
        .form-rij { margin-bottom: 12px; }
        .form-rij label { display: block; font-size: 0.85rem; font-weight: bold; margin-bottom: 4px; }
        .form-rij input,
        .form-rij textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            font-family: inherit;
        }
        .form-rij textarea { height: 80px; resize: vertical; }
        .btn {
            background: #c0392b;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn:hover { background: #922b21; }

        /* === BERICHTEN === */
        .succes { color: green;  background: #eafaea; padding: 8px 12px; border-radius: 4px; margin-bottom: 12px; }
        .fout   { color: #c0392b; background: #fdecea; padding: 8px 12px; border-radius: 4px; margin-bottom: 12px; }

        /* === REACTIES === */
        .reactie-item {
            border-top: 1px solid #eee;
            padding: 12px 0;
        }
        .reactie-item:first-child { border-top: none; }
        .reactie-naam  { font-weight: bold; font-size: 0.85rem; }
        .reactie-datum { font-size: 0.75rem; color: #aaa; margin-left: 8px; }
        .reactie-tekst { margin-top: 4px; font-size: 0.9rem; }

        .terug-link { display: inline-block; margin-bottom: 20px; color: #c0392b; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<header>
    <a href="index.php">📰 NieuwsSite</a>
</header>

<div class="container">

    <div class="breadcrumb">
        <a href="index.php">Home</a> &rsaquo;
        <a href="index.php?categorie=<?= $artikel['categorie_id'] ?>"><?= htmlspecialchars($artikel['categorie_naam']) ?></a> &rsaquo;
        <?= htmlspecialchars(mb_substr($artikel['titel'], 0, 50)) ?>
    </div>

    <!-- ARTIKEL -->
    <div class="artikel">
        <div class="artikel-meta">
            <span class="badge"><?= htmlspecialchars($artikel['categorie_naam']) ?></span>
            <span>📅 <?= date('d-m-Y H:i', strtotime($artikel['datum'])) ?></span>
            <span>👁️ <?= $artikel['leescount'] ?> keer gelezen</span>
        </div>
        <h1><?= htmlspecialchars($artikel['titel']) ?></h1>
        <br>
        <div class="artikel-inhoud">
            <?= nl2br(htmlspecialchars($artikel['inhoud'])) ?>
        </div>
    </div>

    <!-- TIP-EEN-VRIEND -->
    <div class="blok">
        <h2>📧 Tip een vriend</h2>
        <?= $tip_bericht ?>
        <form method="POST">
            <input type="hidden" name="actie" value="tip">
            <div class="form-rij">
                <label>Jouw naam</label>
                <input type="text" name="naam_van" placeholder="Bijv. Jan de Vries" required>
            </div>
            <div class="form-rij">
                <label>E-mailadres van je vriend</label>
                <input type="email" name="email_naar" placeholder="vriend@voorbeeld.nl" required>
            </div>
            <div class="form-rij">
                <label>Optioneel bericht</label>
                <textarea name="bericht" placeholder="Hey, dit artikel leek me interessant voor jou..."></textarea>
            </div>
            <button type="submit" class="btn">✉️ Tip versturen</button>
        </form>
    </div>

    <!-- REACTIES (EXTRA FUNCTIE) -->
    <div class="blok">
        <h2>💬 Reacties (<?= count($reacties) ?>)</h2>
        <?= $reactie_bericht ?>

        <!-- Reactieformulier -->
        <form method="POST" style="margin-bottom: 20px;">
            <input type="hidden" name="actie" value="reactie">
            <div class="form-rij">
                <label>Jouw naam</label>
                <input type="text" name="naam" placeholder="Jouw naam" required>
            </div>
            <div class="form-rij">
                <label>Jouw reactie</label>
                <textarea name="reactie" placeholder="Schrijf hier je reactie..." required></textarea>
            </div>
            <button type="submit" class="btn">💬 Reactie plaatsen</button>
        </form>

        <!-- Bestaande reacties -->
        <?php if (empty($reacties)): ?>
            <p style="color:#aaa; font-size:0.9rem;">Nog geen reacties. Wees de eerste!</p>
        <?php else: ?>
            <?php foreach ($reacties as $r): ?>
                <div class="reactie-item">
                    <span class="reactie-naam"><?= htmlspecialchars($r['naam']) ?></span>
                    <span class="reactie-datum"><?= date('d-m-Y H:i', strtotime($r['datum'])) ?></span>
                    <div class="reactie-tekst"><?= nl2br(htmlspecialchars($r['reactie'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <a href="index.php" class="terug-link">← Terug naar overzicht</a>

</div>
</body>
</html>
