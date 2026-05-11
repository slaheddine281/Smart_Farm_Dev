<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\SupplierRepository;

use App\Embeddable\Phone;
use App\Embeddable\Email;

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

    #[ORM\Embedded(class: Phone::class, columnPrefix: false)]
    private Phone $phone;

    public function getPhone(): ?string
    {
        return $this->phone->getPhone();
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = new Phone($phone);
        return $this;
    }

    #[ORM\Embedded(class: Email::class, columnPrefix: false)]
    private Email $email;

    public function getEmail(): ?string
    {
        return $this->email->getEmail();
    }

    public function setEmail(?string $email): self
    {
        $this->email = new Email($email);
        return $this;
    }

    /** @var Collection<int, SupplierOrder> */
    #[ORM\OneToMany(targetEntity: SupplierOrder::class, mappedBy: 'supplier', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $supplierOrders;

    public function __construct()
    {
        $this->supplierOrders = new ArrayCollection();
        $this->phone = new Phone();
        $this->email = new Email();
    }

    /**
     * @return Collection<int, SupplierOrder>
     */
    public function getSupplierOrders(): Collection
    {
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
