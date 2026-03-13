<?php
// admin/logout.php — Admin logout
require_once '../config/db.php';
startSession();
session_destroy();
header('Location: /wildlife_website/login.php');
exit;
