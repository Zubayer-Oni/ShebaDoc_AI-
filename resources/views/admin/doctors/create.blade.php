<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        <div>
            <a href="{{ route('admin.doctors.index') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                &larr; Back to Doctors Management
            </a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Onboard New Physician
            </h1>
            <p class="text-xs text-slate-500">
                Registers a certified medical doctor with system credentials and hospital department placement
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
            <form action="{{ route('admin.doctors.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Physician Full Name *
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                               placeholder="e.g. Dr. Sabrina Haque"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="specialty" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Department / Specialty *
                        </label>
                        <select id="specialty" name="specialty" required
                                class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                            <option value="">Select Specialty</option>
                            @foreach ($specialties as $spec)
                                <option value="{{ $spec }}" @selected(old('specialty') === $spec)>{{ $spec }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- User Login Credentials Section --}}
                <div class="rounded-2xl bg-teal-50/60 border border-teal-200/70 p-4 space-y-4">
                    <span class="text-xs font-bold text-teal-900 block">
                        🔑 Doctor Login Account Credentials
                    </span>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                                Doctor Login Email *
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="doctor.name@shebadoc.com"
                                   class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                                Password (Defaults to 'password123')
                            </label>
                            <input id="password" type="text" name="password" value="{{ old('password', 'password123') }}"
                                   class="w-full rounded-xl border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="qualification" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Medical Qualifications *
                        </label>
                        <input id="qualification" type="text" name="qualification" value="{{ old('qualification') }}" required
                               placeholder="e.g. MBBS, FCPS, MD"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Phone Number *
                        </label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                               placeholder="017xxxxxxxx"
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="experience_years" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Clinical Experience (Years) *
                        </label>
                        <input id="experience_years" type="number" name="experience_years" value="{{ old('experience_years', 5) }}" min="0" max="60" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>

                    <div>
                        <label for="consultation_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Consultation Fee (BDT ৳) *
                        </label>
                        <input id="consultation_fee" type="number" step="50" name="consultation_fee" value="{{ old('consultation_fee', 600) }}" min="0" required
                               class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Professional Biography & Clinical Focus
                    </label>
                    <textarea id="bio" name="bio" rows="3"
                              placeholder="Brief summary of specialized expertise, hospital affiliations, etc..."
                              class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-xs text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-teal-600">{{ old('bio') }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="is_available" name="is_available" value="1" checked
                           class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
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
                        Save & Register Physician
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
