<?php

namespace App\Controller;

use App\Service\TaskSchedulerService;
use App\Service\GoogleCalendarService;
use App\Exception\OverworkException;
use App\Entity\EmployeeTask;
use App\Form\EmployeeTaskType;
use App\Repository\EmployeeTaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use App\Event\TaskCreatedEvent;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/employee/task')]
#[IsGranted('ROLE_USER')]
class EmployeeTaskController extends AbstractController
{
    #[Route('', name: 'app_employee_task_index', methods: ['GET'])]
    public function index(Request $request, EmployeeTaskRepository $employeeTaskRepository): Response
    {
        $q = (string) $request->query->get('q');
        $pos = (string) $request->query->get('pos');
        
        $tasks = $employeeTaskRepository->findAllWithFilters($q, $pos);
        
        // -- Statistiques --
        $allTasks = $employeeTaskRepository->findAll();
        $totalRating = 0;
        $ratedCount = 0;
        
        foreach ($allTasks as $t) {
            if ($t->getRating()) {
                $totalRating += $t->getRating();
                $ratedCount++;
            }
        }
        
        $avgRating = $ratedCount > 0 ? round($totalRating / $ratedCount, 1) : 0;
        
        return $this->render('employee_task/index.html.twig', [
            'employee_tasks' => $tasks,
            'stats'          => [
                'total' => count($allTasks),
                'avg'   => $avgRating,
                'rated' => $ratedCount
            ],
            'search'         => ['q' => $q, 'pos' => $pos]
        ]);
    }

    #[Route('/export/csv', name: 'app_employee_task_export_csv', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function exportCsv(EmployeeTaskRepository $employeeTaskRepository): Response
    {
        $tasks = $employeeTaskRepository->findAll();
        $csvData = [];
        $csvData[] = ['ID', 'Employé', 'Poste', 'Description', 'Date', 'Note'];

        foreach ($tasks as $t) {
            $csvData[] = [
                $t->getId(),
                $t->getEmployee() ? $t->getEmployee()->getFirstName() . ' ' . $t->getEmployee()->getLastName() : 'N/A',
                $t->getEmployee() ? ucfirst($t->getEmployee()->getPosition() ?? 'N/A') : 'N/A',
                $t->getTaskDescription(),
                $t->getTaskDate() ? $t->getTaskDate()->format('d/m/Y') : '',
                $t->getRating() ?? 'N/A'
            ];
        }

        $response = new Response();
        $output = fopen('php://temp', 'r+');
        if (!$output) {
            throw new \RuntimeException('Impossible d\'ouvrir le flux temporaire.');
        }
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

        foreach ($csvData as $row) {
            fputcsv($output, $row, ';');
        }

        rewind($output);
        $response->setContent((string) stream_get_contents($output));
        fclose($output);

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="liste_taches_'.date('d-m-Y').'.csv"');

        return $response;
    }

    #[Route('/new', name: 'app_employee_task_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em, TaskSchedulerService $scheduler, GoogleCalendarService $googleService, EventDispatcherInterface $eventDispatcher): Response
    {
        $task = new EmployeeTask();
        $form = $this->createForm(EmployeeTaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $scheduler->checkWorkload($task);
                $em->persist($task);
                $em->flush();

                // Sync with Google Calendar
                $googleEventId = $googleService->syncTask($task);
                if ($googleEventId) {
                    $task->setGoogleEventId($googleEventId);
                    $em->flush();
                }

                // Dispatch WhatsApp notification event
                $eventDispatcher->dispatch(new TaskCreatedEvent($task), TaskCreatedEvent::NAME);

                $this->addFlash('success', 'Tâche ajoutée avec succès.');

                return $this->redirectToRoute('app_employee_task_index', [], Response::HTTP_SEE_OTHER);
            } catch (OverworkException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->render('employee_task/new.html.twig', [
            'employee_task' => $task,
            'form'          => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_employee_task_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(EmployeeTask $employeeTask): Response
    {
        return $this->render('employee_task/show.html.twig', [
            'employee_task' => $employeeTask,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_employee_task_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, EmployeeTask $employeeTask, EntityManagerInterface $em, TaskSchedulerService $scheduler, GoogleCalendarService $googleService): Response
    {
        $form = $this->createForm(EmployeeTaskType::class, $employeeTask);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $scheduler->checkWorkload($employeeTask);
                $em->flush();

                // Sync with Google Calendar
                $googleService->syncTask($employeeTask);
                
                $this->addFlash('success', 'Tâche mise à jour.');

                return $this->redirectToRoute('app_employee_task_index', [], Response::HTTP_SEE_OTHER);
            } catch (OverworkException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->render('employee_task/edit.html.twig', [
            'employee_task' => $employeeTask,
            'form'          => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_employee_task_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, EmployeeTask $employeeTask, EntityManagerInterface $em, GoogleCalendarService $googleService): Response
    {
        if ($this->isCsrfTokenValid('delete' . $employeeTask->getId(), (string) $request->request->get('_token'))) {
            // Remove from Google Calendar if exists
            if ($employeeTask->getGoogleEventId()) {
                $googleService->deleteTask($employeeTask->getGoogleEventId());
            }

            $em->remove($employeeTask);
            $em->flush();
            $this->addFlash('success', 'Tâche supprimée.');
        }

        return $this->redirectToRoute('app_employee_task_index', [], Response::HTTP_SEE_OTHER);
    }
}
