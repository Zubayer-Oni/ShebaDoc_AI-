<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        @php
            $statusColor = match ($appointment->status) {
                'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
                default => 'bg-amber-50 text-amber-700 border-amber-200',
            };
        @endphp

        <div>
            <a href="{{ route('doctor.appointments.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                &larr; Back to Consultation Queue
            </a>
            <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                            Consultation Record #{{ $appointment->id }}
                        </h1>
                        <span class="rounded-full px-3 py-1 text-xs font-bold border uppercase {{ $statusColor }}">
                            {{ $appointment->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Patient: <strong class="text-slate-800">{{ $appointment->user->name }}</strong> &bull; Schedule: {{ $appointment->appointment_date->format('d M Y') }} at {{ $appointment->appointment_time }}
                    </p>
                </div>

                @if (!empty($appointment->meeting_link) && $appointment->status === 'confirmed')
                    <a href="{{ $appointment->meeting_link }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white shadow-md transition">
                        📹 Enter Virtual Consultation Room
                    </a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 text-sm font-semibold text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Quick Status Action Panel --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Quick Appointment Status Transition</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Change patient appointment status with one click</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Confirm Action --}}
                    <form action="{{ route('doctor.appointments.status', $appointment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit"
                                @disabled($appointment->status === 'confirmed')
                                class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold transition shadow-sm {{ $appointment->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800 cursor-default ring-2 ring-emerald-500/20' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Confirm
                        </button>
                    </form>

                    {{-- Reject Action --}}
                    <form action="{{ route('doctor.appointments.status', $appointment->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to mark this appointment as Rejected?');">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit"
                                @disabled($appointment->status === 'rejected')
                                class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold transition shadow-sm {{ $appointment->status === 'rejected' ? 'bg-rose-100 text-rose-800 cursor-default ring-2 ring-rose-500/20' : 'bg-rose-600 hover:bg-rose-700 text-white' }}">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            Reject
                        </button>
                    </form>

                    {{-- Complete Action --}}
                    <form action="{{ route('doctor.appointments.status', $appointment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit"
                                @disabled($appointment->status === 'completed')
                                class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-bold transition shadow-sm {{ $appointment->status === 'completed' ? 'bg-blue-100 text-blue-800 cursor-default ring-2 ring-blue-500/20' : 'bg-blue-600 hover:bg-blue-700 text-white' }}">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Mark Completed
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Patient Health Profile Card --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Patient Demographic Data</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 font-medium">Full Name</span>
                    <p class="font-bold text-slate-900 mt-1">{{ $appointment->user->name }}</p>
                </div>
                <div>
                    <span class="text-slate-400 font-medium">Age & Gender</span>
                    <p class="font-bold text-slate-900 mt-1">
                        {{ $appointment->user->patient->age ?? 'N/A' }} yrs &bull; {{ $appointment->user->patient->gender ?? 'N/A' }}
                    </p>
                </div>
                <div>
                    <span class="text-slate-400 font-medium">Contact Phone</span>
                    <p class="font-bold text-slate-900 mt-1">{{ $appointment->user->patient->phone ?? 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 font-medium">Registered Email</span>
                    <p class="font-bold text-slate-900 mt-1">{{ $appointment->user->email }}</p>
                </div>
            </div>

            @if ($appointment->user->patient && $appointment->user->patient->address)
                <div class="pt-2 border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-medium">Address:</span>
                    <span class="text-slate-700 ml-1">{{ $appointment->user->patient->address }}</span>
                </div>
            @endif
        </div>

        {{-- Reported Symptoms & AI Triage --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Reported Symptoms</h2>
            <div class="rounded-2xl bg-slate-50 p-4 text-xs leading-6 text-slate-700 border border-slate-100">
                {{ $appointment->symptoms ?: 'No specific complaint entered by the patient.' }}
            </div>

            @if ($appointment->ai_triage_note)
                <div class="rounded-2xl bg-teal-50 border border-teal-200/80 p-4 text-xs leading-5 text-teal-900">
                    <span class="font-bold flex items-center gap-1.5 text-teal-800">
                        <span>✨</span> Smart AI Triage Assessment Note
                    </span>
                    <p class="mt-1">{{ $appointment->ai_triage_note }}</p>
                </div>
            @endif
        </div>

        {{-- Physician Notes & Status Management Form --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Physician Clinical Notes & Status</h2>

            <form action="{{ route('doctor.appointments.status', $appointment->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Consultation Status
                    </label>
                    <select id="status" name="status"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                        <option value="confirmed" @selected($appointment->status === 'confirmed')>Confirmed / Ready for Consultation</option>
                        <option value="rejected" @selected($appointment->status === 'rejected')>Rejected by Physician</option>
                        <option value="completed" @selected($appointment->status === 'completed')>Concluded & Completed</option>
                        <option value="pending" @selected($appointment->status === 'pending')>Pending Confirmation</option>
                        <option value="cancelled" @selected($appointment->status === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="consultation_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Prescription Summary & Advice (Recorded in Patient History)
                    </label>
                    <textarea id="consultation_notes" name="consultation_notes" rows="4"
                              placeholder="Write medical assessment, diagnostic advice, or follow-up instructions for the patient..."
                              class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">{{ old('consultation_notes', $appointment->consultation_notes) }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="rounded-xl bg-teal-700 hover:bg-teal-800 px-6 py-2.5 text-xs font-bold text-white transition shadow-sm">
                        Save Consultation Notes & Update Status
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
