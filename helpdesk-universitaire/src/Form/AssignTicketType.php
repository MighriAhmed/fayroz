<?php

namespace App\Form;

use App\Entity\Ticket;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AssignTicketType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $technicians = $options['technicians'] ?? [];

        $builder
            ->add('assignedTechnician', EntityType::class, [
                'class' => User::class,
                'choices' => $technicians,
                'choice_label' => 'fullName',
                'label' => 'Assigner à un technicien',
                'placeholder' => 'Sélectionner un technicien',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ticket::class,
            'technicians' => [],
        ]);
    }
}

