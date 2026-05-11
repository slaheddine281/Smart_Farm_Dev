<?php

namespace App\Form;

use App\Entity\Animal;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AnimalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'Type d\'animal',
                'choices' => [
                    'Vache (Bovin)' => 'Vache',
                    'Mouton (Ovin)' => 'Mouton',
                    'Poule (Volaille)' => 'Poule',
                    'Chèvre' => 'Chèvre',
                    'Cheval' => 'Cheval',
                    'Autre' => 'Autre',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('breed', TextType::class, [
                'label' => 'Race',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Holstein']
            ])
            ->add('birth_date', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            ->add('health_status', ChoiceType::class, [
                'label' => 'État de santé',
                'choices' => [
                    'En pleine forme' => 'En pleine forme',
                    'Bon' => 'Bon',
                    'Moyen' => 'Moyen',
                    'Faible' => 'Faible',
                    'Malade' => 'Malade',
                    'Blessé' => 'Blessé',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Sexe',
                'choices' => [
                    'Mâle' => 'Mâle',
                    'Femelle' => 'Femelle',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Actif' => 'Actif',
                    'Vendu' => 'Vendu',
                    'Décédé' => 'Décédé',
                    'Quarantaine' => 'Quarantaine',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('rfidTag', TextType::class, [
                'label' => 'Identifiant RFID / Étiquette',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: TAG-9982']
            ])
            ->add('father', EntityType::class, [
                'class' => Animal::class,
                'choice_label' => function(Animal $animal) {
                    return $animal->getType() . ' #' . $animal->getId() . ' (' . $animal->getBreed() . ')';
                },
                'required' => false,
                'placeholder' => 'Père inconnu',
                'attr' => ['class' => 'form-select select2']
            ])
            ->add('mother', EntityType::class, [
                'class' => Animal::class,
                'choice_label' => function(Animal $animal) {
                    return $animal->getType() . ' #' . $animal->getId() . ' (' . $animal->getBreed() . ')';
                },
                'required' => false,
                'placeholder' => 'Mère inconnue',
                'attr' => ['class' => 'form-select select2']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Animal::class,
        ]);
    }
}
