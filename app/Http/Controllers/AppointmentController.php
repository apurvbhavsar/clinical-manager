<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Services\AppointmentService;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    protected $appointmentService;

    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
        $this->authorizeResource(Appointment::class, 'appointment');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user = auth()->user();
            $appointments = $user->isAdmin() 
                ? $this->appointmentService->getAllAppointments()
                : $this->appointmentService->getClinicianAppointments($user->id);
            
            return datatables()->of($appointments)
                ->addColumn('action', function($appointment) {
                    $editUrl = route('appointments.edit', $appointment->id);
                    $deleteUrl = route('appointments.destroy', $appointment->id);
                    
                    $html = '<a href="'.$editUrl.'" class="btn btn-sm btn-primary">Edit</a> ';
                    $html .= '<button type="button" class="btn btn-sm btn-danger delete-appointment" data-url="'.$deleteUrl.'">Delete</button>';
                    
                    return $html;
                })
                ->addColumn('clinician_name', function($appointment) {
                    return $appointment->clinician->name;
                })
                ->editColumn('appointment_date', function($appointment) {
                    return $appointment->appointment_date->format('Y-m-d H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('appointments.index');
    }

    public function create()
    {
        $clinicians = User::role('clinician')->orWhere(function($query) {
            $query->role('admin');
        })->get();
        $locations = $this->appointmentService->getClinicLocations();
        $statuses = $this->appointmentService->getAppointmentStatuses();
        
        return view('appointments.create', compact('clinicians', 'locations', 'statuses'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        try {
            $this->appointmentService->createAppointment($request->validated());
            
            return redirect()->route('appointments.index')
                ->with('success', 'Appointment created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating appointment: ' . $e->getMessage());
        }
    }

    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $clinicians = User::role('clinician')->orWhere(function($query) {
            $query->role('admin');
        })->get();
        $locations = $this->appointmentService->getClinicLocations();
        $statuses = $this->appointmentService->getAppointmentStatuses();
        
        return view('appointments.edit', compact('appointment', 'clinicians', 'locations', 'statuses'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        try {
            $this->appointmentService->updateAppointment($appointment, $request->validated());
            
            return redirect()->route('appointments.index')
                ->with('success', 'Appointment updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating appointment: ' . $e->getMessage());
        }
    }

    public function destroy(Appointment $appointment)
    {
        try {
            $this->appointmentService->deleteAppointment($appointment);
            
            return response()->json([
                'success' => true,
                'message' => 'Appointment deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting appointment: ' . $e->getMessage()
            ], 500);
        }
    }
}
