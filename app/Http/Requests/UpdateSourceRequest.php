<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSourceRequest extends FormRequest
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
            'source_type_id'    => 'required|exists:source_types,id',
            'source_type'       => 'required|string',
            'source_id'             => 'required|exists:sources,id',
            'source_title'          => 'required|string',
            'published_date'        => 'nullable|string',
            'conference_date'       => 'nullable|string',
            'source_volume'         => 'nullable|string',
            'source_volume_title'   => 'nullable|string',
            'source_series'         => 'nullable|string',
            'source_series_title'   => 'nullable|string',
            'source_edition'        => 'nullable|string',
            'source_doi'            => 'nullable|string',
            'source_paper_number'   => 'nullable|string',
            'source_patent_number'  => 'nullable|string',
            'source_article_number' => 'nullable|string',
            'source_report_number'  => 'nullable|string',
            'source_arxiv_number'   => 'nullable|string',
            'source_translator'     => 'prohibits:source_language|nullable|string',
            'source_language'       => 'prohibits:source_translator|nullable|string',
            'publisher_id'      => 'nullable|exists:publishers,id',
            'publisher'         => 'nullable|string',
            'location_id'               => 'nullable|exists:locations,id',
            'location_city'             => 'nullable|string',
            'location_city_id'          => 'nullable|exists:cities,id',
            'location_state'            => 'nullable|string',
            'location_state_id'         => 'nullable|exists:states,id',
            'location_country'          => 'required_with:location_city,location_state|nullable|string',
            'location_country_id'       => 'nullable|exists:countries,id',
            'conference_id'         => 'nullable|exists:conferences,id',
            'conference'            => 'required_if:source_type_id,2|required_if:source_type_id,3|required_with:conference_date|required_with:conference_volume|required_with:conference_issue_number|nullable|string',
            'conference_volume'             => 'nullable|string',
            'conference_issue_number'       => 'nullable|string',
            'journal_id'            => 'nullable|exists:journals,id',
            'journal_title'         => 'nullable|string|required_with:journal_volume|required_with:journal_issue_number',
            'journal_volume'        => 'nullable|string',
            'journal_issue_number'  => 'nullable|string',
            'status_is_masters'                     => 'declined_if:status_is_phd,true|nullable|boolean',
            'status_is_phd'                         => 'declined_if:status_is_masters,true|nullable|boolean',
            'status_is_thesis'                      => 'declined_if:status_is_dissertation,true|nullable|boolean',
            'status_is_dissertation'                => 'declined_if:status_is_thesis,true|nullable|boolean',
            'status_is_submitted_for_publication'   => 'declined_if:status_is_to_be_published,true|declined_if:status_is_early_access,true|nullable|boolean',
            'status_is_to_be_published'             => 'declined_if:status_is_submitted_for_publication,true|declined_if:status_is_early_access,true|nullable|boolean',
            'status_is_early_access'                => 'declined_if:status_is_submitted_for_publication,true|declined_if:status_is_to_be_published,true|nullable|boolean',
            'status_is_unpublished'                 => 'declined_if:status_is_private_communication,true|nullable|boolean',
            'status_is_private_communication'       => 'declined_if:status_is_unpublished,true|nullable|boolean',
            'authors.*.id'          => 'nullable|exists:authors,id',
            'authors.*.position'    => 'required|numeric|min:0|max:255',
            'authors.*.last_name'   => 'required_with:authors.*.first_name|nullable|string',
            'authors.*.first_name'  => 'required_with:authors.*.middle_name|nullable|string',
            'authors.*.middle_name' => 'nullable|string',
            'editors.*.id'              => 'nullable|exists:editors,id',
            'editors.*.position'        => 'required|numeric|min:0|max:255',
            'editors.*.last_name'       => 'required_with:editors.*.first_name|nullable|string',
            'editors.*.first_name'      => 'required_with:editors.*.middle_name|nullable|string',
            'editors.*.middle_name'     => 'nullable|string',
        ];
    }
}
