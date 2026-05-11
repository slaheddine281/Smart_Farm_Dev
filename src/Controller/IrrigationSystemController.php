<?php

namespace App\Controller;

use App\Entity\IrrigationSystem;
use App\Entity\User;
use App\Service\SmartIrrigationService;
use App\Form\IrrigationSystemType;
use App\Repository\IrrigationSystemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/irrigation')]
#[IsGranted('ROLE_USER')]
class IrrigationSystemController extends AbstractController
{
    #[Route('', name: 'app_irrigation_index', methods: ['GET'])]
    public function index(IrrigationSystemRepository $irrigationSystemRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('irrigation/index.html.twig', [
            'irrigation_systems' => $irrigationSystemRepository->findByOwnerWithSoilSensors($user),
        ]);
    }

    #[Route('/new', name: 'app_irrigation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $entity = new IrrigationSystem();
        $entity->setUser($user);

        $form = $this->createForm(IrrigationSystemType::class, $entity, ['include_owner' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entity->setUser($user);
            $em->persist($entity);
            $em->flush();
            $this->addFlash('success', 'Système d’irrigation enregistré.');

            return $this->redirectToRoute('app_irrigation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('irrigation/new.html.twig', [
            'irrigation_system' => $entity,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_irrigation_show', methods: ['GET'])]
    public function show(IrrigationSystem $irrigationSystem, SmartIrrigationService $smartIrrigationService): Response
    {
        $this->denyAccessUnlessOwner($irrigationSystem);

        $aiPrediction = $smartIrrigationService->analyzeAndPredict($irrigationSystem);

        return $this->render('irrigation/show.html.twig', [
            'irrigation_system' => $irrigationSystem,
            'ai_prediction' => $aiPrediction,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_irrigation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, IrrigationSystem $irrigationSystem, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessOwner($irrigationSystem);

        $form = $this->createForm(IrrigationSystemType::class, $irrigationSystem, ['include_owner' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var User $user */
            $user = $this->getUser();
            $irrigationSystem->setUser($user);
            $em->flush();
            $this->addFlash('success', 'Modifications enregistrées.');

            return $this->redirectToRoute('app_irrigation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('irrigation/edit.html.twig', [
            'irrigation_system' => $irrigationSystem,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_irrigation_delete', methods: ['POST'])]
    public function delete(Request $request, IrrigationSystem $irrigationSystem, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessOwner($irrigationSystem);

        if ($this->isCsrfTokenValid('delete'.$irrigationSystem->getId(), (string) $request->request->get('_token'))) {
            $em->remove($irrigationSystem);
            $em->flush();
            $this->addFlash('success', 'Supprimé.');
        }

        return $this->redirectToRoute('app_irrigation_index', [], Response::HTTP_SEE_OTHER);
    }

    private function denyAccessUnlessOwner(IrrigationSystem $irrigationSystem): void
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return;
        }
        /** @var User|null $user */
        $user = $this->getUser();
        if (!$user || $irrigationSystem->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }
    }
}
