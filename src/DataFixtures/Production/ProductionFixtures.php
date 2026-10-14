<?php

declare(strict_types=1);

namespace App\DataFixtures\Production;

use App\Entity\Production\Artist;
use App\Entity\Production\Event;
use App\Service\Production\EventSlugGenerator;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Dev seed for the Production module: the SINGULARITY lineup artists and
 * the SINGULARITY event itself, already in Plan. Idempotent — rows are
 * matched by AKA / name + start, so `doctrine:fixtures:load --append` can re-run.
 */
class ProductionFixtures extends Fixture
{
    /** @var list<array{aka: string, country: string}> */
    private const array ARTISTS = [
        ['aka' => 'AKU', 'country' => 'AR'],
        ['aka' => 'INCOGNITA', 'country' => 'AR'],
        ['aka' => 'WAR DEN', 'country' => 'AR'],
        ['aka' => 'PARAPHER', 'country' => 'GR'],
    ];

    public function __construct(private readonly EventSlugGenerator $slugGenerator)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $artists = $manager->getRepository(Artist::class);
        foreach (self::ARTISTS as $row) {
            if ($artists->findOneBy(['aka' => $row['aka']]) !== null) {
                continue;
            }
            $manager->persist((new Artist())->setAka($row['aka'])->setCountry($row['country']));
        }

        $tz = new \DateTimeZone('America/Argentina/Buenos_Aires');
        $startsAt = new \DateTimeImmutable('2026-11-06 23:59', $tz);
        if ($manager->getRepository(Event::class)->findOneBy(['name' => 'SINGULARITY', 'startsAt' => $startsAt]) === null) {
            $event = (new Event())
                ->setName('SINGULARITY')
                ->setStartsAt($startsAt)
                ->setEndsAt(new \DateTimeImmutable('2026-11-07 07:00', $tz));
            $event->assignSlug($this->slugGenerator->generate($event));
            $event->changeState(Event::EVENT_STATE_PLAN);
            $manager->persist($event);
        }

        $manager->flush();
    }
}
