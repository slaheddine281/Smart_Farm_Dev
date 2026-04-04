<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=smart_farm1', 'root', '');
$stmt = $pdo->query("SELECT id, email, role, is_banned FROM users LIMIT 10");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($users as $user) {
    echo "ID: {$user['id']} | Email: {$user['email']} | Role: {$user['role']} | Banned: {$user['is_banned']}\n";
}
