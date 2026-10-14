<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\EventAssetRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

/**
 * One marketing file of an event: a kind (Trust flyer, Official flyer, …)
 * in one format (Square 1:1, Post 4:5, Story 9:16). Each (event, kind,
 * format) slot holds at most one file; uploading again replaces it.
 * New kinds (lineup video, countdown, recap…) are added as constants.
 */
#[ORM\Entity(repositoryClass: EventAssetRepository::class)]
#[ORM\Table(name: 'production_event_asset')]
#[ORM\UniqueConstraint(name: 'uniq_event_asset_slot', columns: ['event_id', 'kind', 'format'])]
#[Vich\Uploadable]
class EventAsset
{
    public const string EVENT_ASSET_KIND_TRUST    = 'EVENT_ASSET_KIND_TRUST';
    public const string EVENT_ASSET_KIND_OFFICIAL = 'EVENT_ASSET_KIND_OFFICIAL';

    public const array KINDS = [
        self::EVENT_ASSET_KIND_TRUST,
        self::EVENT_ASSET_KIND_OFFICIAL,
    ];

    public const string EVENT_ASSET_FORMAT_SQUARE = 'EVENT_ASSET_FORMAT_SQUARE';
    public const string EVENT_ASSET_FORMAT_POST   = 'EVENT_ASSET_FORMAT_POST';
    public const string EVENT_ASSET_FORMAT_STORY  = 'EVENT_ASSET_FORMAT_STORY';

    public const array FORMATS = [
        self::EVENT_ASSET_FORMAT_SQUARE,
        self::EVENT_ASSET_FORMAT_POST,
        self::EVENT_ASSET_FORMAT_STORY,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'assets')]
    #[ORM\JoinColumn(name: 'event_id', nullable: false, onDelete: 'CASCADE')]
    private Event $event;

    #[ORM\Column(name: 'kind', type: 'string', length: 40)]
    private string $kind;

    #[ORM\Column(name: 'format', type: 'string', length: 40)]
    private string $format;

    #[Vich\UploadableField(mapping: 'event_asset', fileNameProperty: 'filename', size: 'size', mimeType: 'mimeType')]
    private ?File $file = null;

    #[ORM\Column(name: 'filename', type: 'string', length: 255, nullable: true)]
    private ?string $filename = null;

    #[ORM\Column(name: 'size', type: 'integer', nullable: true)]
    private ?int $size = null;

    #[ORM\Column(name: 'mime_type', type: 'string', length: 100, nullable: true)]
    private ?string $mimeType = null;

    /** Touched on every new file so Doctrine sees a change and Vich replaces the file. */
    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(Event $event, string $kind, string $format)
    {
        if (!in_array($kind, self::KINDS, true)) {
            throw new \InvalidArgumentException(sprintf('Unknown event asset kind "%s".', $kind));
        }
        if (!in_array($format, self::FORMATS, true)) {
            throw new \InvalidArgumentException(sprintf('Unknown event asset format "%s".', $format));
        }
        $this->event = $event;
        $this->kind = $kind;
        $this->format = $format;
        $this->updatedAt = new \DateTimeImmutable();
        $event->addAsset($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function getKind(): string
    {
        return $this->kind;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function getFile(): ?File
    {
        return $this->file;
    }

    public function setFile(?File $file): self
    {
        $this->file = $file;
        if ($file !== null) {
            $this->updatedAt = new \DateTimeImmutable();
        }
        return $this;
    }

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(?string $filename): self
    {
        $this->filename = $filename;
        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(?string $mimeType): self
    {
        $this->mimeType = $mimeType;
        return $this;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
