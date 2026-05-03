<?php

namespace App\Http\Requests\Auth;

use App\Services\Auth\LoginChannelRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'channel' => ['required', 'string', Rule::in($this->registry()->keys())],
            'payload' => ['required', 'array'],
        ];
    }

    private function registry(): LoginChannelRegistry
    {
        return $this->container->make(LoginChannelRegistry::class);
    }
}
