<?php
// =============================================================
// config.php — Conexiune MySQL + configurare globală
// Lucrarea de laborator Nr. 5 — PHP + MySQL
// =============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'lumea_cartilor');
define('DB_USER', 'root');       // utilizatorul XAMPP implicit
define('DB_PASS', '');           // parola XAMPP implicit (goală)
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Lumea Cărților');
define('SITE_TAGLINE', 'Cunoaștere · Imaginație · Cultură');
define('ADMIN_PATH', 'admin/');

/**
 * Returnează o conexiune PDO la baza de date.
 * Folosește un singleton simplu pentru a nu deschide conexiuni multiple.
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('<p style="font-family:monospace;color:red;padding:20px">
                 Eroare conexiune DB: ' . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}

// Pornire sesiune (necesară pentru admin login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
