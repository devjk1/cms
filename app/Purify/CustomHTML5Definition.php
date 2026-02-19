<?php

namespace App\Purify;

use HTMLPurifier_HTMLDefinition;
use Stevebauman\Purify\Definitions\Definition;
use Stevebauman\Purify\Definitions\Html5Definition;

class CustomHTML5Definition implements Definition
{
    public static function apply(HTMLPurifier_HTMLDefinition $definition): void
    {
        Html5Definition::apply($definition);

        // data-position value 0 not recognized by Number, use Text instead
        $definition->addAttribute('a', 'data-position', 'Text');
        $definition->addAttribute('a', 'data-label', 'Text');
        $definition->addAttribute('a', 'data-type', 'Enum#citation');
        $definition->addAttribute('a', 'data-duplicate', 'Enum#true,false');
    }
}
