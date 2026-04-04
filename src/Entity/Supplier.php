<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\SupplierRepository;

#[ORM\Entity(repositoryClass: SupplierRepository::class)]
#[ORM\Table(name: 'suppliers')]
class Supplier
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

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $phone = null;

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $email = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    #[ORM\OneToMany(targetEntity: SupplierOrder::class, mappedBy: 'supplier')]
    private Collection $supplierOrders;

    public function __construct()
    {
        $this->supplierOrders = new ArrayCollection();
    }

    /**
     * @return Collection<int, SupplierOrder>
     */
    public function getSupplierOrders(): Collection
    {
        if (!$this->supplierOrders instanceof Collection) {
            $this->supplierOrders = new ArrayCollection();
        }
        return $this->supplierOrders;
    }

    public function addSupplierOrder(SupplierOrder $supplierOrder): self
    {
        if (!$this->getSupplierOrders()->contains($supplierOrder)) {
            $this->getSupplierOrders()->add($supplierOrder);
        }
        return $this;
    }

    public function removeSupplierOrder(SupplierOrder $supplierOrder): self
    {
        $this->getSupplierOrders()->removeElement($supplierOrder);
        return $this;
    }

}
