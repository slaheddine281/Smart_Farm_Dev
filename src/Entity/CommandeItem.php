<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\CommandeItemRepository;

#[ORM\Entity(repositoryClass: CommandeItemRepository::class)]
#[ORM\Table(name: 'commande_items')]
class CommandeItem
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

    #[ORM\ManyToOne(targetEntity: Commande::class)]
    #[ORM\JoinColumn(name: 'commande_id', referencedColumnName: 'id', nullable: false)]
    private Commande $commande;

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(Commande $commande): self
    {
        $this->commande = $commande;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: AnimalProduction::class)]
    #[ORM\JoinColumn(name: 'production_id', referencedColumnName: 'id', nullable: false)]
    private AnimalProduction $production;

    public function getProduction(): ?AnimalProduction
    {
        return $this->production;
    }

    public function setProduction(AnimalProduction $production): self
    {
        $this->production = $production;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    private string $production_type;

    public function getProduction_type(): ?string
    {
        return $this->production_type;
    }

    public function setProduction_type(string $production_type): self
    {
        $this->production_type = $production_type;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?string $quantite_achat = null;

    public function getQuantite_achat(): ?float
    {
        return $this->quantite_achat !== null ? (float) $this->quantite_achat : null;
    }

    public function setQuantite_achat(float $quantite_achat): self
    {
        $this->quantite_achat = (string) $quantite_achat;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?string $prix_unitaire = null;

    public function getPrix_unitaire(): ?float
    {
        return $this->prix_unitaire !== null ? (float) $this->prix_unitaire : null;
    }

    public function setPrix_unitaire(float $prix_unitaire): self
    {
        $this->prix_unitaire = (string) $prix_unitaire;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?string $sous_total = null;

    public function getSous_total(): ?float
    {
        return $this->sous_total !== null ? (float) $this->sous_total : null;
    }

    public function setSous_total(float $sous_total): self
    {
        $this->sous_total = (string) $sous_total;
        return $this;
    }



    public function getProductionType(): ?string
    {
        return $this->production_type;
    }

    public function setProductionType(string $production_type): static
    {
        $this->production_type = $production_type;

        return $this;
    }

    public function getQuantiteAchat(): ?float
    {
        return $this->quantite_achat !== null ? (float) $this->quantite_achat : null;
    }

    public function setQuantiteAchat(float $quantite_achat): static
    {
        $this->quantite_achat = (string) $quantite_achat;

        return $this;
    }


    public function getPrixUnitaire(): ?float
    {
        return $this->prix_unitaire !== null ? (float) $this->prix_unitaire : null;
    }

    public function setPrixUnitaire(float $prix_unitaire): static
    {
        $this->prix_unitaire = (string) $prix_unitaire;

        return $this;
    }


    public function getSousTotal(): ?float
    {
        return $this->sous_total !== null ? (float) $this->sous_total : null;
    }

    public function setSousTotal(float $sous_total): static
    {
        $this->sous_total = (string) $sous_total;

        return $this;
    }


}
