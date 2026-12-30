<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeployTagRequest extends FormRequest
{
    /**
     * Only the deploy workflow knows the secret. Without a secret set, nothing can deploy.
     */
    public function authorize(): bool
    {
        $secret = config('deploy.webhook_secret');

        return $secret && hash_equals($secret, (string) $this->bearerToken());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tag' => ['required', 'string', 'regex:/\Av\d+\.\d+\.\d+\z/'],
        ];
    }
}
