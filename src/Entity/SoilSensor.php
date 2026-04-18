<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\SoilSensorRepository;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoilSensorRepository::class)]
#[ORM\Table(name: 'soil_sensor')]
class SoilSensor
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
    #[Assert\NotBlank(message: 'L’emplacement du capteur est obligatoire.')]
    #[Assert\Length(max: 255, maxMessage: 'L’emplacement ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $location = null;

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): self
    {
        $this->location = $location;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Assert\NotNull(message: 'L’humidité du sol est obligatoire.')]
    private ?float $humidity_level = null;

    public function getHumidity_level(): ?float
    {
        return $this->humidity_level;
    }

    public function setHumidity_level(?float $humidity_level): self
    {
        $this->humidity_level = $humidity_level;
        return $this;
    }

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    #[Assert\NotNull(message: 'La température est obligatoire.')]
    private ?float $temperature = null;

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(string|float|null $temperature): self
    {
        if (null === $temperature || (is_string($temperature) && trim($temperature) === '')) {
            $this->temperature = null;
        } else {
            $this->temperature = (float) $temperature;
        }

        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: true)]
    #[Assert\NotNull(message: 'La date de dernière mesure est obligatoire.')]
    private ?\DateTimeInterface $last_measurement_date = null;

    public function getLast_measurement_date(): ?\DateTimeInterface
    {
        return $this->last_measurement_date;
    }

    public function setLast_measurement_date(?\DateTimeInterface $last_measurement_date): self
    {
        $this->last_measurement_date = $last_measurement_date;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: IrrigationSystem::class, inversedBy: 'soilSensors')]
    #[ORM\JoinColumn(name: 'irrigation_system_id', referencedColumnName: 'id')]
    #[Assert\NotNull(message: 'Veuillez choisir un système d’irrigation.')]
    private ?IrrigationSystem $irrigationSystem = null;

    public function getIrrigationSystem(): ?IrrigationSystem
    {
        return $this->irrigationSystem;
    }

    public function setIrrigationSystem(?IrrigationSystem $irrigationSystem): self
    {
        $this->irrigationSystem = $irrigationSystem;
        return $this;
    }

    public function getHumidityLevel(): ?float
    {
        return $this->humidity_level;
    }

    public function setHumidityLevel(string|float|null $humidity_level): static
    {
        if (null === $humidity_level || (is_string($humidity_level) && trim($humidity_level) === '')) {
            $this->humidity_level = null;
        } else {
            $this->humidity_level = (float) $humidity_level;
        }

        return $this;
    }

    public function getLastMeasurementDate(): ?\DateTime
    {
        return $this->last_measurement_date;
    }

    public function setLastMeasurementDate(?\DateTime $last_measurement_date): static
    {
        $this->last_measurement_date = $last_measurement_date;

        return $this;
    }

}
