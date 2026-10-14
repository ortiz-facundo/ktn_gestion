<?php

declare(strict_types=1);

namespace App\Service\Production;

use App\Entity\Administration\User;
use App\Entity\Production\Event;
use App\Entity\Production\EventAsset;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Puts a flyer file into an event slot (kind × format) or takes it out.
 * Uploading into an occupied slot replaces the file (Vich deletes the old
 * one). Closed events (Finalized / Cancelled) keep their assets frozen.
 */
final class EventAssetManager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $auditLogger,
    ) {
    }

    public function upload(Event $event, string $kind, string $format, UploadedFile $file, ?User $actor): EventAsset
    {
        $this->assertOpen($event);

        $asset = $event->findAsset($kind, $format) ?? new EventAsset($event, $kind, $format);
        $asset->setFile($file);
        $this->em->persist($asset);
        $this->em->flush();

        $this->auditLogger->info('production.event_asset.uploaded', [
            'event_id' => $event->getId(),
            'kind' => $kind,
            'format' => $format,
            'filename' => $asset->getFilename(),
            'actor_id' => $actor?->getId(),
        ]);

        return $asset;
    }

    public function remove(EventAsset $asset, ?User $actor): void
    {
        $event = $asset->getEvent();
        $this->assertOpen($event);

        $event->removeAsset($asset);
        $this->em->remove($asset);
        $this->em->flush();

        $this->auditLogger->info('production.event_asset.removed', [
            'event_id' => $event->getId(),
            'kind' => $asset->getKind(),
            'format' => $asset->getFormat(),
            'actor_id' => $actor?->getId(),
        ]);
    }

    private function assertOpen(Event $event): void
    {
        if ($event->isClosed()) {
            throw new DomainRuleException('app.production.event.error.closed');
        }
    }
}
