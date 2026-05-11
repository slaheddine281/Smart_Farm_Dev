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
                    <p><strong>Email:</strong> ' . (method_exists($user, 'getEmail') ? $user->getEmail() : 'N/A') . '</p>
                    <p><strong>Identifier:</strong> ' . $user->getUserIdentifier() . '</p>
                    <p><strong>Rôles:</strong> ' . implode(', ', $user->getRoles()) . '</p>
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
