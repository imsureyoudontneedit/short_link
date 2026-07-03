<?php

namespace App\Http\Requests;

use App\Models\ShortLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreShortLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public static function make(array $input): static
    {
        $formRequest = static::createFrom(Request::create('/', 'POST', $input));
        $formRequest->setContainer(app());
        $formRequest->setRedirector(app('redirect'));
        $formRequest->validateResolved();

        return $formRequest;
    }

    protected function prepareForValidation(): void
    {
        if (! is_string($this->input('code'))) {
            return;
        }

        $code = strtolower(trim($this->input('code')));

        $this->merge(['code' => filled($code) ? $code : null]);
    }

    public function rules(): array
    {
        return [
            'original_url' => ['required', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'code' => [
                'nullable',
                'string',
                'min:'.ShortLink::SLUG_MIN_LENGTH,
                'max:'.ShortLink::SLUG_MAX_LENGTH,
                'regex:/^[a-z0-9_-]+$/',
                'unique:short_links,code',
                Rule::notIn(['dashboard', 'login', 'register', 'admin', 'api', 'livewire']),
            ],
        ];
    }
}
