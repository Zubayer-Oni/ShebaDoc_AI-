<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8 animate-slide-up">
        <div class="mx-auto max-w-4xl space-y-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('appointments.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-900 transition">
                        &larr; Back to My Appointments
                    </a>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        Appointment #{{ $appointment->id }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Department: <strong class="text-slate-800">{{ $appointment->specialty }}</strong>
                    </p>
                </div>

                @php
                    $statusBadge = match ($appointment->status) {
                        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <span class="inline-flex items-center rounded-xl border px-4 py-2 text-sm font-bold uppercase tracking-wider {{ $statusBadge }}">
                    Status: {{ $appointment->status }}
                </span>
            </div>

            @if (session('success'))
                <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 text-sm font-medium text-teal-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($appointment->status === 'rejected')
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <strong>Notice:</strong> This appointment request was declined by the specialist.
                    </div>
                    <a href="{{ route('appointments.create') }}" class="w-fit rounded-lg bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 text-xs font-bold transition">
                        Book Another Appointment
                    </a>
                </div>
            @endif

            {{-- Main Appointment Card --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm divide-y divide-slate-100">

                {{-- Telemedicine Video Section --}}
                @if ($appointment->status === 'confirmed' && !empty($appointment->meeting_link))
                    <div class="bg-gradient-to-r from-teal-900 via-teal-800 to-slate-900 p-6 sm:p-8 text-white">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                            <div>
                                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-teal-200">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                                    Telemedicine Video Consultation
                                </div>
                                <h2 class="mt-2 text-xl font-bold">Your Secure Virtual Consultation Room</h2>
                                <p class="mt-1 text-xs text-teal-100 max-w-lg">
                                    Click below to join your live video teleconsultation via your web browser with high-definition audio and video.
                                </p>
                            </div>
                            <div class="shrink-0 flex flex-col sm:flex-row gap-3">
                                <a href="{{ $appointment->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-950/20 transition hover:scale-105">
                                    📹 Join Video Call Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Doctor & Schedule Details --}}
                <div class="p-6 sm:p-8 grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Assigned Physician</p>
                        <p class="mt-1.5 text-lg font-bold text-slate-900">
                            {{ $appointment->doctor_name ?? ($appointment->doctor->name ?? 'Specialist Assigned') }}
                        </p>
                        @if ($appointment->doctor)
                            <p class="text-xs text-teal-700 font-semibold mt-0.5">{{ $appointment->doctor->qualification }}</p>
                            <p class="text-xs text-slate-500 mt-1">Consultation Fee: ৳{{ number_format($appointment->doctor->consultation_fee, 0) }}</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Date &amp; Time Slot</p>
                        <p class="mt-1.5 text-lg font-bold text-slate-900">
                            {{ $appointment->appointment_date->format('l, d M Y') }}
                        </p>
                        <p class="text-sm font-semibold text-teal-700 mt-0.5">
                            ⏰ {{ $appointment->appointment_time }}
                        </p>
                    </div>
                </div>

                {{-- Symptoms & AI Triage Summary --}}
                <div class="p-6 sm:p-8 space-y-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Reported Symptoms</p>
                        <p class="mt-2 rounded-2xl bg-slate-50 border border-slate-100 p-4 text-sm leading-6 text-slate-700">
                            {{ $appointment->symptoms ?: 'No specific symptoms entered.' }}
                        </p>
                    </div>

                    @if ($appointment->ai_triage_note)
                        <div class="rounded-2xl bg-teal-50 border border-teal-200/80 p-4 text-xs leading-5 text-teal-900">
                            <span class="font-bold text-teal-800">✨ Smart AI Triage Assessment:</span>
                            <p class="mt-1">{{ $appointment->ai_triage_note }}</p>
                        </div>
                    @endif

                    @if ($appointment->consultation_notes)
                        <div class="rounded-2xl bg-blue-50 border border-blue-200 p-4 text-xs leading-6 text-blue-900">
                            <span class="font-bold uppercase tracking-wider text-blue-800">Doctor's Clinical Notes &amp; Prescription Summary:</span>
                            <p class="mt-1.5 whitespace-pre-line">{{ $appointment->consultation_notes }}</p>
                        </div>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="p-6 sm:p-8 bg-slate-50/50 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        @if ($appointment->status === 'completed')
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-blue-50 px-3.5 py-2 text-xs font-bold text-blue-800 border border-blue-200">
                                ✓ Consultation Concluded by Medical Specialist
                            </span>
                        @endif

                        @if ($appointment->status === 'pending' || $appointment->status === 'confirmed')
                            <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST"
                                  onsubmit="return confirm('Cancel this appointment booking?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center rounded-xl border border-red-200 bg-white hover:bg-red-50 px-4 py-2.5 text-xs font-bold text-red-700 transition">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif
                    </div>

                    <a href="{{ route('appointments.index') }}"
                       class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Back to List &rarr;
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
