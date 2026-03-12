<?php

namespace App\Http\Requests;

use App\Enums\PartTypes;
use App\Rules\NoDuplicateFilesPerPartRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    use FilterInputsBySourceType;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->filterInputsBySourceType($this);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'      => 'required|string',
            'seo'       => 'required|string',
            'tags'              => 'nullable|array',
            'tags.*.id'         => 'nullable|exists:tags,id',
            'tags.*.pivot_id'   => 'nullable|exists:page_tag,id',
            'tags.*.name'       => 'required|string',
            'editors'               => 'required|array',
            'editors.*.id'          => 'nullable|exists:parts,id',
            'editors.*.position'    => 'nullable|numeric|min:0|max:255',
            'editors.*.text'        => 'nullable|string',
            'editors.*.type' => [Rule::enum(PartTypes::class)->only([
                PartTypes::DEFAULT,
                PartTypes::LIST,
                PartTypes::AUDIO,
                PartTypes::PDF,
                PartTypes::IMAGE,
                PartTypes::FIGURE,
            ])],
            'editors.*.partLists.*.id'              => 'nullable|exists:part_lists,id',
            'editors.*.partLists.*.position'        => 'required|numeric|min:0|max:255',
            'editors.*.partLists.*.partListItems.*.id'          => 'nullable|exists:part_list_items,id',
            'editors.*.partLists.*.partListItems.*.position'    => 'required|numeric|min:0|max:255',
            'editors.*.partLists.*.partListItems.*.text'        => 'nullable|string',
            // ID for nullable ID for AUDIO/LIST, so can validate existing audios ids in update action
            'editors.*.audios'              => [new NoDuplicateFilesPerPartRule('audios')],
            'editors.*.audios.*.id'         => 'nullable|exists:audio,id',
            'editors.*.audios.*.pivot_id'   => 'nullable|exists:audio_part,id',
            'editors.*.audios.*.position'   => 'required|numeric|min:0|max:255',
            'editors.*.audios.*.name'       => 'required|string',
            'editors.*.audios.*.file'       => 'nullable|required_if:editors.*.audios.*.id,null|file|mimetypes:' . config('filesystems.allowed_mime_types.audios'),
//            'editors.*.audios.*.path'           => 'required|string',
//            'editors.*.audios.*.content_size'   => 'required|numeric|max:' . Config::get('filesystems.max_file_size.audios'),
//            'editors.*.audios.*.content_type'   => ['required', 'string', Rule::enum(ContentTypes::class)->only([
//                ContentTypes::AUDIO_AAC,
//                ContentTypes::AUDIO_MIDI,
//                ContentTypes::AUDIO_X_MIDI,
//                ContentTypes::AUDIO_MP4,
//                ContentTypes::AUDIO_MPEG,
//                ContentTypes::AUDIO_WAV,
//                ContentTypes::AUDIO_WEBM,
//            ])],
            'editors.*.pdfs'                => [new NoDuplicateFilesPerPartRule('pdfs')],
            'editors.*.pdfs.*.id'           => 'nullable|exists:pdfs,id',
            'editors.*.pdfs.*.pivot_id'     => 'nullable|exists:part_pdf,id',
            'editors.*.pdfs.*.position'     => 'required|numeric|min:0|max:255',
            'editors.*.pdfs.*.name'         => 'required|string',
            'editors.*.pdfs.*.file'         => 'nullable|required_if:editors.*.pdfs.*.id,null|file|mimetypes:' . config('filesystems.allowed_mime_types.pdfs'),
//            'editors.*.pdfs.*.path'         => 'required|string',
//            'editors.*.pdfs.*.content_size' => 'required|numeric|max:' . Config::get('filesystems.max_file_size.pdfs'),
//            'editors.*.pdfs.*.content_type' => ['required', 'string', Rule::enum(ContentTypes::class)->only([
//                ContentTypes::APPLICATION_PDF,
//                ContentTypes::TEXT_CSV,
//            ])],
            'editors.*.images'              => [new NoDuplicateFilesPerPartRule('images')],
            'editors.*.images.*.id'         => 'nullable|exists:images,id',
            'editors.*.images.*.pivot_id'   => 'nullable|exists:image_part,id',
            'editors.*.images.*.position'   => 'required|numeric|min:0|max:255',
            'editors.*.images.*.name'       => 'required|string',
            'editors.*.images.*.alt'        => 'required|string',
            'editors.*.images.*.legend'     => 'nullable|string',
            'editors.*.images.*.file'       => 'nullable|required_if:editors.*.images.*.id,null|file|mimetypes:' . config('filesystems.allowed_mime_types.images'),
