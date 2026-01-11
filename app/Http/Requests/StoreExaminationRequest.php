<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExaminationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'examined_at' => ['required', 'date'],

            'height_cm' => ['required', 'integer', 'min:30', 'max:250'],
            'weight_kg' => ['required', 'integer', 'min:1', 'max:300'],
            'systole' => ['required', 'integer', 'min:50', 'max:250'],
            'diastole' => ['required', 'integer', 'min:30', 'max:200'],
            'heart_rate' => ['required', 'integer', 'min:20', 'max:250'],
            'respiration_rate' => ['required', 'integer', 'min:5', 'max:80'],
            'temperature_c' => ['required', 'numeric', 'min:30', 'max:45'],
            'oxygen_saturation' => ['required', 'integer', 'min:50', 'max:100'],

            'doctor_note' => ['nullable', 'string', 'max:5000'],

            // upload berkas (boleh multiple)
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'], // 5MB

            // resep obat
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'string', 'exists:medicines,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.unit' => ['nullable', 'string', 'max:20'],
            'items.*.instruction' => ['nullable', 'string', 'max:255'],

        ];
    }
}
