<?php

declare(strict_types=1);

namespace App\Form\Production;

use App\Entity\Production\Supplier;
use App\Form\Type\PhoneInputType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class SupplierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.production.form.supplier.name',
                'empty_data' => '',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 120)],
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'app.production.form.supplier.category',
                'choices' => array_combine(
                    array_map(static fn (string $c): string => 'app.production.supplier.category.' . $c, Supplier::SUPPLIER_CATEGORIES),
                    Supplier::SUPPLIER_CATEGORIES,
                ),
            ])
            ->add('contactName', TextType::class, [
                'label' => 'app.production.form.supplier.contact_name',
                'required' => false,
                'constraints' => [new Assert\Length(max: 120)],
            ])
            ->add('phone', PhoneInputType::class, [
                'label' => 'app.production.form.supplier.phone',
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.production.form.supplier.email',
                'required' => false,
                'constraints' => [new Assert\Email(), new Assert\Length(max: 180)],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'app.production.form.supplier.notes',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Supplier::class]);
    }
}
