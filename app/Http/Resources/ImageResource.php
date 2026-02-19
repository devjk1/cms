<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ImageResource extends JsonResource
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
            'path'          => $this->path,
            'alt'           => $this->alt,
            'url'           => $this->path ? Storage::disk('do')->url($this->path) : null,
            'imported_at'   => $this->imported_at,
            'parts'         => PartResource::collection($this->whenLoaded('parts')),
            'pivot_id'      => $this->whenPivotLoaded('image_part', function () {
                return $this->pivot->id;
            }),
            'position'      => $this->whenPivotLoaded('image_part', function () {
                return $this->pivot->position;
            }),
            'legend'        => $this->whenPivotLoaded('image_part', function () {
                return $this->pivot->legend;
            }),
        ];
    }
}
