<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Repository\IrrigationSystemRepository;
use Symfony\Component\Validator\Constraints as Assert;
use App\Embeddable\Coordinates;

#[ORM\Entity(repositoryClass: IrrigationSystemRepository::class)]
#[ORM\Table(name: 'irrigation_systems')]
class IrrigationSystem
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

    #[ORM\Column(type: 'string', nullable: false)]
    #[Assert\NotBlank(message: 'Le nom de la zone est obligatoire.')]
    #[Assert\Length(max: 255, maxMessage: 'Le nom de la zone ne peut pas dépasser {{ limit }} caractères.')]
    private string $zone_name;

    public function getZone_name(): string
    {
        return $this->zone_name;
    }

    public function setZone_name(string $zone_name): self
    {
        $this->zone_name = $zone_name;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Assert\NotBlank(message: 'Le débit d’eau est obligatoire.')]
    private ?string $water_flow_rate = null;

    public function getWater_flow_rate(): ?string
    {
        return $this->water_flow_rate;
    }

    public function setWater_flow_rate(string|float|null $water_flow_rate): self
    {
        $this->water_flow_rate = (null === $water_flow_rate) ? null : (string) $water_flow_rate;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    #[Assert\NotBlank(message: 'Le statut est obligatoire.')]
    private ?string $status = null;

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $automatic_mode = null;

    public function isAutomatic_mode(): ?bool
    {
        return $this->automatic_mode;
    }

    public function setAutomatic_mode(?bool $automatic_mode): self
    {
        $this->automatic_mode = $automatic_mode;
        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Assert\NotNull(message: 'La date de dernière activation est obligatoire.')]
    private ?\DateTimeInterface $last_activation_date = null;

    public function getLast_activation_date(): ?\DateTimeInterface
    {
        return $this->last_activation_date;
    }

    protected function setLast_activation_date(?\DateTimeInterface $last_activation_date): self
    {
        $this->last_activation_date = $last_activation_date;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'irrigationSystems')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', onDelete: 'CASCADE', nullable: false)]
    private ?User $user = null;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

    #[ORM\Embedded(class: Coordinates::class, columnPrefix: false)]
    private Coordinates $coordinates;

    public function getLatitude(): ?string
    {
        return $this->coordinates->getLatitude();
    }

    public function getLongitude(): ?string
    {
        return $this->coordinates->getLongitude();
    }

    public function setCoordinates(?string $latitude, ?string $longitude): self
    {
        $this->coordinates = new Coordinates($latitude, $longitude);
        return $this;
    }

    /** @var Collection<int, SoilSensor> */
    #[ORM\OneToMany(targetEntity: SoilSensor::class, mappedBy: 'irrigationSystem', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $soilSensors;

    public function __construct()
    {
        $this->soilSensors = new ArrayCollection();
        $this->coordinates = new Coordinates();
    }

    /**
     * @return Collection<int, SoilSensor>
     */
    public function getSoilSensors(): Collection
    {
        return $this->soilSensors;
    }

    public function addSoilSensor(SoilSensor $soilSensor): self
    {
        if (!$this->getSoilSensors()->contains($soilSensor)) {
            $this->getSoilSensors()->add($soilSensor);
        }
        return $this;
    }

    public function removeSoilSensor(SoilSensor $soilSensor): self
    {
        $this->getSoilSensors()->removeElement($soilSensor);
        return $this;
    }

    public function getZoneName(): ?string
    {
        return $this->zone_name;
    }

    public function setZoneName(string $zone_name): static
    {
        $this->zone_name = $zone_name;

        return $this;
    }

    public function getWaterFlowRate(): ?string
    {
        return $this->water_flow_rate;
    }

    public function setWaterFlowRate(string|float|null $water_flow_rate): static
    {
        $this->water_flow_rate = (null === $water_flow_rate) ? null : (string) $water_flow_rate;

        return $this;
    }

    public function isAutomaticMode(): ?bool
    {
        return $this->automatic_mode;
    }

    public function setAutomaticMode(?bool $automatic_mode): static
    {
        $this->automatic_mode = $automatic_mode;

        return $this;
    }

    public function getLastActivationDate(): ?\DateTimeInterface
    {
        return $this->last_activation_date;
    }

    public function setLastActivationDate(?\DateTimeInterface $last_activation_date): static
    {
        $this->last_activation_date = $last_activation_date;

        return $this;
    }
}
