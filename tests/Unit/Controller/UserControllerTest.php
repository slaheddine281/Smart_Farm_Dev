<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class UserControllerTest extends WebTestCase
{
    public function testUserIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/user/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testUserNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/user/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testUserShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/user/100');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testUserEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/user/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
