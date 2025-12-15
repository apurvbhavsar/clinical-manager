<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Appointment') }}
            </h2>
            <a href="{{ route('appointments.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back to Appointments
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('appointments.update', $appointment) }}" id="appointment-form">
                        @csrf
                        @method('PUT')

                        <!-- Patient Name -->
                        <div class="mb-4">
                            <label for="patient_name" class="block font-medium text-sm text-gray-700">Patient Name <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="patient_name" name="patient_name"
                                value="{{ old('patient_name', $appointment->patient_name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required maxlength="255">
                            @error('patient_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Clinic Location -->
                        <div class="mb-4">
                            <label for="clinic_location" class="block font-medium text-sm text-gray-700">Clinic Location
                                <span class="text-red-500">*</span></label>
                            <select id="clinic_location" name="clinic_location"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">Select Location</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location }}"
                                        {{ old('clinic_location', $appointment->clinic_location) == $location ? 'selected' : '' }}>
                                        {{ $location }}</option>
                                @endforeach
                            </select>
                            @error('clinic_location')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Clinician -->
                        <div class="mb-4">
                            <label for="clinician_id" class="block font-medium text-sm text-gray-700">Clinician <span
                                    class="text-red-500">*</span></label>
                            <select id="clinician_id" name="clinician_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">Select Clinician</option>
                                @foreach ($clinicians as $clinician)
                                    <option value="{{ $clinician->id }}"
                                        {{ old('clinician_id', $appointment->clinician_id) == $clinician->id ? 'selected' : '' }}>
                                        {{ $clinician->name }}</option>
                                @endforeach
                            </select>
                            @error('clinician_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Appointment Date -->
                        <div class="mb-4">
                            <label for="appointment_date" class="block font-medium text-sm text-gray-700">Appointment
                                Date & Time <span class="text-red-500">*</span></label>
                            <input type="datetime-local" id="appointment_date" name="appointment_date"
                                value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d\TH:i')) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                            @error('appointment_date')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block font-medium text-sm text-gray-700">Status <span
                                    class="text-red-500">*</span></label>
                            <select id="status" name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                @foreach ($statuses as $key => $value)
                                    <option value="{{ $key }}"
                                        {{ old('status', $appointment->status) == $key ? 'selected' : '' }}>
                                        {{ $value }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Form Validation
                const validator = new FormValidator('#appointment-form', {
                    patient_name: [
                        { type: 'required', message: 'Patient name is required.' },
                        { type: 'minLength', min: 2, message: 'Patient name must be at least 2 characters.' },
                        { type: 'maxLength', max: 255, message: 'Patient name must not exceed 255 characters.' }
                    ],
                    clinic_location: [
                        { type: 'required', message: 'Please select a clinic location.' }
                    ],
                    clinician_id: [
                        { type: 'required', message: 'Please select a clinician.' }
                    ],
                    appointment_date: [
                        { type: 'required', message: 'Appointment date and time is required.' },
                        { type: 'date', message: 'Please enter a valid date and time.' }
                    ],
                    status: [
                        { type: 'required', message: 'Please select a status.' }
                    ]
                });
            });
        </script>
    @endpush
</x-app-layout>
