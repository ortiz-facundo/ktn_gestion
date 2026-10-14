<?php

declare(strict_types=1);

namespace App\Service\Production\EventLifecycle;

use App\Entity\Administration\User;
use App\Entity\Production\Event;
use App\Entity\Production\EventAsset;
use App\Service\Production\DomainRuleException;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * The event lifecycle:
 *
 *   Draft → Plan → Promotion → Finalized
 *     └──────┴────────┴──→ Cancelled
 *
 * One method per real-life step. Each checks the current state, runs its
 * guard, changes the state, flushes, and writes an `audit` entry. Guards
 * throw DomainRuleException with a translation key the controller flashes.
 */
final class EventStateTransitionService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $auditLogger,
    ) {
    }

    public function plan(Event $event, ?User $actor): void
    {
        $this->assertState($event, [Event::EVENT_STATE_DRAFT]);
        $this->change($event, Event::EVENT_STATE_PLAN, $actor);
    }

    /** Going public needs the Trust flyer ready in every format. */
    public function startPromotion(Event $event, ?User $actor): void
    {
        $this->assertState($event, [Event::EVENT_STATE_PLAN]);
        if (!$event->hasCompleteAssetKind(EventAsset::EVENT_ASSET_KIND_TRUST)) {
            throw new DomainRuleException('app.production.event.error.trust_flyer_missing');
        }
        $this->change($event, Event::EVENT_STATE_PROMOTION, $actor);
    }

    /** An event can only be closed once the night is over. */
    public function finalize(Event $event, ?User $actor): void
    {
        $this->assertState($event, [Event::EVENT_STATE_PROMOTION]);
        if ($event->getEndsAt() === null || $event->getEndsAt() > new \DateTimeImmutable()) {
            throw new DomainRuleException('app.production.event.error.not_ended');
        }
        $this->change($event, Event::EVENT_STATE_FINALIZED, $actor);
    }

    public function cancel(Event $event, ?User $actor): void
    {
        $this->assertState($event, [Event::EVENT_STATE_DRAFT, Event::EVENT_STATE_PLAN, Event::EVENT_STATE_PROMOTION]);
        $this->change($event, Event::EVENT_STATE_CANCELLED, $actor);
    }

    /** @param list<string> $allowed */
    private function assertState(Event $event, array $allowed): void
    {
        if (!in_array($event->getState(), $allowed, true)) {
            throw new DomainRuleException('app.production.event.error.invalid_transition');
        }
    }

    private function change(Event $event, string $to, ?User $actor): void
    {
        $from = $event->getState();
        $event->changeState($to);
        $this->em->flush();

        $this->auditLogger->info('production.event.state_changed', [
            'event_id' => $event->getId(),
            'event_slug' => $event->getSlug(),
            'from' => $from,
            'to' => $to,
            'actor_id' => $actor?->getId(),
            'actor_email' => $actor?->getEmail(),
        ]);
    }
}
