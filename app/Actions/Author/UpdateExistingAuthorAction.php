<?php

namespace App\Actions\Author;

use App\Models\Author;

class UpdateExistingAuthorAction
{
    public function execute(
        Author      $author,
        string      $lastName,
        ?string     $firstName,
        ?string     $middleName,
    ): Author
    {
        $author->last_name      = $lastName;
        $author->first_name     = $firstName;
        $author->middle_name    = $middleName;

        $author->save();

        return $author;
    }
}
