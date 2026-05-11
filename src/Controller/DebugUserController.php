<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class DebugUserController extends AbstractController
{
    #[Route('/debug-auth', name: 'app_debug_auth')]
    public function debugAuth(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $userRepository = $entityManager->getRepository(User::class);
        $user = $userRepository->findOneBy(['email.email' => 'fawzi.teffahi@gmail.com']);
        
        $debug = [];
        
        if ($user) {
            $debug['user_found'] = true;
            $debug['email'] = $user->getEmail();
            $debug['username'] = $user->getUsername();
            $debug['role'] = $user->getRole();
            $debug['password_hash'] = $user->getPassword_hash();
            $debug['password_length'] = strlen((string)$user->getPassword_hash());
            
            // CORRECTION : Si le mot de passe est NULL, le créer
            if ($user->getPassword_hash() === null) {
                $plainPassword = 'password123';
                $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword_hash($hashedPassword);
                $entityManager->flush();
                
                $debug['action'] = 'Password hash created';
                $debug['new_password_hash'] = $hashedPassword;
            }
            
            // Test de vérification du mot de passe
            $testPassword = 'password123';
            $isValid = $passwordHasher->isPasswordValid($user, $testPassword);
            $debug['password_valid'] = $isValid;
            
            // Test de hashage
            $newHash = $passwordHasher->hashPassword($user, $testPassword);
            $debug['new_hash'] = $newHash;
            $debug['new_hash_length'] = strlen($newHash);
            
        } else {
            $debug['user_found'] = false;
            $debug['message'] = 'Utilisateur non trouvé dans la base de données';
            
            // Créer l'utilisateur s'il n'existe pas
            $newUser = new User();
            $newUser->setEmail('fawzi.teffahi@gmail.com');
            $newUser->setUsername('fawzi');
            $newUser->setRole('ROLE_ADMIN');
            
            $plainPassword = 'password123';
            $hashedPassword = $passwordHasher->hashPassword($newUser, $plainPassword);
            $newUser->setPassword_hash($hashedPassword);
            
            $entityManager->persist($newUser);
            $entityManager->flush();
            
            $debug['action'] = 'User created with password';
            $debug['created_user_email'] = 'fawzi.teffahi@gmail.com';
            $debug['created_password'] = 'password123';
        }
        
        return $this->render('debug/auth.html.twig', [
            'debug' => $debug
        ]);
    }
}
