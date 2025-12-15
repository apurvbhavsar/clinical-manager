<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Services\AppointmentService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Class AppointmentController
 *
 * Handles API operations for Appointment resources.
 * Implements RESTful CRUD operations with proper authorization.
 *
 * @package App\Http\Controllers\Api
 */
class AppointmentController extends Controller
{
    use ApiResponse;

    /**
     * The appointment service instance.
     *
     * @var AppointmentService
     */
    protected AppointmentService $appointmentService;

    /**
     * Create a new controller instance.
     *
     * @param  AppointmentService  $appointmentService
     */
    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }

    /**
     * Display a listing of appointments.
     *
     * Returns all appointments for admin, or clinician's own appointments.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $user = auth()->user();
        $appointments = $user->isAdmin() 
            ? $this->appointmentService->getAllAppointments()
            : $this->appointmentService->getClinicianAppointments($user->id);

        return $this->successResponse(
            AppointmentResource::collection($appointments),
            'Appointments retrieved successfully'
        );
    }

    /**
     * Store a newly created appointment.
     *
     * @param  StoreAppointmentRequest  $request
     * @return JsonResponse
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        try {
            $appointment = $this->appointmentService->createAppointment(
                $request->validated()
            );

            return $this->createdResponse(
                new AppointmentResource($appointment->load('clinician')),
                'Appointment created successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error creating appointment: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified appointment.
     *
     * @param  Appointment  $appointment
     * @return JsonResponse
     */
    public function show(Appointment $appointment): JsonResponse
    {
        $this->authorize('view', $appointment);

        return $this->successResponse(
            new AppointmentResource($appointment->load('clinician')),
            'Appointment retrieved successfully'
        );
    }

    /**
     * Update the specified appointment.
     *
     * @param  UpdateAppointmentRequest  $request
     * @param  Appointment  $appointment
     * @return JsonResponse
     */
    public function update(
        UpdateAppointmentRequest $request,
        Appointment $appointment
    ): JsonResponse {
        $this->authorize('update', $appointment);

        try {
            $appointment = $this->appointmentService->updateAppointment(
                $appointment,
                $request->validated()
            );

            return $this->successResponse(
                new AppointmentResource($appointment->load('clinician')),
                'Appointment updated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error updating appointment: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Remove the specified appointment.
     *
     * @param  Appointment  $appointment
     * @return JsonResponse
     */
    public function destroy(Appointment $appointment): JsonResponse
    {
        $this->authorize('delete', $appointment);

        try {
            $this->appointmentService->deleteAppointment($appointment);

            return $this->successResponse(null, 'Appointment deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(
                'Error deleting appointment: ' . $e->getMessage(),
                500
            );
    }
    }
}
