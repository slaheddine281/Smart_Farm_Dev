<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

use App\Repository\EmployeeRepository;

use App\Embeddable\Phone;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
#[ORM\Table(name: 'employees')]
class Employee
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
    #[Assert\NotBlank(message: 'Le prénom ne peut pas être vide.')]
    #[Assert\Length(min: 3, minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères.')]
    #[Assert\Regex(pattern: '/^[a-zA-ZÀ-ÿ\s\-]+$/', message: 'Le prénom ne doit contenir que des lettres.')]
    private ?string $first_name = null;

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function setFirstName(?string $first_name): self
    {
        $this->first_name = $first_name;
        return $this;
    }

    public function getFirst_name(): ?string
    {
        return $this->first_name;
    }

    public function setFirst_name(?string $first_name): self
    {
        $this->first_name = $first_name;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: false)]
    #[Assert\NotBlank(message: 'Le nom ne peut pas être vide.')]
    #[Assert\Length(min: 3, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.')]
    #[Assert\Regex(pattern: '/^[a-zA-ZÀ-ÿ\s\-]+$/', message: 'Le nom ne doit contenir que des lettres.')]
    private ?string $last_name = null;

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function setLastName(?string $last_name): self
    {
        $this->last_name = $last_name;
        return $this;
    }

    public function getLast_name(): ?string
    {
        return $this->last_name;
    }

    public function setLast_name(?string $last_name): self
    {
        $this->last_name = $last_name;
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

    #[ORM\Column(type: 'string', nullable: true)]
    #[Assert\NotBlank(message: 'Le poste est obligatoire.')]
    #[Assert\Choice(choices: ['agriculteur', 'veterinaire', 'expert comptable'], message: 'Veuillez choisir un poste valide.')]
    private ?string $position = null;

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(?string $position): self
    {
        $this->position = $position;
        return $this;
    }

    /** @var Collection<int, EmployeeTask> */
    #[ORM\OneToMany(targetEntity: EmployeeTask::class, mappedBy: 'employee', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $employeeTasks;

    public function __construct()
    {
        $this->employeeTasks = new ArrayCollection();
        $this->phone = new Phone();
    }

    /**
     * @return Collection<int, EmployeeTask>
     */
    public function getEmployeeTasks(): Collection
    {
        return $this->employeeTasks;
    }

    public function addEmployeeTask(EmployeeTask $employeeTask): self
    {
        if (!$this->getEmployeeTasks()->contains($employeeTask)) {
            $this->getEmployeeTasks()->add($employeeTask);
        }
        return $this;
    }

    public function removeEmployeeTask(EmployeeTask $employeeTask): self
    {
        $this->getEmployeeTasks()->removeElement($employeeTask);
        return $this;
    }


}
