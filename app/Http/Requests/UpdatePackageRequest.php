<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('package')) ?? false;
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'max:255'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'destination_branch_id' => [
                'required', 'integer', 'exists:branches,id',
                Rule::notIn([$this->user()->branch_id]),
            ],
            'status' => ['required', Rule::in(['pending', 'in_transit', 'out_for_delivery', 'delivered', 'returned'])],
            'weight' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'status_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
