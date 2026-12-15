<?php

namespace App\Http\Requests;

use App\Enums\UserEnum;
use Illuminate\Foundation\Http\FormRequest;

class DeployRequest extends FormRequest
{
    /**
     * Anyone can sign in as the demo user, so only the admin may deploy.
     */
    public function authorize(): bool
    {
        return $this->user()?->id === UserEnum::ADMIN->value;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
