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
     echo "Connected to database.\n";
     
     $columns = $pdo->query("SHOW COLUMNS FROM employee_tasks")->fetchAll();
     $columnNames = array_column($columns, 'Field');
     
     if (!in_array('start_time', $columnNames)) {
         echo "Adding start_time to employee_tasks...\n";
         $pdo->exec("ALTER TABLE employee_tasks ADD start_time TIME NULL");
     } else {
         echo "start_time already exists.\n";
     }
     
     if (!in_array('end_time', $columnNames)) {
         echo "Adding end_time to employee_tasks...\n";
         $pdo->exec("ALTER TABLE employee_tasks ADD end_time TIME NULL");
     } else {
         echo "end_time already exists.\n";
     }
     
     echo "Done.\n";
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
