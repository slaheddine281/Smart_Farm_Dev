<?php

namespace App\Service;

use App\Entity\EmployeeTask;
use App\Exception\OverworkException;
use App\Repository\EmployeeTaskRepository;

class TaskSchedulerService
{
    private EmployeeTaskRepository $taskRepository;

    public function __construct(EmployeeTaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    /**
     * Vérifie si la tâche peut être assignée sans dépasser 8 heures par jour.
     *
     * @throws OverworkException
     */
    public function checkWorkload(EmployeeTask $task): void
    {
        $employee = $task->getEmployee();
        $date = $task->getTaskDate();
        $newDuration = $task->getDurationHours();

        if (!$employee || !$date || $newDuration === null) {
            return;
        }

        $existingHours = $this->taskRepository->getTotalHoursByEmployeeAndDate($employee, $date, $task->getId());
        $totalHours = $existingHours + $newDuration;

        if ($totalHours > 8) {
            throw new OverworkException(sprintf(
                "Impossible d'assigner cette tâche. L'employé %s %s a déjà %.1f heures assignées le %s. Le total (%.1f h) dépasserait la limite de 8 heures.",
                $employee->getFirstName(),
                $employee->getLastName(),
                $existingHours,
                $date->format('d/m/Y'),
                $totalHours
            ));
        }
    }
}
