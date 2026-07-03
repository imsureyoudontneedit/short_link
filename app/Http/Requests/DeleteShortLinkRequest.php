<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeleteShortLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public static function make(array $input, User $user): static
    {
        $formRequest = static::createFrom(Request::create('/', 'DELETE', $input));
        $formRequest->setContainer(app());
        $formRequest->setRedirector(app('redirect'));
        $formRequest->setUserResolver(fn () => $user);
        $formRequest->validateResolved();

        return $formRequest;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => [
                'integer',
                Rule::exists('short_links', 'id')->where(
                    fn ($query) => $query->where('user_id', $this->user()->id),
                ),
            ],
        ];
    }
}
