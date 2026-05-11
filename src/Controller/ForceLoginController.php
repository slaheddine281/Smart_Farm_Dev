<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class ForceLoginController extends AbstractController
{
    #[Route('/force-login-admin', name: 'app_force_login_admin')]
    public function forceLoginAdmin(EntityManagerInterface $em, TokenStorageInterface $tokenStorage, SessionInterface $session): Response
    {
        $user = $em->getRepository(User::class)->findOneBy(['role' => 'ROLE_ADMIN']);
        if (!$user) {
            return new Response('No admin user found in DB');
        }

        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        $tokenStorage->setToken($token);
        $session->set('_security_main', serialize($token));
        
        return $this->redirectToRoute('app_dash');
    }

    #[Route('/force-login-user', name: 'app_force_login_user')]
    public function forceLoginUser(EntityManagerInterface $em, TokenStorageInterface $tokenStorage, SessionInterface $session): Response
    {
        $user = $em->getRepository(User::class)->findOneBy(['role' => 'ROLE_USER']);
        if (!$user) {
            return new Response('No standard user found in DB');
        }

        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        $tokenStorage->setToken($token);
        $session->set('_security_main', serialize($token));
        
        return $this->redirectToRoute('app_after_login');
    }
}
