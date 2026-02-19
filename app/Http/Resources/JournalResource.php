<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalResource extends JsonResource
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
            'volume'            => $this->volume,
            'issue_number'      => $this->issue_number,
            'sources'           => SourceResource::collection($this->whenLoaded('sources')),
        ];
    }
}
