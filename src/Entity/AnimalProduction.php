<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\AnimalProductionRepository;

#[ORM\Entity(repositoryClass: AnimalProductionRepository::class)]
#[ORM\Table(name: 'animal_production')]
class AnimalProduction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', nullable: false)]
    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $animal_id = null;

    public function getAnimal_id(): ?int
    {
        return $this->animal_id;
    }

    public function setAnimal_id(?int $animal_id): self
    {
        $this->animal_id = $animal_id;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $production_type = null;

    public function getProduction_type(): ?string
    {
        return $this->production_type;
    }

    public function setProduction_type(?string $production_type): self
    {
        $this->production_type = $production_type;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?float $quantity = null;

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(?float $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $production_date = null;

    public function getProduction_date(): ?\DateTimeInterface
    {
        return $this->production_date;
    }

    public function setProduction_date(?\DateTimeInterface $production_date): self
    {
        $this->production_date = $production_date;
        return $this;
    }

    public function getAnimalId(): ?int
    {
        return $this->animal_id;
    }

    public function setAnimalId(?int $animal_id): static
    {
        $this->animal_id = $animal_id;

        return $this;
    }

    public function getProductionType(): ?string
    {
        return $this->production_type;
    }

    public function setProductionType(?string $production_type): static
    {
        $this->production_type = $production_type;

        return $this;
    }

    public function getProductionDate(): ?\DateTime
    {
        return $this->production_date;
    }

    public function setProductionDate(?\DateTime $production_date): static
    {
        $this->production_date = $production_date;

        return $this;
    }

}
