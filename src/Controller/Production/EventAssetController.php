<?php

declare(strict_types=1);

namespace App\Controller\Production;

use App\Entity\Administration\User;
use App\Entity\Production\EventAsset;
use App\Repository\Production\EventAssetRepository;
use App\Repository\Production\EventRepository;
use App\Security\CsrfProtectedActionTrait;
use App\Security\Permission as Perm;
use App\Service\Production\DomainRuleException;
use App\Service\Production\EventAssetManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Flyer slots on the event view page. Each slot is a tiny POST form, so
 * there is no Symfony form type: the file is validated here directly.
 */
#[Route('/production', name: 'production_event_asset_')]
#[IsGranted(Perm::PERMISSION_MANAGE_EVENTS)]
final class EventAssetController extends AbstractController
{
    use CsrfProtectedActionTrait;

    public function __construct(
        private readonly EventRepository $events,
        private readonly EventAssetRepository $assets,
        private readonly EventAssetManager $manager,
        private readonly ValidatorInterface $validator,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/events/{id}/assets/{kind}/{format}', name: 'upload', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function upload(int $id, string $kind, string $format, Request $request): Response
    {
        $this->assertValidCsrfToken($request, 'event_asset_upload' . $id);

        $event = $this->events->find($id);
        if ($event === null || !in_array($kind, EventAsset::KINDS, true) || !in_array($format, EventAsset::FORMATS, true)) {
            throw $this->createNotFoundException($this->translator->trans('app.shared.errors.not_found'));
        }

        $file = $request->files->get('file');
        if (!$file instanceof UploadedFile) {
            $this->addFlash('error', $this->translator->trans('app.production.asset.error.no_file'));
            return $this->redirectToRoute('production_event_view', ['id' => $id]);
        }

        $violations = $this->validator->validate($file, [
            new Assert\Image(
                maxSize: '20M',
                mimeTypes: ['image/png', 'image/jpeg', 'image/webp'],
                mimeTypesMessage: 'app.production.validators.flyer_type',
            ),
        ]);
        if (count($violations) > 0) {
            $this->addFlash('error', (string) $violations->get(0)->getMessage());
            return $this->redirectToRoute('production_event_view', ['id' => $id]);
        }

        try {
            $this->manager->upload($event, $kind, $format, $file, $this->actor());
            $this->addFlash('success', $this->translator->trans('app.production.asset.flash.uploaded'));
        } catch (DomainRuleException $e) {
            $this->addFlash('error', $this->translator->trans($e->getMessage(), $e->getParameters()));
        }

        return $this->redirectToRoute('production_event_view', ['id' => $id]);
    }

    #[Route('/event-assets/{id}/delete', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(int $id, Request $request): Response
    {
        $this->assertValidCsrfToken($request, 'event_asset_delete' . $id);

        $asset = $this->assets->find($id);
        if ($asset === null) {
            throw $this->createNotFoundException($this->translator->trans('app.shared.errors.not_found'));
        }
        $eventId = $asset->getEvent()->getId();

        try {
            $this->manager->remove($asset, $this->actor());
            $this->addFlash('success', $this->translator->trans('app.production.asset.flash.removed'));
        } catch (DomainRuleException $e) {
            $this->addFlash('error', $this->translator->trans($e->getMessage(), $e->getParameters()));
        }

        return $this->redirectToRoute('production_event_view', ['id' => $eventId]);
    }

    private function actor(): ?User
    {
        $user = $this->getUser();
        return $user instanceof User ? $user : null;
    }
}
