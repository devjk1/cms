<?php

namespace App\Actions\Database;

use Illuminate\Support\Facades\DB;

class ExportDatabaseAction
{
    use DatabaseHelper;

    protected int $chunkSize = 1000;

    public function execute(): ?string
    {
        // Note: hardcoded - when csv is written, 1st user (seeded super admin) is skipped/not exported
        $appName    = config('app.name');
        $now        = now();
        $fileName   = $now->toDateTimeLocalString() . "-{$appName}-backup.csv";

        $handle = fopen(storage_path('/app/private/') . $fileName, 'w+');

        $this->addHeaders($handle, 0);
        DB::table('users')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                // skip seeded user
                if ($row->id === 1) continue;
                // do not export email/password
                $row = [$row->id, $row->name, null, null, $row->created_at, $row->updated_at];
                fputcsv($handle, $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 1);
        DB::table('pages')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 2);
        DB::table('abouts')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 3);
        DB::table('part_types')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 4);
        DB::table('parts')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 5);
        DB::table('tags')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 6);
        DB::table('page_tag')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 7);
        DB::table('part_styles')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 8);
        DB::table('part_lists')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 9);
        DB::table('part_list_items')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 10);
        DB::table('contacts')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 11);
        DB::table('part_part_style')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 12);
        DB::table('audio')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 13);
        DB::table('pdfs')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 14);
        DB::table('images')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 15);
        DB::table('audio_part')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 16);
        DB::table('part_pdf')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 17);
        DB::table('image_part')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 18);
        DB::table('source_types')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 19);
        DB::table('authors')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 20);
        DB::table('publishers')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 21);
        DB::table('editors')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 22);
        DB::table('cities')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 23);
        DB::table('states')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 24);
        DB::table('countries')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 25);
        DB::table('locations')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 26);
        DB::table('conferences')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 27);
        DB::table('journals')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 28);
        DB::table('source_statuses')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 29);
        DB::table('sources')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 30);
        DB::table('author_source')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 31);
        DB::table('editor_source')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 32);
        DB::table('source_source_status')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });
        $this->addHeaders($handle, 33);
        DB::table('citations')->orderBy('id')->chunk($this->chunkSize, function (\Illuminate\Support\Collection $collection) use ($handle) {
            $data = $collection->toArray();
            foreach ($data as $row) {
                fputcsv($handle, (array) $row,',','"','\\');
            }
        });

        if (! $handle) {
            return null;
        }
        fclose($handle);

        return $fileName;
    }

    protected function addHeaders($handle, $index): void
    {
        fputcsv($handle, self::TABLE_COLUMNS[$index],',','"','\\');
    }
}
