<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class NoDuplicateFilesPerPartRule implements DataAwareRule, ValidationRule
{
    /**
     * All of the data under validation.
     *
     * @var array<string, mixed>
     */
    protected array $data = [];
    protected string $type = '';
    protected string $errorMessage = 'File group cannot contain duplicate ';

    public function __construct(string $type)
    {
        $this->type = $type;
        $this->errorMessage = $this->errorMessage . $this->type;
    }

    /**
     * Set the data under validation.
     *
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $partIndex  = explode('.', $attribute)[1];
        $values     = [];
        foreach ($this->data['editors'][$partIndex][$this->type] as $file) {
            if (in_array($file['id'], $values)) {
                $fail($this->errorMessage);
                break;
            }

            if ($file['id'] !== null) {
                $values[] = $file['id'];
            }
        }
    }
}
