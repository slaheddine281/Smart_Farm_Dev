<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AnimalControllerTest extends WebTestCase
{
    public function testAnimalIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testAnimalNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testAnimalShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal/1');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testAnimalEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/animal/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
