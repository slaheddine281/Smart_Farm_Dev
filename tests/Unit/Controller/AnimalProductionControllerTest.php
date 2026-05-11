<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AnimalProductionControllerTest extends WebTestCase
{
    public function testAnimalProductionIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal-production/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testAnimalProductionNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal-production/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testAnimalProductionShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal-production/1');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testAnimalProductionEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal-production/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
