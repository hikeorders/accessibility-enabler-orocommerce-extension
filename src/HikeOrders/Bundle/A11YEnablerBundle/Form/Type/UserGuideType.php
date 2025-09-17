<?php

namespace HikeOrders\Bundle\A11YEnablerBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserGuideType extends AbstractType
{

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'text' => '',
            'mapped' => false,
            'required' => false,
            'label' => false,
        ]);
    }

    public function buildView(FormView $view, FormInterface $form, array $options)
    {
        $view->vars['text'] = $options['text'];
    }

    public function getBlockPrefix()
    {
        return 'user_guide';
    }

}
