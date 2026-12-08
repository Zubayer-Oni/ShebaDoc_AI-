<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        {{-- Welcome Header --}}
        <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073B3A] via-[#087E78] to-[#13A89E] p-6 text-white shadow-xl shadow-teal-900/10 sm:p-9 lg:p-11">
            <div class="pointer-events-none absolute -right-12 -top-20 -z-10 h-72 w-72 rounded-full border-[45px] border-white/[0.07]"></div>
            <div class="pointer-events-none absolute -bottom-32 right-1/4 -z-10 h-64 w-64 rounded-full bg-cyan-300/10 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold tracking-wide text-teal-50 backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        YOUR PERSONAL HEALTH SPACE
                    </div>

                    <p class="text-sm font-medium text-teal-100">
                        Welcome back,
                    </p>

                    <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                        {{ Auth::user()->name }}<span class="text-teal-200">.</span>
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-teal-50/90 sm:text-base">
                        Your health matters. Use Smart AI Triage to find the right specialist, book telemedicine consultations, and track your medical history in one place.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('ai.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-teal-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-teal-50">
                            ✨ Try AI Triage
                        </a>

                        <a href="{{ route('appointments.create') }}"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                            Book Consultation &rarr;
                        </a>
                    </div>
                </div>

                <div class="hidden shrink-0 lg:block">
                    <div class="flex h-44 w-44 items-center justify-center rounded-[36px] border border-white/20 bg-white/10 shadow-2xl backdrop-blur-sm">
                        <svg viewBox="0 0 120 120" class="h-32 w-32" fill="none" aria-hidden="true">
                            <path d="M60 105S18 80 18 46C18 23 45 13 60 36C75 13 102 23 102 46C102 80 60 105 60 105Z" fill="white" fill-opacity=".95"/>
                            <path d="M60 39V75M42 57H78" stroke="#087E78" stroke-width="9" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        {{-- Account Summary --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-slate-500">Account status</p>
                    <p class="mt-1 font-bold text-slate-900">Patient account</p>
                    <p class="mt-1 text-xs font-medium text-emerald-700">Active &amp; Verified</p>
                </div>
                <span class="ml-auto h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500"></span>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-slate-500">Registered email</p>
                    <p class="mt-1 break-all font-semibold text-slate-900">{{ Auth::user()->email }}</p>
                    <a href="{{ route('patient-profile.show') }}" class="mt-1 inline-block text-xs font-semibold text-teal-700 hover:text-teal-900">
                        View medical profile &rarr;
                    </a>
                </div>
            </div>
        </section>

        {{-- Appointment Statistics --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-slate-500">Total Appointments</p>
                    <span class="rounded-xl bg-teal-50 p-3 text-teal-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $totalAppointments }}</p>
                <p class="mt-1 text-xs text-slate-500">All your bookings</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-slate-500">Upcoming Appointments</p>
                    <span class="rounded-xl bg-sky-50 p-3 text-sky-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $upcomingAppointments->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Confirmed or pending visits</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-slate-500">Completed Sessions</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-emerald-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $completedAppointments }}</p>
                <p class="mt-1 text-xs text-slate-500">Successfully concluded</p>
            </div>
        </section>

        {{-- Upcoming Appointment List --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Your Upcoming Teleconsultations</h2>
                    <p class="mt-1 text-sm text-slate-500">Confirmed and pending appointments scheduled for today or later.</p>
                </div>
                <a href="{{ route('appointments.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-200 px-4 py-2.5 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                    View all appointments <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            @if ($upcomingAppointments->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach ($upcomingAppointments as $appointment)
                        <div class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 hover:bg-slate-50/70 transition">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900">
                                    {{ $appointment->doctor_name ?: ($appointment->doctor->name ?? 'Specialist Assigned') }}
                                </p>
                                <p class="mt-0.5 text-xs font-semibold text-teal-700">
                                    {{ $appointment->specialty ?: 'General Medicine' }}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 font-medium text-slate-700">
                                    📅 {{ $appointment->appointment_date?->format('M d, Y') ?? 'Date not set' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 font-medium text-slate-700">
                                    ⏰ {{ $appointment->appointment_time ?: 'Time not set' }}
                                </span>
                                <span class="rounded-full px-3 py-1 text-xs font-bold capitalize {{ $appointment->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $appointment->status }}
                                </span>
                                @if ($appointment->status === 'confirmed' && !empty($appointment->meeting_link))
                                    <a href="{{ $appointment->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 font-bold text-white shadow-sm transition">
                                        📹 Join Video Call
                                    </a>
                                @endif
                                <a href="{{ route('appointments.show', $appointment->id) }}"
                                   class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50 transition">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-slate-900">No upcoming appointments</h3>
                    <p class="mt-1 text-sm text-slate-500">Use Smart AI Triage or browse doctors to schedule a telemedicine visit.</p>
                    <a href="{{ route('appointments.create') }}"
                       class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-teal-700">
                        Book an appointment <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            @endif
        </section>

        {{-- Quick Actions --}}
        <section id="quick-actions">
            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-teal-700">YOUR HEALTHCARE SUITE</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        What do you need today?
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Your intelligent healthcare tools, all active and ready.
                    </p>
                </div>
                <span class="w-fit rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    All 3 core services active
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                {{-- Appointment Card --}}
                <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:shadow-xl hover:shadow-teal-900/5">
                    <div class="flex items-start justify-between">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 transition group-hover:bg-teal-100">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-4"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                            AVAILABLE
                        </span>
                    </div>

                    <h3 class="mt-6 text-lg font-bold text-slate-900">Telemedicine Booking</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                        Find verified doctors across 9 departments and join instant browser video consultations.
                    </p>

                    <a href="{{ route('appointments.create') }}"
                       class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-teal-700">
                        Book an Appointment
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                    <a href="{{ route('doctors.index') }}"
                       class="mt-3 flex w-full items-center justify-center rounded-xl border border-teal-200 px-4 py-3 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                        Browse Specialists
                    </a>
                </article>

                {{-- AI Assistant Card --}}
                <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-cyan-200 hover:shadow-xl hover:shadow-cyan-900/5">
                    <div class="flex items-start justify-between">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-700 transition group-hover:bg-cyan-100">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"/>
                                <circle cx="12" cy="12" r="5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m10 12 1.3 1.3L14.5 10"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                            AI LIVE
                        </span>
                    </div>

                    <h3 class="mt-6 text-lg font-bold text-slate-900">AI Health Assistant</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                        Describe your symptoms to receive Smart Specialty recommendations and a personalized doctor visit checklist.
                    </p>

                    <a href="{{ route('ai.index') }}"
                       class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        ✨ Open AI Triage &rarr;
                    </a>
                </article>

                {{-- Consultation History & Profile Card --}}
                <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-900/5">
                    <div class="flex items-start justify-between">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700 transition group-hover:bg-indigo-100">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v12a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M8 13h8M8 17h8"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                            ACTIVE
                        </span>
                    </div>

                    <h3 class="mt-6 text-lg font-bold text-slate-900">Consultation History &amp; Notes</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                        Access past telemedicine appointments, physician diagnosis notes, prescriptions, and your health profile.
                    </p>

                    <a href="{{ route('appointments.index') }}"
                       class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-100">
                        View Consultation History &rarr;
                    </a>
                </article>
            </div>
        </section>

    </div>
</x-app-layout>
