<?php
// Shows a readable setup message instead of a blank HTTP 500. Remove the detail line once the site works.
function db_fail(string $detail): never {
    http_response_code(500);
    error_log('GABAY database error: ' . $detail);
    echo '<!doctype html><meta charset="utf-8"><title>Setup needed</title><body style="font-family:sans-serif;max-width:640px;margin:3rem auto;padding:0 1rem">'
       . '<h1>GABAY cannot reach its database</h1><p>' . htmlspecialchars($detail) . '</p>'
       . '<p>Check the DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASS environment variables, and that <code>database/gabay.sql</code> was imported.</p></body>';
    exit;
}
function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        if (!extension_loaded('pdo_mysql')) {
            db_fail('The PHP pdo_mysql extension is not available on this server, so the app cannot talk to MySQL.');
        }
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,   // fail fast instead of hanging for 30 seconds
            ]);
        } catch (PDOException $ex) {
            db_fail('Could not connect to the database (host "' . DB_HOST . '", port ' . DB_PORT . ', database "' . DB_NAME . '", user "' . DB_USER . '"): ' . $ex->getMessage());
        }
    }
    return $pdo;
}
// Every query goes through here, so every query is parameterized.
function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
