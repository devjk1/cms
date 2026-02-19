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
use Illuminate\Support\Facades\DB;

class UpdateSourceAction
{
    public function __construct(
        private UpdateExistingSourceAction      $updateExistingSourceAction,
        private StoreSourceAuthorsAction        $storeSourceAuthorsAction,
        private StoreSourceEditorsAction        $storeSourceEditorsAction,
        private StoreLocationAction             $storeLocationAction,
    )
    {}

    public function execute(
        Source      $source,
        int         $sourceTypeId,
        array       $authors,
        array       $editors,
        ?int            $journalId,
        ?string         $journalName,
        ?string         $journalVolume,
        ?string         $journalIssueNumber,
        ?int        $publisherId,
        ?string     $publisherName,
        ?int            $conferenceId,
        ?string         $conferenceName,
        ?string         $conferenceVolume,
        ?string         $conferenceIssueNumber,
        ?int        $locationId,
        ?int        $locationCityId,
        ?int        $locationStateId,
        ?int        $locationCountryId,
        ?string     $locationCity,
        ?string     $locationState,
        ?string     $locationCountry,
        string      $sourceName,
        ?string     $sourceVolume,
        ?string     $sourceVolumeTitle,
        ?string     $sourceSeries,
        ?string     $sourceSeriesTitle,
        ?string     $sourceEdition,
        ?string     $sourceDOI,
        ?string     $sourcePublishedDate,
        ?string     $sourceConferenceDate,
        ?string     $sourceTranslator,
        ?string     $sourceLanguage,
        ?string     $sourceArticleNumber,
        ?string     $sourcePaperNumber,
        ?string     $sourcePatentNumber,
        ?string     $sourceReportNumber,
        ?string     $sourceArxivNumber,
        ?bool           $statusIsMasters,
        ?bool           $statusIsPhd,
        ?bool           $statusIsThesis,
        ?bool           $statusIsDissertation,
        ?bool           $statusIsSubmittedForPublication,
        ?bool           $statusIsToBePublished,
        ?bool           $statusIsEarlyAccess,
        ?bool           $statusIsUnpublished,
        ?bool           $statusIsPrivateCommunication,
    ): Source
    {
        $source->load([
            'authors',
            'editors',
            'sourceType',
            'sourceStatuses',
            'journal',
            'publisher',
            'location.city',
            'location.state',
            'location.country',
            'conference',
        ]);

        $source = DB::transaction(function () use (
            $source,
            $sourceTypeId,
            $authors,
            $editors,
            $journalId,
            $journalName,
            $journalVolume,
            $journalIssueNumber,
            $publisherId,
            $publisherName,
            $conferenceId,
            $conferenceName,
            $conferenceVolume,
            $conferenceIssueNumber,
            $locationId,
            $locationCityId,
            $locationStateId,
            $locationCountryId,
            $locationCity,
            $locationState,
            $locationCountry,
            $sourceName,
            $sourceVolume,
            $sourceVolumeTitle,
            $sourceSeries,
            $sourceSeriesTitle,
            $sourceEdition,
            $sourceDOI,
            $sourcePublishedDate,
            $sourceConferenceDate,
            $sourceTranslator,
            $sourceLanguage,
            $sourceArticleNumber,
            $sourcePaperNumber,
            $sourcePatentNumber,
            $sourceReportNumber,
            $sourceArxivNumber,
            $statusIsMasters,
            $statusIsPhd,
            $statusIsThesis,
            $statusIsDissertation,
            $statusIsSubmittedForPublication,
            $statusIsToBePublished,
            $statusIsEarlyAccess,
            $statusIsUnpublished,
            $statusIsPrivateCommunication,
        ) {
            $source = $this->updateExistingSourceAction->execute(
                $source,
                $sourceName,
                $sourceVolume,
                $sourceVolumeTitle,
                $sourceSeries,
                $sourceSeriesTitle,
                $sourceEdition,
                $sourceDOI,
                $sourcePublishedDate,
                $sourceConferenceDate,
                $sourceTranslator,
                $sourceLanguage,
                $sourceArticleNumber,
                $sourcePaperNumber,
                $sourcePatentNumber,
                $sourceReportNumber,
                $sourceArxivNumber,
            );

            if ($source->sourceType->id !== $sourceTypeId) {
                $source->sourceType()->dissociate();
                $newSourceType = SourceType::find($sourceTypeId);
                $source->sourceType()->associate($newSourceType);
            }

            $journal = null;
            if (! is_null($journalId)) {
                $journal = Journal::findOrFail($journalId);
            } else if ($journalName) {
                $journal = Journal
                    ::where('name',         $journalName)
                    ->where('volume',       $journalVolume)
                    ->where('issue_number', $journalIssueNumber)
                    ->first()
                ?? Journal::create([
                    'name'          => $journalName,
                    'volume'        => $journalVolume,
                    'issue_number'  => $journalIssueNumber,
                ]);
            }
            if ($journal) {
                $source->journal()->dissociate();
                $source->journal()->associate($journal);
            } else {
                $source->journal()->dissociate();
            }

            $publisher = null;
            if (! is_null($publisherId)) {
                $publisher = Publisher::findOrFail($publisherId);
            } else if ($publisherName) {
                $publisher = Publisher::where('name', $publisherName)->first()
                    ?? Publisher::create(['name' => $publisherName]);
            }
            if ($publisher) {
                $source->publisher()->dissociate();
                $source->publisher()->associate($publisher);
            } else {
                $source->publisher()->dissociate();
            }

            $conference = null;
            if (! is_null($conferenceId)) {
                $conference = Conference::findOrFail($conferenceId);
            } else if ($conferenceName) {
                $conference = Conference
                    ::where('name',         $conferenceName)
                    ->where('volume',       $conferenceVolume)
                    ->where('issue_number', $conferenceIssueNumber)
                    ->first()
                ?? Conference::create([
                    'name'          => $conferenceName,
                    'volume'        => $conferenceVolume,
                    'issue_number'  => $conferenceIssueNumber,
                ]);
            }
            if ($conference) {
                $source->conference()->dissociate();
                $source->conference()->associate($conference);
            } else {
                $source->conference()->dissociate();
            }

            $location = $this->storeLocationAction->execute(
                $locationId,
                $locationCityId,
                $locationStateId,
                $locationCountryId,
                $locationCity,
                $locationState,
                $locationCountry,
            );
            if ($location) {
                $source->location()->dissociate();
                $source->location()->associate($location->id);
            } else {
                $source->location()->dissociate();
            }

            $this->storeSourceAuthorsAction->execute(
                $source,
                $authors,
            );
            $this->storeSourceEditorsAction->execute(
                $source,
                $editors,
            );

            $sourceStatusIds = [];
            if ($statusIsMasters)                   $sourceStatusIds[] = 1;
            if ($statusIsPhd)                       $sourceStatusIds[] = 2;
            if ($statusIsThesis)                    $sourceStatusIds[] = 3;
            if ($statusIsDissertation)              $sourceStatusIds[] = 4;
            if ($statusIsSubmittedForPublication)   $sourceStatusIds[] = 5;
            if ($statusIsToBePublished)             $sourceStatusIds[] = 6;
            if ($statusIsEarlyAccess)               $sourceStatusIds[] = 7;
            if ($statusIsUnpublished)               $sourceStatusIds[] = 8;
            if ($statusIsPrivateCommunication)      $sourceStatusIds[] = 9;

            $source->sourceStatuses()->sync($sourceStatusIds);

            $source->save();

            return $source;
        });

        return $source;
    }
}
