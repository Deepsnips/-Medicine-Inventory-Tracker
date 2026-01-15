<?php

namespace App\Form;

use App\Entity\Batch;
use App\Entity\Medicine;
use App\Entity\StockMovement;
use App\Entity\Supplier;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StockMovementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'Movement Type',
                'choices' => [
                    'Stock In' => 'in',
                    'Stock Out' => 'out',
                ],
                'required' => true,
            ])
            ->add('medicine', EntityType::class, [
                'class' => Medicine::class,
                'choice_label' => 'name',
                'label' => 'Medicine',
                'required' => true,
            ])
            ->add('supplier', EntityType::class, [
                'class' => Supplier::class,
                'choice_label' => 'name',
                'label' => 'Supplier',
                'required' => false,
                'placeholder' => 'Select supplier (optional)',
            ])
            ->add('batch', EntityType::class, [
                'class' => Batch::class,
                'choice_label' => function (Batch $batch) {
                    return $batch->getBatchNumber() . ' - ' . $batch->getMedicine()->getName() . ' (Qty: ' . $batch->getQuantity() . ')';
                },
                'label' => 'Batch (for stock out)',
                'required' => false,
                'placeholder' => 'Select batch (for stock out)',
            ])
            ->add('batchNumber', TextType::class, [
                'label' => 'New Batch Number (for stock in)',
                'required' => false,
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Quantity',
                'required' => true,
                'attr' => ['min' => 1],
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Notes',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StockMovement::class,
        ]);
    }
}
