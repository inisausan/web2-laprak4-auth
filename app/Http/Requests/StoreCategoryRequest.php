<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Pastikan diubah jadi true
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'name' => $this->name ? trim(strip_tags($this->name)) : null,
            // Hapus description jika tabel kategori kamu tidak punya kolom description
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name',
        ];
    }
}

