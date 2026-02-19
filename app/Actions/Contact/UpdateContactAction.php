<?php

namespace App\Actions\Contact;

use App\Models\Contact;

class UpdateContactAction
{
    public function execute(
        Contact     $contact,
        string      $name,
        ?string     $title,
        ?string     $email,
    ): void
    {
        $contact->name  = $name;
        $contact->title = $title;
        $contact->email = $email;
        $contact->save();
    }
}
