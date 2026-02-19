<?php

namespace App\Queries\Search;

use App\Models\Page;
use App\Models\Tag;
use App\Models\User;

class SearchPagesQuery
{
    public function execute(
        ?User $user,
        ?string $search,
        ?string $searchTag,
    )
    {
        $tag = Tag::where('name', $searchTag)->first();
        // roles: admin, editor
        if ($user && $user->can('view unpublished pages') && $user->can('view all pages')) {
            if ($search && $searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                    ->where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    );
            } else if ($search) {
                $pages = Page
                    ::where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    );
            } else if ($searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id));
            } else {
                $pages = Page::query();
            }
        }
        // roles: writer
        else if ($user && $user->can('view unpublished pages') && $user->can('view own pages')) {
            if ($search && $searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                    ->where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    )
                    ->where(fn ($q) => $q->whereNotNull('published_at')->orWhere('user_id', $user->id));
            } else if ($search) {
                $pages = Page
                    ::where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    )
                    ->where(fn ($q) => $q->whereNotNull('published_at')->orWhere('user_id', $user->id));
            } else if ($searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                    ->where(fn ($q) => $q->whereNotNull('published_at')->orWhere('user_id', $user->id));
            } else {
                $pages = Page
                    ::where(fn ($q) => $q->whereNotNull('published_at')->orWhere('user_id', $user->id));
            }
        }
        // guest
        else {
            if ($search && $searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                    ->whereNotNull('published_at')
                    ->where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    );
            } else if ($search) {
                $pages = Page
                    ::whereNotNull('published_at')
                    ->where(
                        'name',
                        'LIKE',
                        "%{$search}%",
                    );
            } else if ($searchTag) {
                $pages = Page
                    ::with('tags')
                    ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                    ->whereNotNull('published_at');
            } else {
                $pages = Page::whereNotNull('published_at');
            }
        }

        return $pages;
    }
}
