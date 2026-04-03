<?php

namespace App\Actions\Tag;

use App\Models\Page;
use App\Models\Tag;

class StorePageTagsAction
{
    public function execute(
        Page        $page,
        ?array      $tagsData,
    ): void
    {
        if ($tagsData === null) {
            return;
        }

        $existingTags   = [];
        $newTags        = [];

        foreach ($tagsData as $tagData) {
            if ($tagData['id'] === null) {
                $existingTag = Tag::where('name', $tagData['name'])->first();
                if ($existingTag) {
                    $existingTags[] = $existingTag->id;
                } else {
                    $newTags[] = ['name' => $tagData['name']];
                }
            } else {
                $existingTags[] = $tagData['id'];
            }
        }

        $page->tags()->sync($existingTags);
        $page->tags()->createMany($newTags);
    }
}
