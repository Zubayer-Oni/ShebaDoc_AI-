<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        {{-- Admin Banner --}}
        <section class="rounded-[28px] bg-gradient-to-br from-slate-950 via-slate-900 to-teal-950 p-6 text-white shadow-xl sm:p-9">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3.5 py-1.5 text-xs font-semibold text-teal-200">
                        <span class="h-2 w-2 rounded-full bg-teal-400 animate-pulse"></span>
                        CENTRAL PLATFORM ADMINISTRATION
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold sm:text-4xl text-white">
                        System Operations Center
                    </h1>
                    <p class="mt-1 text-sm text-slate-300">
                        Monitor telemedicine consultations, onboard physicians across departments, and audit platform activity.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('admin.doctors.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2.5 text-xs font-bold text-white transition shadow-sm">
                        + Add New Doctor
                    </a>
                    <a href="{{ route('admin.doctors.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800/80 hover:bg-slate-800 px-4 py-2.5 text-xs font-bold text-slate-200 transition">
                        Manage Physicians
                    </a>
                    <a href="{{ route('admin.appointments.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800/80 hover:bg-slate-800 px-4 py-2.5 text-xs font-bold text-slate-200 transition">
                        All Appointments
                    </a>
                </div>
            </div>
        </section>

        {{-- Global Metrics Grid --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Doctors</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $totalDoctors }}</span>
                    <span class="rounded-xl bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-800">
                        {{ $availableDoctors }} Active
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Covering 9 Clinical Specialties</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Registered Patients</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $totalPatients }}</span>
                    <span class="rounded-xl bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-800">Patients</span>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Verified User Accounts</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Consultations</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $totalAppointments }}</span>
                    <span class="rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">
                        {{ $confirmedAppointments }} Confirmed
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Telemedicine Video Bookings</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Completed Sessions</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-emerald-600">{{ $completedAppointments }}</span>
                    <span class="rounded-xl bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Finished</span>
                </div>
                <p class="mt-2 text-[11px] text-slate-400">Concluded Patient Consultations</p>
            </div>

        </section>

        {{-- Recent Platform Activity Stream --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Recent Platform Appointments</h2>
                    <p class="text-xs text-slate-500">Live feed of consultations booked across all medical specialties</p>
                </div>
                <a href="{{ route('admin.appointments.index') }}" class="text-xs font-bold text-teal-700 hover:text-teal-900">
                    View Complete Audit Log &rarr;
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                @if ($recentAppointments->isEmpty())
                    <div class="p-10 text-center text-slate-400 text-xs">
                        No appointment activities recorded yet.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentAppointments as $apt)
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-slate-50/50 transition">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-slate-400">#{{ $apt->id }}</span>
                                        <span class="font-bold text-slate-900 text-sm">{{ $apt->user->name }}</span>
                                        <span class="text-slate-300">&rarr;</span>
                                        <span class="font-semibold text-teal-800 text-sm">{{ $apt->doctor_name ?? 'Specialist' }}</span>
                                        <span class="rounded bg-teal-50 px-2 py-0.5 text-[10px] font-bold text-teal-700">
                                            {{ $apt->specialty }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        Scheduled for: {{ $apt->appointment_date->format('d M Y') }} at {{ $apt->appointment_time }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    @php
                                        $badge = match ($apt->status) {
                                            'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                                        };
                                    @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold border uppercase {{ $badge }}">
                                        {{ $apt->status }}
                                    </span>
                                    @if (!empty($apt->meeting_link))
                                        <a href="{{ $apt->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                           class="rounded-lg bg-slate-100 hover:bg-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700 transition">
                                            📹 Room Link
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

    </div>
</x-app-layout>
