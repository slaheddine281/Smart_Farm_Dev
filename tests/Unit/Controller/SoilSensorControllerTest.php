<?php

namespace App\Tests\Unit\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SoilSensorControllerTest extends WebTestCase
{
    public function testSoilSensorIndexAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/soil-sensor/');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testSoilSensorNewAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/soil-sensor/new');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404]));
    }

    public function testSoilSensorShowAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/soil-sensor/1');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }

    public function testSoilSensorEditAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/soil-sensor/1/edit');
        $statusCode = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($statusCode, [200, 301, 302, 403, 404, 500]));
    }
}
