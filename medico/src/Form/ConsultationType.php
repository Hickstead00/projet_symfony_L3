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

class ConsultationType extends AbstractType
{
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
            ]);
    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Consultation::class,
        ]);
    }

}