<?php

namespace App\Form;

use App\Entity\Animal;
use App\Entity\AnimalProduction;
use App\Entity\Employee;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AnimalProductionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('animal', EntityType::class, [
                'class' => Animal::class,
                'choice_label' => function (Animal $animal) {
                    return sprintf('%s - %s (#%d)', $animal->getType(), $animal->getBreed(), $animal->getId());
                },
                'label' => 'Animal',
                'placeholder' => 'Sélectionnez un animal',
                'attr' => ['class' => 'form-select select2']
            ])
            ->add('production_type', ChoiceType::class, [
                'choices' => [
                    'Lait' => 'Lait',
                    'Œufs' => 'Œufs',
                    'Laine' => 'Laine',
                    'Viande' => 'Viande',
                    'Autre' => 'Autre',
                ],
                'label' => 'Type de Production',
                'attr' => ['class' => 'form-select']
            ])
            ->add('quantity', NumberType::class, [
                'label' => 'Quantité',
                'attr' => ['class' => 'form-control', 'step' => '0.01']
            ])
            ->add('production_date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de Production',
                'attr' => ['class' => 'form-control']
            ])
            ->add('unit', ChoiceType::class, [
                'label' => 'Unité',
                'choices' => [
                    'Litres' => 'Litres',
                    'Kg' => 'Kg',
                    'Unités' => 'Unités',
                    'Dizaines' => 'Dizaines',
                    'Plateaux' => 'Plateaux',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('quality', ChoiceType::class, [
                'label' => 'Qualité / Grade',
                'choices' => [
                    'Grade A (Premium)' => 'Grade A',
                    'Grade B (Standard)' => 'Grade B',
                    'Grade C' => 'Grade C',
                ],
                'required' => false,
                'attr' => ['class' => 'form-select']
            ])
            ->add('collectedBy', EntityType::class, [
                'class' => Employee::class,
                'choice_label' => function(Employee $employee) {
                    return $employee->getFirstName() . ' ' . $employee->getLastName();
                },
                'label' => 'Collecté par',
                'required' => false,
                'placeholder' => 'Sélectionnez un employé',
                'attr' => ['class' => 'form-select select2']
            ])
            ->add('storageLocation', TextType::class, [
                'label' => 'Lieu de stockage',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Tank 1, Silo B']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AnimalProduction::class,
        ]);
    }
}
