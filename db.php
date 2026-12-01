<?php
/**
 * Database access (PDO, MySQL).
 * db() returns a shared PDO connection, or null if MySQL is not available, so the site
 * still works in guest mode before the database has been imported.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): ?PDO
{
    static $pdo = null;
    static $failed = false;
    if ($pdo !== null || $failed) {
        return $pdo;
    }
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Physics Lab DB connection failed: ' . $e->getMessage());
        $failed = true;
        $pdo = null;
    }
    return $pdo;
}

function db_available(): bool
{
    return db() !== null;
}

/** Look up the numeric id of an experiment from its slug. */
function experiment_id(string $slug): ?int
{
    $pdo = db();
    if (!$pdo) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id FROM experiments WHERE slug = ?');
    $stmt->execute([$slug]);
    $id = $stmt->fetchColumn();
    return $id === false ? null : (int) $id;
}
