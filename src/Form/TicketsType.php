<?php

namespace App\Form;

use App\Entity\Categories;
use App\Entity\Departments;
use App\Entity\Priorities;
use App\Entity\Statuses;
use App\Entity\Tickets;
use App\Entity\TypeTicket;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TicketsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('subject')
            ->add('typeTicket', EntityType::class, [
                'class' => TypeTicket::class,
                'choice_label' => 'name',
            ])
            ->add('status', EntityType::class, [
                'class' => Statuses::class,
                'choice_label' => 'name',
            ])
            ->add('priority', EntityType::class, [
                'class' => Priorities::class,
                'choice_label' => 'name',
            ])
            ->add('department', EntityType::class, [
                'class' => Departments::class,
                'choice_label' => 'name',
            ])
            ->add('description')

            ->add('assignedTo', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'username',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Tickets::class,
        ]);
    }
}
