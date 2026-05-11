<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Animal;
use App\Entity\AnimalProduction;
use App\Entity\Employee;
use PHPUnit\Framework\TestCase;

class AnimalProductionTest extends TestCase
{
    public function testAnimalProductionTypeSetterAndGetter(): void
    {
        $prod = new AnimalProduction();
        $prod->setProductionType('Lait');
        $this->assertEquals('Lait', $prod->getProductionType());
    }

    public function testAnimalProductionQuantitySetterAndGetter(): void
    {
        $prod = new AnimalProduction();
        $prod->setQuantity(250.5);
        $this->assertEquals(250.5, $prod->getQuantity());
    }

    public function testAnimalProductionRelationSetterAndGetter(): void
    {
        $prod = new AnimalProduction();
        $animal = new Animal();
        $employee = new Employee();
        
        $prod->setAnimal($animal);
        $prod->setCollectedBy($employee);
        $prod->setQuality('Premium');
        $prod->setUnit('Litre');
        $prod->setStorageLocation('Tank A');

        $this->assertSame($animal, $prod->getAnimal());
        $this->assertSame($employee, $prod->getCollectedBy());
        $this->assertEquals('Premium', $prod->getQuality());
        $this->assertEquals('Litre', $prod->getUnit());
        $this->assertEquals('Tank A', $prod->getStorageLocation());
    }

    public function testAnimalProductionDefaultValues(): void
    {
        $prod = new AnimalProduction();
        $this->assertNull($prod->getQuantity());
        $this->assertEquals('kg', $prod->getUnit());
        $this->assertNull($prod->getAnimal());
        $this->assertNull($prod->getStorageLocation());
    }
}
