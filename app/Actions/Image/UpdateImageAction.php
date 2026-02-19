<?php

namespace App\Actions\Image;

use App\Models\Image;

class UpdateImageAction
{
    public function execute(
        Image   $image,
        string  $name,
        string  $alt,
    ): void
    {
        $image->name    = $name;
        $image->alt     = $alt;
        $image->save();
    }
}
