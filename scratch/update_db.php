<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=smart_farm1', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('ALTER TABLE users ADD reset_token VARCHAR(100) DEFAULT NULL, ADD reset_token_expires_at DATETIME DEFAULT NULL');
    echo "Success: Columns added.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
