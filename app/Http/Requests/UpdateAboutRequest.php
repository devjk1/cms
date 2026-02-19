<?php

namespace App\Http\Requests;

use App\Enums\PartTypes;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAboutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'                  => 'required|string',
            'editors'               => 'required|array',
            'editors.*.id'          => 'nullable|exists:parts,id',
            'editors.*.position'    => 'required|numeric|min:0|max:255',
            'editors.*.text'        => 'nullable|string',
            'editors.*.type' => [Rule::enum(PartTypes::class)->only([
                PartTypes::DEFAULT,
                PartTypes::CONTACT,
            ])],
            'editors.*.contact'         => 'required_if:editors.*.type,contact',
            'editors.*.contact.id'      => 'nullable|exists:contacts,id',
            'editors.*.contact.name'    => 'required_if:editors.*.type,contact|string',
            'editors.*.contact.title'   => 'nullable|string',
            'editors.*.contact.email'   => 'nullable|email:rfc',
            'editors.*.contact.file'    => 'nullable|required_if:editors.*.contact.id,null|file|mimetypes:' . config('filesystems.allowed_mime_types.images'),
        ];
    }
}
