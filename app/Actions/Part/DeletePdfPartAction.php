<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeletePdfPartAction
{
    public function execute(Part $part)
    {
        $part->pdfs()->detach();
        $part->delete();
    }
}
