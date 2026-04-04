<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestLoginController extends AbstractController
{
    #[Route('/test-login-page', name: 'app_test_login_page')]
    public function testLoginPage(): Response
    {
        return $this->render('security/simple_login.html.twig');
    }
}
