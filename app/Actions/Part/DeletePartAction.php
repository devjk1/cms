<?php

namespace App\Actions\Part;

use App\Models\Page;
use App\Models\Part;
use Illuminate\Support\Facades\DB;

class DeletePartAction
{
    public function __construct(
        private DeleteDefaultPartAction     $deleteDefaultPartAction,
        private DeletePartListAction        $deletePartListAction,
        private DeleteAudioPartAction       $deleteAudioPartAction,
        private DeletePdfPartAction         $deletePdfPartAction,
        private DeleteImagePartAction       $deleteImagePartAction,
    )
    {}

    public function execute(Page $page, Part $part)
    {
        DB::transaction(function () use (
            $page,
            $part,
        ) {
            foreach ($page->parts as $existingPart) {
                if ($existingPart->position > $part->position) {
                    $existingPart->position--;
                    $existingPart->save();
                }

                match ($part->partType->name) {
                    'default'   => $this->deleteDefaultPartAction->execute($part),
                    'list'      => $this->deletePartListAction->execute($part),
                    'audio'     => $this->deleteAudioPartAction->execute($part),
                    'pdf'       => $this->deletePdfPartAction->execute($part),
                    'image'     => $this->deleteImagePartAction->execute($part),
                };
            }
        });
    }
}
