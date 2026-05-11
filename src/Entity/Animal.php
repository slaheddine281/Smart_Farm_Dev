<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\AnimalRepository;

#[ORM\Entity(repositoryClass: AnimalRepository::class)]
#[ORM\Table(name: 'animals')]
class Animal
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

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $type = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $breed = null;

    public function getBreed(): ?string
    {
        return $this->breed;
    }

    public function setBreed(?string $breed): self
    {
        $this->breed = $breed;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $birth_date = null;

    public function getBirth_date(): ?\DateTimeInterface
    {
        return $this->birth_date;
    }

    public function setBirth_date(?\DateTimeInterface $birth_date): self
    {
        $this->birth_date = $birth_date;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $health_status = null;

    public function getHealth_status(): ?string
    {
        return $this->health_status;
    }

    public function setHealth_status(?string $health_status): self
    {
        $this->health_status = $health_status;
        return $this;
    }

    public function getBirthDate(): ?\DateTimeInterface
    {
        return $this->birth_date;
    }

    public function setBirthDate(?\DateTimeInterface $birth_date): static
    {
        $this->birth_date = $birth_date;

        return $this;
    }

    public function getHealthStatus(): ?string
    {
        return $this->health_status;
    }

    public function setHealthStatus(?string $health_status): static
    {
        $this->health_status = $health_status;

        return $this;
    }

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $gender = null;

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): self
    {
        $this->gender = $gender;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $status = 'Actif';

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $rfid_tag = null;

    public function getRfidTag(): ?string
    {
        return $this->rfid_tag;
    }

    public function setRfidTag(?string $rfid_tag): self
    {
        $this->rfid_tag = $rfid_tag;
        return $this;
    }

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $father_id = null;

    public function getFatherId(): ?int
    {
        return $this->father_id;
    }

    public function setFatherId(?int $father_id): self
    {
        $this->father_id = $father_id;
        return $this;
    }

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $mother_id = null;

    public function getMotherId(): ?int
    {
        return $this->mother_id;
    }

    public function setMotherId(?int $mother_id): self
    {
        $this->mother_id = $mother_id;
        return $this;
    }
}
