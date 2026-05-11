<?php

namespace App\Controller;

use App\Service\UserSegmentationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/users/segmentation')]
class UserSegmentationController extends AbstractController
{
    #[Route('/', name: 'app_admin_user_segmentation', methods: ['GET'])]
    public function index(UserSegmentationService $segmentationService): Response
    {
        // Require ADMIN role to access this AI feature
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        try {
            // Run K-Means with 3 clusters
            $clusters = $segmentationService->segmentUsers(3);
            $error = null;
        } catch (\Exception $e) {
            $clusters = [];
            $error = "Erreur lors de l'exécution de l'algorithme K-Means: " . $e->getMessage();
        }

        return $this->render('admin/user_segmentation/index.html.twig', [
            'clusters' => $clusters,
            'error' => $error
        ]);
    }
}
