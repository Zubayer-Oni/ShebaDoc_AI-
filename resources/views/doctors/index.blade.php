<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8 animate-slide-up">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">
                        Sheba Doc Healthcare
                    </p>

                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Find Your Doctor
                    </h1>

                    <p class="mt-2 text-sm text-slate-600">
                        Browse verified specialists across 9 clinical departments and book instant teleconsultations.
                    </p>
                </div>

                @auth
                    <a href="{{ route('ai.index') }}"
                       class="w-fit inline-flex items-center gap-1.5 rounded-xl bg-teal-50 border border-teal-200 px-4 py-2.5 text-xs font-bold text-teal-800 hover:bg-teal-100 transition">
                        ✨ Not sure? Ask AI Triage &rarr;
                    </a>
                @endauth
            </div>

            {{-- Search & Specialty Filter --}}
            <form method="GET"
                  action="{{ route('doctors.index') }}"
                  class="mb-8 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row">

                <div class="flex-1">
                    <label for="search" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Search Physician
                    </label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           placeholder="Name or qualification (e.g., Cardiology, FCPS)..."
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">
                </div>

                <div class="sm:w-64">
                    <label for="specialty"
                           class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">
                        Medical Specialty
                    </label>

                    <select name="specialty"
                            id="specialty"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-teal-500 focus:ring-teal-500">

                        <option value="">All Specialties</option>

                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty }}"
                                @selected(request('specialty') == $specialty)>
                                {{ $specialty }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 transition">
                        Search
                    </button>

                    <a href="{{ route('doctors.index') }}"
                       class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Doctor List --}}
            @if ($doctors->count() > 0)

                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-800">
                        Available Doctors
                    </h2>

                    <span class="text-sm text-slate-500">
                        {{ $doctors->total() }} doctor(s) found
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($doctors as $doctor)
                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            <div class="flex items-start justify-between">
                                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-100 text-2xl font-bold text-teal-800">
                                    {{ strtoupper(substr($doctor->name, 0, 1)) }}
                                </div>
                                <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                    Available
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $doctor->name }}
                            </h3>

                            <p class="mt-1 font-semibold text-teal-700">
                                {{ $doctor->specialty }}
                            </p>

                            <p class="mt-2 text-sm text-slate-600">
                                {{ $doctor->qualification }}
                            </p>

                            <div class="mt-4 space-y-1.5 text-sm text-slate-600">
                                <p>
                                    <span class="font-semibold">Experience:</span>
                                    {{ $doctor->experience_years }} year(s)
                                </p>

                                <p>
                                    <span class="font-semibold">Consultation Fee:</span>
                                    <strong class="text-teal-800">৳{{ number_format((float) $doctor->consultation_fee, 0) }}</strong>
                                </p>
                            </div>

                            @if ($doctor->bio)
                                <p class="mt-4 text-sm leading-6 text-slate-500">
                                    {{ \Illuminate\Support\Str::limit($doctor->bio, 100) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-6 flex gap-2">
                                <a href="{{ route('doctors.show', $doctor) }}"
                                   class="flex-1 rounded-xl border border-slate-200 px-3 py-2.5 text-center text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                    Profile
                                </a>
                                @auth
                                    <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id, 'specialty' => $doctor->specialty]) }}"
                                       class="flex-1 rounded-xl bg-teal-700 px-3 py-2.5 text-center text-xs font-bold text-white hover:bg-teal-800 transition">
                                        Book Visit &rarr;
                                    </a>
                                @endauth
                            </div>

                        </div>
                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $doctors->links() }}
                </div>

            @else

                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="text-4xl">🩺</div>

                    <h2 class="mt-4 text-xl font-bold text-slate-800">
                        No Doctors Found
                    </h2>

                    <p class="mt-2 text-slate-600">
                        No doctors matched your filter criteria.
                    </p>

                    <a href="{{ route('doctors.index') }}"
                       class="mt-5 inline-block rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                        View All Doctors
                    </a>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
