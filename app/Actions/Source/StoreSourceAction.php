<?php

namespace App\Actions\Source;

use App\Actions\Author\StoreSourceAuthorsAction;
use App\Actions\Editor\StoreSourceEditorsAction;
use App\Actions\Location\StoreLocationAction;
use App\Models\Conference;
use App\Models\Journal;
use App\Models\Publisher;
use App\Models\Source;
use App\Models\SourceType;
use App\Models\User;

class StoreSourceAction
{
    public function __construct(
        private StoreLocationAction             $storeLocationAction,
        private StoreSourceAuthorsAction        $storeSourceAuthorsAction,
        private StoreSourceEditorsAction        $storeSourceEditorsAction,
    )
    {}

    public function execute(
        User    $user,
        array   $citationData,
    ): Source
    {
        $source = Source::make([
            'name'              => $citationData['source_title'],
            'published_date'    => $citationData['published_date'],
            'conference_date'   => $citationData['conference_date'],
            'volume'            => $citationData['source_volume'],
            'volume_title'      => $citationData['source_volume_title'],
            'series'            => $citationData['source_series'],
            'series_title'      => $citationData['source_series_title'],
            'edition'           => $citationData['source_edition'],
            'doi'               => $citationData['source_doi'],
            'paper_number'      => $citationData['source_paper_number'],
            'patent_number'     => $citationData['source_patent_number'],
            'article_number'    => $citationData['source_article_number'],
            'report_number'     => $citationData['source_report_number'],
            'arxiv_number'      => $citationData['source_arxiv_number'],
            'translator'        => $citationData['source_translator'],
            'language'          => $citationData['source_language'],
        ]);

        $source->user()->associate($user->id);
        $sourceType = SourceType::findOrFail($citationData['source_type_id']);
        $source->sourceType()->associate($sourceType);

        $journal = null;
        if (! is_null($citationData['journal_id'])) {
            $journal = Journal::findOrFail($citationData['journal_id']);
        } else if ($citationData['journal_title']) {
            $journal = Journal
                ::where('name',         $citationData['journal_title'])
                ->where('volume',       $citationData['journal_volume'])
                ->where('issue_number', $citationData['journal_issue_number'])
                ->first()
            ?? Journal::create([
                'name'          => $citationData['journal_title'],
                'volume'        => $citationData['journal_volume'],
                'issue_number'  => $citationData['journal_issue_number'],
            ]);
        }
        if ($journal) $source->journal()->associate($journal);

        $publisher = null;
        if (! is_null($citationData['publisher_id'])) {
            $publisher = Publisher::findOrFail($citationData['publisher_id']);
        } else if ($citationData['publisher']) {
            $publisher = Publisher::where('name', $citationData['publisher'])->first()
                ?? Publisher::create(['name' => $citationData['publisher']]);
        }
        if ($publisher) $source->publisher()->associate($publisher);

        $conference = null;
        if (! is_null($citationData['conference_id'])) {
            $conference = Conference::findOrFail($citationData['conference_id']);
        } else if ($citationData['conference']) {
            $conference = Conference
                ::where('name',         $citationData['conference'])
                ->where('volume',       $citationData['conference_volume'])
                ->where('issue_number', $citationData['conference_issue_number'])
                ->first()
            ?? Conference::create([
                'name'          => $citationData['conference'],
                'volume'        => $citationData['conference_volume'],
                'issue_number'  => $citationData['conference_issue_number'],
            ]);
        }
        if ($conference) $source->conference()->associate($conference);

        $location = $this->storeLocationAction->execute(
            $citationData['location_id'],
            $citationData['location_city_id'],
            $citationData['location_state_id'],
            $citationData['location_country_id'],
            $citationData['location_city'],
            $citationData['location_state'],
            $citationData['location_country'],
        );
        if ($location) $source->location()->associate($location->id);

        $source->save();

        $this->storeSourceAuthorsAction->execute(
            $source,
            $citationData['authors'],
        );

        $this->storeSourceEditorsAction->execute(
            $source,
            $citationData['editors'],
        );

        $sourceStatusIds = [];
        if ($citationData['status_is_masters'])                    $sourceStatusIds[] = 1;
        if ($citationData['status_is_phd'])                        $sourceStatusIds[] = 2;
        if ($citationData['status_is_thesis'])                     $sourceStatusIds[] = 3;
        if ($citationData['status_is_dissertation'])               $sourceStatusIds[] = 4;
        if ($citationData['status_is_submitted_for_publication'])  $sourceStatusIds[] = 5;
        if ($citationData['status_is_to_be_published'])            $sourceStatusIds[] = 6;
        if ($citationData['status_is_early_access'])               $sourceStatusIds[] = 7;
        if ($citationData['status_is_unpublished'])                $sourceStatusIds[] = 8;
        if ($citationData['status_is_private_communication'])      $sourceStatusIds[] = 9;

        $source->sourceStatuses()->sync($sourceStatusIds);

        return $source;
    }
}
