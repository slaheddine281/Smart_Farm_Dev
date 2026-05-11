<?php
$host = '127.0.0.1';
$db   = 'smart_farm1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     echo "=== ALL TABLES AND COLUMNS ===\n";
     $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
     foreach ($tables as $table) {
         echo "Table: $table\n";
         $columns = $pdo->query("SHOW COLUMNS FROM $table")->fetchAll();
         foreach ($columns as $column) {
             echo "  - " . $column['Field'] . " (" . $column['Type'] . ")\n";
         }
         echo "\n";
     }
} catch (\PDOException $e) {
     echo "ERROR: " . $e->getMessage() . "\n";
}
