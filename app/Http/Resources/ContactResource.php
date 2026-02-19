<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ContactResource extends JsonResource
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
            'title'         => $this->title,
            'email'         => $this->email,
            'alt'           => "Profile picture of {$this->name}",
            'imported_at'   => $this->imported_at,
            'path'          => $this->path,
            'url'           => $this->path ? Storage::disk('do')->url($this->path) : null,
        ];
    }
}
