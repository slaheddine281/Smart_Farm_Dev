<?php

namespace App\Service;

use App\Entity\Stock;

class StockManager
{
    public function validate(Stock $stock): bool
    {
        if (empty($stock->getName())) {
            throw new \InvalidArgumentException('Le nom est obligatoire');
        }

        if ($stock->getQuantity() < 0) {
            throw new \InvalidArgumentException('La quantité ne peut pas être négative');
        }

        return true;
    }
}
