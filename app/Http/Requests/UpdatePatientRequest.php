<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $patientId = (int) $this->route('patient')?->id;

        return [
            'medical_record_no' => [
                'required',
                'string',
                'max:30',
                Rule::unique('patients', 'medical_record_no')->ignore($patientId),
            ],
            'name' => ['required', 'string', 'max:120'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:M,F'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'medical_record_no' => 'Nomor RM',
            'name' => 'Nama pasien',
            'date_of_birth' => 'Tanggal lahir',
            'gender' => 'Jenis kelamin',
            'phone' => 'No. HP',
            'email' => 'Email',
            'address' => 'Alamat',
        ];
    }
}
