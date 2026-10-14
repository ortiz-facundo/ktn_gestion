<?php

declare(strict_types=1);

namespace App\Repository\Production;

use App\Entity\Production\EventAsset;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EventAsset>
 */
class EventAssetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EventAsset::class);
    }
}
