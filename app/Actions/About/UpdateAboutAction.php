<?php

namespace App\Actions\About;

use App\Actions\Part\DeleteContactPartAction;
use App\Actions\Part\DeleteDefaultPartAction;
use App\Enums\PartTypes;
use App\Models\About;
use App\Models\Part;
use App\Models\PartType;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpdateAboutAction
{
    public function __construct(
        private DeleteDefaultPartAction     $deleteDefaultPartAction,
        private DeleteContactPartAction     $deleteContactPartAction,
    ) {}
    public function execute(
        About   $about,
        string  $name,
        array   $editors,
    ): About
    {
        $partTypes = PartType::whereIn(
            'name',
            PartTypes::cases(),
        )->get();

        DB::transaction(function () use (
            $about,
            $name,
            $editors,
            $partTypes,
        ) {
            $defaultPartType = $partTypes->where('name', 'default')->first();
            $contactPartType = $partTypes->where('name', 'contact')->first();

            $requestPartIds = Arr::keyBy($editors, 'id');
            foreach ($about->parts as $existingPart) {
                if (! array_key_exists($existingPart->id, $requestPartIds)) {
                    match ($existingPart->partType->name) {
                        'default'   => $this->deleteDefaultPartAction->execute($existingPart),
                        'contact'   => $this->deleteContactPartAction->execute($existingPart),
                    };
                }
            }

            $newParts = [];
            foreach ($editors as $partData) {
                if ($partData['type'] === 'default' && $partData['id'] !== null) {
                    $existingPart           = Part::findOrFail($partData['id']);
                    $existingPart->position = $partData['position'];
                    $existingPart->text     = $partData['text'];
                    $existingPart->save();
                } else if ($partData['type'] === 'default' && $partData['id'] === null) {
                    $newParts[] = [
                        'part_type_id'  => $defaultPartType->id,
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                    ];
                } else if ($partData['type'] === 'contact' && $partData['id'] !== null) {
                    $existingPart           = Part::findOrFail($partData['id']);
                    $existingPart->position = $partData['position'];
                    $existingPart->text     = $partData['text'];
                    $existingPart->save();
                } else if ($partData['type'] === 'contact' && $partData['id'] === null) {
                    $part = $about->parts()->create([
                        'part_type_id'  => $contactPartType->id,
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                    ]);

                    $path = null;
                    $dir = config('filesystems.base_path.contacts');
                    $path = Storage::disk('do')->putFile(
                        $dir,
                        $partData['contact']['file'],
                        'public',
                    );

                    if ($path !== null) {
                        $part->contact()->create([
                            'name'  => $partData['contact']['name'],
                            'title' => $partData['contact']['title'],
                            'email' => $partData['contact']['email'],
                            'path'  => $path,
                        ]);
                    } else {
                        $part->contact()->create([
                            'name'  => $partData['contact']['name'],
                            'title' => $partData['contact']['title'],
                            'email' => $partData['contact']['email'],
                            'path'  => null,
                        ]);
                    }
                }
            }
            $about->parts()->createMany($newParts);

            $about->name = $name;
            $about->save();

            return $about;
        });

        return $about;
    }
}
