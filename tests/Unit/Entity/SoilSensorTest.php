<?php

namespace App\Tests\Unit\Entity;

use App\Entity\SoilSensor;
use App\Entity\IrrigationSystem;
use PHPUnit\Framework\TestCase;

class SoilSensorTest extends TestCase
{
    public function testSoilSensorLocationSetterAndGetter(): void
    {
        $sensor = new SoilSensor();
        $sensor->setLocation('Champ Nord');
        $this->assertEquals('Champ Nord', $sensor->getLocation());
    }

    public function testSoilSensorHumiditySetterAndGetter(): void
    {
        $sensor = new SoilSensor();
        $sensor->setHumidityLevel(65.0);
        $this->assertEquals(65.0, $sensor->getHumidityLevel());
    }

    public function testSoilSensorLinkedToIrrigationSystem(): void
    {
        $system = new IrrigationSystem();
        $system->setZoneName('Zone A');
        $sensor = new SoilSensor();
        $sensor->setIrrigationSystem($system);
        $this->assertSame($system, $sensor->getIrrigationSystem());
    }

    public function testSoilSensorHumidityIsNullByDefault(): void
    {
        $sensor = new SoilSensor();
        $this->assertNull($sensor->getHumidityLevel());
        $this->assertNull($sensor->getTemperature());
    }
}
