<?php

namespace App\Service;

use App\Repository\AnimalRepository;
use App\Repository\AnimalProductionRepository;
use App\Repository\EmployeeTaskRepository;

class StatisticsService
{
    private EmployeeTaskRepository $taskRepository;
    private AnimalRepository $animalRepository;
    private AnimalProductionRepository $productionRepository;

    public function __construct(
        EmployeeTaskRepository $taskRepository,
        AnimalRepository $animalRepository,
        AnimalProductionRepository $productionRepository
    ) {
        $this->taskRepository = $taskRepository;
        $this->animalRepository = $animalRepository;
        $this->productionRepository = $productionRepository;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPerformanceDashboardData(): array
    {
        $stats = $this->taskRepository->getGlobalPerformanceStats();
        $chartData = $this->taskRepository->getHoursPerDayForCharts(14); // 14 jours

        return [
            'employee_stats' => $stats,
            'chart_labels'   => array_map(fn($item) => $item['task_date']->format('d/m'), $chartData),
            'chart_values'   => array_map(fn($item) => (float)$item['total_hours'], $chartData),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getAnimalProductionStats(): array
    {
        $animalStats = $this->animalRepository->getAdminStatistics();
        
        // Production totale par type de production
        $productionByType = $this->productionRepository->createQueryBuilder('p')
            ->select('p.production_type, SUM(p.quantity) as total_quantity')
            ->groupBy('p.production_type')
            ->getQuery()
            ->getResult();

        // Évolution de la production sur les 30 derniers jours
        $productionHistory = $this->productionRepository->getProductionTrends(30);

        return [
            'total_animals' => $animalStats['total'],
            'sick_animals' => $animalStats['sick'],
            'animals_by_type' => $animalStats['by_type'],
            'production_stats' => $productionByType,
            'history_labels' => array_map(fn($item) => $item['production_date']->format('d/m'), $productionHistory),
            'history_values' => array_map(fn($item) => (float)$item['total_quantity'], $productionHistory),
            'production_labels' => array_map(fn($item) => $item['production_type'], $productionByType),
            'production_values' => array_map(fn($item) => (float)$item['total_quantity'], $productionByType),
        ];
    }
}
