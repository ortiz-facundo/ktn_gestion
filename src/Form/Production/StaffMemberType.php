<?php

declare(strict_types=1);

namespace App\Form\Production;

use App\Entity\Production\StaffMember;
use App\Form\Type\PhoneInputType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class StaffMemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.production.form.staff_member.name',
                'empty_data' => '',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 120)],
            ])
            ->add('role', ChoiceType::class, [
                'label' => 'app.production.form.staff_member.role',
                'choices' => array_combine(
                    array_map(static fn (string $r): string => 'app.production.staff_member.role.' . $r, StaffMember::STAFF_ROLES),
                    StaffMember::STAFF_ROLES,
                ),
            ])
            ->add('bilingual', CheckboxType::class, [
                'label' => 'app.production.form.staff_member.bilingual',
                'required' => false,
            ])
            ->add('phone', PhoneInputType::class, [
                'label' => 'app.production.form.staff_member.phone',
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.production.form.staff_member.email',
                'required' => false,
                'constraints' => [new Assert\Email(), new Assert\Length(max: 180)],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'app.production.form.staff_member.notes',
                'required' => false,
                'attr' => ['rows' => 4],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => StaffMember::class]);
    }
}
