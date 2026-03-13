<?php

namespace App\Enums;

enum PartTypes: string
{
    case DEFAULT    = 'default';
    case LIST       = 'list';
    case AUDIO      = 'audio';
    case PDF        = 'pdf';
    case IMAGE      = 'image';
    case CONTACT    = 'contact';
    case FIGURE     = 'figure';
}
