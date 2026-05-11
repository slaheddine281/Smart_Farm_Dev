<?php

namespace App\Controller;

use App\Service\StatisticsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/production-stats')]
#[IsGranted('ROLE_ADMIN')]
class ProductionDashboardController extends AbstractController
{
    #[Route('', name: 'app_admin_production_stats')]
    public function index(StatisticsService $statisticsService): Response
    {
        $animalStats = $statisticsService->getAnimalProductionStats();

        return $this->render('production_dashboard/index.html.twig', [
            'animalStats' => $animalStats,
        ]);
    }
}
