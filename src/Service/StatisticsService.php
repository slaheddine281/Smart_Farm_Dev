<?php

namespace App\Service;

use App\Repository\EmployeeTaskRepository;

class StatisticsService
{
    private EmployeeTaskRepository $taskRepository;

    public function __construct(EmployeeTaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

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
}
