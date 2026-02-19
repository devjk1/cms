<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'pages'     => PageResource::collection($this->whenLoaded('pages')),
            'pivot_id'  => $this->whenPivotLoaded('page_tag', function () {
                return $this->pivot->id;
            }),
        ];
    }
}
