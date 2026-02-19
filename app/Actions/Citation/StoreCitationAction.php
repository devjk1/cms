<?php

namespace App\Actions\Citation;

use App\Actions\Source\StoreSourceAction;
use App\Models\Citation;
use App\Models\Page;
use App\Models\Source;
use App\Models\User;

class StoreCitationAction
{
    public function __construct(private StoreSourceAction $storeSourceAction)
    {}

    public function execute(
        User        $user,
        Page        $page,
        array       $citationData,
    ): void
    {
        $adjustedPosition   = $citationData['position'] + 1;
        $htmlElementId      = "citation-{$adjustedPosition}";

        $citation = Citation::make([
            'position'          => $citationData['position'],
            'chapter_title'     => $citationData['citation_chapter_title'],
            'chapter'           => $citationData['citation_chapter'],
            'section'           => $citationData['citation_section'],
            'pp'                => $citationData['citation_pp'],
            'standard_number'   => $citationData['citation_standard_number'],
            'opener'            => $citationData['citation_opener'],
            'closer'            => $citationData['citation_closer'],
            'accessed_date'     => $citationData['accessed_date'],
            'accessed_url'      => $citationData['accessed_url'],
            'archived_url'      => $citationData['archived_url'],
            'accessed_medium'   => $citationData['accessed_medium'],
            'html_element_id'   => $htmlElementId,
        ]);

        if (! is_null($citationData['source_id'])) {
            $source = Source::findOrFail($citationData['source_id']);
        } else {
            $source = $this->storeSourceAction->execute($user, $citationData);
        }
        $citation->source()->associate($source);
        $citation->page()->associate($page);
        $citation->save();
    }
}