//            'editors.*.images.*.path'           => 'required|string',
//            'editors.*.images.*.content_size'   => 'required|numeric|max:' . Config::get('filesystems.max_file_size.images'),
//            'editors.*.images.*.content_type'   => ['required', 'string', Rule::enum(ContentTypes::class)->only([
//                ContentTypes::IMAGE_GIF,
//                ContentTypes::IMAGE_JPEG,
//                ContentTypes::IMAGE_PNG,
//                ContentTypes::IMAGE_WEBP,
//            ])],
            'citations'                         => 'nullable|array',
            'citations.*.id'                    => 'nullable|exists:citations,id',
            'citations.*.position'              => 'required|numeric|min:0|max:255',
            'citations.*.citation_chapter_title'=> 'nullable|string',
            'citations.*.citation_chapter'      => 'nullable|string',
            'citations.*.citation_section'      => 'nullable|string',
            'citations.*.citation_pp'           => 'nullable|string',
            'citations.*.citation_standard_number' => 'nullable|string',
            'citations.*.citation_opener'       => 'nullable|string',
            'citations.*.citation_closer'       => 'nullable|string',
            'citations.*.accessed_date'         => 'nullable|string',
            'citations.*.accessed_url'          => 'nullable|string',
            'citations.*.archived_url'          => 'nullable|string',
            'citations.*.accessed_medium'       => 'nullable|string',
            'citations.*.source_id'         => 'nullable|exists:sources,id',
            'citations.*.source_title'      => 'required|string',
            'citations.*.published_date'    => 'nullable|string',
            'citations.*.conference_date'   => 'nullable|string',
            'citations.*.source_type_id'        => 'required|exists:source_types,id',
            'citations.*.source_type'           => 'required|string',
            'citations.*.source_volume'         => 'nullable|string',
            'citations.*.source_volume_title'   => 'nullable|string',
            'citations.*.source_series'         => 'nullable|string',
            'citations.*.source_series_title'   => 'nullable|string',
            'citations.*.source_edition'        => 'nullable|string',
            'citations.*.source_doi'            => 'nullable|string',
            'citations.*.source_paper_number'   => 'nullable|string',
            'citations.*.source_patent_number'  => 'nullable|string',
            'citations.*.source_article_number' => 'nullable|string',
            'citations.*.source_report_number'  => 'nullable|string',
            'citations.*.source_arxiv_number'   => 'nullable|string',
            'citations.*.source_translator'     => 'prohibits:citations.*.source_language|nullable|string',
            'citations.*.source_language'       => 'prohibits:citations.*.source_translator|nullable|string',
            'citations.*.status_is_masters'                     => 'declined_if:citations.*.status_is_phd,true|nullable|boolean',
            'citations.*.status_is_phd'                         => 'declined_if:citations.*.status_is_masters,true|nullable|boolean',
            'citations.*.status_is_thesis'                      => 'declined_if:citations.*.status_is_dissertation,true|nullable|boolean',
            'citations.*.status_is_dissertation'                => 'declined_if:citations.*.status_is_thesis,true|nullable|boolean',
            'citations.*.status_is_submitted_for_publication'   => 'declined_if:citations.*.status_is_to_be_published,true|declined_if:citations.*.status_is_early_access,true|nullable|boolean',
            'citations.*.status_is_to_be_published'             => 'declined_if:citations.*.status_is_submitted_for_publication,true|declined_if:citations.*.status_is_early_access,true|nullable|boolean',
            'citations.*.status_is_early_access'                => 'declined_if:citations.*.status_is_submitted_for_publication,true|declined_if:citations.*.status_is_to_be_published,true|nullable|boolean',
            'citations.*.status_is_unpublished'                 => 'declined_if:citations.*.status_is_private_communication,true|nullable|boolean',
            'citations.*.status_is_private_communication'       => 'declined_if:citations.*.status_is_unpublished,true|nullable|boolean',
            'citations.*.journal_id'            => 'nullable|exists:journals,id',
            'citations.*.journal_title'         => 'nullable|string|required_with:citations.*.journal_volume|required_with:citations.*.journal_issue_number',
            'citations.*.journal_volume'        => 'nullable|string',
            'citations.*.journal_issue_number'  => 'nullable|string',
            'citations.*.publisher_id'      => 'nullable|exists:publishers,id',
            'citations.*.publisher'         => 'nullable|string',
            'citations.*.conference_id'     => 'nullable|exists:conferences,id',
            'citations.*.conference'        => 'required_if:citations.*.source_type_id,2|required_if:citations.*.source_type_id,3|required_with:citations.*.conference_date|required_with:citations.*.conference_volume|required_with:citations.*.conference_issue_number|nullable|string',
            'citations.*.conference_volume'             => 'nullable|string',
            'citations.*.conference_issue_number'       => 'nullable|string',
            'citations.*.location_id'               => 'nullable|exists:locations,id',
            'citations.*.location_city'             => 'nullable|string',
            'citations.*.location_city_id'          => 'nullable|exists:cities,id',
            'citations.*.location_state'            => 'nullable|string',
            'citations.*.location_state_id'         => 'nullable|exists:states,id',
            'citations.*.location_country'          => 'required_with:citations.*.location_city,citations.*.location_state|nullable|string',
            'citations.*.location_country_id'       => 'nullable|exists:countries,id',
            'citations.*.authors.*.id'          => 'nullable|exists:authors,id',
            'citations.*.authors.*.position'    => 'required|numeric|min:0|max:255',
            'citations.*.authors.*.last_name'   => 'required_with:citations.*.authors.*.first_name|nullable|string',
            'citations.*.authors.*.first_name'  => 'required_with:citations.*.authors.*.middle_name|nullable|string',
            'citations.*.authors.*.middle_name' => 'nullable|string',
            'citations.*.editors.*.id'          => 'nullable|exists:editors,id',
            'citations.*.editors.*.position'    => 'required|numeric|min:0|max:255',
            'citations.*.editors.*.last_name'   => 'required_with:citations.*.editors.*.first_name|nullable|string',
            'citations.*.editors.*.first_name'  => 'required_with:citations.*.editors.*.middle_name|nullable|string',
            'citations.*.editors.*.middle_name' => 'nullable|string',
        ];
    }
}
