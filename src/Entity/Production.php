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
    private ?string $categorieProduction = null;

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
    private ?string $nomProduit = null;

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
    private ?\DateTimeInterface $dateProduction = null;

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
    private ?float $quantiteProduite = null;

    public function getQuantiteProduite(): ?float
    {
        return $this->quantiteProduite;
    }

    public function setQuantiteProduite(float $quantiteProduite): self
    {
        $this->quantiteProduite = $quantiteProduite;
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
    private ?float $quantiteVendable = null;

    public function getQuantiteVendable(): ?float
    {
        return $this->quantiteVendable;
    }

    public function setQuantiteVendable(float $quantiteVendable): self
    {
        $this->quantiteVendable = $quantiteVendable;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?float $quantitePerdue = null;

    public function getQuantitePerdue(): ?float
    {
        return $this->quantitePerdue;
    }

    public function setQuantitePerdue(?float $quantitePerdue): self
    {
        $this->quantitePerdue = $quantitePerdue;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?float $tauxPerte = null;

    public function getTauxPerte(): ?float
    {
        return $this->tauxPerte;
    }

    public function setTauxPerte(?float $tauxPerte): self
    {
        $this->tauxPerte = $tauxPerte;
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
    private ?float $coutProduction = null;

    public function getCoutProduction(): ?float
    {
        return $this->coutProduction;
    }

    public function setCoutProduction(?float $coutProduction): self
    {
        $this->coutProduction = $coutProduction;
        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: false)]
    private ?\DateTimeInterface $dateCreation = null;

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): self
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    #[ORM\OneToOne(targetEntity: Stock::class, mappedBy: 'production')]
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
