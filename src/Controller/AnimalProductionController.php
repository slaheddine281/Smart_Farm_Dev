<?php

namespace App\Controller;

use App\Entity\AnimalProduction;
use App\Entity\Commande;
use App\Form\AnimalProductionType;
use App\Repository\AnimalProductionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/animal-production')]
#[IsGranted('ROLE_USER')]
final class AnimalProductionController extends AbstractController
{
    #[Route(name: 'app_animal_production_index', methods: ['GET'])]
    public function index(AnimalProductionRepository $repository): Response
    {
        return $this->render('animal_production/index.html.twig', [
            'animal_productions' => $repository->findBy([], ['production_date' => 'DESC']),
        ]);
    }

    #[Route('/ajax/search', name: 'app_animal_production_ajax_search', methods: ['GET'])]
    public function ajaxSearch(Request $request, AnimalProductionRepository $repository): Response
    {
        $search = (string) $request->query->get('q');
        $sortBy = (string) $request->query->get('sortBy', 'date');
        $order = (string) $request->query->get('order', 'DESC');

        $productions = $repository->searchAndSort($search, $sortBy, $order);

        return $this->render('animal_production/_list.html.twig', [
            'animal_productions' => $productions,
        ]);
    }

    #[Route('/new', name: 'app_animal_production_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $animalProduction = new AnimalProduction();
        $form = $this->createForm(AnimalProductionType::class, $animalProduction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($animalProduction);
            $entityManager->flush();

            $this->addFlash('success', 'Production enregistrée avec succès.');
            return $this->redirectToRoute('app_animal_production_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('animal_production/new.html.twig', [
            'animal_production' => $animalProduction,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_animal_production_show', methods: ['GET'])]
    public function show(AnimalProduction $animalProduction): Response
    {
        return $this->render('animal_production/show.html.twig', [
            'animal_production' => $animalProduction,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_animal_production_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, AnimalProduction $animalProduction, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AnimalProductionType::class, $animalProduction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Production mise à jour avec succès.');
            return $this->redirectToRoute('app_animal_production_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('animal_production/edit.html.twig', [
            'animal_production' => $animalProduction,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_animal_production_delete', methods: ['POST'])]
    public function delete(Request $request, AnimalProduction $animalProduction, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$animalProduction->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($animalProduction);
            $entityManager->flush();
            $this->addFlash('success', 'Production supprimée.');
        }

        return $this->redirectToRoute('app_animal_production_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/pay', name: 'app_animal_production_pay', methods: ['GET'])]
    public function pay(AnimalProduction $production, EntityManagerInterface $entityManager): Response
    {
        $commande = new Commande();
        $commande->setVisiteurNom($this->getUser() ? $this->getUser()->getUserIdentifier() : 'Client Anonyme');
        $commande->setVisiteurEmail($this->getUser() ? $this->getUser()->getUserIdentifier() : 'client@example.com');
        $commande->setDateCommande(new \DateTime());
        $commande->setStatut('En attente');
        
        $prixTotal = ($production->getQuantity() ?? 0.0) * 5.0;
        $commande->setTotalPrix($prixTotal);

        $entityManager->persist($commande);
        $entityManager->flush();

        return $this->redirectToRoute('app_payment_checkout', ['id' => $commande->getId()]);
    }
}
