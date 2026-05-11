<?php

namespace App\Embeddable;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Embeddable]
class Phone
{
    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    #[Assert\Regex(pattern: '/^\+?[0-9\s\-]+$/', message: 'Le numéro de téléphone n\'est pas valide.')]
    private ?string $phone = null;

    public function __construct(?string $phone = null)
    {
        $this->phone = $phone;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function __toString(): string
    {
        return (string) $this->phone;
    }
}
