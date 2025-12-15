<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Class AppointmentService
 *
 * Handles business logic for Appointment operations.
 * Separates business logic from controllers following Single Responsibility Principle.
 *
 * Follows:
 * - Single Responsibility Principle: Only handles appointment-related business logic
 * - Dependency Inversion: Controllers depend on this service, not directly on models
 *
 * @package App\Services
 */
class AppointmentService
{
    /**
     * Predefined clinic locations.
     * Centralized configuration for consistency.
     */
    private const CLINIC_LOCATIONS = [
        'Main Clinic - Downtown',
        'North Branch',
        'South Branch',
        'East Medical Center',
        'West Health Hub',
    ];

    /**
     * Available appointment statuses with display labels.
     */
    private const STATUSES = [
        'booked' => 'Booked',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Get appointments for a specific clinician.
     *
     * @param  int  $clinicianId
     * @return Collection
     */
    public function getClinicianAppointments(int $clinicianId): Collection
    {
        return Appointment::with('clinician')
            ->forClinician($clinicianId)
            ->orderBy('appointment_date', 'desc')
            ->get();
    }

    /**
     * Get all appointments (admin only).
     *
     * @return Collection
     */
    public function getAllAppointments(): Collection
    {
        return Appointment::with('clinician')
            ->orderBy('appointment_date', 'desc')
            ->get();
    }

    /**
     * Create a new appointment.
     *
     * @param  array  $data  Validated appointment data
     * @return Appointment
     *
     * @throws \Exception
     */
    public function createAppointment(array $data): Appointment
    {
        try {
            return Appointment::create($data);
        } catch (\Exception $e) {
            Log::error('Error creating appointment', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Update an existing appointment.
     *
     * @param  Appointment  $appointment
     * @param  array  $data  Validated appointment data
     * @return Appointment
     *
     * @throws \Exception
     */
    public function updateAppointment(Appointment $appointment, array $data): Appointment
    {
        try {
            $appointment->update($data);

            return $appointment->fresh();
        } catch (\Exception $e) {
            Log::error('Error updating appointment', [
                'appointment_id' => $appointment->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Delete an appointment.
     *
     * @param  Appointment  $appointment
     * @return bool
     *
     * @throws \Exception
     */
    public function deleteAppointment(Appointment $appointment): bool
    {
        try {
            return $appointment->delete();
        } catch (\Exception $e) {
            Log::error('Error deleting appointment', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get appointment by ID with clinician relationship.
     *
     * @param  int  $id
     * @return Appointment|null
     */
    public function getAppointmentById(int $id): ?Appointment
    {
        return Appointment::with('clinician')->find($id);
    }

    /**
     * Get upcoming appointments within specified days.
     *
     * @param  int|null  $clinicianId  Optional clinician filter
     * @param  int  $days  Number of days to look ahead (default: 7)
     * @return Collection
     */
    public function getUpcomingAppointments(?int $clinicianId = null, int $days = 7): Collection
    {
        $query = Appointment::with('clinician')->upcoming($days);

        if ($clinicianId !== null) {
            $query->forClinician($clinicianId);
        }

        return $query->orderBy('appointment_date', 'asc')->get();
    }

    /**
     * Get total appointments count.
     *
     * @param  int|null  $clinicianId
     * @param  bool  $isAdmin  If true, returns count for all appointments
     * @return int
     */
    public function getTotalAppointmentsCount(?int $clinicianId = null, bool $isAdmin = false): int
    {
        $query = Appointment::query();

        if (!$isAdmin && $clinicianId !== null) {
            $query->forClinician($clinicianId);
        }

        return $query->count();
    }

    /**
     * Get upcoming appointments count for next N days.
     *
     * @param  int|null  $clinicianId
     * @param  bool  $isAdmin
     * @param  int  $days
     * @return int
     */
    public function getUpcomingAppointmentsCount(
        ?int $clinicianId = null,
        bool $isAdmin = false,
        int $days = 7
    ): int {
        $query = Appointment::upcoming($days);

        if (!$isAdmin && $clinicianId !== null) {
            $query->forClinician($clinicianId);
        }

        return $query->count();
    }

    /**
     * Get today's appointments.
     *
     * @param  int|null  $clinicianId
     * @return Collection
     */
    public function getTodayAppointments(?int $clinicianId = null): Collection
    {
        $query = Appointment::with('clinician')
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_date', 'asc');

        if ($clinicianId !== null) {
            $query->forClinician($clinicianId);
        }

        return $query->get();
    }

    /**
     * Get clinic locations.
     *
     * @return array<string>
     */
    public function getClinicLocations(): array
    {
        return self::CLINIC_LOCATIONS;
    }

    /**
     * Get appointment statuses with labels.
     *
     * @return array<string, string>
     */
    public function getAppointmentStatuses(): array
    {
        return self::STATUSES;
    }

    /**
     * Check if a clinician has conflicting appointments.
     *
     * @param  int  $clinicianId
     * @param  string  $appointmentDate
     * @param  int|null  $excludeAppointmentId  Appointment to exclude (for updates)
     * @return bool
     */
    public function hasConflictingAppointment(
        int $clinicianId,
        string $appointmentDate,
        ?int $excludeAppointmentId = null
    ): bool {
        $date = Carbon::parse($appointmentDate);

        $query = Appointment::forClinician($clinicianId)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('appointment_date', [
                $date->copy()->subMinutes(30),
                $date->copy()->addMinutes(30),
            ]);

        if ($excludeAppointmentId !== null) {
            $query->where('id', '!=', $excludeAppointmentId);
        }

        return $query->exists();
    }
}

