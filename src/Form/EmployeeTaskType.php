<?php

namespace App\Form;

use App\Entity\Employee;
use App\Entity\EmployeeTask;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeTaskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('employee', EntityType::class, [
                'class'        => Employee::class,
                'label'        => 'Employé',
                'choice_label' => fn(Employee $e) => sprintf('%s %s (%s)', $e->getFirst_name(), $e->getLast_name(), ucfirst($e->getPosition() ?? 'Sans poste')),
                'placeholder'  => '— Sélectionner un employé —',
            ])
            ->add('task_description', TextareaType::class, [
                'label' => 'Description de la tâche',
                'attr'  => [
                    'rows'        => 4,
                    'placeholder' => 'Décrivez la tâche à effectuer…',
                ],
            ])
            ->add('task_date', DateType::class, [
                'label'  => 'Date de la tâche',
                'widget' => 'single_text',
                'help'   => 'La date doit être aujourd’hui ou dans le futur.',
            ])
            ->add('rating', NumberType::class, [
                'label'    => 'Note (1 à 5)',
                'required' => false,
                'attr'     => [
                    'min'         => 1, 
                    'max'         => 5, 
                    'step'        => 0.5,
                    'placeholder' => 'Notez la prestation (ex: 3.5)'
                ],
                'help'     => 'Note possible uniquement une fois la date de tâche atteinte ou passée.',
            ])
            ->add('duration_hours', NumberType::class, [
                'label' => 'Durée (heures)',
                'attr'  => [
                    'min'         => 0.1,
                    'max'         => 8,
                    'step'        => 0.5,
                    'placeholder' => 'Ex: 2.5'
                ],
                'help'  => 'Nombre d\'heures estimées pour cette tâche (max 8h/jour au total).',
            ])
            ->add('start_time', \Symfony\Component\Form\Extension\Core\Type\TimeType::class, [
                'label' => 'Heure de début',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('end_time', \Symfony\Component\Form\Extension\Core\Type\TimeType::class, [
                'label' => 'Heure de fin',
                'widget' => 'single_text',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EmployeeTask::class,
        ]);
    }
}
