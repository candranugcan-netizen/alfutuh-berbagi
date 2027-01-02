<?php

namespace App\Http\Requests;

use App\Models\TanyaUstadzQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateTanyaUstadzRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|integer|exists:tanya_ustadz_categories,id',
            'judul' => 'required|string|min:5|max:255',
            'pertanyaan' => 'required|string|min:10|max:5000',
            'status' => [
                'required',
                Rule::in([
                    TanyaUstadzQuestion::STATUS_PENDING,
                    TanyaUstadzQuestion::STATUS_APPROVED,
                    TanyaUstadzQuestion::STATUS_ANSWERED,
                    TanyaUstadzQuestion::STATUS_REJECTED,
                ]),
            ],
            'jawaban' => 'nullable|string|max:20000',
            'ustadz_penjawab' => 'nullable|string|max:150',
            'catatan_admin' => 'nullable|string|max:1500',
            'is_published' => 'nullable|boolean',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $status = $this->input('status');
            $jawaban = trim((string) $this->input('jawaban', ''));

            if ($status === TanyaUstadzQuestion::STATUS_ANSWERED && $jawaban === '') {
                $validator->errors()->add('jawaban', 'Jawaban ustadz wajib diisi jika status diubah menjadi Sudah Dijawab.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori pertanyaan wajib dipilih.',
            'judul.required' => 'Judul pertanyaan wajib diisi.',
            'pertanyaan.required' => 'Isi pertanyaan wajib diisi.',
            'status.required' => 'Status kurasi wajib dipilih.',
        ];
    }
}
