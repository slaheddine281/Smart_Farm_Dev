<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class TestAuthController extends AbstractController
{
    #[Route('/test-auth', name: 'app_test_auth')]
    public function testAuth(Security $security): Response
    {
        $user = $security->getUser();
        
        if ($user) {
            return new Response('
                <div style="padding: 20px; font-family: Arial;">
                    <h1>✅ Connexion réussie !</h1>
                    <p><strong>Email:</strong> ' . $user->getEmail() . '</p>
                    <p><strong>Username:</strong> ' . $user->getUsername() . '</p>
                    <p><strong>Rôle:</strong> ' . $user->getRole() . '</p>
                    <p><strong>Connecté:</strong> OUI</p>
                    <hr>
                    <a href="' . $this->generateUrl('app_user_index') . '">→ Aller à la gestion des utilisateurs</a><br><br>
                    <a href="' . $this->generateUrl('app_logout') . '">→ Se déconnecter</a>
                </div>
            ');
        } else {
            return new Response('
                <div style="padding: 20px; font-family: Arial;">
                    <h1>❌ Non connecté</h1>
                    <p>Vous n\'êtes pas connecté.</p>
                    <a href="' . $this->generateUrl('app_login') . '">→ Se connecter</a>
                </div>
            ');
        }
    }
}
