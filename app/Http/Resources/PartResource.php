<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartResource extends JsonResource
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
            'position'      => $this->position,
            'text'          => $this->text,
            'partType'      => PartTypeResource::make($this->whenLoaded('partType')),
            'partLists'     => PartListResource::collection($this->whenLoaded('partLists')),
            'page'          => PageResource::make($this->whenLoaded('page')),
            'audios'        => AudioResource::collection($this->whenLoaded('audios')),
            'pdfs'          => PdfResource::collection($this->whenLoaded('pdfs')),
            'images'        => ImageResource::collection($this->whenLoaded('images')),
            'contact'       => ContactResource::make($this->whenLoaded('contact')),
            'partStyles'    => PartStyleResource::collection($this->whenLoaded('partStyles')),
        ];
    }
}
