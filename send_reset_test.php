<?php
// Script de test - envoi d'un vrai email de reset depuis Symfony
// Usage: php send_reset_test.php ayadislah86@gmail.com

require_once __DIR__.'/vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

(new Dotenv())->loadEnv(__DIR__.'/.env');

$email_dest = $argv[1] ?? 'ayadislah86@gmail.com';
$code = rand(100000, 999999);

$dsn = $_ENV['MAILER_DSN'];

try {
    $transport = Transport::fromDsn($dsn);
    $mailer = new Mailer($transport);

    $html = "
    <!DOCTYPE html>
    <html>
    <body style='font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:20px'>
    <div style='max-width:600px;margin:auto;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 4px 6px rgba(0,0,0,0.1)'>
        <div style='background:linear-gradient(135deg,#4b6cb7,#182848);padding:30px;text-align:center'>
            <h2 style='color:#fff;margin:0'>Smart Farm</h2>
        </div>
        <div style='padding:40px'>
            <h1>Réinitialisation de mot de passe</h1>
            <p>Vous avez demandé la réinitialisation de votre mot de passe.</p>
            <p>Utilisez ce code de vérification :</p>
            <div style='text-align:center;margin:30px 0'>
                <span style='font-size:36px;font-weight:bold;letter-spacing:8px;color:#4b6cb7;background:#f0f4ff;padding:15px 30px;border-radius:8px;border:2px dashed #4b6cb7'>
                    $code
                </span>
            </div>
            <p style='color:#777;font-size:14px'>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
        </div>
        <div style='background:#f9f9f9;padding:20px;text-align:center;color:#777;font-size:12px'>
            &copy; " . date('Y') . " Smart Farm. Tous droits réservés.
        </div>
    </div>
    </body>
    </html>";

    $email_obj = (new Email())
        ->from('ayadislah86@gmail.com')
        ->to($email_dest)
        ->subject('Smart Farm - Code de réinitialisation : ' . $code)
        ->html($html);

    $mailer->send($email_obj);
    echo "SUCCESS: Email envoyé à $email_dest avec le code: $code\n";
    
    // Update DB with the code
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=smart_farm1;charset=utf8mb4', 'app', '!ChangeMe!');
    $stmt = $pdo->prepare("UPDATE users SET verification_code = ? WHERE email = ?");
    $stmt->execute([$code, $email_dest]);
    echo "DB: Code $code enregistré en base pour $email_dest\n";
    
} catch (\Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
}
