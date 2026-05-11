<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => 'Nom d\'utilisateur',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Entrez le nom']
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse Email',
                'attr' => ['class' => 'form-control', 'placeholder' => 'exemple@gmail.com']
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
                'required' => $options['is_edit'] ? false : true,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Minimum 6 caractères']
            ]);

        $roleChoices = [
            'Utilisateur' => 'ROLE_USER',
            'Agriculteur' => 'ROLE_FARMER',
            'Administrateur' => 'ROLE_ADMIN'
        ];

        $builder
->add('role', ChoiceType::class, [
            'label' => $options['is_front'] ? 'Rôle / Profil' : 'Rôle (Admin)',
            'choices' => $roleChoices,
            'attr' => ['class' => 'form-control']
        ]);



        $builder->add('photo_professionelle', FileType::class, [
            'label' => 'Photo Professionnelle',
            'attr' => ['class' => 'form-control'],
            'required' => false,
            'mapped' => false,
            'constraints' => [
                new \Symfony\Component\Validator\Constraints\File([
                    'maxSize' => '1024k',
                    'mimeTypes' => [
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                    ],
                    'mimeTypesMessage' => 'Veuillez uploader une image valide (JPEG, PNG, GIF)',
                ])
            ]
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_edit' => false,
            'is_front' => false,
            'attr' => ['novalidate' => 'novalidate']
        ]);
    }

}
