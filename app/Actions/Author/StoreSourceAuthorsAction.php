<?php

namespace App\Actions\Author;

use App\Models\Author;
use App\Models\Source;

class StoreSourceAuthorsAction
{
    public function execute(
        Source  $source,
        array   $authorsData,
    ): void
    {
        if (! $authorsData) {
            $source->authors()->detach();
            return;
        }

        $existingAuthors    = [];
        $newAuthors         = [];
        $authorJoinings     = [];

        $position = 0;
        foreach ($authorsData as $authorData) {
            if ($authorData['id']) {
                if (! array_key_exists($authorData['id'], $existingAuthors)) {
                    $author = Author::findOrFail($authorData['id']);
                    $existingAuthors[$author->id] = ['position' => $position];
                }
            } else if ($authorData['last_name']) {
                $existingAuthor = Author
                    ::where('last_name', $authorData['last_name'])
                    ->where('first_name', $authorData['first_name'])
                    ->where('middle_name', $authorData['middle_name'])
                    ->first();

                if ($existingAuthor) {
                    if (! array_key_exists($existingAuthor->id, $existingAuthors)) {
                        $existingAuthors[$existingAuthor->id] = ['position' => $position];
                    }
                } else {
                    $newAuthors[] = [
                        'last_name'     => $authorData['last_name'],
                        'first_name'    => $authorData['first_name'],
                        'middle_name'   => $authorData['middle_name'],
                    ];
                    $authorJoinings[] = [
                        'position'      => $position,
                    ];
                }
            }
            $position++;
        }

        $source->authors()->sync($existingAuthors);
        $source->authors()->createMany($newAuthors, $authorJoinings);
    }
}
