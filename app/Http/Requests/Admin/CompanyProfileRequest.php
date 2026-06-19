<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'section.required' => 'Nama bagian wajib diisi.',
            'title.required' => 'Judul wajib diisi.',
            'content.required' => 'Konten/isi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: jpg, jpeg, png, webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
