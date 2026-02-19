<?php

namespace App\Actions\Conference;

use App\Models\Conference;

class UpdateExistingConferenceAction
{
    public function execute(
        Conference      $conference,
        string          $name,
        ?string         $volume,
        ?string         $issueNumber,
    ): Conference
    {
        $conference->name           = $name;
        $conference->volume         = $volume;
        $conference->issue_number   = $issueNumber;

        $conference->save();

        return $conference;
    }
}
