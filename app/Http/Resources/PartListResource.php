<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartListResource extends JsonResource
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
            'part'              => PartResource::make($this->whenLoaded('part')),
            'partListItems'     => PartListItemResource::collection($this->whenLoaded('partListItems')),
        ];
    }
}
