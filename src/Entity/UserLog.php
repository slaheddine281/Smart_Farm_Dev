<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use App\Repository\UserLogRepository;

#[ORM\Entity(repositoryClass: UserLogRepository::class)]
#[ORM\Table(name: 'user_logs')]
class UserLog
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

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'userLogs')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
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

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $action = null;

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(?string $action): self
    {
        $this->action = $action;
        return $this;
    }

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $log_date = null;

    public function getLog_date(): ?\DateTimeInterface
    {
        return $this->log_date;
    }

    public function setLog_date(?\DateTimeInterface $log_date): self
    {
        $this->log_date = $log_date;
        return $this;
    }

    public function getLogDate(): ?\DateTime
    {
        return $this->log_date;
    }

    public function setLogDate(?\DateTime $log_date): static
    {
        $this->log_date = $log_date;

        return $this;
    }

}
