<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\StaffMemberRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * A person who works event nights (door, floor, AtR, security, …).
 * Kept separate from Artist on purpose: someone who both plays and works
 * (e.g. AKU) simply has a row in each directory, each with its own
 * contracts and fees.
 */
#[ORM\Entity(repositoryClass: StaffMemberRepository::class)]
#[ORM\Table(name: 'staff_member')]
class StaffMember
{
    public const string STAFF_ROLE_DOOR     = 'STAFF_ROLE_DOOR';
    public const string STAFF_ROLE_FLOOR    = 'STAFF_ROLE_FLOOR';
    public const string STAFF_ROLE_ATR      = 'STAFF_ROLE_ATR';
    public const string STAFF_ROLE_SECURITY = 'STAFF_ROLE_SECURITY';
    public const string STAFF_ROLE_BAR      = 'STAFF_ROLE_BAR';
    public const string STAFF_ROLE_PHOTO    = 'STAFF_ROLE_PHOTO';
    public const string STAFF_ROLE_VIDEO    = 'STAFF_ROLE_VIDEO';
    public const string STAFF_ROLE_OTHER    = 'STAFF_ROLE_OTHER';

    public const array STAFF_ROLES = [
        self::STAFF_ROLE_DOOR,
        self::STAFF_ROLE_FLOOR,
        self::STAFF_ROLE_ATR,
        self::STAFF_ROLE_SECURITY,
        self::STAFF_ROLE_BAR,
        self::STAFF_ROLE_PHOTO,
        self::STAFF_ROLE_VIDEO,
        self::STAFF_ROLE_OTHER,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: 'string', length: 120)]
    private string $name = '';

    #[ORM\Column(name: 'role', type: 'string', length: 32, options: ['default' => self::STAFF_ROLE_OTHER])]
    private string $role = self::STAFF_ROLE_OTHER;

    #[ORM\Column(name: 'bilingual', type: 'boolean', options: ['default' => false])]
    private bool $bilingual = false;

    #[ORM\Column(name: 'phone', type: 'string', length: 30, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(name: 'email', type: 'string', length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'notes', type: 'text', nullable: true)]
    private ?string $notes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = trim((string) $name);
        return $this;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): self
    {
        if (!in_array($role, self::STAFF_ROLES, true)) {
            throw new \InvalidArgumentException(sprintf('Unknown staff role "%s".', $role));
        }
        $this->role = $role;
        return $this;
    }

    public function isBilingual(): bool
    {
        return $this->bilingual;
    }

    public function setBilingual(bool $bilingual): self
    {
        $this->bilingual = $bilingual;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
