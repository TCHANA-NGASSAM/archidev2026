<?php

namespace App\Form;

use App\Entity\Article;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class ArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
        'label' => 'Titre de l\'article',
        'attr' => ['placeholder' => 'Entrez le titre ici...']
    ])
            ->add('description', TextareaType::class, [
        'label' => 'Contenu',
        'required' => false,
        'attr' => ['rows' => 10]
    ])
            ->add('created', DateTimeType::class, [
        'widget' => 'single_text',
        'label' => 'Date de publication',
    ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Article::class,
        ]);
    }
}
