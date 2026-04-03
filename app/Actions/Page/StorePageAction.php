<?php

namespace App\Actions\Page;

use App\Actions\Audio\StoreAudioAction;
use App\Actions\Citation\StoreCitationAction;
use App\Actions\Image\StoreImageAction;
use App\Actions\Part\StorePartListAction;
use App\Actions\Pdf\StorePdfAction;
use App\Actions\Tag\StorePageTagsAction;
use App\Enums\PartTypes;
use App\Models\Page;
use App\Models\PartType;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StorePageAction
{
    public function __construct(
        private StoreAudioAction    $storeAudioAction,
        private StorePartListAction $storePartListAction,
        private StorePdfAction      $storePdfAction,
        private StoreImageAction    $storeImageAction,
        private StoreCitationAction $storeCitationAction,
        private StorePageTagsAction $storePageTagsAction,
    )
    {}

    public function execute(
        User        $user,
        string      $pageName,
        string      $pageSEO,
        array       $pageEditors,
        ?array      $pageCitations,
        ?array      $pageTags,
        bool        $pageShouldPublish = false,
    ): Page
    {
        $partTypes = PartType::whereIn(
            'name',
            PartTypes::cases(),
        )->get();

        $page = DB::transaction(function () use (
            $user,
            $pageName,
            $pageSEO,
            $pageEditors,
            $pageCitations,
            $pageTags,
            $pageShouldPublish,
            $partTypes,
        ) {
            $defaultPartType    = $partTypes->where('name', 'default')->first();
            $listPartType       = $partTypes->where('name', 'list')->first();
            $audioPartType      = $partTypes->where('name', 'audio')->first();
            $pdfPartType        = $partTypes->where('name', 'pdf')->first();
            $imagePartType      = $partTypes->where('name', 'image')->first();
            $figurePartType     = $partTypes->where('name', 'figure')->first();

            if ($pageShouldPublish) {
                $page = $user->pages()->create([
                    'name'          => $pageName,
                    'slug'          => Page::getSlug($pageName),
                    'seo'           => $pageSEO,
                    'published_at'  => now(),
                ]);
            } else {
                $page = $user->pages()->create([
                    'name'          => $pageName,
                    'slug'          => Page::getSlug($pageName),
                    'seo'           => $pageSEO,
                ]);
            }

            $this->storePageTagsAction->execute($page, $pageTags);

            $parts                  = [];
            $allPartListsData       = [];
            foreach ($pageEditors as $partData) {
                if ($partData['type'] === 'audio') {
                    $this->storeAudioAction->execute(
                        $page,
                        $audioPartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['audios'],
                    );
                }
                else if ($partData['type'] === 'pdf') {
                    $this->storePdfAction->execute(
                        $page,
                        $pdfPartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['pdfs'],
                    );
                }
                else if ($partData['type'] === 'image') {
                    $this->storeImageAction->execute(
                        $page,
                        $imagePartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                }
                else if ($partData['type'] === 'figure') {
                    $this->storeImageAction->execute(
                        $page,
                        $figurePartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                }
                else if ($partData['type'] === 'default') {
                    $parts[] = [
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                        'part_type_id'  => $defaultPartType->id,
                    ];
                }
                else if ($partData['type'] === 'list') {
                    $parts[] = [
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                        'part_type_id'  => $listPartType->id,
                    ];
                    $allPartListsData[] = [
                        'part_position'     => $partData['position'],
                        'part_lists'        => $partData['partLists'],
                    ];
                }
            }
            $savedParts = $page->parts()->createMany($parts);

            $this->storePartListAction->execute($allPartListsData, $savedParts);

            if ($pageCitations !== null) {
                foreach ($pageCitations as $citationData) {
                    $this->storeCitationAction->execute(
                        $user,
                        $page,
                        $citationData,
                    );
                }
            }

            return $page;
        });

        return $page;
    }
}
