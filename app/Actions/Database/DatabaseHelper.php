<?php

namespace App\Actions\Database;

use Carbon\Carbon;
use PDO;

trait DatabaseHelper
{
    protected const TABLES = [
        'users',
        'pages',
        'abouts',
        'part_types',
        'parts',
        'tags',
        'page_tag',
        'part_styles',
        'part_lists',
        'part_list_items',
        'contacts',
        'part_part_style',
        'audio',
        'pdfs',
        'images',
        'audio_part',
        'part_pdf',
        'image_part',
        'source_types',
        'authors',
        'publishers',
        'editors',
        'cities',
        'states',
        'countries',
        'locations',
        'conferences',
        'journals',
        'source_statuses',
        'sources',
        'author_source',
        'editor_source',
        'source_source_status',
        'citations',
    ];
    protected const TABLE_COLUMNS = [
        ['id','name','email','password','created_at','updated_at'],
        ['id','user_id','name','slug','seo','published_at','created_at','updated_at'],
        ['id','name','published_at','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','partable_type','partable_id','part_type_id','position','text','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','page_id','tag_id','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','part_id','position','created_at','updated_at'],
        ['id','part_list_id','position','text','created_at','updated_at'],
        ['id','part_id','name','title','email','path','imported_at','created_at','updated_at'],
        ['id','part_id','part_style_id','created_at','updated_at'],
        ['id','name','path','imported_at','created_at','updated_at'],
        ['id','name','path','imported_at','created_at','updated_at'],
        ['id','name','path','alt','imported_at','created_at','updated_at'],
        ['id','part_id','audio_id','position','created_at','updated_at'],
        ['id','part_id','pdf_id','position','created_at','updated_at'],
        ['id','part_id','image_id','position','legend','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','last_name','first_name','middle_name','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','last_name','first_name','middle_name','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','country_id','city_id','state_id','created_at','updated_at'],
        ['id','name','volume','issue_number','created_at','updated_at'],
        ['id','name','volume','issue_number','created_at','updated_at'],
        ['id','name','created_at','updated_at'],
        ['id','user_id','source_type_id','publisher_id','location_id','conference_id','journal_id','name','published_date','conference_date','volume','volume_title','series','series_title','edition','doi','paper_number','patent_number','article_number','report_number','arxiv_number','translator','language','created_at','updated_at'],
        ['id','source_id','author_id','position','created_at','updated_at'],
        ['id','source_id','editor_id','position','created_at','updated_at'],
        ['id','source_id','source_status_id','created_at','updated_at'],
        ['id','page_id','source_id','position','chapter_title','chapter','section','pp','standard_number','opener','closer','accessed_date','accessed_url','archived_url','accessed_medium','html_element_id','created_at','updated_at'],
    ];
    protected function insertData(
        PDO         $pdo,
        array       $data,
        string      $table,
        string      $columnHeadersString,
    ): void
    {
        $placeholder    = $this->getPlaceholder(count($data[0]));
        $placeholders   = $this->getPlaceholders($placeholder, count($data));
        $query          = $this->getQuery($table, $columnHeadersString, $placeholders);

        $values = [];
        foreach ($data as $row) {
            $values = array_merge($values, array_values($row));
        }

        $pdo->prepare($query)->execute($values);
    }
    protected function getColumnHeadersString(array $row): string
    {
        return implode(',', $row);
    }
    protected function getQuery(
        string      $table,
        string      $columnHeadersString,
        string      $placeholders,
    ): string
    {
        return "INSERT INTO {$table} ({$columnHeadersString}) VALUES {$placeholders}";
    }
    protected function getPlaceholder(int $count): string
    {
        $result = '(';
        $result .= rtrim(str_repeat('?,', $count), ',');
        $result .= '),';
        return $result;
    }

    protected function getPlaceholders(string $placeholder, int $count): string
    {
        return rtrim(str_repeat($placeholder, $count), ',');
    }

    protected function convertInt(string $id): ?int
    {
        return strlen($id) ? (int) $id : null;
    }

    protected function convertString(string $string): ?string
    {
        return strlen($string) ? $string : null;
    }

    protected function convertTimestamp(string $timestamp): ?string
    {
        return strlen($timestamp) ? Carbon::parse($timestamp)->toDateTimeString() : null;
    }
}
