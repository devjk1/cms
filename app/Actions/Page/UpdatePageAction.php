<?php

namespace App\Actions\Page;

use App\Actions\Audio\StoreAudioAction;
use App\Actions\Citation\StoreCitationAction;
use App\Actions\Citation\UpdateExistingCitationAction;
use App\Actions\Image\StoreImageAction;
use App\Actions\Part\DeleteAudioPartAction;
use App\Actions\Part\DeleteDefaultPartAction;
use App\Actions\Part\DeleteImagePartAction;
use App\Actions\Part\DeletePartListAction;
use App\Actions\Part\DeletePdfPartAction;
use App\Actions\Part\StorePartListAction;
use App\Actions\Part\UpdateExistingAudioPartAction;
use App\Actions\Part\UpdateExistingImagePartAction;
use App\Actions\Part\UpdateExistingPartListAction;
use App\Actions\Part\UpdateExistingPdfPartAction;
use App\Actions\Pdf\StorePdfAction;
use App\Actions\Tag\StorePageTagsAction;
use App\Enums\PartTypes;
use App\Models\Page;
use App\Models\Part;
use App\Models\PartType;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UpdatePageAction
{
    public function __construct(
        private DeleteDefaultPartAction         $deleteDefaultPartAction,
        private DeletePartListAction            $deletePartListAction,
        private DeleteAudioPartAction           $deleteAudioPartAction,
        private DeletePdfPartAction             $deletePdfPartAction,
        private DeleteImagePartAction           $deleteImagePartAction,
        private StoreAudioAction                $storeAudioAction,
        private StorePartListAction             $storePartListAction,
        private StorePdfAction                  $storePdfAction,
        private StoreImageAction                $storeImageAction,
        private StoreCitationAction             $storeCitationAction,
        private StorePageTagsAction             $storePageTagsAction,
        private UpdateExistingPartListAction    $updateExistingPartListAction,
        private UpdateExistingAudioPartAction   $updateExistingAudioPartAction,
        private UpdateExistingPdfPartAction     $updateExistingPdfPartAction,
        private UpdateExistingImagePartAction   $updateExistingImagePartAction,
        private UpdateExistingCitationAction    $updateExistingCitationAction,
    )
    {}

    public function execute(
        User        $user,
        Page        $page,
        string      $pageName,
        string      $pageSEO,
        array       $pageEditors,
        ?array      $pageCitations,
        ?array      $pageTags,
    ): Page
    {
        $partTypes = PartType::whereIn(
            'name',
            PartTypes::cases(),
        )->get();

        $page = DB::transaction(function () use (
            $user,
            $page,
            $pageName,
            $pageSEO,
            $pageEditors,
            $pageCitations,
            $pageTags,
            $partTypes,
        ) {
            $defaultPartType    = $partTypes->where('name', 'default')->first();
            $listPartType       = $partTypes->where('name', 'list')->first();
            $audioPartType      = $partTypes->where('name', 'audio')->first();
            $pdfPartType        = $partTypes->where('name', 'pdf')->first();
            $imagePartType      = $partTypes->where('name', 'image')->first();
            $figurePartType     = $partTypes->where('name', 'figure')->first();

            // delete existing part if ID does not exist in request data
            $requestPartIds = Arr::keyBy($pageEditors, 'id');
            foreach ($page->parts as $existingPart) {
                if (! array_key_exists($existingPart->id, $requestPartIds)) {
                    match ($existingPart->partType->name) {
                        'default'   => $this->deleteDefaultPartAction->execute($existingPart),
                        'list'      => $this->deletePartListAction->execute($existingPart),
                        'audio'     => $this->deleteAudioPartAction->execute($existingPart),
                        'pdf'       => $this->deletePdfPartAction->execute($existingPart),
                        'image'     => $this->deleteImagePartAction->execute($existingPart),
                        'figure'    => $this->deleteImagePartAction->execute($existingPart),
                    };
                }
            }

            $newParts = [];
            $allNewPartListsData = [];
            foreach ($pageEditors as $partData) {
                if ($partData['type'] === 'list' && ! is_null($partData['id'])) {
                    $this->updateExistingPartListAction->execute(
                        $partData['id'],
                        $partData['position'],
                        $partData['text'],
                        $partData['partLists'],
                    );
                } else if ($partData['type'] === 'list' && is_null($partData['id'])) {
                    $newParts[] = [
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                        'part_type_id'  => $listPartType->id,
                    ];
                    $allNewPartListsData[] = [
                        'part_position'     => $partData['position'],
                        'part_lists'        => $partData['partLists'],
                    ];
                } else if ($partData['type'] === 'audio' && ! is_null($partData['id'])) {
                    $this->updateExistingAudioPartAction->execute(
                        $partData['id'],
                        $partData['position'],
                        $partData['text'],
                        $partData['audios'],
                    );
                } else if ($partData['type'] === 'audio' && is_null($partData['id'])) {
                    $this->storeAudioAction->execute(
                        $page,
                        $audioPartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['audios'],
                    );
                } else if ($partData['type'] === 'pdf' && ! is_null($partData['id'])) {
                    $this->updateExistingPdfPartAction->execute(
                        $partData['id'],
                        $partData['position'],
                        $partData['text'],
                        $partData['pdfs'],
                    );
                } else if ($partData['type'] === 'pdf' && is_null($partData['id'])) {
                    $this->storePdfAction->execute(
                        $page,
                        $pdfPartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['pdfs'],
                    );
                } else if ($partData['type'] === 'image' && ! is_null($partData['id'])) {
                    $this->updateExistingImagePartAction->execute(
                        $partData['id'],
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                } else if ($partData['type'] === 'image' && is_null($partData['id'])) {
                    $this->storeImageAction->execute(
                        $page,
                        $imagePartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                } else if ($partData['type'] === 'figure' && ! is_null($partData['id'])) {
                    $this->updateExistingImagePartAction->execute(
                        $partData['id'],
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                } else if ($partData['type'] === 'figure' && is_null($partData['id'])) {
                    $this->storeImageAction->execute(
                        $page,
                        $figurePartType->id,
                        $partData['position'],
                        $partData['text'],
                        $partData['images'],
                    );
                } else if ($partData['type'] === 'default' && ! is_null($partData['id'])) {
                    $existingPart           = Part::findOrFail($partData['id']);
                    $existingPart->position = $partData['position'];
                    $existingPart->text     = $partData['text'];
                    $existingPart->save();
                } else if ($partData['type'] === 'default' && is_null($partData['id'])) {
                    $newParts[] = [
                        'part_type_id'  => $defaultPartType->id,
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                    ];
                }
            }
            $newSavedParts = $page->parts()->createMany($newParts);

            $page->name         = $pageName;
            $page->slug         = Page::getSlug($pageName, $page->id);
            $page->seo          = $pageSEO;
            $page->updated_at   = now();
            $page->save();

            $this->storePageTagsAction->execute($page, $pageTags);
            $this->storePartListAction->execute($allNewPartListsData, $newSavedParts);

            if ($pageCitations !== null) {
                // delete existing citation if ID does not exist in request data
                $requestCitationIds = Arr::keyBy($pageCitations, 'id');
                foreach ($page->citations as $existingCitation) {
                    if (! array_key_exists($existingCitation->id, $requestCitationIds)) {
                        $existingCitation->delete();
                    }
                }

                foreach ($pageCitations as $citationData) {
                    if ($citationData['id'] !== null) {
                        $this->updateExistingCitationAction->execute($user, $citationData);
                    } else {
                        $this->storeCitationAction->execute($user, $page, $citationData);
                    }
                }
            }

            return $page;
        });

        return $page;
    }
}
