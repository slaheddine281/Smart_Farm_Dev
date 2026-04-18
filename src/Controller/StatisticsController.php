<?php

namespace App\Controller;

use App\Service\StatisticsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/statistics')]
#[IsGranted('ROLE_ADMIN')]
class StatisticsController extends AbstractController
{
    #[Route('', name: 'app_admin_statistics', methods: ['GET'])]
    public function index(StatisticsService $statisticsService): Response
    {
        $data = $statisticsService->getPerformanceDashboardData();

        return $this->render('statistics/index.html.twig', [
            'stats'      => $data['employee_stats'],
            'chartLabels' => $data['chart_labels'],
            'chartValues' => $data['chart_values'],
        ]);
    }
}
