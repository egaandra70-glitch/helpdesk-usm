<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10'],
            'priority'    => ['required', 'in:low,medium,high'],
            'status'      => ['required', 'in:open,in_progress,closed'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori gangguan wajib dipilih.',
            'title.required'       => 'Judul tiket wajib diisi.',
            'title.min'            => 'Judul tiket minimal terdiri dari 5 karakter.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min'      => 'Deskripsi masalah minimal terdiri dari 10 karakter.',
            'priority.in'          => 'Prioritas harus bernilai low, medium, atau high.',
            'status.required'      => 'Status tiket wajib dipilih.',
            'status.in'            => 'Status tiket harus bernilai open, in_progress, atau closed.',
        ];
    }
}
