<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Controller\AbstractCrudController;
use App\Entity\Administration\User;
use App\Entity\Production\Event;
use App\Form\Production\EventType;
use App\Repository\Production\EventRepository;
use App\Security\CsrfProtectedActionTrait;
use App\Security\Permission as Perm;
use App\Service\Production\DomainRuleException;
use App\Service\Production\EventLifecycle\EventStateTransitionService;
use App\Service\Production\EventSlugGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/production/events', name: 'production_event_')]
#[IsGranted(Perm::PERMISSION_MANAGE_EVENTS)]
final class EventController extends AbstractCrudController
{
    // The base class's copy of this trait is private, so subclasses
    // need their own to guard extra POST actions.
    use CsrfProtectedActionTrait;

    /** Route action => transition method on EventStateTransitionService. */
    public const array TRANSITIONS = [
        'plan' => 'plan',
        'promote' => 'startPromotion',
        'finalize' => 'finalize',
        'cancel' => 'cancel',
    ];

    public function __construct(
        EntityManagerInterface $em,
        TranslatorInterface $translator,
        private readonly EventRepository $events,
        private readonly EventSlugGenerator $slugGenerator,
        private readonly EventStateTransitionService $stateTransition,
    ) {
        parent::__construct($em, $translator);
    }

    protected function getEntityClass(): string
    {
        return Event::class;
    }

    protected function getFormType(): string
    {
        return EventType::class;
    }

    protected function getTemplatePrefix(): string
    {
        return 'production/event';
    }

    protected function getRoutePrefix(): string
    {
        return 'production_event';
    }

    protected function getListColumns(): array
    {
        return [
            ['label' => $this->translator->trans('app.production.columns.event.name'), 'path' => 'name', 'sortable' => true, 'class' => 'font-medium tracking-wide'],
            ['label' => $this->translator->trans('app.production.columns.event.starts_at'), 'path' => 'startsAt', 'sortable' => true, 'cell_partial' => 'production/event/_datetime_cell.html.twig'],
            ['label' => $this->translator->trans('app.production.columns.event.state'), 'path' => 'state', 'cell_partial' => 'production/event/_state_pill.html.twig'],
            ['label' => $this->translator->trans('app.production.columns.event.capacity'), 'path' => 'capacity', 'class' => 'tabular-nums'],
        ];
    }

    protected function getSortableColumns(): array
    {
        return ['name' => 'e.name', 'startsAt' => 'e.startsAt'];
    }

    protected function getDefaultSort(): array
    {
        return ['e.startsAt' => 'DESC'];
    }

    protected function isPaginationEnabled(): bool
    {
        return true;
    }

    protected function isSearchEnabled(): bool
    {
        return true;
    }

    protected function applySearch(QueryBuilder $qb, string $term): void
    {
        $qb->andWhere('LOWER(e.name) LIKE :search OR LOWER(e.slug) LIKE :search OR LOWER(e.concept) LIKE :search')
           ->setParameter('search', '%' . mb_strtolower($term) . '%');
    }

    protected function getRequiredPermission(): string
    {
        return Perm::PERMISSION_MANAGE_EVENTS;
    }

    protected function getEntityLabel(): string
    {
        return $this->translator->trans('app.production.entity.event.label');
    }

    protected function getEntityLabelPlural(): string
    {
        return $this->translator->trans('app.production.entity.event.label_plural');
    }

    protected function getEntityDisplayName(object $entity): string
    {
        \assert($entity instanceof Event);
        return $entity->getName();
    }

    protected function findEntity(int $id): ?Event
    {
        return $this->events->find($id);
    }

    protected function newEntity(): Event
    {
        return new Event();
    }

    /** The slug follows date + name while the event is a Draft, then freezes. */
    protected function onFormSubmit(object $entity, FormInterface $form, bool $isCreate): void
    {
        \assert($entity instanceof Event);
        if ($entity->isDraft()) {
            $entity->assignSlug($this->slugGenerator->generate($entity));
        }
        $entity->markUpdated();
    }

    protected function getDeleteBlockedReason(object $entity): ?string
    {
        \assert($entity instanceof Event);
        return $entity->isDraft() ? null : $this->translator->trans('app.production.event.error.delete_not_draft');
    }

    /** Closed events (Finalized / Cancelled) are a read-only record. */
    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): Response
    {
        $event = $this->events->find($id);
        if ($event !== null && $event->isClosed()) {
            $this->addFlash('error', $this->translator->trans('app.production.event.error.closed'));
            return $this->redirectToRoute('production_event_view', ['id' => $id]);
        }
        return parent::edit($id, $request);
    }

    #[Route('/{id}/{action}', name: 'transition', methods: ['POST'], requirements: ['id' => '\d+', 'action' => 'plan|promote|finalize|cancel'])]
    public function transition(int $id, string $action, Request $request): Response
    {
        $this->assertValidCsrfToken($request, 'event_' . $action . $id);

        $event = $this->events->find($id);
        if ($event === null) {
            throw $this->createNotFoundException($this->translator->trans('app.shared.errors.not_found'));
        }

        $actor = $this->getUser();
        $method = self::TRANSITIONS[$action];
        try {
            $this->stateTransition->{$method}($event, $actor instanceof User ? $actor : null);
            $this->addFlash('success', $this->translator->trans('app.production.event.flash.' . $action, ['%name%' => $event->getName()]));
        } catch (DomainRuleException $e) {
            $this->addFlash('error', $this->translator->trans($e->getMessage(), $e->getParameters()));
        }

        return $this->redirectToRoute('production_event_view', ['id' => $id]);
    }
}
