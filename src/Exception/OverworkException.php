<?php

namespace App\Exception;

use Exception;

class OverworkException extends Exception
{
    public function __construct(string $message = "La charge de travail quotidienne ne peut pas dépasser 8 heures.", int $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
