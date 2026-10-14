<?php

declare(strict_types=1);

namespace App\Form\Production;

use App\Entity\Production\Venue;
use App\Form\Type\PhoneInputType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class VenueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.production.form.venue.name',
                'empty_data' => '',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 120)],
            ])
            ->add('publicArea', TextType::class, [
                'label' => 'app.production.form.venue.public_area',
                'help' => 'app.production.form.venue.public_area_help',
                'required' => false,
                'attr' => ['placeholder' => 'Microcentro'],
                'constraints' => [new Assert\Length(max: 120)],
            ])
            ->add('address', TextType::class, [
                'label' => 'app.production.form.venue.address',
                'help' => 'app.production.form.venue.address_help',
                'required' => false,
                'constraints' => [new Assert\Length(max: 255)],
            ])
            ->add('capacity', IntegerType::class, [
                'label' => 'app.production.form.venue.capacity',
                'required' => false,
                'constraints' => [new Assert\Positive()],
            ])
            ->add('contactName', TextType::class, [
                'label' => 'app.production.form.venue.contact_name',
                'required' => false,
                'constraints' => [new Assert\Length(max: 120)],
            ])
            ->add('phone', PhoneInputType::class, [
                'label' => 'app.production.form.venue.phone',
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.production.form.venue.email',
                'required' => false,
                'constraints' => [new Assert\Email(), new Assert\Length(max: 180)],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'app.production.form.venue.notes',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Venue::class]);
    }
}
