<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'     => ['required', 'exists:users,id'],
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
            'user_id.required'     => 'Pelapor wajib dipilih.',
            'user_id.exists'       => 'Pelapor yang dipilih tidak valid.',
            'category_id.required' => 'Kategori gangguan wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'title.required'       => 'Judul tiket wajib diisi.',
            'title.min'            => 'Judul tiket minimal terdiri dari 5 karakter.',
            'title.max'            => 'Judul tiket maksimal 120 karakter.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min'      => 'Deskripsi masalah minimal terdiri dari 10 karakter.',
            'priority.required'    => 'Tingkat prioritas wajib dipilih.',
            'priority.in'          => 'Prioritas harus bernilai low, medium, atau high.',
            'status.required'      => 'Status tiket wajib dipilih.',
            'status.in'            => 'Status tiket harus bernilai open, in_progress, atau closed.',
        ];
    }
}
