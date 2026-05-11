<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class FixAuthController extends AbstractController
{
    #[Route('/fix-auth', name: 'app_fix_auth')]
    public function fixAuth(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $userRepository = $entityManager->getRepository(User::class);
        $user = $userRepository->findOneBy(['email.email' => 'fawzi.teffahi@gmail.com']);
        
        $output = [];
        
        if ($user) {
            $output['user_found'] = true;
            $output['current_hash'] = $user->getPassword_hash();
            
            // Supprimer l'ancien utilisateur et en créer un nouveau propre
            $entityManager->remove($user);
            $entityManager->flush();
            
            $output['old_user_deleted'] = true;
        } else {
            $output['user_found'] = false;
        }
        
        // Créer un nouvel utilisateur propre
        $newUser = new User();
        $newUser->setEmail('fawzi.teffahi@gmail.com');
        $newUser->setUsername('fawzi');
        $newUser->setRole('ROLE_ADMIN');
        
        $plainPassword = 'password123';
        $hashedPassword = $passwordHasher->hashPassword($newUser, $plainPassword);
        $newUser->setPassword_hash($hashedPassword);
        
        $entityManager->persist($newUser);
        $entityManager->flush();
        
        $output['new_user_created'] = true;
        $output['new_hash'] = $hashedPassword;
        $output['password_test'] = 'password123';
        
        // Vérifier que le hash fonctionne
        $isValid = $passwordHasher->isPasswordValid($newUser, 'password123');
        $output['verification'] = $isValid ? 'SUCCESS' : 'FAILED';
        
        return $this->render('debug/fix_auth.html.twig', [
            'output' => $output
        ]);
    }
}
