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

    #[ORM\ManyToOne(targetEntity: Animal::class)]
    #[ORM\JoinColumn(name: "animal_id", referencedColumnName: "id", nullable: true)]
    private ?Animal $animal = null;

    public function getAnimal(): ?Animal
    {
        return $this->animal;
    }

    public function setAnimal(?Animal $animal): self
    {
        $this->animal = $animal;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $quality = null;

    public function getQuality(): ?string
    {
        return $this->quality;
    }

    public function setQuality(?string $quality): self
    {
        $this->quality = $quality;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $unit = 'kg';

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): self
    {
        $this->unit = $unit;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: Employee::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Employee $collectedBy = null;

    public function getCollectedBy(): ?Employee
    {
        return $this->collectedBy;
    }

    public function setCollectedBy(?Employee $collectedBy): self
    {
        $this->collectedBy = $collectedBy;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $storageLocation = null;

    public function getStorageLocation(): ?string
    {
        return $this->storageLocation;
    }

    public function setStorageLocation(?string $storageLocation): self
    {
        $this->storageLocation = $storageLocation;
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
    private ?string $quantity = null;

    public function getQuantity(): ?float
    {
        return $this->quantity !== null ? (float) $this->quantity : null;
    }

    public function setQuantity(string|float|null $quantity): self
    {
        $this->quantity = (null === $quantity) ? null : (string) $quantity;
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


    public function getProductionType(): ?string
    {
        return $this->production_type;
    }

    public function setProductionType(?string $production_type): static
    {
        $this->production_type = $production_type;

        return $this;
    }

    public function getProductionDate(): ?\DateTimeInterface
    {
        return $this->production_date;
    }

    public function setProductionDate(?\DateTimeInterface $production_date): static
    {
        $this->production_date = $production_date;

        return $this;
    }

}
