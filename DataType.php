<?php

namespace App\Form;

use App\Entity\Data;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\CurrencyType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DataType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('clientId', NumberType::class, [
                'required' => true,
            ])
            ->add('clientIdOld', TextType::class, [
                'required' => false,
            ])
            ->add('company', TextType::class, [
                'required' => true,
            ])
            ->add('companyShort', TextType::class, [
                'required' => false,
            ])
            ->add('name', TextType::class, [
                'required' => true,
            ])
            ->add('firstName', TextType::class, [
                'required' => true,
            ])
            ->add('lastName', TextType::class, [
                'required' => true,
            ])
            ->add('title', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    'Herr' => true,
                    'Frau' => false,
                ],
            ])
            ->add('phone', TelType::class, [
                'required' => true,
            ])
            ->add('phoneSecondary', TelType::class, [
                'required' => false,
            ])
            ->add('mobile', TelType::class, [
                'required' => false,
            ])
            ->add('fax', TelType::class, [
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'required' => true,
            ])
            ->add('website', UrlType::class, [
                'required' => false,
            ])
            ->add('street', TextType::class, [
                'required' => true,
            ])
            ->add('houseNumber', NumberType::class, [
                'required' => true,
            ])
            ->add('addressAdditionalInfo', TextType::class, [
                'required' => false,
            ])
            ->add('postcode', NumberType::class, [
                'required' => true,
            ])
            ->add('city', TextType::class, [
                'required' => true,
            ])
            ->add('cityOld', TextType::class, [
                'required' => false,
            ])
            ->add('country', CountryType::class, [
                'required' => true,
            ])
            ->add('region', TextType::class, [
                'required' => false,
            ])
            ->add('clientSince', DateType::class, [
                'required' => true,
                'input' => 'datetime_immutable',
                'widget' => 'choice',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('createdAt', DateType::class, [
                'required' => true,
                'input' => 'datetime_immutable',
                'widget' => 'choice',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('updatedAt', DateType::class, [
                'required' => true,
                'input' => 'datetime_immutable',
                'widget' => 'choice',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('lastContact', DateType::class, [
                'required' => false,
                'input' => 'datetime_immutable',
                'widget' => 'choice',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('lastContactNotes', TextareaType::class, [
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    'Active' => true,
                    'Inactive' => false,
                ],
            ])
            ->add('assignee', TextType::class, [
                'required' => true,
            ])
            ->add('assigneeSubstitute', TextType::class, [
                'required' => false,
            ])
            ->add('team', TextType::class, [
                'required' => true,
            ])
            ->add('department', TextType::class, [
                'required' => true,
            ])
            ->add('notes', TextareaType::class, [
                'required' => false,
            ])
            ->add('revenue2023', TextType::class, [
                'required' => true,
            ])
            ->add('revenue2024', TextType::class, [
                'required' => true,
            ])
            ->add('revenue2025', TextType::class, [
                'required' => true,
            ])
            ->add('revenuePlanned', TextType::class, [
                'required' => false,
            ])
            ->add('currency', CurrencyType::class, [
                'required' => true,
            ])
            ->add('priority', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    '1',
                    '2',
                    '3',
                ],
            ])
            ->add('clientType', TextType::class, [
                'required' => false,
            ])
            ->add('industryBranch', TextType::class, [
                'required' => false,
            ])
            ->add('birthday', DateType::class, [
                'required' => true,
                'widget' => 'choice',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('discount', PercentType::class, [
                'required' => false,
            ])
            ->add('iban', TextType::class, [
                'required' => true,
            ])
            ->add('bic', TextType::class, [
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Data::class,
        ]);
    }
}
