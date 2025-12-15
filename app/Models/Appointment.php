<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'patient_name',
        'clinic_location',
        'clinician_id',
        'appointment_date',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    /**
     * Get the clinician that owns the appointment.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function clinician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'clinician_id');
    }

    /**
     * Scope a query to only include upcoming appointments.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('appointment_date', '>=', now())
                    ->where('appointment_date', '<=', now()->addDays($days))
                    ->orderBy('appointment_date');
    }

    /**
     * Scope a query to filter appointments by clinician.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $clinicianId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForClinician($query, $clinicianId)
    {
        return $query->where('clinician_id', $clinicianId);
    }

    /**
     * Scope a query to filter appointments by status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
