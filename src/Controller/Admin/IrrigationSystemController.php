<?php

namespace App\Controller\Admin;

use App\Entity\IrrigationSystem;
use App\Form\IrrigationSystemType;
use App\Repository\IrrigationSystemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/irrigation-system')]
#[IsGranted('ROLE_ADMIN')]
class IrrigationSystemController extends AbstractController
{
    #[Route('', name: 'app_admin_irrigation_index', methods: ['GET'])]
    public function index(IrrigationSystemRepository $irrigationSystemRepository): Response
    {
        return $this->render('admin/irrigation_system/index.html.twig', [
            'irrigation_systems' => $irrigationSystemRepository->searchForAdmin(null, 'id', 'DESC', 'all'),
            'stats' => $irrigationSystemRepository->getAdminStatistics(),
        ]);
    }

    #[Route('/search-ajax', name: 'app_admin_irrigation_search_ajax', methods: ['GET'])]
    public function searchAjax(Request $request, IrrigationSystemRepository $irrigationSystemRepository): Response
    {
        $search = (string) $request->query->get('search');
        $sortBy = (string) $request->query->get('sortBy', 'id');
        $order = (string) $request->query->get('order', 'DESC');
        $auto = (string) $request->query->get('auto', 'all');
        if (!\in_array($auto, ['all', '0', '1'], true)) {
            $auto = 'all';
        }
        if (!\in_array($sortBy, ['id', 'zone', 'status', 'user'], true)) {
            $sortBy = 'id';
        }
        if (!\in_array(strtoupper($order), ['ASC', 'DESC'], true)) {
            $order = 'DESC';
        }

        $list = $irrigationSystemRepository->searchForAdmin($search !== '' ? $search : null, $sortBy, $order, $auto);

        return $this->render('admin/irrigation_system/_table_body.html.twig', [
            'irrigation_systems' => $list,
        ]);
    }

    #[Route('/new', name: 'app_admin_irrigation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $entity = new IrrigationSystem();
        $form = $this->createForm(IrrigationSystemType::class, $entity, ['include_owner' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($entity);
            $em->flush();
            $this->addFlash('success', 'Système d’irrigation enregistré.');

            return $this->redirectToRoute('app_admin_irrigation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/irrigation_system/new.html.twig', [
            'irrigation_system' => $entity,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_irrigation_show', methods: ['GET'])]
    public function show(IrrigationSystem $irrigationSystem): Response
    {
        return $this->render('admin/irrigation_system/show.html.twig', [
            'irrigation_system' => $irrigationSystem,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_irrigation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, IrrigationSystem $irrigationSystem, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(IrrigationSystemType::class, $irrigationSystem, ['include_owner' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Modifications enregistrées.');

            return $this->redirectToRoute('app_admin_irrigation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/irrigation_system/edit.html.twig', [
            'irrigation_system' => $irrigationSystem,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_irrigation_delete', methods: ['POST'])]
    public function delete(Request $request, IrrigationSystem $irrigationSystem, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$irrigationSystem->getId(), (string) $request->request->get('_token'))) {
            $em->remove($irrigationSystem);
            $em->flush();
            $this->addFlash('success', 'Supprimé.');
        }

        return $this->redirectToRoute('app_admin_irrigation_index', [], Response::HTTP_SEE_OTHER);
    }
}
