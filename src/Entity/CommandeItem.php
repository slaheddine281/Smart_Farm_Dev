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

    #[ORM\Column(type: 'integer', nullable: false)]
    private ?int $commande_id = null;

    public function getCommande_id(): ?int
    {
        return $this->commande_id;
    }

    public function setCommande_id(int $commande_id): self
    {
        $this->commande_id = $commande_id;
        return $this;
    }

    #[ORM\Column(type: 'integer', nullable: false)]
    private ?int $production_id = null;

    public function getProduction_id(): ?int
    {
        return $this->production_id;
    }

    public function setProduction_id(int $production_id): self
    {
        $this->production_id = $production_id;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    private ?string $production_type = null;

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
    private ?float $quantite_achat = null;

    public function getQuantite_achat(): ?float
    {
        return $this->quantite_achat;
    }

    public function setQuantite_achat(float $quantite_achat): self
    {
        $this->quantite_achat = $quantite_achat;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?float $prix_unitaire = null;

    public function getPrix_unitaire(): ?float
    {
        return $this->prix_unitaire;
    }

    public function setPrix_unitaire(float $prix_unitaire): self
    {
        $this->prix_unitaire = $prix_unitaire;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?float $sous_total = null;

    public function getSous_total(): ?float
    {
        return $this->sous_total;
    }

    public function setSous_total(float $sous_total): self
    {
        $this->sous_total = $sous_total;
        return $this;
    }

    public function getCommandeId(): ?int
    {
        return $this->commande_id;
    }

    public function setCommandeId(int $commande_id): static
    {
        $this->commande_id = $commande_id;

        return $this;
    }

    public function getProductionId(): ?int
    {
        return $this->production_id;
    }

    public function setProductionId(int $production_id): static
    {
        $this->production_id = $production_id;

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

    public function getQuantiteAchat(): ?string
    {
        return $this->quantite_achat;
    }

    public function setQuantiteAchat(string $quantite_achat): static
    {
        $this->quantite_achat = $quantite_achat;

        return $this;
    }

    public function getPrixUnitaire(): ?string
    {
        return $this->prix_unitaire;
    }

    public function setPrixUnitaire(string $prix_unitaire): static
    {
        $this->prix_unitaire = $prix_unitaire;

        return $this;
    }

    public function getSousTotal(): ?string
    {
        return $this->sous_total;
    }

    public function setSousTotal(string $sous_total): static
    {
        $this->sous_total = $sous_total;

        return $this;
    }

}
