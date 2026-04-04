<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\CommandeRepository;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
#[ORM\Table(name: 'commandes')]
class Commande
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

    #[ORM\Column(type: 'string', nullable: false)]
    private ?string $visiteur_nom = null;

    public function getVisiteur_nom(): ?string
    {
        return $this->visiteur_nom;
    }

    public function setVisiteur_nom(string $visiteur_nom): self
    {
        $this->visiteur_nom = $visiteur_nom;
        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: false)]
    private ?\DateTimeInterface $date_commande = null;

    public function getDate_commande(): ?\DateTimeInterface
    {
        return $this->date_commande;
    }

    public function setDate_commande(\DateTimeInterface $date_commande): self
    {
        $this->date_commande = $date_commande;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: false)]
    private ?float $total_prix = null;

    public function getTotal_prix(): ?float
    {
        return $this->total_prix;
    }

    public function setTotal_prix(float $total_prix): self
    {
        $this->total_prix = $total_prix;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    private ?string $statut = null;

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $stripe_id = null;

    public function getStripe_id(): ?string
    {
        return $this->stripe_id;
    }

    public function setStripe_id(?string $stripe_id): self
    {
        $this->stripe_id = $stripe_id;
        return $this;
    }

    public function getVisiteurNom(): ?string
    {
        return $this->visiteur_nom;
    }

    public function setVisiteurNom(string $visiteur_nom): static
    {
        $this->visiteur_nom = $visiteur_nom;

        return $this;
    }

    public function getDateCommande(): ?\DateTime
    {
        return $this->date_commande;
    }

    public function setDateCommande(\DateTime $date_commande): static
    {
        $this->date_commande = $date_commande;

        return $this;
    }

    public function getTotalPrix(): ?string
    {
        return $this->total_prix;
    }

    public function setTotalPrix(string $total_prix): static
    {
        $this->total_prix = $total_prix;

        return $this;
    }

    public function getStripeId(): ?string
    {
        return $this->stripe_id;
    }

    public function setStripeId(?string $stripe_id): static
    {
        $this->stripe_id = $stripe_id;

        return $this;
    }

}
