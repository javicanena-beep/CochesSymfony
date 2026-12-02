<?php

namespace App\Form;

use App\Entity\Coche;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class CocheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('matricula')
            ->add('itv')
            ->add('anios')
            ->add('fechaCompra')
            ->add('color')
            ->add('imagen', FileType::class, [
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\File(
                        maxSize: '5M',
                        maxSizeMessage: 'La imagen no puede superar los 5 MB.',
                    ),
                    new Assert\Callback(static function (
                        mixed $archivo,
                        ExecutionContextInterface $context,
                        mixed $_payload
                    ): void {
                        if ($archivo === null) {
                            return;
                        }

                        if (
                            !($archivo instanceof UploadedFile)
                            || @getimagesize($archivo->getPathname()) === false
                        ) {
                            $context->buildViolation('El archivo debe ser una imagen válida.')
                                ->addViolation();
                        }
                    }),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Coche::class,
        ]);
    }
}
