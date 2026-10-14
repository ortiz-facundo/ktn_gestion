<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Controller\AbstractCrudController;
use App\Entity\Production\Supplier;
use App\Form\Production\SupplierType;
use App\Repository\Production\SupplierRepository;
use App\Security\Permission as Perm;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/production/suppliers', name: 'production_supplier_')]
#[IsGranted(Perm::PERMISSION_MANAGE_SUPPLIERS)]
final class SupplierController extends AbstractCrudController
{
    public function __construct(
        EntityManagerInterface $em,
        TranslatorInterface $translator,
        private readonly SupplierRepository $repository,
    ) {
        parent::__construct($em, $translator);
    }

    protected function getEntityClass(): string
    {
        return Supplier::class;
    }

    protected function getFormType(): string
    {
        return SupplierType::class;
    }

    protected function getTemplatePrefix(): string
    {
        return 'production/supplier';
    }

    protected function getRoutePrefix(): string
    {
        return 'production_supplier';
    }

    protected function getListColumns(): array
    {
        return [
            ['label' => $this->translator->trans('app.production.columns.supplier.name'), 'path' => 'name', 'sortable' => true, 'class' => 'font-medium'],
            ['label' => $this->translator->trans('app.production.columns.supplier.category'), 'path' => 'category', 'cell_partial' => 'production/supplier/_category_cell.html.twig'],
            ['label' => $this->translator->trans('app.production.columns.supplier.contact_name'), 'path' => 'contactName'],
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
        $qb->andWhere('LOWER(e.name) LIKE :search OR LOWER(e.contactName) LIKE :search')
           ->setParameter('search', '%' . mb_strtolower($term) . '%');
    }

    protected function getRequiredPermission(): string
    {
        return Perm::PERMISSION_MANAGE_SUPPLIERS;
    }

    protected function getEntityLabel(): string
    {
        return $this->translator->trans('app.production.entity.supplier.label');
    }

    protected function getEntityLabelPlural(): string
    {
        return $this->translator->trans('app.production.entity.supplier.label_plural');
    }

    protected function getEntityDisplayName(object $entity): string
    {
        \assert($entity instanceof Supplier);
        return $entity->getName();
    }

    protected function findEntity(int $id): ?Supplier
    {
        return $this->repository->find($id);
    }

    protected function newEntity(): Supplier
    {
        return new Supplier();
    }
}
