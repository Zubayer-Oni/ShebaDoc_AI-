<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        {{-- Doctor Header Banner --}}
        <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-slate-900 via-teal-950 to-teal-900 p-6 text-white shadow-xl shadow-teal-950/20 sm:p-9">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3.5 py-1.5 text-xs font-semibold text-teal-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        PHYSICIAN PORTAL &bull; {{ strtoupper($doctor->specialty) }}
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold sm:text-4xl text-white">
                        Welcome, {{ $doctor->name }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-300">
                        {{ $doctor->qualification }} &bull; Consultation Fee: ৳{{ number_format($doctor->consultation_fee, 0) }}
                    </p>
                </div>

                {{-- Availability Toggle Action --}}
                <div class="flex flex-col sm:items-end gap-3">
                    <form action="{{ route('doctor.availability') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition shadow-sm {{ $doctor->is_available ? 'bg-emerald-500 text-white hover:bg-emerald-600' : 'bg-rose-500 text-white hover:bg-rose-600' }}">
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                            {{ $doctor->is_available ? 'Status: Accepting Patients' : 'Status: Unavailable' }}
                            <span class="text-[10px] opacity-75">(Click to Toggle)</span>
                        </button>
                    </form>
                    <a href="{{ route('doctor.appointments.index') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-300 hover:text-white transition">
                        View Complete Patient History &rarr;
                    </a>
                </div>
            </div>
        </section>

        @if (session('success'))
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 text-sm font-semibold text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Metrics Grid --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Today's Schedule</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $todayAppointments->count() }}</span>
                    <span class="rounded-xl bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-800">Today</span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Upcoming Visits</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $upcomingAppointments->count() }}</span>
                    <span class="rounded-xl bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-800">Pending</span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Completed</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-3xl font-black text-slate-900">{{ $totalCompleted }}</span>
                    <span class="rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">Finished</span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimated Fees</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-teal-700">৳{{ number_format($estimatedEarnings, 0) }}</span>
                    <span class="rounded-xl bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Earnings</span>
                </div>
            </div>

        </section>

        {{-- Today's Schedule Table --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Today's Teleconsultation Schedule</h2>
                    <p class="text-xs text-slate-500">Patients booked for today ({{ now()->format('l, d F Y') }})</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                @if ($todayAppointments->isEmpty())
                    <div class="p-12 text-center text-slate-400">
                        <div class="text-4xl mb-3">📅</div>
                        <p class="font-bold text-slate-700 text-sm">No consultations scheduled for today.</p>
                        <p class="text-xs mt-1">New booking requests will appear here in real time.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($todayAppointments as $apt)
                            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/60 transition">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="rounded-lg bg-teal-100/70 text-teal-900 px-2.5 py-1 text-xs font-extrabold">
                                            ⏰ {{ $apt->appointment_time }}
                                        </span>
                                        <h3 class="font-bold text-slate-900 text-base">
                                            {{ $apt->user->name }}
                                        </h3>
                                        @php
                                            $todayBadgeColor = match ($apt->status) {
                                                'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                                            };
                                        @endphp
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold border uppercase {{ $todayBadgeColor }}">
                                            {{ $apt->status }}
                                        </span>
                                        @if ($apt->user->patient)
                                            <span class="text-xs text-slate-400">
                                                ({{ $apt->user->patient->age ?? 'Age N/A' }} yrs &bull; {{ $apt->user->patient->gender ?? 'Gender N/A' }})
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 line-clamp-1">
                                        <strong class="text-slate-700">Symptoms:</strong> {{ $apt->symptoms ?: 'General consultation inquiry' }}
                                    </p>
                                    @if ($apt->ai_triage_note)
                                        <p class="text-[11px] text-teal-800 font-medium">
                                            ✨ AI Triage: {{ $apt->ai_triage_note }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    {{-- Quick Actions --}}
                                    @if ($apt->status !== 'confirmed' && $apt->status !== 'completed')
                                        <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-1.5 text-xs font-bold transition">
                                                ✓ Confirm
                                            </button>
                                        </form>
                                    @endif

                                    @if ($apt->status === 'confirmed')
                                        <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1.5 text-xs font-bold transition">
                                                ★ Complete
                                            </button>
                                        </form>
                                    @endif

                                    @if ($apt->status !== 'rejected' && $apt->status !== 'completed')
                                        <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Reject this appointment?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 text-xs font-bold transition">
                                                ✕ Reject
                                            </button>
                                        </form>
                                    @endif

                                    @if (!empty($apt->meeting_link) && $apt->status === 'confirmed')
                                        <a href="{{ $apt->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 text-xs font-bold transition shadow-sm">
                                            📹 Video
                                        </a>
                                    @endif

                                    <a href="{{ route('doctor.appointments.show', $apt->id) }}"
                                       class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                        Record &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Upcoming Appointments Preview --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Upcoming Appointments</h2>
                    <p class="text-xs text-slate-500">Upcoming scheduled visits this week</p>
                </div>
                <a href="{{ route('doctor.appointments.index') }}" class="text-xs font-bold text-teal-700 hover:text-teal-900">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                @if ($upcomingAppointments->isEmpty())
                    <div class="p-8 text-center text-slate-400 text-xs">
                        No upcoming bookings in the pipeline.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($upcomingAppointments as $apt)
                            <div class="p-4 sm:p-5 flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-bold text-slate-900 text-sm">{{ $apt->user->name }}</span>
                                    <p class="text-xs text-slate-500">
                                        {{ $apt->appointment_date->format('D, d M Y') }} at {{ $apt->appointment_time }}
                                    </p>
                                </div>
                                <a href="{{ route('doctor.appointments.show', $apt->id) }}"
                                   class="text-xs font-semibold text-teal-700 hover:underline">
                                    View &rarr;
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

    </div>
</x-app-layout>
