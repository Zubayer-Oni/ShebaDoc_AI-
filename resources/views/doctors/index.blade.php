
<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">
                    Sheba Doc Healthcare
                </p>

                <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">
                    Find Your Doctor
                </h1>

                <p class="mt-3 text-slate-600">
                    Find a doctor based on your medical needs.
                </p>
            </div>

            {{-- Specialty Filter --}}
            <form method="GET"
                  action="{{ route('doctors.index') }}"
                  class="mb-8 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 sm:flex-row">

                <div class="flex-1">
                    <label for="specialty"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Select Medical Specialty
                    </label>

                    <select name="specialty"
                            id="specialty"
                            class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500">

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
                            class="rounded-xl bg-teal-700 px-6 py-3 font-semibold text-white hover:bg-teal-800">
                        Search
                    </button>

                    <a href="{{ route('doctors.index') }}"
                       class="rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-100">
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
                        <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-100 text-2xl font-bold text-teal-800">
                                {{ strtoupper(substr($doctor->name, 0, 1)) }}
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

                            <div class="mt-4 space-y-2 text-sm text-slate-600">
                                <p>
                                    <span class="font-semibold">Experience:</span>
                                    {{ $doctor->experience_years }} year(s)
                                </p>

                                <p>
                                    <span class="font-semibold">Consultation Fee:</span>
                                    ৳{{ number_format((float) $doctor->consultation_fee, 2) }}
                                </p>
                            </div>

                            @if ($doctor->bio)
                                <p class="mt-4 text-sm leading-6 text-slate-600">
                                    {{ \Illuminate\Support\Str::limit($doctor->bio, 100) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-6 flex gap-2">
                                <a href="{{ route('doctors.show', $doctor) }}"
                                   class="flex-1 rounded-xl border border-slate-200 bg-white py-2.5 text-center text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                    View Profile
                                </a>
                                <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id, 'specialty' => $doctor->specialty]) }}"
                                   class="flex-1 rounded-xl bg-teal-700 py-2.5 text-center text-xs font-bold text-white shadow-sm hover:bg-teal-800 transition">
                                    Book Visit &rarr;
                                </a>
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
                        No doctors are available for this specialty yet.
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
