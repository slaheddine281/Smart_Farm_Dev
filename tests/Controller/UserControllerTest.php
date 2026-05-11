<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Repository\UserRepository;

class UserControllerTest extends WebTestCase
{
    public function testUserList(): void
    {
        $client = static::createClient();
        
        // Simuler un utilisateur admin pour accéder à la liste
        $userRepository = static::getContainer()->get(UserRepository::class);
        $testAdmin = $userRepository->findOneBy(['role' => 'ROLE_ADMIN']);
        
        if ($testAdmin) {
            $client->loginUser($testAdmin);
        }

        $client->request('GET', '/user/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Utilisateurs');
    }

    public function testUserCreation(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/user/new');

        $this->assertResponseIsSuccessful();

        // On peut tester la soumission du formulaire ici si nécessaire
        // Mais pour le TP, vérifier l'accès à la route suffit souvent
    }
}
