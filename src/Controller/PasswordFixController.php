<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class PasswordFixController extends AbstractController
{
    #[Route('/fix-password', name: 'app_fix_password')]
    public function fixPassword(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $userRepository = $entityManager->getRepository(User::class);
        
        // Remove all existing users to avoid conflicts
        $allUsers = $userRepository->findAll();
        foreach ($allUsers as $user) {
            $entityManager->remove($user);
        }
        $entityManager->flush();
        
        // Create clean admin user with proper password
        $adminUser = new User();
        $adminUser->setEmail('admin@smartfarm.com');
        $adminUser->setUsername('admin');
        $adminUser->setRole('ROLE_ADMIN');
        
        // Hash the password properly
        $plainPassword = 'admin';
        $hashedPassword = $passwordHasher->hashPassword($adminUser, $plainPassword);
        $adminUser->setPassword_hash($hashedPassword);
        
        $entityManager->persist($adminUser);
        $entityManager->flush();
        
        // Verify the password
        $isValid = $passwordHasher->isPasswordValid($adminUser, $plainPassword);
        
        return $this->render('password/fix_result.html.twig', [
            'email' => 'admin@smartfarm.com',
            'password' => $plainPassword,
            'hashedPassword' => $hashedPassword,
            'isValid' => $isValid,
            'passwordLength' => strlen($hashedPassword)
        ]);
    }
    
    #[Route('/verify-password', name: 'app_verify_password')]
    public function verifyPassword(UserPasswordHasherInterface $passwordHasher): Response
    {
        // Create test user to verify hashing works
        $testUser = new User();
        $testUser->setEmail('test@test.com');
        $testUser->setUsername('test');
        $testUser->setRole('ROLE_ADMIN');
        
        $plainPassword = 'admin';
        $hashedPassword = $passwordHasher->hashPassword($testUser, $plainPassword);
        $testUser->setPassword_hash($hashedPassword);
        
        // Test verification
        $isValid = $passwordHasher->isPasswordValid($testUser, $plainPassword);
        
        $json = json_encode([
            'plainPassword' => $plainPassword,
            'hashedPassword' => $hashedPassword,
            'isValid' => $isValid,
            'algorithm' => 'auto'
        ]);

        return new Response($json ? $json : '{}', 200, ['Content-Type' => 'application/json']);
    }
}
