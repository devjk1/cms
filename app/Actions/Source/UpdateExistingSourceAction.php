<?php

namespace App\Actions\Source;

use App\Models\Source;

class UpdateExistingSourceAction
{
    public function execute(
        Source      $source,
        string      $name,
        ?string     $volume,
        ?string     $volumeTitle,
        ?string     $series,
        ?string     $seriesTitle,
        ?string     $edition,
        ?string     $doi,
        ?string     $publishedDate,
        ?string     $conferenceDate,
        ?string     $translator,
        ?string     $language,
        ?string     $articleNumber,
        ?string     $paperNumber,
        ?string     $patentNumber,
        ?string     $reportNumber,
        ?string     $arxivNumber,
    ): Source
    {
        $source->name               = $name;
        $source->volume             = $volume;
        $source->volume_title       = $volumeTitle;
        $source->series             = $series;
        $source->series_title       = $seriesTitle;
        $source->edition            = $edition;
        $source->doi                = $doi;
        $source->published_date     = $publishedDate;
        $source->conference_date    = $conferenceDate;
        $source->translator         = $translator;
        $source->language           = $language;
        $source->article_number     = $articleNumber;
        $source->paper_number       = $paperNumber;
        $source->patent_number      = $patentNumber;
        $source->report_number      = $reportNumber;
        $source->arxiv_number       = $arxivNumber;

        $source->save();

        return $source;
    }
}
