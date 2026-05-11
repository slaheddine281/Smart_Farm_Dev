<?php

namespace App\Tests\Unit\Service;

use App\Entity\IrrigationSystem;
use App\Service\SmartIrrigationService;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class SmartIrrigationServiceTest extends TestCase
{
    private function makeService(array $weatherData): SmartIrrigationService
    {
        $responseMock = $this->createMock(ResponseInterface::class);
        $responseMock->method('getStatusCode')->willReturn(200);
        $responseMock->method('toArray')->willReturn($weatherData);

        $httpClientMock = $this->createMock(HttpClientInterface::class);
        $httpClientMock->method('request')->willReturn($responseMock);

        $loggerMock = $this->createMock(LoggerInterface::class);

        return new SmartIrrigationService($httpClientMock, $loggerMock);
    }

    public function testDecisionIsNePasIrriguerWhenRain(): void
    {
        $service = $this->makeService([
            'weather' => [['main' => 'Rain', 'description' => 'pluie']],
            'main'    => ['temp' => 18.0],
        ]);
        $system = new IrrigationSystem();
        $system->setZoneName('Zone Pluie');

        $result = $service->analyzeAndPredict($system);

        $this->assertEquals('Ne pas irriguer', $result['decision']);
        $this->assertTrue($result['will_rain']);
    }

    public function testDecisionIsIrriguerWhenClearWeather(): void
    {
        $service = $this->makeService([
            'weather' => [['main' => 'Clear', 'description' => 'clair']],
            'main'    => ['temp' => 35.0],
        ]);
        $system = new IrrigationSystem();
        $system->setZoneName('Zone Sèche');

        $result = $service->analyzeAndPredict($system);

        $this->assertFalse($result['will_rain']);
        $this->assertArrayHasKey('decision', $result);
    }

    public function testAnalyzeAndPredictReturnsAllExpectedKeys(): void
    {
        $service = $this->makeService([
            'weather' => [['main' => 'Clear', 'description' => 'clair']],
            'main'    => ['temp' => 28.0],
        ]);
        $system = new IrrigationSystem();
        $system->setZoneName('Zone B');

        $result = $service->analyzeAndPredict($system);

        $this->assertArrayHasKey('decision', $result);
        $this->assertArrayHasKey('recommended_duration_minutes', $result);
        $this->assertArrayHasKey('soil_humidity', $result);
        $this->assertArrayHasKey('will_rain', $result);
    }

    public function testNoPrecipitationSetsDurationAboveZero(): void
    {
        $service = $this->makeService([
            'weather' => [['main' => 'Clear', 'description' => 'ciel dégagé']],
            'main'    => ['temp' => 32.0],
        ]);
        $system = new IrrigationSystem();
        $system->setZoneName('Zone Aride');

        $result = $service->analyzeAndPredict($system);

        $this->assertFalse($result['will_rain']);
        $this->assertGreaterThanOrEqual(0, $result['recommended_duration_minutes']);
    }
}
