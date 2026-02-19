<?php

namespace App\Actions\Tag;

use App\Models\Tag;

class UpdateExistingTagAction
{
    public function execute(
        Tag         $tag,
        string      $tagName,
    ): Tag
    {
        $tag->name = $tagName;

        $tag->save();

        return $tag;
    }
}
