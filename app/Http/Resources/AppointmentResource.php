<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_name' => $this->patient_name,
            'clinic_location' => $this->clinic_location,
            'appointment_date' => $this->appointment_date->toDateTimeString(),
            'status' => $this->status,
            'clinician' => [
                'id' => $this->clinician->id,
                'name' => $this->clinician->name,
                'email' => $this->clinician->email,
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
