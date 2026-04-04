<?php
// Final verification
$output = "";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=smart_farm1', 'root', '');
    $stmt = $pdo->prepare("SELECT id, email, password_hash, role FROM users WHERE email = 'admin@smartfarm.com'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    $output .= "email: {$admin['email']}\n";
    $output .= "role: {$admin['role']}\n";
    $output .= "hash: {$admin['password_hash']}\n";
    $output .= "hash_length: " . strlen($admin['password_hash']) . "\n";
    $output .= "password_verify('admin'): " . (password_verify('admin', $admin['password_hash']) ? 'TRUE' : 'FALSE') . "\n";
} catch (Exception $e) {
    $output .= "ERROR: " . $e->getMessage() . "\n";
}
file_put_contents(__DIR__ . '/final_verify.txt', $output);
echo "Done\n";
