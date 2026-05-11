<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

use App\Repository\EmployeeTaskRepository;

#[ORM\Entity(repositoryClass: EmployeeTaskRepository::class)]
#[ORM\Table(name: 'employee_tasks')]
class EmployeeTask
{
    #[ORM\Column(type: 'time', nullable: true)]
    private ?\DateTimeInterface $start_time = null;

    public function getStartTime(): ?\DateTimeInterface
    {
        return $this->start_time;
    }

    public function setStartTime(?\DateTimeInterface $start_time): self
    {
        $this->start_time = $start_time;
        return $this;
    }

    #[ORM\Column(type: 'time', nullable: true)]
    private ?\DateTimeInterface $end_time = null;

    public function getEndTime(): ?\DateTimeInterface
    {
        return $this->end_time;
    }

    public function setEndTime(?\DateTimeInterface $end_time): self
    {
        $this->end_time = $end_time;
        return $this;
    }

    #[ORM\Column(type: 'float', nullable: true)]
    #[Assert\NotBlank(message: 'La durée est obligatoire.')]
    #[Assert\Range(min: 0.1, max: 8, notInRangeMessage: 'La durée doit être comprise entre {{ min }} et {{ max }} heures.')]
    private ?float $duration_hours = null;

    public function getDurationHours(): ?float
    {
        return $this->duration_hours;
    }

    public function setDurationHours(?float $duration_hours): self
    {
        $this->duration_hours = $duration_hours;
        return $this;
    }

    public function getDuration_hours(): ?float
    {
        return $this->duration_hours;
    }

    public function setDuration_hours(?float $duration_hours): self
    {
        $this->duration_hours = $duration_hours;
        return $this;
    }

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $google_event_id = null;

    public function getGoogleEventId(): ?string
    {
        return $this->google_event_id;
    }

    public function setGoogleEventId(?string $google_event_id): self
    {
        $this->google_event_id = $google_event_id;
        return $this;
    }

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
    #[ORM\JoinColumn(name: 'employee_id', referencedColumnName: 'id', onDelete: 'CASCADE', nullable: false)]
    #[Assert\NotBlank(message: 'Veuillez sélectionner un employé.')]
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
    #[Assert\NotBlank(message: 'La description ne peut pas être vide.')]
    private ?string $task_description = null;

    public function getTaskDescription(): ?string
    {
        return $this->task_description;
    }

    public function setTaskDescription(?string $task_description): self
    {
        $this->task_description = $task_description;
        return $this;
    }

    public function getTask_description(): ?string
    {
        return $this->task_description;
    }

    public function setTask_description(?string $task_description): self
    {
        $this->task_description = $task_description;
        return $this;
    }

    #[ORM\Column(type: 'date', nullable: false)]
    #[Assert\NotBlank(message: 'La date est obligatoire.')]
    private ?\DateTimeInterface $task_date = null;

    public function getTaskDate(): ?\DateTimeInterface
    {
        return $this->task_date;
    }

    public function setTaskDate(?\DateTimeInterface $task_date): self
    {
        $this->task_date = $task_date;
        return $this;
    }

    public function getTask_date(): ?\DateTimeInterface
    {
        return $this->task_date;
    }

    public function setTask_date(?\DateTimeInterface $task_date): self
    {
        $this->task_date = $task_date;
        return $this;
    }

    #[ORM\Column(type: 'float', nullable: true)]
    #[Assert\Range(min: 1, max: 5, notInRangeMessage: 'La note doit être entre {{ min }} et {{ max }}.')]
    private ?float $rating = null;

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating(?float $rating): self
    {
        $this->rating = $rating;
        return $this;
    }

    #[Assert\Callback]
    public function validateDate(ExecutionContextInterface $context): void
    {
        // On n'impose la date dans le futur QUE pour les nouvelles tâches
        if ($this->id === null) {
            $today = new \DateTime('today');
            if ($this->task_date < $today) {
                $context->buildViolation('La date de la tâche doit être aujourd’hui ou ultérieure.')
                    ->atPath('task_date')
                    ->addViolation();
            }
        }
    }

    #[Assert\Callback]
    public function validateRating(ExecutionContextInterface $context): void
    {
        if ($this->rating !== null) {
            $today = new \DateTime('today');
            if ($this->task_date > $today) {
                $context->buildViolation('Le rating ne peut être attribué qu’une fois la tâche terminée (date passée ou aujourd’hui).')
                    ->atPath('rating')
                    ->addViolation();
            }
        }
    }

    #[Assert\Callback]
    public function validateTimes(ExecutionContextInterface $context): void
    {
        if ($this->start_time && $this->end_time) {
            if ($this->end_time <= $this->start_time) {
                $context->buildViolation('L\'heure de fin doit être strictement après l\'heure de début.')
                    ->atPath('end_time')
                    ->addViolation();
            }
        }
    }
}
