<?php

namespace App\Actions\Editor;

use App\Models\Editor;

class UpdateExistingEditorAction
{
    public function execute(
        Editor      $editor,
        string      $lastName,
        ?string     $firstName,
        ?string     $middleName,
    ): Editor
    {
        $editor->last_name      = $lastName;
        $editor->first_name     = $firstName;
        $editor->middle_name    = $middleName;

        $editor->save();

        return $editor;
    }
}
