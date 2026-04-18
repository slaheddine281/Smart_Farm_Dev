<?php

namespace App\Tests\Service;

use App\Entity\Employee;
use App\Entity\EmployeeTask;
use App\Exception\OverworkException;
use App\Repository\EmployeeTaskRepository;
use App\Service\TaskSchedulerService;
use PHPUnit\Framework\TestCase;

class TaskSchedulerServiceTest extends TestCase
{
    private $taskRepository;
    private $scheduler;

    protected function setUp(): void
    {
        $this->taskRepository = $this->createMock(EmployeeTaskRepository::class);
        $this->scheduler = new TaskSchedulerService($this->taskRepository);
    }

    public function testCheckWorkloadAllowsTasksUnderLimit(): void
    {
        $employee = new Employee();
        $date = new \DateTime('2026-04-18');
        
        $task = new EmployeeTask();
        $task->setEmployee($employee);
        $task->setTaskDate($date);
        $task->setDurationHours(4.0);

        // Mock: 2 heures déjà assignées
        $this->taskRepository->expects($this->once())
            ->method('getTotalHoursByEmployeeAndDate')
            ->willReturn(2.0);

        // Ne devrait pas lancer d'exception (2 + 4 = 6 <= 8)
        $this->scheduler->checkWorkload($task);
        $this->assertTrue(true);
    }

    public function testCheckWorkloadBlocksTasksOverLimit(): void
    {
        $employee = new Employee();
        $employee->setFirstName("Jean");
        $employee->setLastName("Dupont");
        $date = new \DateTime('2026-04-18');
        
        $task = new EmployeeTask();
        $task->setEmployee($employee);
        $task->setTaskDate($date);
        $task->setDurationHours(5.0);

        // Mock: 4 heures déjà assignées
        $this->taskRepository->expects($this->once())
            ->method('getTotalHoursByEmployeeAndDate')
            ->willReturn(4.0);

        // Devrait lancer une OverworkException (4 + 5 = 9 > 8)
        $this->expectException(OverworkException::class);
        $this->expectExceptionMessage("Impossible d'assigner cette tâche. L'employé Jean Dupont a déjà 4.0 heures assignées le 18/04/2026. Le total (9.0 h) dépasserait la limite de 8 heures.");

        $this->scheduler->checkWorkload($task);
    }

    public function testCheckWorkloadAllowsExactlyEightHours(): void
    {
        $employee = new Employee();
        $date = new \DateTime('2026-04-18');
        
        $task = new EmployeeTask();
        $task->setEmployee($employee);
        $task->setTaskDate($date);
        $task->setDurationHours(3.0);

        // Mock: 5 heures déjà assignées
        $this->taskRepository->expects($this->once())
            ->method('getTotalHoursByEmployeeAndDate')
            ->willReturn(5.0);

        // Ne devrait pas lancer d'exception (5 + 3 = 8 <= 8)
        $this->scheduler->checkWorkload($task);
        $this->assertTrue(true);
    }
}
