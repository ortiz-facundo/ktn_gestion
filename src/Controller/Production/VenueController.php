<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Controller\AbstractCrudController;
use App\Entity\Production\Venue;
use App\Form\Production\VenueType;
use App\Repository\Production\VenueRepository;
use App\Security\Permission as Perm;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/production/venues', name: 'production_venue_')]
#[IsGranted(Perm::PERMISSION_MANAGE_VENUES)]
final class VenueController extends AbstractCrudController
{
    public function __construct(
        EntityManagerInterface $em,
        TranslatorInterface $translator,
        private readonly VenueRepository $repository,
    ) {
        parent::__construct($em, $translator);
    }

    protected function getEntityClass(): string
    {
        return Venue::class;
    }

    protected function getFormType(): string
    {
        return VenueType::class;
    }

    protected function getTemplatePrefix(): string
    {
        return 'production/venue';
    }

    protected function getRoutePrefix(): string
    {
        return 'production_venue';
    }

    protected function getListColumns(): array
    {
        return [
            ['label' => $this->translator->trans('app.production.columns.venue.name'), 'path' => 'name', 'sortable' => true, 'class' => 'font-medium'],
            ['label' => $this->translator->trans('app.production.columns.venue.public_area'), 'path' => 'publicArea'],
            ['label' => $this->translator->trans('app.production.columns.venue.capacity'), 'path' => 'capacity', 'class' => 'tabular-nums'],
        ];
    }

    protected function getSortableColumns(): array
    {
        return ['name' => 'e.name'];
    }

    protected function getDefaultSort(): array
    {
        return ['e.name' => 'ASC'];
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
        $qb->andWhere('LOWER(e.name) LIKE :search OR LOWER(e.publicArea) LIKE :search OR LOWER(e.address) LIKE :search')
           ->setParameter('search', '%' . mb_strtolower($term) . '%');
    }

    protected function getRequiredPermission(): string
    {
        return Perm::PERMISSION_MANAGE_VENUES;
    }

    protected function getEntityLabel(): string
    {
        return $this->translator->trans('app.production.entity.venue.label');
    }

    protected function getEntityLabelPlural(): string
    {
        return $this->translator->trans('app.production.entity.venue.label_plural');
    }

    protected function getEntityDisplayName(object $entity): string
    {
        \assert($entity instanceof Venue);
        return $entity->getName();
    }

    protected function findEntity(int $id): ?Venue
    {
        return $this->repository->find($id);
    }

    protected function newEntity(): Venue
    {
        return new Venue();
    }
}
