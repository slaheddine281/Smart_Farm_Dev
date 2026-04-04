<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Kernel;
use App\Entity\User;
use Symfony\Component\Dotenv\Dotenv;

$dotenv = new Dotenv();
$dotenv->bootEnv(__DIR__ . '/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();
$container = $kernel->getContainer();
$em = $container->get('doctrine.orm.entity_manager');

$repo = $em->getRepository(User::class);
$user = $repo->findOneBy(['email' => 'moemen.samaali@gmail.com']); // Use one of the existing users

if ($user) {
    echo "Found user: " . $user->getEmail() . "\n";
    echo "Current isBanned: " . ($user->isBanned() ? 'YES' : 'NO') . "\n";
    
    $user->setIsBanned(true);
    $em->flush();
    echo "Set isBanned to true and flushed.\n";
    
    $em->clear();
    $userAfter = $repo->findOneBy(['email' => 'moemen.samaali@gmail.com']);
    echo "After refresh isBanned: " . ($userAfter->isBanned() ? 'YES' : 'NO') . "\n";
    
    // Reset for next test
    $userAfter->setIsBanned(false);
    $em->flush();
    echo "Reset to false.\n";
} else {
    echo "User not found.\n";
}

$kernel->shutdown();
