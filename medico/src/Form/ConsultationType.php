<?php

namespace App\Form;

use App\Entity\Consultation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use App\Entity\User;
use App\Repository\UserRepository;

class ConsultationType extends AbstractType
{
    private $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('age', IntegerType::class, [
                'label' => 'Âge du patient',
                'required' => true,
                'constraints' => [
                    new Assert\Positive(message: "L'âge doit être supérieur à 0")
                ]
            ])
            ->add('description', TextType::class, [
                'label' => 'Description de la consultation',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: "La description ne doit pas être vide")
                ]
            ])
            ->add('patient',EntityType::class, [
                'class'=> User::class,
            ]
            )
            ->add('medecin', EntityType::class, [
                'class' => User::class,
                'label' => 'Médecin',
                'choice_label' => 'nom',
                'query_builder' => function (UserRepository $er) {
            return $er->createQueryBuilder('u')
                ->andWhere('u.roles LIKE :role')
                ->setParameter('role', '%ROLE_MEDECIN%')
                ->orderBy('u.nom', 'ASC');
    },
]);
    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Consultation::class,
        ]);
    }

}