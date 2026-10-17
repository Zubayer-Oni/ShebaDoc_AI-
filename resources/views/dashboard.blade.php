
<x-app-layout>
    <div class="min-h-screen bg-slate-50/80">
        <main class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">

            {{-- Welcome Header --}}
            <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073B3A] via-[#087E78] to-[#13A89E] p-6 text-white shadow-xl shadow-teal-900/10 sm:p-9 lg:p-11">
                <div class="pointer-events-none absolute -right-12 -top-20 -z-10 h-72 w-72 rounded-full border-[45px] border-white/[0.07]"></div>
                <div class="pointer-events-none absolute -bottom-32 right-1/4 -z-10 h-64 w-64 rounded-full bg-cyan-300/10 blur-3xl"></div>

                <div class="relative flex flex-col justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-2xl">
                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold tracking-wide text-teal-50 backdrop-blur">
                            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            YOUR PERSONAL HEALTH SPACE
                        </div>

                        <p class="text-sm font-medium text-teal-100">
                            Welcome back,
                        </p>

                        <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                            {{ Auth::user()->name }}<span class="text-teal-200">.</span>
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-7 text-teal-50/90 sm:text-base">
                            Your health matters. Manage your healthcare journey, explore services
                            and keep everything important in one place.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#quick-actions"
                               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-teal-900 shadow-lg transition hover:-translate-y-0.5 hover:bg-teal-50">
                                Explore healthcare
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                            <a href="{{ route('patient-profile.show') }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                                My profile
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
                        <p class="mt-1 text-xs font-medium text-emerald-700">Signed in successfully</p>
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
                        <a href="{{ route('profile.edit') }}" class="mt-1 inline-block text-xs font-semibold text-teal-700 hover:text-teal-900">
                            Manage account &rarr;
                        </a>
                    </div>
                </div>
            </section>


            {{-- Appointment Statistics --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                {{-- Total Appointments --}}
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

                {{-- Upcoming Appointments --}}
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
                    <p class="mt-1 text-xs text-slate-500">Pending bookings today or later</p>
                </div>

                {{-- Completed Appointments --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-medium text-slate-500">Completed Appointments</p>
                        <span class="rounded-xl bg-emerald-50 p-3 text-emerald-700">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $completedAppointments }}</p>
                    <p class="mt-1 text-xs text-slate-500">Successfully completed</p>
                </div>
            </section>

            {{-- Upcoming Appointment List --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Your Upcoming Appointments</h2>
                        <p class="mt-1 text-sm text-slate-500">Your pending appointments scheduled for today or later.</p>
                    </div>
                    <a href="{{ route('appointments.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-200 px-4 py-2.5 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                        View all appointments <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @if ($upcomingAppointments->isNotEmpty())
                    <div class="divide-y divide-slate-100">
                        @foreach ($upcomingAppointments as $appointment)
                            <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-900">
                                        {{ $appointment->doctor_name ?: 'Doctor not assigned' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $appointment->specialty ?: 'General consultation' }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-sm">
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-slate-700">
                                        <svg class="h-4 w-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                        </svg>
                                        {{ $appointment->appointment_date?->format('M d, Y') ?? 'Date not set' }}
                                    </span>
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-slate-700">
                                        <svg class="h-4 w-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                        </svg>
                                        {{ $appointment->appointment_time ?: 'Time not set' }}
                                    </span>
                                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold capitalize text-amber-700">
                                        {{ $appointment->status ?: 'pending' }}
                                    </span>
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
                        <p class="mt-1 text-sm text-slate-500">When you book an appointment for today or a future date, it will appear here.</p>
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
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-teal-700">YOUR HEALTHCARE</p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                            What do you need today?
                        </h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Your healthcare tools, all in one place.
                        </p>
                    </div>
                    <span class="w-fit rounded-full bg-slate-200/70 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        1 available service · 2 in development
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

                        <h3 class="mt-6 text-lg font-bold text-slate-900">Book an appointment</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                            Find the right doctor and plan an online consultation at a convenient time.
                        </p>

                        <a href="{{ route('appointments.create') }}"
   class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-teal-700">
    Book an Appointment
    <span aria-hidden="true">&rarr;</span>
</a>

<a href="{{ route('appointments.index') }}"
   class="mt-3 flex w-full items-center justify-center rounded-xl border border-teal-200 px-4 py-3 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
    My Appointments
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
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">
                                COMING SOON
                            </span>
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">AI Health Assistant</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                            Explore an AI-assisted experience designed to help you prepare for a doctor's consultation.
                        </p>

                        <button type="button" disabled
                                class="mt-6 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-400"
                                title="AI health assistant is under development">
                            AI assistant is under development
                        </button>
                    </article>

                    {{-- Medical Records Card --}}
                    <article class="group flex flex-col rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-900/5">
                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700 transition group-hover:bg-indigo-100">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v12a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M8 13h8M8 17h8"/>
                                </svg>
                            </div>
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">
                                COMING SOON
                            </span>
                        </div>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">Medical records</h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-500">
                            Keep prescriptions, consultation summaries and health records organized in one place.
                        </p>

                        <button type="button" disabled
                                class="mt-6 flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-400"
                                title="Medical records are under development">
                            Records are under development
                        </button>
                    </article>
                </div>
            </section>

            {{-- Bottom Information Panels --}}
            <section class="grid grid-cols-1 gap-5 lg:grid-cols-5">

                {{-- Getting Started --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-7 lg:col-span-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 14.5 9.5 21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-900">Your healthcare journey</h2>
                            <p class="text-xs text-slate-500">A simple place to get started</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-5">
                        <div class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-100 text-xs font-bold text-teal-800">1</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Keep your account updated</p>
                                <p class="mt-1 text-sm leading-5 text-slate-500">Review your profile details to keep your account information accurate.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-100 text-xs font-bold text-teal-800">2</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Get ready for online care</p>
                                <p class="mt-1 text-sm leading-5 text-slate-500">You can book appointments now and review your bookings from the My Appointments page.</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('patient-profile.show') }}"
                       class="mt-7 inline-flex items-center gap-2 text-sm font-bold text-teal-700 transition hover:gap-3 hover:text-teal-900">
                        Review my profile <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                {{-- Health Tip --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#E8F8F5] to-[#EAF4FF] p-6 sm:p-7 lg:col-span-2">
                    <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/60"></div>

                    <div class="relative">
                        <span class="inline-flex rounded-full border border-teal-200/80 bg-white/70 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-teal-800">
                            WELLNESS NOTE
                        </span>

                        <h2 class="mt-5 text-xl font-extrabold leading-snug text-slate-900">
                            Small habits. Better health.
                        </h2>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Stay hydrated, get enough rest and maintain a balanced routine.
                            If you have a health concern, consult a qualified healthcare professional.
                        </p>

                        <div class="mt-6 flex items-center gap-3 rounded-xl border border-white/80 bg-white/70 p-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                                </svg>
                            </div>
                            <p class="text-xs font-medium leading-5 text-slate-600">
                                Your wellbeing deserves care and attention.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Footer Note --}}
            <footer class="border-t border-slate-200 pt-5 pb-2 text-center">
                <p class="text-xs leading-5 text-slate-400">
                    Sheba Doc &middot; AI-Assisted Telemedicine Platform
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    AI Health Assistant and Medical Records are currently under development.
                </p>
            </footer>

        </main>
    </div>
</x-app-layout>
