<?php
session_start();
if(!isset($_SESSION['admin'])) die("Geen toegang");
include '../db.php';

$pdo->prepare("DELETE FROM artikelen WHERE id=?")->execute([$_GET['id']]);
header("Location: index.php");
