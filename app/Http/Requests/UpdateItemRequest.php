<?php // app/Http/Requests/UpdateItemRequest.php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    protected function prepareForValidation()
    {
        $dataToMerge = [];

        // Hanya bersihkan 'name' JIKA user mengirimkannya di request body
        if ($this->has('name')) {
            $dataToMerge['name'] = $this->name ? trim(strip_tags($this->name)) : null;
        }

        // Hanya bersihkan 'description' JIKA user mengirimkannya di request body
        if ($this->has('description')) {
            $dataToMerge['description'] = $this->description ? trim(strip_tags($this->description)) : null;
        }

        // Gabungkan kembali ke request jika ada data yang dibersihkan
        if (!empty($dataToMerge)) {
            $this->merge($dataToMerge);
        }
    }
    public function rules(): array
    {
        return [
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string', // Tambahkan ini karena ada di prepareForValidation
            'quantity'    => 'sometimes|required|integer|min:0',
            'price'       => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'        => 'Nama item wajib diisi jika ingin diubah.',
            'quantity.required'    => 'Jumlah wajib diisi jika ingin diubah.',
            'price.required'       => 'Harga wajib diisi jika ingin diubah.',
            'category_id.required' => 'Kategori wajib ditentukan jika ingin diubah.',
        ];
    }}



