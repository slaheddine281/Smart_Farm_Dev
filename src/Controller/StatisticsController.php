<?php

namespace App\Controller;

use App\Service\StatisticsService;
use App\Service\PdfService;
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
        $animalData = $statisticsService->getAnimalProductionStats();

        return $this->render('statistics/index.html.twig', [
            'stats'      => $data['employee_stats'],
            'chartLabels' => $data['chart_labels'],
            'chartValues' => $data['chart_values'],
            'animalStats' => $animalData,
        ]);
    }

    #[Route('/export-pdf', name: 'app_admin_statistics_pdf', methods: ['GET'])]
    public function exportPdf(StatisticsService $statisticsService, PdfService $pdfService): Response
    {
        $animalData = $statisticsService->getAnimalProductionStats();
        
        $html = $this->renderView('statistics/pdf_report.html.twig', [
            'data' => $animalData,
            'date' => new \DateTime(),
        ]);

        $pdfContent = $pdfService->generatePdf($html);

        return new Response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="rapport_statistiques_ferme.pdf"',
        ]);
    }
}
