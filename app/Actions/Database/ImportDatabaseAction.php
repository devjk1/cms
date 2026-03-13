<?php

namespace App\Actions\Database;

use Illuminate\Support\Facades\DB;

class ImportDatabaseAction
{
    use DatabaseHelper;

    protected int $chunkSize    = 1000;
    protected array $data       = [];

    public function execute(string $path): void
    {
        // prevent failure on large datasets
        // DB::disableQueryLog();
        // DB::unsetEventDispatcher();

        $pdo    = DB::connection()->getPdo();
        $handle = fopen($path, 'r');
        $currentTableIndex      = -1;
        $columnHeadersString    = null;

        while (($row = fgetcsv($handle)) !== false) {
            // handle headers
            if ($row[0] === 'id') {
                if (! empty($this->data)) {
                    $this->insertData(
                        $pdo,
                        $this->data,
                        self::TABLES[$currentTableIndex],
                        $columnHeadersString,
                    );
                    $this->resetData();
                }
                $currentTableIndex++;
                $columnHeadersString  = $this->getColumnHeadersString(self::TABLE_COLUMNS[$currentTableIndex]);
                continue;
            }

            $this->parseData($row, $currentTableIndex);

            if (count($this->data) === $this->chunkSize) {
                $this->insertData(
                    $pdo,
                    $this->data,
                    self::TABLES[$currentTableIndex],
                    $columnHeadersString,
                );
                $this->resetData();
            }
        }

        if (! empty($this->data)) {
            $this->insertData(
                $pdo,
                $this->data,
                self::TABLES[$currentTableIndex],
                $columnHeadersString,
            );
            $this->resetData();
        }

        fclose($handle);
    }

