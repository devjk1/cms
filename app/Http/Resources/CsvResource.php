<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CsvResource extends JsonResource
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
            'path'          => $this->path,
            'failed_at'     => $this->failed_at,
            'completed_at'  => $this->completed_at,
            'created_at'    => $this->created_at,
        ];
    }
}
