<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class TestUserController extends AbstractController
{
    #[Route('/create-test-user', name: 'app_create_test_user')]
    public function createTestUser(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        // Vérifier si l'utilisateur existe déjà
        $userRepository = $entityManager->getRepository(User::class);
        $existingUser = $userRepository->findOneBy(['email.email' => 'fawzi.teffahi@gmail.com']);
        
        if ($existingUser) {
            // Mettre à jour le mot de passe
            $plainPassword = 'password123';
            $hashedPassword = $passwordHasher->hashPassword($existingUser, $plainPassword);
            $existingUser->setPassword_hash($hashedPassword);
            $existingUser->setRole('ROLE_ADMIN');
            $entityManager->flush();
            
            return new Response('Utilisateur mis à jour avec mot de passe: password123');
        } else {
            // Créer un nouvel utilisateur
            $user = new User();
            $user->setEmail('fawzi.teffahi@gmail.com');
            $user->setUsername('fawzi');
            $user->setRole('ROLE_ADMIN');
            
            $plainPassword = 'password123';
            $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword_hash($hashedPassword);
            
            $entityManager->persist($user);
            $entityManager->flush();
            
            return new Response('Utilisateur créé avec email: fawzi.teffahi@gmail.com et mot de passe: password123');
        }
    }
}
