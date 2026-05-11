<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use App\Embeddable\Email;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'users')]
#[UniqueEntity(fields: ['email.email'], message: 'Cet email est déjà utilisé.')]
#[UniqueEntity(fields: ['username'], message: 'Ce nom d\'utilisateur est déjà pris.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isBanned = false;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $age = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $emotion = null;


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
    #[Assert\NotBlank(message: 'Le nom d\'utilisateur est obligatoire.')]
    #[Assert\Length(min: 3, minMessage: 'Le nom doit faire au moins {{ limit }} caractères.')]
    private ?string $username = null;

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): self
    {
        $this->username = $username;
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

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $password_hash = null;

    #[Assert\Length(min: 6, minMessage: 'Le mot de passe doit faire au moins {{ limit }} caractères.')]
    private ?string $plainPassword = null;

    public function getPassword_hash(): ?string
    {
        return $this->password_hash;
    }

    public function setPassword_hash(?string $password_hash): self
    {
        $this->password_hash = $password_hash;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    #[Assert\NotBlank(message: 'Le rôle est obligatoire.')]
    private ?string $role = null;

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->role = $role;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $photo_professionelle = null;

    public function getPhoto_professionelle(): ?string
    {
        return $this->photo_professionelle;
    }

    public function setPhoto_professionelle(?string $photo_professionelle): self
    {
        $this->photo_professionelle = $photo_professionelle;
        return $this;
    }

    #[ORM\Column(type: 'string', nullable: true)]
    private ?string $verification_code = null;

    public function getVerification_code(): ?string
    {
        return $this->verification_code;
    }

    public function setVerification_code(?string $verification_code): self
    {
        $this->verification_code = $verification_code;
        return $this;
    }
    /** @var Collection<int, IrrigationSystem> */
    #[ORM\OneToMany(targetEntity: IrrigationSystem::class, mappedBy: 'user', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $irrigationSystems;

    /**
     * @return Collection<int, IrrigationSystem>
     */
    public function getIrrigationSystems(): Collection
    {
        return $this->irrigationSystems;
    }

    public function addIrrigationSystem(IrrigationSystem $irrigationSystem): self
    {
        if (!$this->getIrrigationSystems()->contains($irrigationSystem)) {
            $this->getIrrigationSystems()->add($irrigationSystem);
        }
        return $this;
    }

    public function removeIrrigationSystem(IrrigationSystem $irrigationSystem): self
    {
        $this->getIrrigationSystems()->removeElement($irrigationSystem);
        return $this;
    }

    /** @var Collection<int, UserLog> */
    #[ORM\OneToMany(targetEntity: UserLog::class, mappedBy: 'user', cascade: ['persist'])]
    private Collection $userLogs;

    public function __construct()
    {
        $this->irrigationSystems = new ArrayCollection();
        $this->userLogs = new ArrayCollection();
        $this->email = new Email();
    }

    /**
     * @return Collection<int, UserLog>
     */
    public function getUserLogs(): Collection
    {
        return $this->userLogs;
    }

    public function addUserLog(UserLog $userLog): self
    {
        if (!$this->getUserLogs()->contains($userLog)) {
            $this->getUserLogs()->add($userLog);
        }
        return $this;
    }

    public function removeUserLog(UserLog $userLog): self
    {
        $this->getUserLogs()->removeElement($userLog);
        return $this;
    }

    public function getPasswordHash(): ?string
    {
        return $this->password_hash;
    }

    public function setPasswordHash(?string $password_hash): static
    {
        $this->password_hash = $password_hash;

        return $this;
    }

    public function getPhotoProfessionelle(): ?string
    {
        return $this->photo_professionelle;
    }

    public function setPhotoProfessionelle(?string $photo_professionelle): static
    {
        $this->photo_professionelle = $photo_professionelle;

        return $this;
    }

    public function getVerificationCode(): ?string
    {
        return $this->verification_code;
    }

    public function setVerificationCode(?string $verification_code): static
    {
        $this->verification_code = $verification_code;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = [];
        // Add the role from database if it exists
        if ($this->role) {
            // Normalize: ensure role has ROLE_ prefix (handles legacy "ADMIN", "USER", etc.)
            $normalizedRole = $this->role;
            if (!str_starts_with($normalizedRole, 'ROLE_')) {
                $normalizedRole = 'ROLE_' . $normalizedRole;
            }
            $roles[] = $normalizedRole;
        }

        // Symfony requires every user to have at least ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    /**
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password_hash;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;
        return $this;
    }

    public function isBanned(): bool
    {
        return $this->isBanned;
    }

    public function setIsBanned(bool $isBanned): self
    {
        $this->isBanned = $isBanned;
        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): self
    {
        $this->age = $age;
        return $this;
    }

    public function getEmotion(): ?string
    {
        return $this->emotion;
    }

    public function setEmotion(?string $emotion): self
    {
        $this->emotion = $emotion;
        return $this;
    }
}

