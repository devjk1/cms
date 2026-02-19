<?php

namespace App\Actions\About;

use App\Enums\PartTypes;
use App\Models\About;
use App\Models\PartType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreAboutAction
{
    public function execute(
        string  $name,
        array   $editors,
    ): About
    {
        $partTypes = PartType::whereIn(
            'name',
            PartTypes::cases(),
        )->get();

        $about = DB::transaction(function () use ($name, $editors, $partTypes) {
            $defaultPartType    = $partTypes->where('name', 'default')->first();
            $contactPartType    = $partTypes->where('name', 'contact')->first();

            $about = About::create(['name' => $name]);

            $defaultParts = [];
            foreach ($editors as $partData) {
                if ($partData['type'] === 'default') {
                    $defaultParts[] = [
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                        'part_type_id'  => $defaultPartType->id,
                    ];
                }
                else if ($partData['type'] === 'contact') {
                    $part = $about->parts()->create([
                        'text'          => $partData['text'],
                        'position'      => $partData['position'],
                        'part_type_id'  => $contactPartType->id,
                    ]);

                    $path = null;
                    if ($partData['contact']['file']) {
                        $dir = config('filesystems.base_path.contacts');
                        $path = Storage::disk('do')->putFile(
                            $dir,
                            $partData['contact']['file'],
                            'public',
                        );
                    }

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
            $about->parts()->createMany($defaultParts);

            return $about;
        });

        return $about;
    }
}
