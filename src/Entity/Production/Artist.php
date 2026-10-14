<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\ArtistRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

/**
 * A DJ / live act that can be booked for an event. `aka` is the stage name
 * shown in lineups (always rendered uppercase, per the Ketten copy rules);
 * `instagram` is the bare handle (no "@") that goes under the lineup line.
 */
#[ORM\Entity(repositoryClass: ArtistRepository::class)]
#[ORM\Table(name: 'artist')]
#[Vich\Uploadable]
class Artist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'aka', type: 'string', length: 80, unique: true)]
    private string $aka = '';

    #[ORM\Column(name: 'real_name', type: 'string', length: 120, nullable: true)]
    private ?string $realName = null;

    #[ORM\Column(name: 'instagram', type: 'string', length: 60, nullable: true)]
    private ?string $instagram = null;

    /** ISO 3166-1 alpha-2 country code. */
    #[ORM\Column(name: 'country', type: 'string', length: 2, nullable: true)]
    private ?string $country = null;

    #[ORM\Column(name: 'email', type: 'string', length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'phone', type: 'string', length: 30, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(name: 'notes', type: 'text', nullable: true)]
    private ?string $notes = null;

    #[Vich\UploadableField(mapping: 'artist_logo', fileNameProperty: 'logoFilename')]
    private ?File $logoFile = null;

    #[ORM\Column(name: 'logo_filename', type: 'string', length: 255, nullable: true)]
    private ?string $logoFilename = null;

    /** Touched on every new logo so Doctrine sees a change and Vich moves the file. */
    #[ORM\Column(name: 'logo_updated_at', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $logoUpdatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAka(): string
    {
        return $this->aka;
    }

    public function setAka(?string $aka): self
    {
        $this->aka = mb_strtoupper(trim((string) $aka));
        return $this;
    }

    public function getRealName(): ?string
    {
        return $this->realName;
    }

    public function setRealName(?string $realName): self
    {
        $this->realName = $realName;
        return $this;
    }

    public function getInstagram(): ?string
    {
        return $this->instagram;
    }

    public function setInstagram(?string $instagram): self
    {
        $handle = ltrim(trim((string) $instagram), '@');
        $this->instagram = $handle === '' ? null : $handle;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $code = mb_strtoupper(trim((string) $country));
        $this->country = $code === '' ? null : $code;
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

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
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

    public function getLogoFile(): ?File
    {
        return $this->logoFile;
    }

    public function setLogoFile(?File $logoFile): self
    {
        $this->logoFile = $logoFile;
        if ($logoFile !== null) {
            $this->logoUpdatedAt = new \DateTimeImmutable();
        }
        return $this;
    }

    public function getLogoFilename(): ?string
    {
        return $this->logoFilename;
    }

    public function setLogoFilename(?string $logoFilename): self
    {
        $this->logoFilename = $logoFilename;
        return $this;
    }

    public function __toString(): string
    {
        return $this->aka;
    }
}
