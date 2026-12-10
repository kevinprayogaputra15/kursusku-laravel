<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Course yang sedang diedit (hasil route model binding).
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                // Unik terhadap Course lain, tetapi boleh sama dengan milik sendiri.
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.image' => 'Foto Course harus berupa gambar.',
            'image.mimes' => 'Foto Course harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto Course maksimal 2 MB.',
            'image.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
