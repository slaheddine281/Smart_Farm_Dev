<?php

namespace App\Tests\Service;

use App\Entity\Stock;
use App\Service\StockManager;
use PHPUnit\Framework\TestCase;

class StockManagerTest extends TestCase
{
    public function testValidStock()
    {
        $stock = new Stock();
        $stock->setName('Engrais Organique');
        $stock->setQuantity(50.0);
        
        $manager = new StockManager();
        $this->assertTrue($manager->validate($stock));
    }

    public function testStockWithoutName()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Le nom est obligatoire');
        
        $stock = new Stock();
        $stock->setQuantity(10.0);
        
        $manager = new StockManager();
        $manager->validate($stock);
    }

    public function testStockWithNegativeQuantity()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('La quantité ne peut pas être négative');
        
        $stock = new Stock();
        $stock->setName('Blé');
        $stock->setQuantity(-5.0);
        
        $manager = new StockManager();
        $manager->validate($stock);
    }
}
