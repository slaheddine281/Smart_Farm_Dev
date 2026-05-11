<?php

namespace App\Controller;

use App\Repository\IrrigationSystemRepository;
use App\Repository\SoilSensorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_dash')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(
        IrrigationSystemRepository $irrigationSystemRepository,
        SoilSensorRepository $soilSensorRepository,
        \App\Repository\UserRepository $userRepository,
        \App\Repository\EmployeeRepository $employeeRepository,
        \App\Repository\AnimalRepository $animalRepository,
    ): Response {
        return $this->render('admin/dash.html.twig', [
            'irrigation_stats' => $irrigationSystemRepository->getAdminStatistics(),
            'soil_stats' => $soilSensorRepository->getAdminStatistics(),
            'user_stats' => [
                'total' => $userRepository->count([]),
                'banned' => $userRepository->count(['isBanned' => true]),
                'roles' => [
                    'Admin' => $userRepository->count(['role' => 'ROLE_ADMIN']),
                    'Agriculteur' => $userRepository->count(['role' => 'ROLE_USER']),
                ]
            ],
            'employee_stats' => $employeeRepository->getAdminStatistics(),
            'animal_stats' => $animalRepository->getAdminStatistics(),
        ]);
    }
    #[Route('/dash/export-irrigation', name: 'app_dash_export_irrigation')]
    #[IsGranted('ROLE_ADMIN')]
    public function exportIrrigation(IrrigationSystemRepository $repo): Response
    {
        $data = $repo->findAll();
        $csvData = [];
        $csvData[] = ['ID', 'Zone', 'Debit (L/h)', 'Statut', 'Mode Auto', 'Derniere Activation', 'Proprietaire'];

        foreach ($data as $item) {
            $csvData[] = [
                $item->getId(),
                $item->getZoneName(),
                $item->getWaterFlowRate(),
                $item->getStatus(),
                $item->isAutomaticMode() ? 'OUI' : 'NON',
                $item->getLastActivationDate() ? $item->getLastActivationDate()->format('d/m/Y H:i') : '-',
                $item->getUser() ? $item->getUser()->getUserIdentifier() : 'N/A'
            ];
        }

        return $this->arrayToCsvResponse($csvData, 'irrigation_systems.csv');
    }

    #[Route('/dash/export-soil', name: 'app_dash_export_soil')]
    #[IsGranted('ROLE_ADMIN')]
    public function exportSoil(SoilSensorRepository $repo): Response
    {
        $data = $repo->findAll();
        $csvData = [];
        $csvData[] = ['ID', 'Emplacement', 'Humidite (%)', 'Temperature (C)', 'Derniere Mesure', 'Systeme Irrigation'];

        foreach ($data as $item) {
            $csvData[] = [
                $item->getId(),
                $item->getLocation(),
                $item->getHumidityLevel(),
                $item->getTemperature(),
                $item->getLastMeasurementDate() ? $item->getLastMeasurementDate()->format('d/m/Y H:i') : '-',
                $item->getIrrigationSystem() ? $item->getIrrigationSystem()->getZoneName() : 'N/A'
            ];
        }

        return $this->arrayToCsvResponse($csvData, 'soil_sensors.csv');
    }

    /**
     * @param array<int, mixed[]> $data
     */
    private function arrayToCsvResponse(array $data, string $filename): Response
    {
        $handle = fopen('php://temp', 'r+');
        if (!$handle) {
            throw new \RuntimeException('Impossible d\'ouvrir le flux temporaire.');
        }
        foreach ($data as $row) {
            fputcsv($handle, $row, ';');
        }
        rewind($handle);
        $content = (string) stream_get_contents($handle);
        fclose($handle);

        $response = new Response($content);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }
}
