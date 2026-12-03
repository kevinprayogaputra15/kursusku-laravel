<?php

namespace App\Http\Requests;

use App\Models\Course;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class PublicRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Visitor boleh mendaftar tanpa login.
    }

    /** Rapikan input sebelum divalidasi (email selalu huruf kecil). */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => Str::lower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'course_id' => [
                'required',
                'integer',
                // Hanya course berstatus "open" yang boleh dipilih.
                function (string $attribute, mixed $value, Closure $fail) {
                    $course = Course::find($value);

                    if (! $course) {
                        $fail('Course tidak ditemukan.');
                    } elseif ($course->status !== 'open') {
                        $fail('Pendaftaran untuk course ini sedang ditutup.');
                    }
                },
            ],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.integer' => 'Course tidak valid.',
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'No. HP wajib diisi.',
            'phone.regex' => 'No. HP hanya boleh angka, spasi, tanda + atau - (8-20 karakter).',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah (maksimal 2 MB).',
        ];
    }
}
