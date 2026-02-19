<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CitationResource extends JsonResource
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
            'position'          => $this->position,
            'chapter_title'     => $this->chapter_title,
            'chapter'           => $this->chapter,
            'section'           => $this->section,
            'pp'                => $this->pp,
            'standard_number'   => $this->standard_number,
            'opener'            => $this->opener,
            'closer'            => $this->closer,
            'accessed_date'     => $this->accessed_date,
            'accessed_url'      => $this->accessed_url,
            'archived_url'      => $this->archived_url,
            'accessed_medium'   => $this->accessed_medium,
            'html_element_id'   => $this->html_element_id,
            'page'              => PageResource::make($this->whenLoaded('page')),
            'source'            => SourceResource::make($this->whenLoaded('source')),
        ];
    }
}
