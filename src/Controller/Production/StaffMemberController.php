<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Controller\AbstractCrudController;
use App\Entity\Production\StaffMember;
use App\Form\Production\StaffMemberType;
use App\Repository\Production\StaffMemberRepository;
use App\Security\Permission as Perm;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/production/staff', name: 'production_staff_member_')]
#[IsGranted(Perm::PERMISSION_MANAGE_STAFF_MEMBERS)]
final class StaffMemberController extends AbstractCrudController
{
    public function __construct(
        EntityManagerInterface $em,
        TranslatorInterface $translator,
        private readonly StaffMemberRepository $repository,
    ) {
        parent::__construct($em, $translator);
    }

    protected function getEntityClass(): string
    {
        return StaffMember::class;
    }

    protected function getFormType(): string
    {
        return StaffMemberType::class;
    }

    protected function getTemplatePrefix(): string
    {
        return 'production/staff_member';
    }

    protected function getRoutePrefix(): string
    {
        return 'production_staff_member';
    }

    protected function getListColumns(): array
    {
        return [
            ['label' => $this->translator->trans('app.production.columns.staff_member.name'), 'path' => 'name', 'sortable' => true, 'class' => 'font-medium'],
            ['label' => $this->translator->trans('app.production.columns.staff_member.role'), 'path' => 'role', 'cell_partial' => 'production/staff_member/_role_cell.html.twig'],
            ['label' => $this->translator->trans('app.production.columns.staff_member.bilingual'), 'path' => 'bilingual', 'cell_partial' => 'production/staff_member/_bilingual_cell.html.twig'],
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
        $qb->andWhere('LOWER(e.name) LIKE :search OR LOWER(e.email) LIKE :search')
           ->setParameter('search', '%' . mb_strtolower($term) . '%');
    }

    protected function getRequiredPermission(): string
    {
        return Perm::PERMISSION_MANAGE_STAFF_MEMBERS;
    }

    protected function getEntityLabel(): string
    {
        return $this->translator->trans('app.production.entity.staff_member.label');
    }

    protected function getEntityLabelPlural(): string
    {
        return $this->translator->trans('app.production.entity.staff_member.label_plural');
    }

    protected function getEntityDisplayName(object $entity): string
    {
        \assert($entity instanceof StaffMember);
        return $entity->getName();
    }

    protected function findEntity(int $id): ?StaffMember
    {
        return $this->repository->find($id);
    }

    protected function newEntity(): StaffMember
    {
        return new StaffMember();
    }
}
