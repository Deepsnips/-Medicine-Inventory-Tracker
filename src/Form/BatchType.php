<?php

namespace App\Form;

use App\Entity\Batch;
use App\Entity\Medicine;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BatchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('batchNumber', TextType::class, [
                'label' => 'Batch Number',
                'required' => true,
            ])
            ->add('medicine', EntityType::class, [
                'class' => Medicine::class,
                'choice_label' => 'name',
                'label' => 'Medicine',
                'required' => true,
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Quantity',
                'required' => true,
                'attr' => ['min' => 1],
            ])
            ->add('expiryDate', DateType::class, [
                'label' => 'Expiry Date',
                'required' => true,
                'widget' => 'single_text',
            ])
            ->add('manufactureDate', DateType::class, [
                'label' => 'Manufacture Date',
                'required' => false,
                'widget' => 'single_text',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Batch::class,
        ]);
    }
}
