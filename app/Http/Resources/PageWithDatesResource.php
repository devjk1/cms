<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageWithDatesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'slug'          => $this->slug,
            'seo'           => $this->seo,
            'published_at'  => $this->published_at,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
            'user'          => UserResource::make($this->whenLoaded('user')),
            'parts'         => PartResource::collection($this->whenLoaded('parts')),
            'citations'     => CitationResource::collection($this->whenLoaded('citations')),
            'tags'          => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
