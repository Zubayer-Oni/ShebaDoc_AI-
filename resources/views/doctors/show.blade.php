<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8 animate-slide-up">
        <div class="mx-auto max-w-4xl">

            <a href="{{ route('doctors.index') }}"
               class="inline-flex items-center gap-2 font-semibold text-teal-700 hover:text-teal-900">
                ← Back to Doctors
            </a>

            <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="bg-teal-800 px-6 py-10 text-white sm:px-10">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white text-4xl font-bold text-teal-800">
                            {{ strtoupper(substr($doctor->name, 0, 1)) }}
                        </div>

                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wider text-teal-100">
                                Doctor Profile
                            </p>

                            <h1 class="mt-2 text-3xl font-bold">
                                {{ $doctor->name }}
                            </h1>

                            <p class="mt-2 text-lg text-teal-100">
                                {{ $doctor->specialty }}
                            </p>
                        </div>

                    </div>
                </div>

                <div class="p-6 sm:p-10">

                    <h2 class="text-xl font-bold text-slate-900">
                        Professional Information
                    </h2>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="rounded-xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Qualification</p>
                            <p class="mt-2 font-semibold text-slate-900">
                                {{ $doctor->qualification }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Experience</p>
                            <p class="mt-2 font-semibold text-slate-900">
                                {{ $doctor->experience_years }} year(s)
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Consultation Fee</p>
                            <p class="mt-2 text-xl font-bold text-teal-700">
                                ৳{{ number_format((float) $doctor->consultation_fee, 2) }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Availability</p>
                            <p class="mt-2 font-semibold {{ $doctor->is_available ? 'text-green-700' : 'text-rose-600' }}">
                                {{ $doctor->is_available ? 'Available for Consultation' : 'Currently Offline / Unavailable' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-8">
                        <h2 class="text-xl font-bold text-slate-900">
                            About the Doctor
                        </h2>

                        <p class="mt-3 leading-7 text-slate-600">
                            {{ $doctor->bio ?: 'Doctor information will be updated soon.' }}
                        </p>
                    </div>

                    @if ($doctor->phone)
                        <div class="mt-6">
                            <p class="text-sm text-slate-500">Contact Information</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $doctor->phone }}
                            </p>
                        </div>
                    @endif

                    <div class="mt-8 border-t border-slate-200 pt-6">
                        @if ($doctor->is_available)
                            @auth
                                <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id, 'specialty' => $doctor->specialty]) }}"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-6 py-3.5 font-bold text-white shadow-md shadow-teal-900/10 hover:bg-teal-800 transition sm:w-auto">
                                    📅 Book Appointment with {{ $doctor->name }} &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex w-full items-center justify-center rounded-xl bg-teal-700 px-6 py-3.5 font-bold text-white shadow-md shadow-teal-900/10 hover:bg-teal-800 transition sm:w-auto">
                                    Login to Book Appointment &rarr;
                                </a>
                            @endauth
                        @else
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <span class="rounded-xl bg-slate-100 border border-slate-200 px-5 py-3 text-xs font-bold text-slate-500">
                                    This physician is currently offline and not taking new bookings.
                                </span>
                                <a href="{{ route('doctors.index', ['specialty' => $doctor->specialty]) }}"
                                   class="text-xs font-bold text-teal-700 hover:text-teal-900 underline">
                                    Browse available {{ $doctor->specialty }} doctors &rarr;
                                </a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
