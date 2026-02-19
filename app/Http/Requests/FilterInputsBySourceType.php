<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Config;

trait FilterInputsBySourceType
{
    private array $optionalInputs = [
        'citation_chapter_title',
        'citation_chapter',
        'citation_section',
        'citation_pp',
        'citation_standard_number',
        'citation_opener',
        'citation_closer',
        'accessed_date',
        'accessed_url',
        'archived_url',
        'accessed_medium',
        'source_id',
        'source_title',
        'published_date',
        'conference_date',
        'source_type_id',
        'source_type',
        'source_volume',
        'source_volume_title',
        'source_series',
        'source_series_title',
        'source_edition',
        'source_doi',
        'source_paper_number',
        'source_patent_number',
        'source_article_number',
        'source_report_number',
        'source_arxiv_number',
        'source_translator',
        'source_language',
        'status_is_masters',
        'status_is_phd',
        'status_is_thesis',
        'status_is_dissertation',
        'status_is_submitted_for_publication',
        'status_is_to_be_published',
        'status_is_early_access',
        'status_is_unpublished',
        'status_is_private_communication',
        'journal_id',
        'journal_title',
        'journal_volume',
        'journal_issue_number',
        'publisher_id',
        'publisher',
        'conference_id',
        'conference',
        'conference_volume',
        'conference_issue_number',
        'location_id',
        'location_city',
        'location_city_id',
        'location_state',
        'location_state_id',
        'location_country',
        'location_country_id',
    ];
    public function filterInputsBySourceType($request): void
    {
        if ($request->citations && count($request->citations)) {
            foreach ($request->citations as $citation) {
                if (! $citation['source_type_id']) {
                    return;
                }
                $this->filter($citation['source_type_id'], $citation['position']);
            }
        } else if ($request['source_type_id']) {
            $this->filter($request['source_type_id'], null);
        } else {
            return;
        }
    }
    private function filter(int $sourceTypeId, ?int $citationPosition): void
    {
        match ($sourceTypeId) {
            Config::get('sourceTypes.bookSourceTypeId')                     => $this->filterBookSourceType($citationPosition),
            Config::get('sourceTypes.conferencePresentationSourceTypeId')   => $this->filterConferencePresentationSourceType($citationPosition),
            Config::get('sourceTypes.conferenceProceedingsSourceTypeId')    => $this->filterConferenceProceedingsSourceType($citationPosition),
            Config::get('sourceTypes.courseSourceTypeId')                   => $this->filterCourseSourceType($citationPosition),
            Config::get('sourceTypes.datasetSourceTypeId')                  => $this->filterDatasetSourceType($citationPosition),
            Config::get('sourceTypes.handbookSourceTypeId')                 => $this->filterHandbookSourceType($citationPosition),
            Config::get('sourceTypes.lectureSourceTypeId')                  => $this->filterLectureSourceType($citationPosition),
            Config::get('sourceTypes.legalSourceTypeId')                    => $this->filterLegalSourceType($citationPosition),
            Config::get('sourceTypes.newsSourceTypeId')                     => $this->filterNewsSourceType($citationPosition),
            Config::get('sourceTypes.onlineVideoSourceTypeId')              => $this->filterOnlineVideoSourceType($citationPosition),
            Config::get('sourceTypes.patentSourceTypeId')                   => $this->filterPatentSourceType($citationPosition),
            Config::get('sourceTypes.periodicalSourceTypeId')               => $this->filterPeriodicalSourceType($citationPosition),
            Config::get('sourceTypes.reportSourceTypeId')                   => $this->filterReportSourceType($citationPosition),
            Config::get('sourceTypes.softwareSourceTypeId')                 => $this->filterSoftwareSourceType($citationPosition),
            Config::get('sourceTypes.standardSourceTypeId')                 => $this->filterStandardSourceType($citationPosition),
            Config::get('sourceTypes.thesisSourceTypeId')                   => $this->filterThesisSourceType($citationPosition),
            Config::get('sourceTypes.govtDocSourceTypeId')                  => $this->filterGovtDocSourceType($citationPosition),
            Config::get('sourceTypes.unpublishedSourceTypeId')              => $this->filterUnpublishedSourceType($citationPosition),
            Config::get('sourceTypes.websiteSourceTypeId')                  => $this->filterWebsiteSourceType($citationPosition),
        };
    }
    private function getPrefix(?int $citationPosition): string
    {
        return is_int($citationPosition)
            ? "citations.{$citationPosition}."
            : '';
    }
    private function removeInputs(array|string $keys, ?int $citationPosition): void
    {
        $prefix = $this->getPrefix($citationPosition);

        if (is_string($keys)) {
            $this->merge(["{$prefix}{$keys}" => null]);
        } else if (is_array($keys)) {
            $removedKeys = array_diff($this->optionalInputs, $keys);
            foreach ($removedKeys as $key) {
                $this->merge(["{$prefix}{$key}" => null]);
            }
        }
    }
    private function addInput(string $key, mixed $value, ?int $citationPosition): void
    {
        $prefix = $this->getPrefix($citationPosition);

        $this->merge(["{$prefix}{$key}" => $value]);
    }

