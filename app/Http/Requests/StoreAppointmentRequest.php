<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by policies
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],
            'clinic_location' => ['required', 'string', 'max:255'],
            'clinician_id' => ['required', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['required', 'in:booked,completed,cancelled'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'patient_name' => 'patient name',
            'clinic_location' => 'clinic location',
            'clinician_id' => 'clinician',
            'appointment_date' => 'appointment date',
            'status' => 'appointment status',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'patient_name.required' => 'Patient name is required.',
            'clinic_location.required' => 'Please select a clinic location.',
            'clinician_id.required' => 'Please select a clinician.',
            'clinician_id.exists' => 'Selected clinician does not exist.',
            'appointment_date.required' => 'Appointment date is required.',
            'appointment_date.after_or_equal' => 'Appointment date must be today or a future date.',
            'status.required' => 'Please select a status.',
        ];
    }
}

