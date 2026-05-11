<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiIrrigationController extends AbstractController
{
    #[Route('/api/irrigation', name: 'app_api_irrigation')]
    public function index(): Response
    {
        return $this->render('api_irrigation/index.html.twig', [
            'controller_name' => 'ApiIrrigationController',
        ]);
    }
}
