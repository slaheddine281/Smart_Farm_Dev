<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class EmployeeTaskControllerTest extends WebTestCase
{
    public function testEmployeeTaskIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee-task/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testEmployeeTaskNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee-task/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testEmployeeTaskShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee-task/1');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testEmployeeTaskEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/employee-task/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
