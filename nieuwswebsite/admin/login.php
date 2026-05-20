<?php
// ============================================
// admin/login.php - Beheerderslogin
// Gebruikersnaam: admin
// Wachtwoord:     admin123
// ============================================

session_start();

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gebruikersnaam = $_POST['gebruikersnaam'] ?? '';
    $wachtwoord     = $_POST['wachtwoord']     ?? '';

    // Simpele hardcoded login voor de schoolopdracht
    if ($gebruikersnaam === 'admin' && $wachtwoord === 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $fout = 'Gebruikersnaam of wachtwoord is onjuist.';
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beheer - Inloggen</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-box { background: white; padding: 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.15); width: 320px; }
        .login-box h1 { text-align: center; margin-bottom: 24px; color: #c0392b; font-size: 1.3rem; }
        label { display: block; font-size: 0.85rem; font-weight: bold; margin-bottom: 4px; }
        input[type=text], input[type=password] { width: 100%; padding: 9px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9rem; margin-bottom: 14px; }
        button { width: 100%; padding: 10px; background: #c0392b; color: white; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #922b21; }
        .fout { color: #c0392b; background: #fdecea; padding: 8px; border-radius: 4px; margin-bottom: 14px; font-size: 0.85rem; }
        .terug { display: block; text-align: center; margin-top: 12px; color: #c0392b; font-size: 0.85rem; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>🔐 Beheerder inloggen</h1>
        <?php if ($fout): ?>
            <p class="fout">⚠️ <?= htmlspecialchars($fout) ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Gebruikersnaam</label>
            <input type="text" name="gebruikersnaam" placeholder="admin" required>
            <label>Wachtwoord</label>
            <input type="password" name="wachtwoord" placeholder="••••••••" required>
            <button type="submit">Inloggen</button>
        </form>
        <a href="../index.php" class="terug">← Terug naar website</a>
    </div>
</body>
</html>
