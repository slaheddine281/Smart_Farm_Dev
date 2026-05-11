<?php

namespace App\Controller;

use App\Entity\Animal;
use App\Form\AnimalType;
use App\Service\AnimalHealthAiService;
use App\Entity\WeightHistory;
use App\Repository\AnimalRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/animal')]
#[IsGranted('ROLE_USER')]
final class AnimalController extends AbstractController
{
    #[Route(name: 'app_animal_index', methods: ['GET'])]
    public function index(AnimalRepository $animalRepository): Response
    {
        return $this->render('animal/index.html.twig', [
            'animals' => $animalRepository->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/ajax/search', name: 'app_animal_ajax_search', methods: ['GET'])]
    public function ajaxSearch(Request $request, AnimalRepository $animalRepository): Response
    {
        $search = (string) $request->query->get('q');
        $sortBy = (string) $request->query->get('sortBy', 'id');
        $order = (string) $request->query->get('order', 'DESC');

        $animals = $animalRepository->searchAndSort($search, $sortBy, $order);

        return $this->render('animal/_list.html.twig', [
            'animals' => $animals,
        ]);
    }

    #[Route('/new', name: 'app_animal_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $animal = new Animal();
        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($animal);
            $entityManager->flush();

            return $this->redirectToRoute('app_animal_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('animal/new.html.twig', [
            'animal' => $animal,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_animal_show', methods: ['GET'])]
    public function show(Animal $animal, AnimalHealthAiService $animalHealthAiService): Response
    {
        $aiPrediction = $animalHealthAiService->predictDietAndHealth($animal);
        $qrCodeDataUri = $animalHealthAiService->generateAnimalQrCode($animal);

        return $this->render('animal/show.html.twig', [
            'animal' => $animal,
            'ai_prediction' => $aiPrediction,
            'qr_code' => $qrCodeDataUri,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_animal_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Animal $animal, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_animal_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('animal/edit.html.twig', [
            'animal' => $animal,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_animal_delete', methods: ['POST'])]
    public function delete(Request $request, Animal $animal, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$animal->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($animal);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_animal_index', [], Response::HTTP_SEE_OTHER);
    }


    #[Route('/{id}/weight', name: 'app_animal_record_weight', methods: ['POST'])]
    public function recordWeight(Request $request, Animal $animal, EntityManagerInterface $entityManager): Response
    {
        $weight = $request->request->get('weight');
        if ($weight) {
            $history = new WeightHistory();
            $history->setAnimal($animal);
            $history->setWeight((float)$weight);
            $history->setDateRecorded(new \DateTime());
            
            $entityManager->persist($history);
            $entityManager->flush();
            
            $this->addFlash('success', 'Poids enregistré avec succès !');
        }
        
        return $this->redirectToRoute('app_animal_show', ['id' => $animal->getId()]);
    }
}
