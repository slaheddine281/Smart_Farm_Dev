<?php

namespace App\Form;

use App\Entity\Employee;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('first_name', TextType::class, [
                'label'       => 'Prénom',
                'attr'        => ['placeholder' => 'Ex: Jean'],
            ])
            ->add('last_name', TextType::class, [
                'label'       => 'Nom',
                'attr'        => ['placeholder' => 'Ex: Dupont'],
            ])
            ->add('phone', TextType::class, [
                'label'    => 'Téléphone (8 chiffres)',
                'attr'     => ['placeholder' => 'Ex: 55123456', 'maxlength' => 8],
            ])
            ->add('position', ChoiceType::class, [
                'label'   => 'Poste',
                'choices' => [
                    'Agriculteur'       => 'agriculteur',
                    'Vétérinaire'       => 'veterinaire',
                    'Expert Comptable'  => 'expert comptable',
                ],
                'placeholder' => '— Choisir un poste —',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employee::class,
        ]);
    }
}
