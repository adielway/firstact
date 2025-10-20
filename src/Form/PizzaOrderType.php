<?php

namespace App\Form;

use App\Entity\PizzaOrder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PizzaOrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $isUserLoggedIn = $options['is_user_logged_in'] ?? false;

    $builder
        ->add('customerName', null, [
            'attr' => $isUserLoggedIn
                ? ['readonly' => true]
                : [], // editable if not logged in
        ])
        ->add('address')
        ->add('pizzaType')
        ->add('quantity')
        ->add('status')
        // ->add('orderTime', null, [
        //     'widget' => 'single_text',
        //     'attr' => ['type' => 'hidden'],
        // ])
        ;
}

public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'data_class' => PizzaOrder::class,
        'is_user_logged_in' => false, // default option
    ]);
}
}