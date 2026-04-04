<?php

namespace App\Controller;

use App\Repository\AnimalRepository;
use App\Repository\EmployeeRepository;
use App\Repository\CommandeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(AnimalRepository $animalRepo, EmployeeRepository $employeeRepo, CommandeRepository $commandeRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'animalCount' => $animalRepo->count([]),
            'employeeCount' => $employeeRepo->count([]),
            'commandeCount' => $commandeRepo->count([]),
        ]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('home/about.html.twig');
    }

    #[Route('/service', name: 'app_service')]
    public function service(): Response
    {
        return $this->render('home/service.html.twig');
    }

    #[Route('/product', name: 'app_product')]
    public function product(): Response
    {
        return $this->render('home/product.html.twig');
    }

    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response
    {
        return $this->render('home/blog.html.twig');
    }

    #[Route('/blog/detail', name: 'app_detail')]
    public function detail(): Response
    {
        return $this->render('home/detail.html.twig');
    }

    #[Route('/feature', name: 'app_feature')]
    public function feature(): Response
    {
        return $this->render('home/feature.html.twig');
    }

    #[Route('/team', name: 'app_team')]
    public function team(): Response
    {
        return $this->render('home/team.html.twig');
    }

    #[Route('/testimonial', name: 'app_testimonial')]
    public function testimonial(): Response
    {
        return $this->render('home/testimonial.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('home/contact.html.twig');
    }
}