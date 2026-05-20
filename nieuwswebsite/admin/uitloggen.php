<?php
// ============================================
// admin/uitloggen.php - Sessie beëindigen
// ============================================

session_start();
session_destroy();
header("Location: login.php");
exit;
