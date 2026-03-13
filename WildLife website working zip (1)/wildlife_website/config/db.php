<?php
// ============================================================
// config/db.php — Database Connection (PDO)
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'wildlife_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log the real error privately — never expose DB details to the browser
            error_log('[WildGuard DB Error] ' . $e->getMessage());
            http_response_code(500);
            die('<div style="font-family:sans-serif;color:#c0392b;padding:2rem;">
                <h2>Database Unavailable</h2>
                <p>The database could not be reached. Please ensure XAMPP MySQL is running and try again.</p>
            </div>');
        }
    }
    return $pdo;
}

// Helper: generate unique report ID like WRP20261842
function generateReportId(PDO $pdo): string {
    do {
        $id = 'WRP' . date('Y') . rand(1000, 9999);
        $stmt = $pdo->prepare("SELECT id FROM wildlife_reports WHERE report_id = ?");
        $stmt->execute([$id]);
    } while ($stmt->fetch());
    return $id;
}

// Helper: sanitize output
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Session start helper (call once)
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Admin auth check
function requireAdmin(): void {
    startSession();
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: /wildlife_website/login.php');
        exit;
    }
}