    protected function parseData(
        array       $row,
        int         $currentTableIndex,
    ): void
    {
        // users
        if ($currentTableIndex === 0) {
            $dummyEmail = 'test' . $row[0] . '@test.com';
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'email'         => $dummyEmail,
//                'password'      => Hash::make(str()->password()),
                'password'      => str()->password(),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // pages
        else if ($currentTableIndex === 1) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'user_id'       => $this->convertInt($row[1]),
                'name'          => $this->convertString($row[2]),
                'slug'          => $this->convertString($row[3]),
                'seo'           => $this->convertString($row[4]),
                'published_at'  => $this->convertTimestamp($row[5]),
                'created_at'    => $this->convertTimestamp($row[6]),
                'updated_at'    => $this->convertTimestamp($row[7]),
            ];
        }
        // abouts
        else if ($currentTableIndex === 2) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'published_at'  => $this->convertTimestamp($row[2]),
                'created_at'    => $this->convertTimestamp($row[3]),
                'updated_at'    => $this->convertTimestamp($row[4]),
            ];
        }
        // part_types
        else if ($currentTableIndex === 3) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // parts
        else if ($currentTableIndex === 4) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'partable_type' => $this->convertString($row[1]),
                'partable_id'   => $this->convertInt($row[2]),
                'part_type_id'  => $this->convertInt($row[3]),
                'position'      => $this->convertInt($row[4]),
                'text'          => $this->convertString($row[5]),
                'created_at'    => $this->convertTimestamp($row[6]),
                'updated_at'    => $this->convertTimestamp($row[7]),
            ];
        }
        // tags
        else if ($currentTableIndex === 5) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // page_tag
        else if ($currentTableIndex === 6) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'page_id'       => $this->convertInt($row[1]),
                'tag_id'        => $this->convertInt($row[2]),
                'created_at'    => $this->convertTimestamp($row[3]),
                'updated_at'    => $this->convertTimestamp($row[4]),
            ];
        }
        // part_styles
        else if ($currentTableIndex === 7) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // part_lists
        else if ($currentTableIndex === 8) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'position'      => $this->convertInt($row[2]),
                'created_at'    => $this->convertTimestamp($row[3]),
                'updated_at'    => $this->convertTimestamp($row[4]),
            ];
        }
        // part_list_items
        else if ($currentTableIndex === 9) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_list_id'  => $this->convertInt($row[1]),
                'position'      => $this->convertInt($row[2]),
                'text'          => $this->convertString($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // contacts
        else if ($currentTableIndex === 10) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'name'          => $this->convertString($row[2]),
                'title'         => $this->convertString($row[3]),
                'email'         => $this->convertString($row[4]),
                'path'          => $this->convertString($row[5]),
                'imported_at'   => $this->convertTimestamp($row[6]),
                'created_at'    => $this->convertTimestamp($row[7]),
                'updated_at'    => $this->convertTimestamp($row[8]),
            ];
        }
        // part_part_style
        else if ($currentTableIndex === 11) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'part_style_id' => $this->convertInt($row[2]),
                'created_at'    => $this->convertTimestamp($row[3]),
                'updated_at'    => $this->convertTimestamp($row[4]),
            ];
        }
        // audio
        else if ($currentTableIndex === 12) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'path'          => $this->convertString($row[2]),
                'imported_at'   => $this->convertTimestamp($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // pdfs
        else if ($currentTableIndex === 13) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'path'          => $this->convertString($row[2]),
                'imported_at'   => $this->convertTimestamp($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // images
        else if ($currentTableIndex === 14) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'path'          => $this->convertString($row[2]),
                'alt'           => $this->convertString($row[3]),
                'imported_at'   => $this->convertTimestamp($row[4]),
                'created_at'    => $this->convertTimestamp($row[5]),
                'updated_at'    => $this->convertTimestamp($row[6]),
            ];
        }
        // audio_part
        else if ($currentTableIndex === 15) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'audio_id'      => $this->convertInt($row[2]),
                'position'      => $this->convertInt($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // part_pdf
        else if ($currentTableIndex === 16) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'pdf_id'        => $this->convertInt($row[2]),
                'position'      => $this->convertInt($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // image_part
        else if ($currentTableIndex === 17) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'part_id'       => $this->convertInt($row[1]),
                'image_id'      => $this->convertInt($row[2]),
                'position'      => $this->convertInt($row[3]),
                'legend'        => $this->convertString($row[4]),
                'created_at'    => $this->convertTimestamp($row[5]),
                'updated_at'    => $this->convertTimestamp($row[6]),
            ];
        }
        // source_types
        else if ($currentTableIndex === 18) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // authors
        else if ($currentTableIndex === 19) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'last_name'     => $this->convertString($row[1]),
                'first_name'    => $this->convertString($row[2]),
                'middle_name'   => $this->convertString($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // publishers
        else if ($currentTableIndex === 20) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // editors
        else if ($currentTableIndex === 21) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'last_name'     => $this->convertString($row[1]),
                'first_name'    => $this->convertString($row[2]),
                'middle_name'   => $this->convertString($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // cities
        else if ($currentTableIndex === 22) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // states
        else if ($currentTableIndex === 23) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // countries
        else if ($currentTableIndex === 24) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // locations
        else if ($currentTableIndex === 25) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'country_id'    => $this->convertInt($row[1]),
                'city_id'       => $this->convertInt($row[2]),
                'state_id'      => $this->convertInt($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // conferences
        else if ($currentTableIndex === 26) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'volume'        => $this->convertString($row[2]),
                'issue_number'  => $this->convertString($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // journals
        else if ($currentTableIndex === 27) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'volume'        => $this->convertString($row[2]),
                'issue_number'  => $this->convertString($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // source_statuses
        else if ($currentTableIndex === 28) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'name'          => $this->convertString($row[1]),
                'created_at'    => $this->convertTimestamp($row[2]),
                'updated_at'    => $this->convertTimestamp($row[3]),
            ];
        }
        // sources
        else if ($currentTableIndex === 29) {
            $this->data[] = [
                'id'                => $this->convertInt($row[0]),
                'user_id'           => $this->convertInt($row[1]),
                'source_type_id'    => $this->convertInt($row[2]),
                'publisher_id'      => $this->convertInt($row[3]),
                'location_id'       => $this->convertInt($row[4]),
                'conference_id'     => $this->convertInt($row[5]),
                'journal_id'        => $this->convertInt($row[6]),
                'name'              => $this->convertString($row[7]),
                'published_date'    => $this->convertString($row[8]),
                'conference_date'   => $this->convertString($row[9]),
                'volume'            => $this->convertString($row[10]),
                'volume_title'      => $this->convertString($row[11]),
                'series'            => $this->convertString($row[12]),
                'series_title'      => $this->convertString($row[13]),
                'edition'           => $this->convertString($row[14]),
                'doi'               => $this->convertString($row[15]),
                'paper_number'      => $this->convertString($row[16]),
                'patent_number'     => $this->convertString($row[17]),
                'article_number'    => $this->convertString($row[18]),
                'report_number'     => $this->convertString($row[19]),
                'arxiv_number'      => $this->convertString($row[20]),
                'translator'        => $this->convertString($row[21]),
                'language'          => $this->convertString($row[22]),
                'created_at'        => $this->convertTimestamp($row[23]),
                'updated_at'        => $this->convertTimestamp($row[24]),
            ];
        }
        // author_source
        else if ($currentTableIndex === 30) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'source_id'     => $this->convertInt($row[1]),
                'author_id'     => $this->convertInt($row[2]),
                'position'      => $this->convertInt($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // editor_source
        else if ($currentTableIndex === 31) {
            $this->data[] = [
                'id'            => $this->convertInt($row[0]),
                'source_id'     => $this->convertInt($row[1]),
                'editor_id'     => $this->convertInt($row[2]),
                'position'      => $this->convertInt($row[3]),
                'created_at'    => $this->convertTimestamp($row[4]),
                'updated_at'    => $this->convertTimestamp($row[5]),
            ];
        }
        // source_source_status
        else if ($currentTableIndex === 32) {
            $this->data[] = [
                'id'                => $this->convertInt($row[0]),
                'source_id'         => $this->convertInt($row[1]),
                'source_status_id'  => $this->convertInt($row[2]),
                'created_at'        => $this->convertTimestamp($row[3]),
                'updated_at'        => $this->convertTimestamp($row[4]),
            ];
        }
        // citations
        else if ($currentTableIndex === 33) {
            $this->data[] = [
                'id'                => $this->convertInt($row[0]),
                'page_id'           => $this->convertInt($row[1]),
                'source_id'         => $this->convertInt($row[2]),
                'position'          => $this->convertInt($row[3]),
                'chapter_title'     => $this->convertString($row[4]),
                'chapter'           => $this->convertString($row[5]),
                'section'           => $this->convertString($row[6]),
                'pp'                => $this->convertString($row[7]),
                'standard_number'   => $this->convertString($row[8]),
                'opener'            => $this->convertString($row[9]),
                'closer'            => $this->convertString($row[10]),
                'accessed_date'     => $this->convertString($row[11]),
                'accessed_url'      => $this->convertString($row[12]),
                'archived_url'      => $this->convertString($row[13]),
                'accessed_medium'   => $this->convertString($row[14]),
                'html_element_id'   => $this->convertString($row[15]),
                'created_at'        => $this->convertTimestamp($row[16]),
                'updated_at'        => $this->convertTimestamp($row[17]),
            ];
        }
    }

    protected function resetData(): void
    {
        $this->data = [];
    }
}
