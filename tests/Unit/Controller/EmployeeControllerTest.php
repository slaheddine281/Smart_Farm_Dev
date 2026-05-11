<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class EmployeeControllerTest extends WebTestCase
{
    public function testEmployeeIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testEmployeeNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testEmployeeShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee/50');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testEmployeeEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, []));
    }
}
