<?php

namespace App\Actions\Journal;

use App\Models\Journal;

class UpdateExistingJournalAction
{
    public function execute(
        Journal         $journal,
        string          $name,
        ?string         $volume,
        ?string         $issueNumber,
    ): Journal
    {
        $journal->name          = $name;
        $journal->volume        = $volume;
        $journal->issue_number  = $issueNumber;

        $journal->save();

        return $journal;
    }
}
