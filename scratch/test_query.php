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
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     $sql = "SELECT e0_.id AS id_0, e0_.first_name AS first_name_1, e0_.last_name AS last_name_2, e0_.phone AS phone_3, e0_.position AS position_4, e1_.start_time AS start_time_5, e1_.end_time AS end_time_6, e1_.duration_hours AS duration_hours_7, e1_.google_event_id AS google_event_id_8, e1_.id AS id_9, e1_.task_description AS task_description_10, e1_.task_date AS task_date_11, e1_.rating AS rating_12, e1_.employee_id AS employee_id_13 FROM employees e0_ LEFT JOIN employee_tasks e1_ ON e0_.id = e1_.employee_id ORDER BY e0_.id DESC";
     $stmt = $pdo->query($sql);
     echo "Query successful. Row count: " . $stmt->rowCount() . "\n";
} catch (\PDOException $e) {
     echo "ERROR: " . $e->getMessage() . "\n";
}
