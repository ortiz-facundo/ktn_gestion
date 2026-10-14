<?php

declare(strict_types=1);

namespace App\Form\Production;

use App\Entity\Production\Event;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

/**
 * Event (edition) form. State is not a field: it only changes through the
 * lifecycle actions on the view page. The slug is derived from date + name
 * by the controller while the event is a Draft.
 */
final class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.production.form.event.name',
                'help' => 'app.production.form.event.name_help',
                'empty_data' => '',
                'attr' => ['placeholder' => 'SINGULARITY'],
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 120)],
            ])
            ->add('concept', TextareaType::class, [
                'label' => 'app.production.form.event.concept',
                'required' => false,
                'attr' => ['rows' => 5],
            ])
            ->add('startsAt', DateTimeType::class, [
                'label' => 'app.production.form.event.starts_at',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'constraints' => [new Assert\NotNull()],
            ])
            ->add('endsAt', DateTimeType::class, [
                'label' => 'app.production.form.event.ends_at',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'constraints' => [new Assert\NotNull()],
            ])
            ->add('capacity', IntegerType::class, [
                'label' => 'app.production.form.event.capacity',
                'help' => 'app.production.form.event.capacity_help',
                'required' => false,
                'constraints' => [new Assert\Positive()],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
            'constraints' => [
                new Assert\Callback(static function (Event $event, ExecutionContextInterface $context): void {
                    $starts = $event->getStartsAt();
                    $ends = $event->getEndsAt();
                    if ($starts !== null && $ends !== null && $ends <= $starts) {
                        $context->buildViolation('app.production.validators.ends_after_start')
                            ->atPath('endsAt')
                            ->addViolation();
                    }
                }),
            ],
        ]);
    }
}
