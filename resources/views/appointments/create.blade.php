<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8 animate-slide-up">
        <div class="mx-auto max-w-5xl">

            <div class="mb-8">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Dashboard
                </a>

                <div class="mt-5">
                    <p class="text-sm font-bold uppercase tracking-wider text-teal-700">
                        Sheba Doc Telemedicine
                    </p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Book a Teleconsultation
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                        Describe your symptoms to let AI suggest the best medical department, select your preferred specialist, and confirm your online consultation slot.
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

                    <h2 class="mt-6 text-xl font-bold">Instant Video Care</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-300">
                        Complete your booking to immediately unlock a private virtual consultation room.
                    </p>

                    <div class="mt-8 space-y-5">
                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">1</span>
                            <div>
                                <p class="text-sm font-semibold">AI Specialty Triage</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Get instant department guidance from your symptoms.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">2</span>
                            <div>
                                <p class="text-sm font-semibold">Select Specialist &amp; Slot</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Real-time conflict protection avoids double bookings.</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-teal-200">3</span>
                            <div>
                                <p class="text-sm font-semibold">Join Video Call</p>
                                <p class="mt-1 text-xs leading-5 text-slate-300">Launch secure browser-based telemedicine immediately.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs leading-5 text-slate-300">
                        🔒 ShebaDoc protects your privacy. All patient profiles and consultation details are kept confidential.
                    </div>
                </aside>

                <!-- Booking form -->
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
                    <div class="mb-7 border-b border-slate-100 pb-5">
                        <h2 class="text-xl font-bold text-slate-900">Consultation Details</h2>
                        <p class="mt-1 text-xs text-slate-500">Fields marked with * are required.</p>
                    </div>

                    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="ai_triage_note" id="aiTriageNoteInput" value="{{ old('ai_triage_note', $aiTriageNote) }}">

                        {{-- Symptoms / Reason --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="symptoms" class="block text-sm font-semibold text-slate-700">
                                    Reported Symptoms &amp; Concerns *
                                </label>
                                <span class="text-xs text-slate-400">Describe what you are feeling</span>
                            </div>
                            <textarea id="symptoms" name="symptoms" rows="4" maxlength="2000" required
                                      placeholder="e.g., I have sharp chest discomfort and shortness of breath when walking up stairs for the past 2 days..."
                                      class="w-full resize-y rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">{{ old('symptoms', $prefilledSymptoms) }}</textarea>
                            @error('symptoms')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-2 flex items-center justify-between gap-3">
                                <button type="button" id="triggerAiTriageBtn"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-800 px-3 py-1.5 text-xs font-bold transition border border-teal-200">
                                    <span id="aiIcon">✨</span>
                                    <span id="aiBtnLabel">Suggest Specialty with AI</span>
                                    <svg id="aiLoadingSpinner" class="hidden h-3.5 w-3.5 animate-spin text-teal-700" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                </button>
                                <span class="text-[11px] text-slate-400">Powered by Gemini AI Triage</span>
                            </div>

                            <div id="aiSuggestionBanner" class="{{ $aiTriageNote ? '' : 'hidden' }} mt-3 rounded-xl border border-teal-200 bg-teal-50/80 p-3 text-xs text-teal-900">
                                <div class="flex items-start gap-2">
                                    <span class="text-teal-600 font-bold">💡 AI Recommendation:</span>
                                    <div class="flex-1">
                                        <span id="aiSuggestedSpecialtyName" class="font-bold underline">{{ old('specialty', $preselectedSpecialty) }}</span>:
                                        <span id="aiSuggestedReasonText">{{ $aiTriageNote }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Specialty Selection --}}
                        <div>
                            <label for="specialty" class="mb-2 block text-sm font-semibold text-slate-700">
                                Medical Specialty / Department *
                            </label>
                            <select id="specialty" name="specialty" required
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                <option value="">Choose a specialty</option>
                                @foreach ($specialties as $specialty)
                                    <option value="{{ $specialty }}" @selected(old('specialty', $preselectedSpecialty) === $specialty)>
                                        {{ $specialty }}
                                    </option>
                                @endforeach
                            </select>
                            @error('specialty')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Specific Doctor Selection --}}
                        <div>
                            <label for="doctor_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                Preferred Physician <span class="font-normal text-slate-400">(Optional)</span>
                            </label>
                            <select id="doctor_id" name="doctor_id"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                <option value="">Auto-assign verified specialist</option>
                                @foreach ($doctors as $doc)
                                    <option value="{{ $doc->id }}"
                                            data-specialty="{{ $doc->specialty }}"
                                            @selected(old('doctor_id', $preselectedDoctorId) == $doc->id)>
                                        {{ $doc->name }} ({{ $doc->specialty }} &middot; ৳{{ number_format($doc->consultation_fee, 0) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Date & Time --}}
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="appointment_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Consultation Date *
                                </label>
                                <input id="appointment_date" type="date" name="appointment_date"
                                       value="{{ old('appointment_date', now()->addDay()->toDateString()) }}"
                                       min="{{ now()->toDateString() }}" required
                                       class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10">
                                @error('appointment_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="appointment_time" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Preferred Time Slot *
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

                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-600/20">
                                Confirm &amp; Book Teleconsultation
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const triageBtn = document.getElementById('triggerAiTriageBtn');
            const symptomsInput = document.getElementById('symptoms');
            const specialtySelect = document.getElementById('specialty');
            const doctorSelect = document.getElementById('doctor_id');
            const banner = document.getElementById('aiSuggestionBanner');
            const bannerSpecialty = document.getElementById('aiSuggestedSpecialtyName');
            const bannerReason = document.getElementById('aiSuggestedReasonText');
            const triageNoteInput = document.getElementById('aiTriageNoteInput');
            const btnLabel = document.getElementById('aiBtnLabel');
            const spinner = document.getElementById('aiLoadingSpinner');
            const aiIcon = document.getElementById('aiIcon');

            function filterDoctorsBySpecialty() {
                const selectedSpecialty = specialtySelect.value;
                for (let option of doctorSelect.options) {
                    if (!option.value) {
                        option.hidden = false;
                        continue;
                    }
                    const docSpec = option.getAttribute('data-specialty');
                    if (!selectedSpecialty || docSpec === selectedSpecialty) {
                        option.hidden = false;
                    } else {
                        option.hidden = true;
                        if (option.selected) {
                            option.selected = false;
                            doctorSelect.value = '';
                        }
                    }
                }
            }

            specialtySelect.addEventListener('change', filterDoctorsBySpecialty);
            filterDoctorsBySpecialty();

            triageBtn.addEventListener('click', async () => {
                const symptoms = symptomsInput.value.trim();
                if (!symptoms) {
                    alert('Please write a brief description of your symptoms first so AI can suggest the right specialty.');
                    symptomsInput.focus();
                    return;
                }

                triageBtn.disabled = true;
                btnLabel.textContent = 'Analyzing symptoms...';
                spinner.classList.remove('hidden');
                aiIcon.classList.add('hidden');

                try {
                    const res = await fetch("{{ route('ai.suggest') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ symptoms })
                    });

                    const data = await res.json();

                    if (data.success && data.specialty) {
                        for (let option of specialtySelect.options) {
                            if (option.value === data.specialty) {
                                option.selected = true;
                                break;
                            }
                        }

                        filterDoctorsBySpecialty();

                        for (let option of doctorSelect.options) {
                            if (option.getAttribute('data-specialty') === data.specialty) {
                                option.selected = true;
                                break;
                            }
                        }

                        bannerSpecialty.textContent = data.specialty;
                        bannerReason.textContent = data.reason + ' (Source: ' + data.source + ')';
                        triageNoteInput.value = data.specialty + ': ' + data.reason;
                        banner.classList.remove('hidden');
                    }
                } catch (e) {
                    alert('AI suggestion is temporarily busy. You can choose your specialty manually.');
                } finally {
                    triageBtn.disabled = false;
                    btnLabel.textContent = 'Suggest Specialty with AI';
                    spinner.classList.add('hidden');
                    aiIcon.classList.remove('hidden');
                }
            });
        });
    </script>
</x-app-layout>
