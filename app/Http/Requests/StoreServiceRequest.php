<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $serviceId = $this->route('service')?->id;

        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $serviceId,
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:5|max:480',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
        ];
    }
}