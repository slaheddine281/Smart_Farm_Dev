<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestBasicController extends AbstractController
{
    #[Route('/test-basic', name: 'app_test_basic')]
    public function testBasic(): Response
    {
        return $this->render('debug/basic_test.html.twig');
    }
    
    #[Route('/check-symfony', name: 'app_check_symfony')]
    public function checkSymfony(): Response
    {
        $info = [];
        $info['php_version'] = PHP_VERSION;
        $info['symfony_version'] = \Symfony\Component\HttpKernel\Kernel::VERSION;
        $info['session_status'] = session_status();
        $info['extensions'] = [
            'pdo' => extension_loaded('pdo'),
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'intl' => extension_loaded('intl'),
            'gd' => extension_loaded('gd'),
            'fileinfo' => extension_loaded('fileinfo'),
        ];
        
        return $this->render('debug/symfony_check.html.twig', [
            'info' => $info
        ]);
    }
}
