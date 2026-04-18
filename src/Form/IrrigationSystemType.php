<?php

namespace App\Form;

use App\Entity\IrrigationSystem;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IrrigationSystemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('zoneName', TextType::class, [
                'label' => 'Nom de la zone',
                'required' => true,
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. Serre nord'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('waterFlowRate', NumberType::class, [
                'label' => 'Débit (L/min ou valeur libre)',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'invalid_message' => 'Indiquez un nombre valide (ex. 12,5).',
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. 12.5'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'required' => true,
                'choices' => [
                    'Actif' => 'Actif',
                    'Arrêt' => 'Arrêt',
                    'En attente' => 'En attente',
                    'En maintenance' => 'En maintenance',
                ],
                'attr' => ['class' => 'form-select', 'autocomplete' => 'off'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('automaticMode', CheckboxType::class, [
                'label' => 'Mode automatique',
                'required' => false,
                'label_attr' => ['class' => 'form-check-label'],
                'attr' => ['class' => 'form-check-input'],
                'row_attr' => ['class' => 'form-check form-switch mb-3 py-1 ms-md-auto text-md-end'],
            ])
            ->add('lastActivationDate', DateTimeType::class, [
                'label' => 'Dernière activation',
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'invalid_message' => 'Date ou heure invalide. Utilisez le sélecteur ou le format affiché dans le champ.',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('latitude', NumberType::class, [
                'label' => 'Latitude',
                'required' => false,
                'scale' => 6,
                'html5' => true,
                'empty_data' => null,
                'invalid_message' => 'Indiquez une latitude valide (nombre), ou laissez vide.',
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. 36.8'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('longitude', NumberType::class, [
                'label' => 'Longitude',
                'required' => false,
                'scale' => 6,
                'html5' => true,
                'empty_data' => null,
                'invalid_message' => 'Indiquez une longitude valide (nombre), ou laissez vide.',
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. 10.2'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ]);

        if ($options['include_owner']) {
            $builder->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => static fn (User $u) => $u->getEmail() ?? (string) $u->getId(),
                'label' => 'Propriétaire (utilisateur)',
                'required' => false,
                'invalid_message' => 'La sélection d’utilisateur n’est pas valide.',
                'attr' => ['class' => 'form-select'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => IrrigationSystem::class,
            'include_owner' => false,
            // Propriétés entité (snake_case) → noms de champs du formulaire (camelCase)
            'error_mapping' => [
                'zone_name' => 'zoneName',
                'water_flow_rate' => 'waterFlowRate',
                'automatic_mode' => 'automaticMode',
                'last_activation_date' => 'lastActivationDate',
            ],
        ]);
        $resolver->setAllowedTypes('include_owner', 'bool');
    }
}
