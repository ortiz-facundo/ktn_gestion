<?php

declare(strict_types=1);

namespace App\Form\Production;

use App\Entity\Production\Artist;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Form\Type\VichImageType;

/**
 * Artist directory form. The phone is a free international string
 * (artists are often booked from abroad, so the AR-centric
 * PhoneInputType does not fit). The logo is the transparent artwork
 * Ketten Studio composites into flyers.
 */
final class ArtistType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('aka', TextType::class, [
                'label' => 'app.production.form.artist.aka',
                'help' => 'app.production.form.artist.aka_help',
                'empty_data' => '',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 80)],
            ])
            ->add('realName', TextType::class, [
                'label' => 'app.production.form.artist.real_name',
                'required' => false,
                'constraints' => [new Assert\Length(max: 120)],
            ])
            ->add('instagram', TextType::class, [
                'label' => 'app.production.form.artist.instagram',
                'help' => 'app.production.form.artist.instagram_help',
                'required' => false,
                'attr' => ['placeholder' => 'ketten.bsas'],
                'constraints' => [new Assert\Regex(pattern: '/^@?[A-Za-z0-9._]{1,30}$/', message: 'app.production.validators.instagram')],
            ])
            ->add('country', TextType::class, [
                'label' => 'app.production.form.artist.country',
                'help' => 'app.production.form.artist.country_help',
                'required' => false,
                'attr' => ['placeholder' => 'AR', 'maxlength' => 2, 'class' => 'uppercase'],
                'constraints' => [new Assert\Regex(pattern: '/^[A-Za-z]{2}$/', message: 'app.production.validators.country')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.production.form.artist.email',
                'required' => false,
                'constraints' => [new Assert\Email(), new Assert\Length(max: 180)],
            ])
            ->add('phone', TelType::class, [
                'label' => 'app.production.form.artist.phone',
                'required' => false,
                'attr' => ['placeholder' => '+30 690 000 0000'],
                'constraints' => [new Assert\Length(max: 30)],
            ])
            ->add('logoFile', VichImageType::class, [
                'label' => 'app.production.form.artist.logo',
                'help' => 'app.production.form.artist.logo_help',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.production.form.artist.logo_delete',
                'download_uri' => false,
                'image_uri' => false,
                'asset_helper' => true,
                'constraints' => [new Assert\File(maxSize: '5M', mimeTypes: ['image/png', 'image/webp', 'image/svg+xml'], mimeTypesMessage: 'app.production.validators.logo_type')],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'app.production.form.artist.notes',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Artist::class]);
    }
}
