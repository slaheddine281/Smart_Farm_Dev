<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:fix-admin',
    description: 'Fix admin user password and role',
)]
class FixAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        $admin = $userRepo->findOneBy(['email.email' => 'admin@smartfarm.com']);

        if (!$admin) {
            $output->writeln('Admin user not found. Creating...');
            $admin = new User();
            $admin->setEmail('admin@smartfarm.com');
            $admin->setUsername('admin');
            $this->entityManager->persist($admin);
        }

        // Hash password using Symfony's hasher
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin');
        $admin->setPasswordHash($hashedPassword);
        $admin->setRole('ROLE_ADMIN');

        $this->entityManager->flush();

        $output->writeln('Admin user fixed successfully!');
        $output->writeln('Email: admin@smartfarm.com');
        $output->writeln('Password: admin');
        $output->writeln('Role: ROLE_ADMIN');
        $output->writeln('Hash: ' . $hashedPassword);

        return Command::SUCCESS;
    }
}
