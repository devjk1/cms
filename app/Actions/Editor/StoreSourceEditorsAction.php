<?php

namespace App\Actions\Editor;

use App\Models\Editor;
use App\Models\Source;

class StoreSourceEditorsAction
{
    public function execute(
        Source  $source,
        array   $editorsData,
    ): void
    {
        if (! $editorsData) {
            $source->editors()->detach();
            return;
        }

        $existingEditors    = [];
        $newEditors         = [];
        $editorJoinings     = [];

        $position = 0;
        foreach ($editorsData as $editorData) {
            if ($editorData['id']) {
                if (! array_key_exists($editorData['id'], $existingEditors)) {
                    $editor = Editor::findOrFail($editorData['id']);
                    $existingEditors[$editor->id] = ['position' => $position];
                }
            } else if ($editorData['last_name']) {
                $existingEditor = Editor
                    ::where('last_name', $editorData['last_name'])
                    ->where('first_name', $editorData['first_name'])
                    ->where('middle_name', $editorData['middle_name'])
                    ->first();

                if ($existingEditor) {
                    if (! array_key_exists($existingEditor->id, $existingEditors)) {
                        $existingEditors[$existingEditor->id] = ['position' => $position];
                    }
                } else {
                    $newEditors[] = [
                        'last_name'     => $editorData['last_name'],
                        'first_name'    => $editorData['first_name'],
                        'middle_name'   => $editorData['middle_name'],
                    ];
                    $editorJoinings[] = [
                        'position'      => $position,
                    ];
                }
            }
            $position++;
        }

        $source->editors()->sync($existingEditors);
        $source->editors()->createMany($newEditors, $editorJoinings);
    }
}
