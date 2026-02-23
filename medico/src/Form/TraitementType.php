<?php

namespace App\Form;

use App\Entity\Consultation;
use App\Entity\Traitement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use App\Entity\StockMedecin;

class TraitementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('medicament')
            ->add('quantite')
            ->add('contenant',ChoiceType::class, ['choices'=>array_combine(Traitement::CHOIX_CONTENANT,Traitement::CHOIX_CONTENANT)])
            ->add('duree', IntegerType::class, ['label' => 'Durée (en mois) '])
            ->add('dosage')
            ->add('instructions_posologie')
            ->add('medocDispo', EntityType::class, [
                'class' => StockMedecin::class,
                'choices' => array_filter($options['stock_medecin'], fn(StockMedecin $s) => $s->getQuantite() > 0),
                'choice_label' => fn(StockMedecin $s) => $s->getItem()->getNom() . ' (' . $s->getQuantite() . ' en stock)',
                'label' => 'Item du stock',
                'required' => false,
                'placeholder' => '-- Aucun item --',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Traitement::class,
            'stock_medecin' => [],
        ]);
    }
}
