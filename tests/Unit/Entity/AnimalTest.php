<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Animal;
use PHPUnit\Framework\TestCase;

class AnimalTest extends TestCase
{
    public function testAnimalTypeSetterAndGetter(): void
    {
        $animal = new Animal();
        $animal->setType('Bovin');
        $this->assertEquals('Bovin', $animal->getType());
    }

    public function testAnimalBreedSetterAndGetter(): void
    {
        $animal = new Animal();
        $animal->setBreed('Holstein');
        $this->assertEquals('Holstein', $animal->getBreed());
    }

    public function testAnimalHealthStatusSetterAndGetter(): void
    {
        $animal = new Animal();
        $animal->setHealthStatus('Healthy');
        $this->assertEquals('Healthy', $animal->getHealthStatus());
    }

    public function testAnimalIdIsNullBeforePersist(): void
    {
        $animal = new Animal();
        $this->assertNull($animal->getId());
    }
}
