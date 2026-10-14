<?php

declare(strict_types=1);

namespace App\Service\Production;

use App\Entity\Production\Event;
use App\Repository\Production\EventRepository;
use Symfony\Component\String\Slugger\AsciiSlugger;

/**
 * Builds the event slug `YYYY-MM-DD-name` (e.g. `2026-11-06-singularity`),
 * the same folder key Ketten Studio uses for its render jobs
 * (`content/<slug>/`). The date is the night's start date in Buenos Aires.
 * A numeric suffix keeps it unique if two events share date and name.
 */
final class EventSlugGenerator
{
    private const string TIMEZONE = 'America/Argentina/Buenos_Aires';

    public function __construct(private readonly EventRepository $events)
    {
    }

    public function generate(Event $event): string
    {
        $startsAt = $event->getStartsAt() ?? new \DateTimeImmutable();
        $date = $startsAt->setTimezone(new \DateTimeZone(self::TIMEZONE))->format('Y-m-d');
        $name = (new AsciiSlugger())->slug($event->getName())->lower()->toString();
        $base = $name === '' ? $date : $date . '-' . $name;

        $slug = $base;
        for ($n = 2; $this->isTaken($slug, $event); ++$n) {
            $slug = $base . '-' . $n;
        }
        return $slug;
    }

    private function isTaken(string $slug, Event $event): bool
    {
        $existing = $this->events->findOneBy(['slug' => $slug]);
        return $existing !== null && $existing !== $event;
    }
}
