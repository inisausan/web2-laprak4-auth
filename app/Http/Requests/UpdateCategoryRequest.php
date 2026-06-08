<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Hanya lakukan sanitasi jika user mengirimkan field 'name'
        if ($this->has('name')) {
            $this->merge([
                'name' => $this->name ? trim(strip_tags($this->name)) : null,
            ]);
        }
    }

    public function rules(): array
    {
        // Mengambil parameter route 'category'
        $category = $this->route('category');
        $categoryId = is_object($category) ? $category->id : $category;

        return [
            'name' => 'sometimes|required|string|max:255|unique:categories,name,' . $categoryId,
        ];
    }
}
