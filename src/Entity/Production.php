<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\ProductionRepository;

#[ORM\Entity(repositoryClass: ProductionRepository::class)]
#[ORM\Table(name: 'production')]
class Production
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $idProduction = null;

    public function getIdProduction(): ?int
    {
        return $this->idProduction;
    }

    public function setIdProduction(int $idProduction): self
    {
        $this->idProduction = $idProduction;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    private string $categorieProduction;

    public function getCategorieProduction(): ?string
    {
        return $this->categorieProduction;
    }

    public function setCategorieProduction(string $categorieProduction): self
    {
        $this->categorieProduction = $categorieProduction;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    private string $nomProduit;

    public function getNomProduit(): ?string
    {
        return $this->nomProduit;
    }

    public function setNomProduit(string $nomProduit): self
    {
        $this->nomProduit = $nomProduit;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: false)]
    private \DateTimeInterface $dateProduction;

    public function getDateProduction(): ?\DateTimeInterface
    {
        return $this->dateProduction;
    }

    public function setDateProduction(\DateTimeInterface $dateProduction): self
    {
        $this->dateProduction = $dateProduction;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?string $quantiteProduite = null;

    public function getQuantiteProduite(): ?float
    {
        return $this->quantiteProduite !== null ? (float) $this->quantiteProduite : null;
    }

    public function setQuantiteProduite(float $quantiteProduite): self
    {
        $this->quantiteProduite = (string) $quantiteProduite;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $uniteProduction = null;

    public function getUniteProduction(): ?string
    {
        return $this->uniteProduction;
    }

    public function setUniteProduction(?string $uniteProduction): self
    {
        $this->uniteProduction = $uniteProduction;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?string $quantiteVendable = null;

    public function getQuantiteVendable(): ?float
    {
        return $this->quantiteVendable !== null ? (float) $this->quantiteVendable : null;
    }

    public function setQuantiteVendable(float $quantiteVendable): self
    {
        $this->quantiteVendable = (string) $quantiteVendable;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $quantitePerdue = null;

    public function getQuantitePerdue(): ?float
    {
        return $this->quantitePerdue !== null ? (float) $this->quantitePerdue : null;
    }

    public function setQuantitePerdue(?float $quantitePerdue): self
    {
        $this->quantitePerdue = $quantitePerdue !== null ? (string) $quantitePerdue : null;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $tauxPerte = null;

    public function getTauxPerte(): ?float
    {
        return $this->tauxPerte !== null ? (float) $this->tauxPerte : null;
    }

    public function setTauxPerte(?float $tauxPerte): self
    {
        $this->tauxPerte = $tauxPerte !== null ? (string) $tauxPerte : null;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $qualite = null;

    public function getQualite(): ?string
    {
        return $this->qualite;
    }

    public function setQualite(?string $qualite): self
    {
        $this->qualite = $qualite;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $coutProduction = null;

    public function getCoutProduction(): ?float
    {
        return $this->coutProduction !== null ? (float) $this->coutProduction : null;
    }

    public function setCoutProduction(?float $coutProduction): self
    {
        $this->coutProduction = $coutProduction !== null ? (string) $coutProduction : null;
        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: false)]
    private \DateTimeInterface $dateCreation;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
    }

    public function getDateCreation(): \DateTimeInterface
    {
        return $this->dateCreation;
    }

    protected function setDateCreation(\DateTimeInterface $dateCreation): self
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    #[ORM\OneToOne(targetEntity: Stock::class)]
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

}
