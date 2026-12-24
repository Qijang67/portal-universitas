<?php

namespace App\Http\Requests\Admin;

use App\Models\ReligiousEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReligiousEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'category' => trim((string) $this->input('category')),
            'description' => trim((string) $this->input('description')),
            'speaker' => trim((string) $this->input('speaker')) ?: null,
            'location' => trim((string) $this->input('location')),
            'end_time' => trim((string) $this->input('end_time')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'speaker' => ['nullable', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:200'],
            'status' => ['required', Rule::in(ReligiousEvent::STATUSES)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $start = $this->input('start_time');
            $end = $this->input('end_time');

            if ($start && $end && strtotime($end) <= strtotime($start)) {
                $validator->errors()->add('end_time', 'Waktu selesai harus lebih akhir daripada waktu mulai.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'category.required' => 'Kategori kegiatan wajib diisi.',
            'description.required' => 'Deskripsi kegiatan wajib diisi.',
            'speaker.max' => 'Nama narasumber maksimal 150 karakter.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Tanggal kegiatan tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai harus HH:MM (contoh: 08:30).',
            'end_time.date_format' => 'Format waktu selesai harus HH:MM (contoh: 10:00).',
            'end_time.after' => 'Waktu selesai harus lebih akhir daripada waktu mulai.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi hanya boleh draft atau published.',
        ];
    }
}
