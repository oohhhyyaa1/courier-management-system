<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('manager')) ?? false;
    }

    public function rules(): array
    {
        $manager = $this->route('manager');
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($manager)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ];
    }
}
