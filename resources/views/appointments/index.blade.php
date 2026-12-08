<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8 animate-slide-up">
        <div class="mx-auto max-w-6xl">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-semibold text-teal-700 hover:text-teal-900 transition">
                        &larr; Back to Dashboard
                    </a>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                        My Appointments &amp; Teleconsultations
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage your upcoming doctor consultations and access your telemedicine video links.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('ai.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-teal-300 bg-teal-50 px-4 py-3 text-sm font-bold text-teal-800 hover:bg-teal-100 transition">
                        ✨ AI Triage
                    </a>
                    <a href="{{ route('appointments.create') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-teal-800">
                        + Book Appointment
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div role="status"
                     class="mt-6 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm font-medium text-teal-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                     class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                @if ($appointments->isEmpty())
                    <div class="px-6 py-16 text-center sm:px-10">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                            <svg class="h-8 w-8" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 10h18"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <h2 class="mt-5 text-xl font-bold text-slate-900">
                            No appointments yet
                        </h2>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                            You have not booked a consultation yet.
                            Book your first appointment to see it here.
                        </p>

                        <a href="{{ route('appointments.create') }}"
                           class="mt-6 inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">
                            Book your first appointment
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($appointments as $appointment)
                            <article class="p-5 transition hover:bg-slate-50/70 sm:p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                                Appointment #{{ $appointment->id }}
                                            </span>
                                            <span class="text-xs text-slate-300">&bull;</span>
                                            <span class="text-xs font-bold text-teal-800 bg-teal-50 px-2 py-0.5 rounded">
                                                {{ $appointment->specialty }}
                                            </span>
                                        </div>

                                        <h2 class="mt-2 text-lg font-bold text-slate-900">
                                            {{ $appointment->doctor_name ?? ($appointment->doctor->name ?? 'Verified Specialist Assigned') }}
                                        </h2>

                                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-slate-600">
                                            <span>
                                                <strong class="font-semibold text-slate-700">Date:</strong>
                                                {{ $appointment->appointment_date->format('d M Y') }}
                                            </span>

                                            <span>
                                                <strong class="font-semibold text-slate-700">Time:</strong>
                                                {{ $appointment->appointment_time }}
                                            </span>

                                            @if ($appointment->doctor)
                                                <span>
                                                    <strong class="font-semibold text-slate-700">Fee:</strong>
                                                    ৳{{ number_format($appointment->doctor->consultation_fee, 0) }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($appointment->symptoms)
                                            <div class="mt-3 max-w-2xl">
                                                <p class="text-xs text-slate-500 line-clamp-2">
                                                    <strong class="text-slate-600">Symptoms:</strong> {{ $appointment->symptoms }}
                                                </p>
                                            </div>
                                        @endif

                                        @if ($appointment->status === 'confirmed' && !empty($appointment->meeting_link))
                                            <div class="mt-4 flex items-center gap-3">
                                                <a href="{{ $appointment->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 text-xs font-bold shadow-sm transition">
                                                    📹 Join Video Teleconsultation
                                                </a>
                                                <span class="text-[11px] text-slate-400">Secure Browser Room</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex shrink-0 flex-col items-start gap-3 sm:items-end">
                                        @php
                                            $statusClasses = match ($appointment->status) {
                                                'confirmed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                                'completed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                                'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                                                'cancelled' => 'bg-slate-100 text-slate-700 ring-slate-600/20',
                                                default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            };
                                        @endphp

                                        <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-bold capitalize ring-1 ring-inset {{ $statusClasses }}">
                                            {{ $appointment->status }}
                                        </span>

                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('appointments.show', $appointment->id) }}"
                                               class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                                View Details &rarr;
                                            </a>

                                            @if ($appointment->status === 'pending' || $appointment->status === 'confirmed')
                                                <form action="{{ route('appointments.cancel', $appointment->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50 transition">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="p-5 border-t border-slate-100">
                        {{ $appointments->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
