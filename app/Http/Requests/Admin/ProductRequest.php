<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'plafon' => ['nullable', 'string', 'max:100'],
            'jangka_waktu' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk/layanan wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: jpg, jpeg, png, webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
