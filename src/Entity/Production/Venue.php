<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\VenueRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * A place Ketten rents for an event. Ketten usually runs a "secret
 * location": `publicArea` (e.g. "Microcentro") is what promotion shows,
 * while `address` stays internal and is only revealed to ticket holders.
 */
#[ORM\Entity(repositoryClass: VenueRepository::class)]
#[ORM\Table(name: 'venue')]
class Venue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: 'string', length: 120, unique: true)]
    private string $name = '';

    #[ORM\Column(name: 'address', type: 'string', length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(name: 'public_area', type: 'string', length: 120, nullable: true)]
    private ?string $publicArea = null;

    #[ORM\Column(name: 'capacity', type: 'integer', nullable: true)]
    private ?int $capacity = null;

    #[ORM\Column(name: 'contact_name', type: 'string', length: 120, nullable: true)]
    private ?string $contactName = null;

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

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getPublicArea(): ?string
    {
        return $this->publicArea;
    }

    public function setPublicArea(?string $publicArea): self
    {
        $this->publicArea = $publicArea;
        return $this;
    }

    public function getCapacity(): ?int
    {
        return $this->capacity;
    }

    public function setCapacity(?int $capacity): self
    {
        $this->capacity = $capacity;
        return $this;
    }

    public function getContactName(): ?string
    {
        return $this->contactName;
    }

    public function setContactName(?string $contactName): self
    {
        $this->contactName = $contactName;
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