    private function filterBookSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_chapter_title',
            'citation_chapter',
            'citation_section',
            'citation_pp',
            'citation_opener',
            'citation_closer',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'accessed_medium',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_volume',
            'source_volume_title',
            'source_series',
            'source_series_title',
            'source_edition',
            'source_doi',
            'source_translator',
            'source_language',
            'publisher_id',
            'publisher',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterConferencePresentationSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_pp',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'conference_date',
            'source_type_id',
            'source_type',
            'source_doi',
            'source_paper_number',
            'publisher_id',
            'publisher',
            'conference_id',
            'conference',
            'conference_volume',
            'conference_issue_number',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterConferenceProceedingsSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_pp',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'conference_date',
            'source_type_id',
            'source_type',
            'source_doi',
            'source_paper_number',
            'publisher_id',
            'publisher',
            'conference_id',
            'conference',
            'conference_volume',
            'conference_issue_number',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterCourseSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'publisher_id',
            'publisher',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterDatasetSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'accessed_medium',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_series',
            'source_doi',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterHandbookSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_pp',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_volume',
            'source_volume_title',
            'source_series',
            'source_series_title',
            'source_edition',
            'source_doi',
            'publisher_id',
            'publisher',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterLectureSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'accessed_medium',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterLegalSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_chapter_title',
            'citation_chapter',
            'citation_section',
            'citation_pp',
            'citation_opener',
            'citation_closer',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_volume',
            'source_volume_title',
            'source_series',
            'source_series_title',
            'source_edition',
            'source_doi',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterNewsSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterOnlineVideoSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
        $this->addInput('accessed_medium', 'Online Video', $citationPosition);
    }
    private function filterPatentSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_patent_number',
            'source_translator',
            'source_language',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterPeriodicalSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_chapter',
            'citation_section',
            'citation_pp',
            'citation_opener',
            'citation_closer',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'accessed_medium',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_doi',
            'source_article_number',
            'source_arxiv_number',
            'status_is_submitted_for_publication',
            'status_is_to_be_published',
            'status_is_early_access',
            'journal_id',
            'journal_title',
            'journal_volume',
            'journal_issue_number',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterReportSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_chapter_title',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_report_number',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterSoftwareSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'accessed_medium',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'publisher_id',
            'publisher',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterStandardSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_standard_number',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'publisher_id',
            'publisher',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterThesisSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_report_number',
            'status_is_masters',
            'status_is_phd',
            'status_is_thesis',
            'status_is_dissertation',
            'publisher_id',
            'publisher',
            'location_id',
            'location_city',
            'location_city_id',
            'location_state',
            'location_state_id',
            'location_country',
            'location_country_id',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterGovtDocSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'journal_id',
            'journal_title',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
    }
    private function filterUnpublishedSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'published_date',
            'source_type_id',
            'source_type',
            'source_paper_number',
            'source_arxiv_number',
            'status_is_unpublished',
            'status_is_private_communication',
            'journal_id',
            'journal_title',
            'journal_volume',
            'journal_issue_number',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);

        $prefix = $this->getPrefix($citationPosition);
        $sourceTitle = $this["{$prefix}source_title"];
        $statusPrivateCommunication = $this["{$prefix}status_is_private_communication"];

        if ($statusPrivateCommunication) {
            if ($sourceTitle !== 'private communication') {
                $this->addInput('source_title', $sourceTitle, $citationPosition);
            } else {
                $this->addInput('source_title', 'private communication', $citationPosition);
            }
        }
    }
    private function filterWebsiteSourceType(?int $citationPosition): void
    {
        $allowedInputs = [
            'citation_chapter_title',
            'accessed_date',
            'accessed_url',
            'archived_url',
            'source_id',
            'source_title',
            'source_type_id',
            'source_type',
        ];

        $this->removeInputs($allowedInputs, $citationPosition);
        $this->addInput('accessed_medium', 'Online', $citationPosition);
    }
}
