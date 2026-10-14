<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Controller\AbstractCrudController;
use App\Entity\Production\Artist;
use App\Form\Production\ArtistType;
use App\Repository\Production\ArtistRepository;
use App\Security\Permission as Perm;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/production/artists', name: 'production_artist_')]
#[IsGranted(Perm::PERMISSION_MANAGE_ARTISTS)]
final class ArtistController extends AbstractCrudController
{
    public function __construct(
        EntityManagerInterface $em,
        TranslatorInterface $translator,
        private readonly ArtistRepository $artists,
    ) {
        parent::__construct($em, $translator);
    }

    protected function getEntityClass(): string
    {
        return Artist::class;
    }

    protected function getFormType(): string
    {
        return ArtistType::class;
    }

    protected function getTemplatePrefix(): string
    {
        return 'production/artist';
    }

    protected function getRoutePrefix(): string
    {
        return 'production_artist';
    }

    protected function getListColumns(): array
    {
        return [
            ['label' => $this->translator->trans('app.production.columns.artist.aka'), 'path' => 'aka', 'sortable' => true, 'class' => 'font-medium tracking-wide'],
            ['label' => $this->translator->trans('app.production.columns.artist.real_name'), 'path' => 'realName', 'sortable' => true],
            ['label' => $this->translator->trans('app.production.columns.artist.instagram'), 'path' => 'instagram', 'cell_partial' => 'production/artist/_instagram_cell.html.twig'],
            ['label' => $this->translator->trans('app.production.columns.artist.country'), 'path' => 'country', 'cell_partial' => 'production/artist/_country_cell.html.twig'],
        ];
    }

    protected function getSortableColumns(): array
    {
        return ['aka' => 'e.aka', 'realName' => 'e.realName'];
    }

    protected function getDefaultSort(): array
    {
        return ['e.aka' => 'ASC'];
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
        $qb->andWhere('LOWER(e.aka) LIKE :search OR LOWER(e.realName) LIKE :search OR LOWER(e.instagram) LIKE :search')
           ->setParameter('search', '%' . mb_strtolower($term) . '%');
    }

    protected function getRequiredPermission(): string
    {
        return Perm::PERMISSION_MANAGE_ARTISTS;
    }

    protected function getEntityLabel(): string
    {
        return $this->translator->trans('app.production.entity.artist.label');
    }

    protected function getEntityLabelPlural(): string
    {
        return $this->translator->trans('app.production.entity.artist.label_plural');
    }

    protected function getEntityDisplayName(object $entity): string
    {
        \assert($entity instanceof Artist);
        return $entity->getAka();
    }

    protected function findEntity(int $id): ?Artist
    {
        return $this->artists->find($id);
    }

    protected function newEntity(): Artist
    {
        return new Artist();
    }
}
