<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\SupplierOrderRepository;

#[ORM\Entity(repositoryClass: SupplierOrderRepository::class)]
#[ORM\Table(name: 'supplier_orders')]
class SupplierOrder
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

    #[ORM\ManyToOne(targetEntity: Supplier::class, inversedBy: 'supplierOrders')]
    #[ORM\JoinColumn(name: 'supplier_id', referencedColumnName: 'id', onDelete: 'CASCADE', nullable: false)]
    private ?Supplier $supplier = null;

    public function getSupplier(): ?Supplier
    {
        return $this->supplier;
    }

    public function setSupplier(?Supplier $supplier): self
    {
        $this->supplier = $supplier;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $product_name = null;

    public function getProduct_name(): ?string
    {
        return $this->product_name;
    }

    public function setProduct_name(?string $product_name): self
    {
        $this->product_name = $product_name;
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
    private ?\DateTimeInterface $order_date = null;

    public function getOrder_date(): ?\DateTimeInterface
    {
        return $this->order_date;
    }

    public function setOrder_date(?\DateTimeInterface $order_date): self
    {
        $this->order_date = $order_date;
        return $this;
    }

    public function getProductName(): ?string
    {
        return $this->product_name;
    }

    public function setProductName(?string $product_name): static
    {
        $this->product_name = $product_name;

        return $this;
    }

    public function getOrderDate(): ?\DateTimeInterface
    {
        return $this->order_date;
    }

    public function setOrderDate(?\DateTimeInterface $order_date): static
    {
        $this->order_date = $order_date;

        return $this;
    }

}
