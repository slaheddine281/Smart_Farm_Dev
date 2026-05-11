<?php

namespace App\Controller;

use App\Service\GoogleCalendarService;
use App\Repository\EmployeeTaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/agenda')]
#[IsGranted('ROLE_ADMIN')]
class AgendaController extends AbstractController
{
    #[Route('', name: 'app_admin_agenda', methods: ['GET'])]
    public function index(GoogleCalendarService $googleService): Response
    {
        return $this->render('agenda/index.html.twig', [
            'is_connected' => $googleService->isConnected(),
        ]);
    }

    #[Route('/events', name: 'app_admin_agenda_events', methods: ['GET'])]
    public function events(Request $request, EmployeeTaskRepository $repository): JsonResponse
    {
        $startStr = $request->query->get('start');
        $endStr = $request->query->get('end');

        if (!$startStr || !$endStr) {
            return new JsonResponse(['error' => 'Missing start or end date'], 400);
        }

        $start = new \DateTime((string)$startStr);
        $end = new \DateTime((string)$endStr);

        $tasks = $repository->findByDateRange($start, $end);
        $events = [];

        foreach ($tasks as $task) {
            $employee = $task->getEmployee();
            $title = sprintf("[%s] %s", 
                $employee ? $employee->getFirstName() : 'N/A',
                $task->getTaskDescription()
            );

            $taskDate = $task->getTaskDate();
            $date = $taskDate ? $taskDate->format('Y-m-d') : (new \DateTime())->format('Y-m-d');
            
            // Si l'heure de début est définie, on crée un ISO8601 complet
            // Sinon, on laisse FullCalendar gérer comme un événement d'une journée
            $startAt = $date;
            if ($task->getStartTime()) {
                $startAt = $date . 'T' . $task->getStartTime()->format('H:i:s');
            }

            $endAt = $date;
            if ($task->getEndTime()) {
                $endAt = $date . 'T' . $task->getEndTime()->format('H:i:s');
            } elseif ($startTime = $task->getStartTime()) {
                // Si on a un début mais pas de fin, on ajoute la durée si disponible
                $duration = $task->getDurationHours() ?? 1;
                $endTime = \DateTime::createFromInterface($startTime);
                $endTime->modify("+" . (int)round($duration * 60) . " minutes");
                $endAt = $date . 'T' . $endTime->format('H:i:s');
            }


            // Couleur basée sur la position de l'employé
            $color = '#52b33e'; // Vert par défaut
            if ($employee) {
                $pos = $employee->getPosition();
                if ($pos === 'veterinaire') $color = '#17a2b8'; // Info
                elseif ($pos === 'expert comptable') $color = '#ffc107'; // Warning
            }

            $events[] = [
                'id'    => $task->getId(),
                'title' => $title,
                'start' => $startAt,
                'end'   => $endAt,
                'color' => $color,
                'description' => $task->getTaskDescription(),
                'url'   => $this->generateUrl('app_employee_task_show', ['id' => $task->getId()]),
            ];
        }

        return new JsonResponse($events);
    }
}
