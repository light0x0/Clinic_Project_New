@extends('layouts.main')
@section('middle')

<div class="bg-gray-100 min-h-screen">
    <div class="mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Simple Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">{{ date('l, F j, Y') }}</p>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow border">
                <div class="text-sm font-medium text-gray-600 mb-2">Total Patients</div>
                <div class="text-3xl font-semibold text-gray-900">{{ $totalPatients ?? '1,247' }}</div>
                <div class="text-sm text-green-600 mt-2">     </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border">
                <div class="text-sm font-medium text-gray-600 mb-2">Medical  Doctor</div>
                <div class="text-3xl font-semibold text-gray-900">{{ $totalDoctors ?? '24' }}</div>
                <div class="text-sm text-blue-600 mt-2">{{ $activeDoctors ?? '18' }} active today</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border">
                <div class="text-sm font-medium text-gray-600 mb-2">Today's Appointments</div>
                <div class="text-3xl font-semibold text-gray-900">{{ $todayAppointments ?? '32' }}</div>
                <div class="text-sm text-orange-600 mt-2">{{ $pendingAppointments ?? '5' }} pending</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border">
                <div class="text-sm font-medium text-gray-600 mb-2">Medicines</div>
                <div class="text-3xl font-semibold text-gray-900">{{ $totalMedicines ?? '156' }}</div>
                <div class="text-sm text-red-600 mt-2">{{ $lowStockMedicines ?? '3' }} low stock</div>
            </div>
        </div>

        <!-- Main Dashboard Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Today's Schedule -->
                <div class="bg-white rounded-lg shadow border">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Today's Schedule</h3>
                            <span class="text-sm text-gray-500">{{ date('M j, Y') }}</span>
                        </div>
                    </div>
                    <div class="p-6">
                        @if(isset($todaysAppointments) && count($todaysAppointments) > 0)
                            <div class="space-y-4">
                                @foreach($todaysAppointments as $appointment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <span class="text-blue-600 font-medium text-sm">{{ substr($appointment->patient->name ?? 'N', 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $appointment->patient->name ?? 'Unknown Patient' }}</div>
                                            <div class="text-sm text-gray-600">{{ $appointment->appointment_type ?? 'Consultation' }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">{{ $appointment->appointment_time ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">Dr. {{ $appointment->doctor->name ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="text-gray-400 mb-4">
                                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-medium text-gray-900 mb-2">No appointments scheduled for today</h4>
                                <p class="text-gray-500 text-sm mb-4">Today's schedule is clear. New appointments will appear here when scheduled.</p>
                                <a href="{{ route('admin.appointments') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    View All Appointments
                                </a>
                            </div>
                        @endif
                    </div>
                </div>


                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow border">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <a href="/admin/doctors" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900"> Doctor Management</div>
                                    <div class="text-sm text-gray-600">Doctors & Personnel</div>
                                </div>
                            </a>
                            <a href="/admin/patients" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Patient Records</div>
                                    <div class="text-sm text-gray-600">View & Manage</div>
                                </div>
                            </a>
                            <a href="/admin/medicines" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Pharmacy</div>
                                    <div class="text-sm text-gray-600">Inventory & Stock</div>
                                </div>
                            </a>
                            <a href="/admin/payments" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors">
                                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">Financial</div>
                                    <div class="text-sm text-gray-600">Billing & Reports</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                <!-- Calendar -->
                <div class="bg-white rounded-lg shadow border">
                    <div class="px-4 py-3 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">{{ date('F Y') }}</h3>
                            <div class="flex space-x-1">
                                <button class="p-1 hover:bg-gray-100 rounded">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <button class="p-1 hover:bg-gray-100 rounded">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <!-- Day headers -->
                        <div class="grid grid-cols-7 gap-1 mb-2">
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Sun</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Mon</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Tue</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Wed</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Thu</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Fri</div>
                            <div class="text-center text-xs font-semibold text-gray-600 py-2">Sat</div>
                        </div>

                        <!-- Calendar grid -->
                        <div class="grid grid-cols-7 gap-1">
                            @php
                                $today = date('j');
                                $month = date('n');
                                $year = date('Y');
                                $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year));
                                $daysInMonth = date('t', mktime(0, 0, 0, $month, 1, $year));
                                $prevMonth = $month - 1;
                                $prevYear = $year;
                                if ($prevMonth == 0) {
                                    $prevMonth = 12;
                                    $prevYear = $year - 1;
                                }
                                $daysInPrevMonth = date('t', mktime(0, 0, 0, $prevMonth, 1, $prevYear));
                            @endphp

                            <!-- Previous month days -->
                            @for($i = $firstDay - 1; $i >= 0; $i--)
                                <div class="h-10 flex items-center justify-center text-sm text-gray-400 hover:bg-gray-50 rounded cursor-pointer">
                                    {{ $daysInPrevMonth - $i }}
                                </div>
                            @endfor

                            <!-- Current month days -->
                            @for($day = 1; $day <= $daysInMonth; $day++)
                                <div class="h-10 flex items-center justify-center text-sm cursor-pointer rounded {{ $day == $today ? 'bg-blue-500 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                                    {{ $day }}
                                </div>
                            @endfor

                            <!-- Next month days to fill the grid -->
                            @php
                                $totalCells = 42; // 6 rows × 7 days
                                $filledCells = $firstDay + $daysInMonth;
                                $remainingCells = $totalCells - $filledCells;
                            @endphp

                            @for($day = 1; $day <= $remainingCells && $remainingCells < 7; $day++)
                                <div class="h-10 flex items-center justify-center text-sm text-gray-400 hover:bg-gray-50 rounded cursor-pointer">
                                    {{ $day }}
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>



                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow border">
                    <div class="px-4 py-3 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    </div>
                    <div class="p-4">
                        <div class="space-y-3 text-sm">
                            @if(isset($recentActivity) && $recentActivity->count() > 0)
                                @foreach($recentActivity as $activity)
                                    <div class="flex items-start space-x-3">
                                        <div class="w-2 h-2 bg-{{ $activity->color }}-500 rounded-full mt-2 flex-shrink-0"></div>
                                        <div>
                                            <div class="text-gray-900">{{ $activity->message }}</div>
                                            <div class="text-gray-500 text-xs">{{ $activity->time->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-8">
                                    <div class="text-gray-400 mb-2">
                                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">No recent activity</p>
                                    <p class="text-gray-400 text-xs mt-1">Activity will appear here as users interact with the system</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- System Alerts -->
                <div class="bg-white rounded-lg shadow border">
                    <div class="px-4 py-3 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">System Alerts</h3>
                    </div>
                    <div class="p-4 space-y-3">
                        @if(isset($lowStockMedicines) && $lowStockMedicines > 0)
                        <div class="flex items-start space-x-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="w-5 h-5 bg-yellow-500 rounded-full flex items-center justify-center mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-yellow-800">Low Stock Alert</div>
                                <div class="text-sm text-yellow-700">{{ $lowStockMedicines }} medicines need restocking</div>
                            </div>
                        </div>
                        @endif

                        @if(isset($pendingAppointments) && $pendingAppointments > 0)
                        <div class="flex items-start space-x-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-blue-800">Pending Reviews</div>
                                <div class="text-sm text-blue-700">{{ $pendingAppointments }} appointments awaiting review</div>
                            </div>
                        </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
