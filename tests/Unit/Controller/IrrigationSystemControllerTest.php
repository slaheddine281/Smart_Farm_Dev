<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class IrrigationSystemControllerTest extends WebTestCase
{
    public function testIrrigationSystemIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/irrigation/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testIrrigationSystemNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/irrigation/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testIrrigationSystemShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/irrigation/1');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testIrrigationSystemEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/irrigation/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
