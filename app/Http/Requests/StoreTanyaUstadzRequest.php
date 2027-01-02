<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTanyaUstadzRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|integer|exists:tanya_ustadz_categories,id',
            'judul' => 'required|string|min:8|max:200',
            'pertanyaan' => 'required|string|min:20|max:3000',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori pertanyaan terlebih dahulu.',
            'category_id.exists' => 'Kategori pertanyaan yang dipilih tidak valid.',
            'judul.required' => 'Judul atau ringkasan pertanyaan wajib diisi.',
            'judul.min' => 'Judul pertanyaan minimal 8 karakter agar mudah dipahami.',
            'judul.max' => 'Judul pertanyaan maksimal 200 karakter.',
            'pertanyaan.required' => 'Isi pertanyaan wajib diisi.',
            'pertanyaan.min' => 'Mohon jelaskan pertanyaan minimal 20 karakter.',
            'pertanyaan.max' => 'Isi pertanyaan maksimal 3000 karakter.',
        ];
    }
}
