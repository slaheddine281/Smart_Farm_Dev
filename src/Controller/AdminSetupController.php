<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class AdminSetupController extends AbstractController
{
    #[Route('/admin-setup', name: 'app_admin_setup')]
    public function setupAdmin(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $userRepository = $entityManager->getRepository(User::class);
        
        // Check if admin user already exists
        $existingAdmin = $userRepository->findOneBy(['email.email' => 'admin@smartfarm.com']);
        
        if ($existingAdmin) {
            // Update existing admin user
            $plainPassword = 'admin';
            $hashedPassword = $passwordHasher->hashPassword($existingAdmin, $plainPassword);
            $existingAdmin->setPassword_hash($hashedPassword);
            $existingAdmin->setRole('ROLE_ADMIN');
            $entityManager->flush();
            
            $message = 'Admin user updated successfully!';
        } else {
            // Create new admin user
            $adminUser = new User();
            $adminUser->setEmail('admin@smartfarm.com');
            $adminUser->setUsername('admin');
            $adminUser->setRole('ROLE_ADMIN');
            
            $plainPassword = 'admin';
            $hashedPassword = $passwordHasher->hashPassword($adminUser, $plainPassword);
            $adminUser->setPassword_hash($hashedPassword);
            
            $entityManager->persist($adminUser);
            $entityManager->flush();
            
            $message = 'Admin user created successfully!';
        }
        
        return $this->render('admin/setup.html.twig', [
            'message' => $message,
            'email' => 'admin@smartfarm.com',
            'password' => 'admin'
        ]);
    }
}
