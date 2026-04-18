<?php
// Quick SMTP test script
require_once __DIR__.'/../vendor/autoload.php';

use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

$dsn = 'smtps://ayadislah86%40gmail.com:ocoxcxaibnbtytso@smtp.gmail.com:465';

try {
    $transport = Transport::fromDsn($dsn);
    $mailer = new Mailer($transport);

    $email = (new Email())
        ->from('ayadislah86@gmail.com')
        ->to('ayadislah86@gmail.com')
        ->subject('TEST Smart Farm - SMTP OK')
        ->text('Si vous recevez ce mail, la configuration SMTP fonctionne correctement!');

    $mailer->send($email);
    echo "SUCCESS: Email envoyé avec succès!\n";
} catch (\Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo "Type: " . get_class($e) . "\n";
}
