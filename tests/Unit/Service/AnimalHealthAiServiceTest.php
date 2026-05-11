<?php

namespace App\Tests\Unit\Service;

use App\Entity\Animal;
use App\Service\AnimalHealthAiService;
use Endroid\QrCode\Builder\BuilderInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AnimalHealthAiServiceTest extends TestCase
{
    private function makeService(): AnimalHealthAiService
    {
        $urlGeneratorMock = $this->createMock(UrlGeneratorInterface::class);
        $urlGeneratorMock->method('generate')->willReturn('/animal/1/qrcode');
        $qrBuilderMock = $this->createMock(BuilderInterface::class);
        return new AnimalHealthAiService($urlGeneratorMock, $qrBuilderMock);
    }

    public function testPredictDietForBovinReturnsValidKeys(): void
    {
        $animal = new Animal();
        $animal->setType('bovin');
        $animal->setHealthStatus('Healthy');

        $result = $this->makeService()->predictDietAndHealth($animal);

        $this->assertArrayHasKey('predicted_calories_kcal', $result);
        $this->assertArrayHasKey('diet_recommendation', $result);
        $this->assertArrayHasKey('health_risk_assessment', $result);
    }

    public function testPredictHealthForSickAnimalReturnsHighRisk(): void
    {
        $animal = new Animal();
        $animal->setType('ovin');
        $animal->setHealthStatus('Malade');

        $result = $this->makeService()->predictDietAndHealth($animal);

        $this->assertEquals('Élevé (Intervention requise)', $result['health_risk_assessment']);
    }

    public function testPredictDietForCaprinReturnsValidResult(): void
    {
        $animal = new Animal();
        $animal->setType('caprin');
        $animal->setHealthStatus('Healthy');

        $result = $this->makeService()->predictDietAndHealth($animal);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('diet_recommendation', $result);
    }

    public function testPredictDietResultIsNotEmpty(): void
    {
        $animal = new Animal();
        $animal->setType('bovin');
        $animal->setHealthStatus('Healthy');

        $result = $this->makeService()->predictDietAndHealth($animal);

        $this->assertNotEmpty($result);
        $this->assertNotEmpty($result['diet_recommendation']);
    }
}
