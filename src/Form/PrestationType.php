<?php

namespace App\Form;

use App\Entity\Prestation;
use App\Entity\StatutLivraison;
use App\Entity\TypePrestation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PrestationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom_client')
            ->add('prenom_client')
            ->add('email_client')
            ->add('telephone_client')
            ->add('date_prestation', null, [
                'widget' => 'single_text',
            ])
            ->add('description')
            ->add('cout_prestation')
            ->add('livraison', EntityType::class, [
                'class' => StatutLivraison::class,
                'choice_label' => 'libelle',
            ])
            ->add('type', EntityType::class, [
                'class' => TypePrestation::class,
                'choice_label' => 'libelle',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Prestation::class,
        ]);
    }
}
