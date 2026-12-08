<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        <div>
            <a href="{{ route('admin.doctors.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                &larr; Back to Doctors Management
            </a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Edit Physician Profile: {{ $doctor->name }}
            </h1>
            <p class="text-xs text-slate-500">
                Update clinical credentials, fees, and department settings
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                <p class="font-bold">Please correct the following errors:</p>
                <ul class="mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-5 flex items-center justify-between rounded-2xl bg-teal-50/70 border border-teal-200/80 p-4 text-xs">
                <div>
                    <span class="text-teal-800 font-bold">Linked Login Account:</span>
                    <span class="text-slate-700 font-mono ml-1">{{ $doctor->user?->email ?? 'No User Account Linked' }}</span>
                </div>
                <span class="rounded-lg bg-teal-100 text-teal-800 px-2 py-0.5 text-[10px] font-bold">
                    Role: {{ strtoupper($doctor->user?->role ?? 'N/A') }}
                </span>
            </div>

            <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Physician Full Name *
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name', $doctor->name) }}" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="specialty" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Department / Specialty *
                        </label>
                        <select id="specialty" name="specialty" required
                                class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                            @foreach ($specialties as $spec)
                                <option value="{{ $spec }}" @selected(old('specialty', $doctor->specialty) === $spec)>{{ $spec }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="qualification" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Medical Qualifications *
                        </label>
                        <input id="qualification" type="text" name="qualification" value="{{ old('qualification', $doctor->qualification) }}" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Phone Number *
                        </label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="experience_years" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Clinical Experience (Years) *
                        </label>
                        <input id="experience_years" type="number" name="experience_years" value="{{ old('experience_years', $doctor->experience_years) }}" min="0" max="60" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="consultation_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Consultation Fee (BDT ৳) *
                        </label>
                        <input id="consultation_fee" type="number" step="50" name="consultation_fee" value="{{ old('consultation_fee', $doctor->consultation_fee) }}" min="0" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Professional Biography &amp; Clinical Focus
                    </label>
                    <textarea id="bio" name="bio" rows="4"
                              class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">{{ old('bio', $doctor->bio) }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $doctor->is_available))>
                    <label for="is_available" class="text-xs font-semibold text-slate-700">
                        Mark doctor as currently available for patient bookings
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.doctors.index') }}"
                       class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-teal-700 hover:bg-teal-800 px-6 py-2.5 text-xs font-bold text-white transition shadow-sm">
                        Update Physician Profile
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
