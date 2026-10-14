<?php

declare(strict_types=1);

namespace App\Entity\Production;

use App\Repository\Production\EventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * One Ketten edition (INMERSIÓN, IMPACTO, SINGULARITY, …) — the aggregate
 * root of the Production module. A night runs across midnight, so it has
 * both `startsAt` and `endsAt` (Buenos Aires time).
 *
 * State changes go through EventStateTransitionService, never through
 * `changeState()` directly from controllers: the service owns the guards
 * (e.g. Promotion needs the Trust flyer in every format) and the audit log.
 *
 * The table is `production_event` because EVENT is a MariaDB keyword.
 */
#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\Table(name: 'production_event')]
class Event
{
    public const string EVENT_STATE_DRAFT     = 'EVENT_STATE_DRAFT';
    public const string EVENT_STATE_PLAN      = 'EVENT_STATE_PLAN';
    public const string EVENT_STATE_PROMOTION = 'EVENT_STATE_PROMOTION';
    public const string EVENT_STATE_FINALIZED = 'EVENT_STATE_FINALIZED';
    public const string EVENT_STATE_CANCELLED = 'EVENT_STATE_CANCELLED';

    public const array EVENT_STATES = [
        self::EVENT_STATE_DRAFT,
        self::EVENT_STATE_PLAN,
        self::EVENT_STATE_PROMOTION,
        self::EVENT_STATE_FINALIZED,
        self::EVENT_STATE_CANCELLED,
    ];

    /** States after which the event is a closed record (no edits, no asset changes). */
    public const array CLOSED_STATES = [
        self::EVENT_STATE_FINALIZED,
        self::EVENT_STATE_CANCELLED,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'name', type: 'string', length: 120)]
    private string $name = '';

    /** `YYYY-MM-DD-name`, the Ketten Studio content folder key. Frozen once the event leaves Draft. */
    #[ORM\Column(name: 'slug', type: 'string', length: 160, unique: true)]
    private string $slug = '';

    #[ORM\Column(name: 'concept', type: 'text', nullable: true)]
    private ?string $concept = null;

    #[ORM\Column(name: 'starts_at', type: 'datetime_immutable')]
    private ?\DateTimeImmutable $startsAt = null;

    #[ORM\Column(name: 'ends_at', type: 'datetime_immutable')]
    private ?\DateTimeImmutable $endsAt = null;

    /** Ketten's own cap, usually lower than the venue's capacity. */
    #[ORM\Column(name: 'capacity', type: 'integer', nullable: true)]
    private ?int $capacity = null;

    #[ORM\Column(name: 'state', type: 'string', length: 32, options: ['default' => self::EVENT_STATE_DRAFT])]
    private string $state = self::EVENT_STATE_DRAFT;

    /** @var Collection<int, EventAsset> */
    #[ORM\OneToMany(targetEntity: EventAsset::class, mappedBy: 'event', cascade: ['remove'], orphanRemoval: true)]
    private Collection $assets;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->assets = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = $this->createdAt;
    }

    /** Called explicitly by whoever mutates the event (controller hooks, services). */
    public function markUpdated(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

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
        $this->name = mb_strtoupper(trim((string) $name));
        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function assignSlug(string $slug): self
    {
        if ($this->slug !== '' && !$this->isDraft()) {
            throw new \LogicException('The slug is frozen once the event leaves Draft.');
        }
        $this->slug = $slug;
        return $this;
    }

    public function getConcept(): ?string
    {
        return $this->concept;
    }

    public function setConcept(?string $concept): self
    {
        $this->concept = $concept;
        return $this;
    }

    public function getStartsAt(): ?\DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(?\DateTimeImmutable $startsAt): self
    {
        $this->startsAt = $startsAt;
        return $this;
    }

    public function getEndsAt(): ?\DateTimeImmutable
    {
        return $this->endsAt;
    }

    public function setEndsAt(?\DateTimeImmutable $endsAt): self
    {
        $this->endsAt = $endsAt;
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

    public function getState(): string
    {
        return $this->state;
    }

    /** Only EventStateTransitionService calls this; it owns the guards. */
    public function changeState(string $state): self
    {
        if (!in_array($state, self::EVENT_STATES, true)) {
            throw new \InvalidArgumentException(sprintf('Unknown event state "%s".', $state));
        }
        $this->state = $state;
        $this->markUpdated();
        return $this;
    }

    public function isDraft(): bool
    {
        return $this->state === self::EVENT_STATE_DRAFT;
    }

    public function isClosed(): bool
    {
        return in_array($this->state, self::CLOSED_STATES, true);
    }

    /** @return Collection<int, EventAsset> */
    public function getAssets(): Collection
    {
        return $this->assets;
    }

    public function findAsset(string $kind, string $format): ?EventAsset
    {
        foreach ($this->assets as $asset) {
            if ($asset->getKind() === $kind && $asset->getFormat() === $format) {
                return $asset;
            }
        }
        return null;
    }

    public function addAsset(EventAsset $asset): self
    {
        if (!$this->assets->contains($asset)) {
            $this->assets->add($asset);
        }
        return $this;
    }

    public function removeAsset(EventAsset $asset): self
    {
        $this->assets->removeElement($asset);
        return $this;
    }

    /** True when the given kind has a file in every format (Square, Post, Story). */
    public function hasCompleteAssetKind(string $kind): bool
    {
        foreach (EventAsset::FORMATS as $format) {
            if ($this->findAsset($kind, $format) === null) {
                return false;
            }
        }
        return true;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
