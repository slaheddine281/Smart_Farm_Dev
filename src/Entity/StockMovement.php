<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\StockMovementRepository;

#[ORM\Entity(repositoryClass: StockMovementRepository::class)]
#[ORM\Table(name: 'stock_movements')]
class StockMovement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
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

    #[ORM\ManyToOne(targetEntity: Stock::class, inversedBy: 'stockMovements')]
    #[ORM\JoinColumn(name: 'stock_id', referencedColumnName: 'id', onDelete: 'CASCADE', nullable: false)]
    private ?Stock $stock = null;

    public function getStock(): ?Stock
    {
        return $this->stock;
    }

    public function setStock(?Stock $stock): self
    {
        $this->stock = $stock;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $movement_type = null;

    public function getMovement_type(): ?string
    {
        return $this->movement_type;
    }

    public function setMovement_type(?string $movement_type): self
    {
        $this->movement_type = $movement_type;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $quantity = null;

    public function getQuantity(): ?float
    {
        return $this->quantity !== null ? (float) $this->quantity : null;
    }

    public function setQuantity(?float $quantity): self
    {
        $this->quantity = $quantity !== null ? (string) $quantity : null;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $movement_date = null;

    public function getMovement_date(): ?\DateTimeInterface
    {
        return $this->movement_date;
    }

    public function setMovement_date(?\DateTimeInterface $movement_date): self
    {
        $this->movement_date = $movement_date;
        return $this;
    }

    public function getMovementType(): ?string
    {
        return $this->movement_type;
    }

    public function setMovementType(?string $movement_type): static
    {
        $this->movement_type = $movement_type;

        return $this;
    }

    public function getMovementDate(): ?\DateTimeInterface
    {
        return $this->movement_date;
    }

    public function setMovementDate(?\DateTimeInterface $movement_date): static
    {
        $this->movement_date = $movement_date;

        return $this;
    }

}
