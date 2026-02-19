<?php

namespace App\Actions\Tag;

use App\Models\Tag;

class StoreTagAction
{
    public function execute(string $tagName): Tag
    {
        $tag = Tag::where('name', $tagName)->first() ?? Tag::create(['name' => $tagName]);

        return $tag;
    }
}
