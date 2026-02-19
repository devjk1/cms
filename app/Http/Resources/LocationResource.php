<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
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
            'city'          => CityResource::make($this->whenLoaded('city')),
            'state'         => StateResource::make($this->whenLoaded('state')),
            'country'       => CountryResource::make($this->whenLoaded('country')),
            'sources'       => SourceResource::collection($this->whenLoaded('sources')),
        ];
    }
}

