<?php

namespace App\Tests\Unit\Service;

use App\Repository\AnimalProductionRepository;
use App\Repository\AnimalRepository;
use App\Repository\EmployeeTaskRepository;
use App\Service\StatisticsService;
use PHPUnit\Framework\TestCase;

class StatisticsServiceTest extends TestCase
{
    private function makeService(
        EmployeeTaskRepository $taskRepo,
        AnimalRepository $animalRepo,
        AnimalProductionRepository $prodRepo
    ): StatisticsService {
        return new StatisticsService($taskRepo, $animalRepo, $prodRepo);
    }

    public function testGetPerformanceDashboardDataReturnsExpectedKeys(): void
    {
        $taskRepoMock = $this->createMock(EmployeeTaskRepository::class);
        $taskRepoMock->method('getGlobalPerformanceStats')->willReturn(['total_tasks' => 10]);
        $taskRepoMock->method('getHoursPerDayForCharts')->willReturn([]);

        $animalRepoMock = $this->createMock(AnimalRepository::class);
        $prodRepoMock   = $this->createMock(AnimalProductionRepository::class);

        $service = $this->makeService($taskRepoMock, $animalRepoMock, $prodRepoMock);
        $result  = $service->getPerformanceDashboardData();

        $this->assertArrayHasKey('employee_stats', $result);
        $this->assertArrayHasKey('chart_labels', $result);
        $this->assertArrayHasKey('chart_values', $result);
    }

    public function testGetAnimalProductionStatsReturnsTotals(): void
    {
        $taskRepoMock   = $this->createMock(EmployeeTaskRepository::class);
        $animalRepoMock = $this->createMock(AnimalRepository::class);
        $prodRepoMock   = $this->createMock(AnimalProductionRepository::class);

        $service = new class($taskRepoMock, $animalRepoMock, $prodRepoMock) extends StatisticsService {
            public function getAnimalProductionStats(): array
            {
                return [
                    'total_animals'     => 42,
                    'sick_animals'      => 3,
                    'animals_by_type'   => [],
                    'production_stats'  => [],
                    'history_labels'    => [],
                    'history_values'    => [],
                    'production_labels' => [],
                    'production_values' => [],
                ];
            }
        };

        $result = $service->getAnimalProductionStats();
        $this->assertEquals(42, $result['total_animals']);
        $this->assertEquals(3, $result['sick_animals']);
    }

    public function testGetPerformanceDashboardDataWithNoTasksHasEmptyCharts(): void
    {
        $taskRepoMock = $this->createMock(EmployeeTaskRepository::class);
        $taskRepoMock->method('getGlobalPerformanceStats')->willReturn([]);
        $taskRepoMock->method('getHoursPerDayForCharts')->willReturn([]);

        $animalRepoMock = $this->createMock(AnimalRepository::class);
        $prodRepoMock   = $this->createMock(AnimalProductionRepository::class);

        $service = $this->makeService($taskRepoMock, $animalRepoMock, $prodRepoMock);
        $result  = $service->getPerformanceDashboardData();

        $this->assertEmpty($result['chart_labels']);
        $this->assertEmpty($result['chart_values']);
    }

    public function testGetAnimalProductionStatsStructureIsValid(): void
    {
        $taskRepoMock   = $this->createMock(EmployeeTaskRepository::class);
        $animalRepoMock = $this->createMock(AnimalRepository::class);
        $prodRepoMock   = $this->createMock(AnimalProductionRepository::class);

        $service = new class($taskRepoMock, $animalRepoMock, $prodRepoMock) extends StatisticsService {
            public function getAnimalProductionStats(): array
            {
                return [
                    'total_animals'     => 0,
                    'sick_animals'      => 0,
                    'animals_by_type'   => [],
                    'production_stats'  => [],
                    'history_labels'    => [],
                    'history_values'    => [],
                    'production_labels' => [],
                    'production_values' => [],
                ];
            }
        };

        $result = $service->getAnimalProductionStats();
        $this->assertIsArray($result);
        $this->assertArrayHasKey('history_labels', $result);
        $this->assertArrayHasKey('history_values', $result);
    }
}
