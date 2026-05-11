<?php

namespace App\Tests\Unit\Entity;

use App\Entity\IrrigationSystem;
use PHPUnit\Framework\TestCase;

class IrrigationSystemTest extends TestCase
{
    public function testIrrigationSystemZoneNameSetterAndGetter(): void
    {
        $system = new IrrigationSystem();
        $system->setZoneName('Zone Nord');
        $this->assertEquals('Zone Nord', $system->getZoneName());
    }

    public function testIrrigationSystemWaterFlowRate(): void
    {
        $system = new IrrigationSystem();
        $system->setWaterFlowRate(15.5);
        $this->assertEquals(15.5, $system->getWaterFlowRate());
    }

    public function testIrrigationSystemStatusSetterAndGetter(): void
    {
        $system = new IrrigationSystem();
        $system->setStatus('active');
        $this->assertEquals('active', $system->getStatus());
    }

    public function testIrrigationSystemIdIsNullBeforePersist(): void
    {
        $system = new IrrigationSystem();
        $this->assertNull($system->getId());
    }
}
