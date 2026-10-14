<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\SupplierRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * A company or person that rents/sells a service for an event: sound,
 * lights, security, AtR consumables, fruit and candy, …
 */
#[ORM\Entity(repositoryClass: SupplierRepository::class)]
#[ORM\Table(name: 'supplier')]
class Supplier
{
    public const string SUPPLIER_CATEGORY_SOUND           = 'SUPPLIER_CATEGORY_SOUND';
    public const string SUPPLIER_CATEGORY_LIGHTS          = 'SUPPLIER_CATEGORY_LIGHTS';
    public const string SUPPLIER_CATEGORY_SECURITY        = 'SUPPLIER_CATEGORY_SECURITY';
    public const string SUPPLIER_CATEGORY_ATR_CONSUMABLES = 'SUPPLIER_CATEGORY_ATR_CONSUMABLES';
    public const string SUPPLIER_CATEGORY_FOOD            = 'SUPPLIER_CATEGORY_FOOD';
    public const string SUPPLIER_CATEGORY_OTHER           = 'SUPPLIER_CATEGORY_OTHER';

    public const array SUPPLIER_CATEGORIES = [
        self::SUPPLIER_CATEGORY_SOUND,
        self::SUPPLIER_CATEGORY_LIGHTS,
        self::SUPPLIER_CATEGORY_SECURITY,
        self::SUPPLIER_CATEGORY_ATR_CONSUMABLES,
        self::SUPPLIER_CATEGORY_FOOD,
        self::SUPPLIER_CATEGORY_OTHER,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: 'string', length: 120)]
    private string $name = '';

    #[ORM\Column(name: 'category', type: 'string', length: 40, options: ['default' => self::SUPPLIER_CATEGORY_OTHER])]
    private string $category = self::SUPPLIER_CATEGORY_OTHER;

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

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): self
    {
        if (!in_array($category, self::SUPPLIER_CATEGORIES, true)) {
            throw new \InvalidArgumentException(sprintf('Unknown supplier category "%s".', $category));
        }
        $this->category = $category;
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
