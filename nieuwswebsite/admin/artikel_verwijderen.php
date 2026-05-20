<?php
// ============================================
// admin/artikel_verwijderen.php
// Verwijdert een artikel uit de database
// ============================================

session_start();
if (empty($_SESSION['admin'])) { header("Location: login.php"); exit; }

require '../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Verwijder het artikel (reacties en tips worden automatisch verwijderd
    // dankzij ON DELETE CASCADE in de database)
    $stmt = $pdo->prepare("DELETE FROM artikelen WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?bericht=verwijderd");
exit;
