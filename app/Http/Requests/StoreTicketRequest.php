<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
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
            'attachment'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori gangguan wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'title.required'       => 'Judul tiket wajib diisi.',
            'title.min'            => 'Judul tiket minimal terdiri dari 5 karakter.',
            'title.max'            => 'Judul tiket maksimal 120 karakter.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'description.min'      => 'Deskripsi masalah minimal terdiri dari 10 karakter.',
            'priority.required'    => 'Tingkat prioritas wajib dipilih.',
            'priority.in'          => 'Prioritas harus bernilai low, medium, atau high.',
            'attachment.image'     => 'Lampiran harus berupa file gambar.',
            'attachment.mimes'     => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'attachment.max'       => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
