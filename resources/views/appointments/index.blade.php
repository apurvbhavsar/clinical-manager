<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Appointments') }}
            </h2>
            <a href="{{ route('appointments.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Add Appointment
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table id="appointments-table" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ID</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Patient Name</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Clinic Location</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Appointment Date</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                @if (auth()->user()->isAdmin())
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Clinician</th>
                                @endif
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

        <script>
            $(document).ready(function() {
                var columns = [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'patient_name',
                        name: 'patient_name'
                    },
                    {
                        data: 'clinic_location',
                        name: 'clinic_location'
                    },
                    {
                        data: 'appointment_date',
                        name: 'appointment_date'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data) {
                            var colorClass = data === 'booked' ? 'bg-green-100 text-green-800' : (data ===
                                'completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800');
                            return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' +
                                colorClass + '">' + data.toUpperCase() + '</span>';
                        }
                    },
                    @if (auth()->user()->isAdmin())
                        {
                            data: 'clinician_name',
                            name: 'clinician.name'
                        },
                    @endif {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ];

                var table = $('#appointments-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('appointments.index') }}",
                    columns: columns,
                    order: [
                        [3, 'desc']
                    ]
                });

                // Delete appointment
                $(document).on('click', '.delete-appointment', function(e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to delete this appointment?')) {
                        var url = $(this).data('url');
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                table.ajax.reload();
                                alert(response.message);
                            },
                            error: function(xhr) {
                                alert('Error deleting appointment');
                            }
                        });
                    }
                });
            });
        </script>

        <style>
            .btn {
                display: inline-block;
                padding: 0.375rem 0.75rem;
                margin-bottom: 0;
                font-size: 0.875rem;
                font-weight: 400;
                line-height: 1.5;
                text-align: center;
                white-space: nowrap;
                vertical-align: middle;
                cursor: pointer;
                border: 1px solid transparent;
                border-radius: 0.25rem;
                text-decoration: none;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }

            .btn-primary {
                color: #fff;
                background-color: #3490dc;
                border-color: #3490dc;
            }

            .btn-primary:hover {
                background-color: #2779bd;
                border-color: #2779bd;
            }

            .btn-danger {
                color: #fff;
                background-color: #e3342f;
                border-color: #e3342f;
            }

            .btn-danger:hover {
                background-color: #cc1f1a;
                border-color: #cc1f1a;
            }
        </style>
    @endpush
</x-app-layout>
