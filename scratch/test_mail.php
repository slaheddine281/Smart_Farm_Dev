<?php
require_once 'vendor/autoload.php';
use App\Kernel;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

$kernel = new Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();
$mailer = $container->get(MailerInterface::class);

$email = (new Email())
    ->from('securite@smartfarm.com')
    ->to('ayadislah86@gmail.com') // On utilise votre adresse configurée
    ->subject('Test Mailer - Smart Farm')
    ->text('Si vous recevez ce message, le mailer fonctionne !');

try {
    $mailer->send($email);
    echo "SUCCESS: Email envoyé avec succès !\n";
} catch (\Exception $e) {
    echo "ERROR: L'envoi a échoué.\n";
    echo "Message: " . $e->getMessage() . "\n";
}
