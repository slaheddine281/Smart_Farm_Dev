<?php
use App\Kernel;
use App\Entity\User;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

require __DIR__.'/vendor/autoload.php';

(new Dotenv())->bootEnv(__DIR__.'/.env');
$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();

$em = $kernel->getContainer()->get('doctrine')->getManager();
$hasher = $kernel->getContainer()->get('security.user_password_hasher');

$admin = $em->getRepository(User::class)->findOneBy(['email' => 'admin_test@smartfarm.com']);
if (!$admin) {
    $admin = new User();
    $admin->setEmail('admin_test@smartfarm.com');
    $admin->setUsername('AdminTest');
    $admin->setRole('ROLE_ADMIN');
    $admin->setPassword_hash($hasher->hashPassword($admin, 'smartfarm123'));
    $em->persist($admin);
    $em->flush();
    echo "Admin created.\n";
} else {
    // Reset pass
    $admin->setPassword_hash($hasher->hashPassword($admin, 'smartfarm123'));
    $em->flush();
    echo "Admin exists, pass reset.\n";
}

$user = $em->getRepository(User::class)->findOneBy(['email' => 'user_test@smartfarm.com']);
if (!$user) {
    $user = new User();
    $user->setEmail('user_test@smartfarm.com');
    $user->setUsername('UserTest');
    $user->setRole('ROLE_USER');
    $user->setPassword_hash($hasher->hashPassword($user, 'smartfarm123'));
    $em->persist($user);
    $em->flush();
    echo "User created.\n";
} else {
    // Reset pass
    $user->setPassword_hash($hasher->hashPassword($user, 'smartfarm123'));
    $em->flush();
    echo "User exists, pass reset.\n";
}
