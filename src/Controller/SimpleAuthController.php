<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class SimpleAuthController extends AbstractController
{
    #[Route('/simple-login', name: 'app_simple_login')]
    public function simpleLogin(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        // Créer un utilisateur simple sans complications
        $user = new User();
        $user->setEmail('admin@test.com');
        $user->setUsername('admin');
        $user->setRole('ROLE_ADMIN');
        
        $plainPassword = 'admin';
        $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
        $user->setPassword_hash($hashedPassword);
        
        $entityManager->persist($user);
        $entityManager->flush();
        
        return $this->render('debug/simple_login.html.twig', [
            'email' => 'admin@test.com',
            'password' => 'admin',
            'hash' => $hashedPassword
        ]);
    }
    
    #[Route('/test-simple', name: 'app_test_simple')]
    public function testSimple(): Response
    {
        return $this->render('debug/simple_login_form.html.twig');
    }
}
