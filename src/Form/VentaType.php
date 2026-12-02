<?php

namespace App\Form;

use App\Entity\Coche;
use App\Entity\Venta;
use App\Repository\CocheRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VentaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('precio')
            ->add('comprador')
            ->add('fechaVenta')
            ->add('coche', EntityType::class, [
                'class' => Coche::class,
                'choice_label' => 'matricula',
                'query_builder' => function (CocheRepository $repository) use ($options) {
                    $queryBuilder = $repository->createQueryBuilder('c')
                        ->where('c.disponible = :disponible')
                        ->setParameter('disponible', true);

                    if ($options['edicion'] && $options['data'] instanceof Venta && $options['data']->getCoche() !== null) {
                        $queryBuilder->orWhere('c.id = :cocheActual')
                            ->setParameter('cocheActual', $options['data']->getCoche()->getId());
                    }

                    return $queryBuilder;
                },
                'disabled' => $options['edicion'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Venta::class,
            'edicion' => false,
        ]);
        $resolver->setAllowedTypes('edicion', 'bool');
    }
}
