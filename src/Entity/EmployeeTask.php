<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\EmployeeTaskRepository;

#[ORM\Entity(repositoryClass: EmployeeTaskRepository::class)]
#[ORM\Table(name: 'employee_tasks')]
class EmployeeTask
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

    #[ORM\ManyToOne(targetEntity: Employee::class, inversedBy: 'employeeTasks')]
    #[ORM\JoinColumn(name: 'employee_id', referencedColumnName: 'id')]
    private ?Employee $employee = null;

    public function getEmployee(): ?Employee
    {
        return $this->employee;
    }

    public function setEmployee(?Employee $employee): self
    {
        $this->employee = $employee;
        return $this;
    }

    #[ORM\Column(type: 'text', nullable: false)]
    private ?string $task_description = null;

    public function getTask_description(): ?string
    {
        return $this->task_description;
    }

    public function setTask_description(string $task_description): self
    {
        $this->task_description = $task_description;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: false)]
    private ?\DateTimeInterface $task_date = null;

    public function getTask_date(): ?\DateTimeInterface
    {
        return $this->task_date;
    }

    public function setTask_date(\DateTimeInterface $task_date): self
    {
        $this->task_date = $task_date;
        return $this;
    }

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $rating = null;

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): self
    {
        $this->rating = $rating;
        return $this;
    }

    public function getTaskDescription(): ?string
    {
        return $this->task_description;
    }

    public function setTaskDescription(string $task_description): static
    {
        $this->task_description = $task_description;

        return $this;
    }

    public function getTaskDate(): ?\DateTime
    {
        return $this->task_date;
    }

    public function setTaskDate(\DateTime $task_date): static
    {
        $this->task_date = $task_date;

        return $this;
    }

}
