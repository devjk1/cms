<?php

namespace App\Actions\Citation;

use App\Actions\Source\StoreSourceAction;
use App\Models\Citation;
use App\Models\Source;
use App\Models\SourceType;
use App\Models\User;

class UpdateExistingCitationAction
{
    public function __construct(private StoreSourceAction $storeSourceAction)
    {}

    /**
     * @param User $user
     * @param array $citationData
     */
    public function execute(
        User        $user,
        array       $citationData,
    ): void
    {
        $citation = Citation::findOrFail($citationData['id']);

        $adjustedPosition   = $citationData['position'] + 1;
        $htmlElementId      = "citation-{$adjustedPosition}";

        $citation->position         = $citationData['position'];
        $citation->chapter_title    = $citationData['citation_chapter_title'];
        $citation->chapter          = $citationData['citation_chapter'];
        $citation->section          = $citationData['citation_section'];
        $citation->pp               = $citationData['citation_pp'];
        $citation->standard_number  = $citationData['citation_standard_number'];
        $citation->opener           = $citationData['citation_opener'];
        $citation->closer           = $citationData['citation_closer'];
        $citation->accessed_date    = $citationData['accessed_date'];
        $citation->accessed_url     = $citationData['accessed_url'];
        $citation->archived_url     = $citationData['archived_url'];
        $citation->accessed_medium  = $citationData['accessed_medium'];
        $citation->html_element_id  = $htmlElementId;

        if (! is_null($citationData['source_id'])) {
            if ($citation->source->id !== $citationData['source_id']) {
                $citation->source()->dissociate();
                $newSource = Source::findOrFail($citationData['source_id']);
                $citation->source()->associate($newSource);
            }
        } else {
            $source = $this->storeSourceAction->execute($user, $citationData);
            $citation->source()->associate($source);
        }

        $citation->save();
    }
}
