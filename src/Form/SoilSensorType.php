<?php

namespace App\Form;

use App\Entity\IrrigationSystem;
use App\Entity\SoilSensor;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SoilSensorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $irrigationOpts = [
            'class' => IrrigationSystem::class,
            'label' => 'Système d’irrigation',
            'choice_label' => static function (IrrigationSystem $i) {
                $name = $i->getZoneName() ?? '?';

                return $name.' (#'.$i->getId().')';
            },
            'required' => true,
            'placeholder' => 'Choisir un système…',
            'invalid_message' => 'Veuillez choisir un système d’irrigation dans la liste.',
            'attr' => ['class' => 'form-select'],
            'label_attr' => ['class' => 'form-label'],
            'row_attr' => ['class' => 'mb-3'],
        ];
        if (null !== $options['irrigation_query_builder']) {
            $irrigationOpts['query_builder'] = $options['irrigation_query_builder'];
        }

        $builder
            ->add('irrigationSystem', EntityType::class, $irrigationOpts)
            ->add('location', TextType::class, [
                'label' => 'Emplacement',
                'required' => true,
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. Parcelle A2'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('humidityLevel', NumberType::class, [
                'label' => 'Humidité du sol',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'invalid_message' => 'Indiquez un nombre valide (ex. 65 ou 22,5).',
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. 65'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('temperature', NumberType::class, [
                'label' => 'Température',
                'required' => true,
                'scale' => 2,
                'html5' => true,
                'invalid_message' => 'Indiquez un nombre valide (ex. 22,5).',
                'attr' => ['class' => 'form-control', 'autocomplete' => 'off', 'placeholder' => 'Ex. 22.5'],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ])
            ->add('lastMeasurementDate', DateTimeType::class, [
                'label' => 'Dernière mesure',
                'required' => true,
                'widget' => 'single_text',
                'html5' => true,
                'invalid_message' => 'Date ou heure invalide. Utilisez le calendrier ou le format affiché dans le champ.',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'off',
                ],
                'label_attr' => ['class' => 'form-label'],
                'row_attr' => ['class' => 'mb-3'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SoilSensor::class,
            'irrigation_query_builder' => null,
            'error_mapping' => [
                'humidity_level' => 'humidityLevel',
                'last_measurement_date' => 'lastMeasurementDate',
            ],
        ]);
        $resolver->setAllowedTypes('irrigation_query_builder', ['null', 'callable']);
    }
}
