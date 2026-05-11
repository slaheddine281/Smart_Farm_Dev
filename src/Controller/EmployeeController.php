<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Form\EmployeeType;
use App\Repository\EmployeeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/employee')]
#[IsGranted('ROLE_ADMIN')]
class EmployeeController extends AbstractController
{
    #[Route('', name: 'app_employee_index', methods: ['GET'])]
    public function index(Request $request, EmployeeRepository $employeeRepository): Response
    {
        $q = (string) $request->query->get('q');
        $pos = (string) $request->query->get('pos');
        $sort = (string) $request->query->get('sort', 'id');
        $dir = (string) $request->query->get('dir', 'DESC');

        $employees = $employeeRepository->findAllWithFilters($q, $pos, $sort, $dir);

        // -- Statistiques --
        $allEmployees = $employeeRepository->findAll();
        $stats = [
            'total' => count($allEmployees),
            'agriculteur' => 0,
            'veterinaire' => 0,
            'comptable' => 0,
        ];

        foreach ($allEmployees as $emp) {
            if ($emp->getPosition() === 'agriculteur') $stats['agriculteur']++;
            elseif ($emp->getPosition() === 'veterinaire') $stats['veterinaire']++;
            elseif ($emp->getPosition() === 'expert comptable') $stats['comptable']++;
        }

        return $this->render('employee/index.html.twig', [
            'employees' => $employees,
            'stats'     => $stats,
            'search'    => ['q' => $q, 'pos' => $pos, 'sort' => $sort, 'dir' => $dir]
        ]);
    }

    #[Route('/export/csv', name: 'app_employee_export_csv', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function exportCsv(EmployeeRepository $employeeRepository): Response
    {
        $employees = $employeeRepository->findAll();

        // Construire le CSV directement comme une chaîne de caractères
        $lines = [];
        $lines[] = implode(';', ['ID', 'Prénom', 'Nom', 'Téléphone', 'Poste', 'Nombre de tâches']);

        foreach ($employees as $emp) {
            $lines[] = implode(';', [
                $emp->getId(),
                $emp->getFirstName(),
                $emp->getLastName(),
                $emp->getPhone() ?? '',
                ucfirst($emp->getPosition() ?? 'Non défini'),
                count($emp->getEmployeeTasks()),
            ]);
        }

        // UTF-8 BOM + contenu CSV
        $csvContent = chr(0xEF) . chr(0xBB) . chr(0xBF) . implode("\n", $lines);

        $response = new Response($csvContent);
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="liste_employes_' . date('d-m-Y') . '.csv"');
        $response->headers->set('Cache-Control', 'no-cache, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }

    #[Route('/new', name: 'app_employee_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $employee = new Employee();
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($employee);
            $em->flush();
            $this->addFlash('success', 'Employé ajouté avec succès.');

            return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('employee/new.html.twig', [
            'employee' => $employee,
            'form'     => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_employee_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Employee $employee): Response
    {
        return $this->render('employee/show.html.twig', [
            'employee' => $employee,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_employee_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Employee $employee, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EmployeeType::class, $employee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Employé mis à jour.');

            return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('employee/edit.html.twig', [
            'employee' => $employee,
            'form'     => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_employee_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Employee $employee, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $employee->getId(), (string) $request->request->get('_token'))) {
            $em->remove($employee);
            $em->flush();
            $this->addFlash('success', 'Employé supprimé.');
        } else {
            $this->addFlash('danger', 'Échec de la suppression : Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_employee_index', [], Response::HTTP_SEE_OTHER);
    }
}
