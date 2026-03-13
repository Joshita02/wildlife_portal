<?php
// logout.php — Public site logout (handles both admin logout from front)
require_once 'config/db.php';
startSession();
session_destroy();
header('Location: /wildlife_website/login.php');
exit;
