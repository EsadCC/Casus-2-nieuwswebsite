<?php
session_start();

if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Reacties en tips worden automatisch verwijderd via ON DELETE CASCADE
    $pdo->prepare("
        DELETE FROM artikelen
        WHERE  id = ?
    ")->execute([$id]);
}

header("Location: index.php?bericht=verwijderd");
exit;
