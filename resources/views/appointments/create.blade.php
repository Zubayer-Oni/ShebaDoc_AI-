
<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            <div class="mb-8">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Dashboard
                </a>

                <div class="mt-5">
                    <p class="text-sm font-bold uppercase tracking-wider text-teal-700">
                        Sheba Doc Healthcare
                    </p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Book an Appointment
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                        Submit an appointment request by selecting a medical specialty,
                        date and preferred time.
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-bold">Please check your information.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">

                <!-- Information panel -->
                <aside class="rounded-3xl bg-gradient-to-br from-slate-950 via-teal-950 to-teal-800 p-7 text-white lg:col-span-1">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-400/15 text-teal-300">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                            <path d="M12 13v5M9.5 15.5h5" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h2 class="mt-6 text-xl font-bold">Your health matters</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-300">
                        Complete the form to submit your appointment request.
                    </p>

                    <div class="mt-8 space-y-5">
                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">1</span>
                            <div>
                                <p class="text-sm font-semibold">Choose a specialty</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Select the relevant medical department.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">2</span>
                            <div>
                                <p class="text-sm font-semibold">Select a preferred time</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Choose a date and listed time slot.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">3</span>
                            <div>
                                <p class="text-sm font-semibold">Track your request</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Your request will initially be pending.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs leading-5 text-slate-300">
                        Appointment requests are subject to confirmation. The displayed time slots are currently preferred times, not verified doctor availability.
                    </div>
                </aside>

                <!-- Booking form -->
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
                    <div class="mb-7 border-b border-slate-100 pb-5">
                        <h2 class="text-xl font-bold text-slate-900">Appointment details</h2>
                        <p class="mt-2 text-sm text-slate-500">Fields marked with * are required.</p>
                    </div>

                    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="specialty" class="mb-2 block text-sm font-semibold text-slate-700">
                                Medical specialty *
                            </label>
                            <select id="specialty" name="specialty" required
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                <option value="">Choose a specialty</option>
                                @foreach ($specialties as $specialty)
                                    <option value="{{ $specialty }}" @selected(old('specialty') === $specialty)>
                                        {{ $specialty }}
                                    </option>
                                @endforeach
                            </select>
                            @error('specialty')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="appointment_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Preferred date *
                                </label>
                                <input id="appointment_date" type="date" name="appointment_date"
                                       value="{{ old('appointment_date') }}"
                                       min="{{ now()->toDateString() }}" required
                                       class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                @error('appointment_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="appointment_time" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Preferred time *
                                </label>
                                <select id="appointment_time" name="appointment_time" required
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                    <option value="">Choose a time</option>
                                    @foreach ($timeSlots as $time)
                                        <option value="{{ $time }}" @selected(old('appointment_time') === $time)>
                                            {{ $time }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('appointment_time')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="symptoms" class="mb-2 block text-sm font-semibold text-slate-700">
                                Reason for appointment
                                <span class="font-normal text-slate-400">(Optional)</span>
                            </label>
                            <textarea id="symptoms" name="symptoms" rows="5" maxlength="2000"
                                      placeholder="Briefly describe the reason for your appointment..."
                                      class="w-full resize-y rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">{{ old('symptoms') }}</textarea>
                            @error('symptoms')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-slate-400">Maximum 2,000 characters. Avoid including unnecessary sensitive information.</p>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-600/20">
                                Submit appointment request
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
