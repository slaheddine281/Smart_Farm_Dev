<?php

namespace App\Controller;

use App\Service\GoogleCalendarService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/google/auth')]
#[IsGranted('ROLE_ADMIN')]
class GoogleAuthController extends AbstractController
{
    #[Route('/connect', name: 'app_admin_google_connect', methods: ['GET'])]
    public function connect(GoogleCalendarService $calendarService): Response
    {
        return $this->redirect($calendarService->getAuthUrl());
    }

    #[Route('/callback', name: 'app_admin_google_callback', methods: ['GET'])]
    public function callback(Request $request, GoogleCalendarService $calendarService): Response
    {
        $code = $request->query->get('code');
        
        if (!$code) {
            $this->addFlash('danger', 'Échec de la connexion Google : code manquant.');
            return $this->redirectToRoute('app_admin_agenda');
        }

        try {
            $calendarService->authenticate($code);
            $this->addFlash('success', 'Votre compte Google est maintenant connecté pour la synchronisation !');
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Erreur lors de la connexion Google : ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_admin_agenda');
    }
}
