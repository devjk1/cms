<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SourceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'published_date'    => $this->published_date,
            'conference_date'   => $this->conference_date,
            'volume'            => $this->volume,
            'volume_title'      => $this->volume_title,
            'series'            => $this->series,
            'series_title'      => $this->series_title,
            'edition'           => $this->edition,
            'doi'               => $this->doi,
            'paper_number'      => $this->paper_number,
            'patent_number'     => $this->patent_number,
            'article_number'    => $this->article_number,
            'report_number'     => $this->report_number,
            'arxiv_number'      => $this->arxiv_number,
            'translator'        => $this->translator,
            'language'          => $this->language,
            'user'              => UserResource::make($this->whenLoaded('user')),
            'citations'         => CitationResource::collection($this->whenLoaded('citations')),
            'authors'           => AuthorResource::collection($this->whenLoaded('authors')),
            'editors'           => EditorResource::collection($this->whenLoaded('editors')),
            'sourceType'        => SourceTypeResource::make($this->whenLoaded('sourceType')),
            'publisher'         => PublisherResource::make($this->whenLoaded('publisher')),
            'location'          => LocationResource::make($this->whenLoaded('location')),
            'conference'        => ConferenceResource::make($this->whenLoaded('conference')),
            'journal'           => JournalResource::make($this->whenLoaded('journal')),
            'sourceStatuses'    => SourceStatusResource::collection($this->whenLoaded('sourceStatuses')),
        ];
    }
}
