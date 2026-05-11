<?php

namespace App\Controller\Admin;

use App\Service\GoogleCalendarService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\Security\Http\Attribute\IsGranted;
 
 #[Route('/admin/google/auth')]
 #[IsGranted('ROLE_ADMIN')]
 class GoogleAuthController extends AbstractController
{
    #[Route('', name: 'app_admin_google_auth')]
    public function connect(GoogleCalendarService $calendarService): Response
    {
        return $this->redirect($calendarService->getAuthUrl());
    }

    #[Route('/callback', name: 'app_admin_google_auth_callback')]
    public function callback(Request $request, GoogleCalendarService $calendarService): Response
    {
        $code = (string) $request->query->get('code');
        
        if (!$code) {
            $this->addFlash('danger', 'Une erreur est survenue lors de la connexion à Google.');
            return $this->redirectToRoute('app_admin_agenda');
        }

        try {
            $calendarService->authenticate($code);
            $this->addFlash('success', 'Votre compte Google est maintenant connecté et synchronisé !');
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Erreur d\'authentification : ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_admin_agenda');
    }
}
