<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-8 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        {{-- Header --}}
        <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-slate-950 via-teal-950 to-teal-800 p-7 text-white shadow-xl sm:p-10">
            <div class="pointer-events-none absolute -right-12 -top-12 h-60 w-60 rounded-full bg-teal-400/10 blur-3xl"></div>

            <div class="relative max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3.5 py-1.5 text-xs font-semibold text-teal-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    POWERED BY GEMINI AI &amp; SMART CLINICAL TRIAGE
                </div>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    AI Health Assistant
                </h1>
                <p class="mt-3 text-sm leading-6 text-slate-300">
                    Not sure which doctor you need? Describe your symptoms in plain English to receive an instant medical specialty recommendation and a consultation preparation checklist.
                </p>
            </div>
        </section>

        {{-- Interactive Triage Workspace --}}
        <div class="grid gap-6 lg:grid-cols-5">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-3">
                <h2 class="text-lg font-extrabold text-slate-900">1. Describe Your Symptoms</h2>
                <p class="mt-1 text-xs text-slate-500">Include duration, severity, and any relevant context.</p>

                <form id="triageForm" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="aiSymptoms" class="sr-only">Symptoms description</label>
                        <textarea id="aiSymptoms" rows="5" minlength="3" maxlength="2000" required
                                  placeholder="e.g., I have had a throbbing migraine on the right side of my head with sensitivity to light for two days..."
                                  class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"></textarea>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400">Quick examples:</span>
                        <button type="button" data-sample="Mild chest pain and palpitations when climbing stairs"
                                class="sample-btn rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800 transition">
                            Chest discomfort
                        </button>
                        <button type="button" data-sample="Red itchy rash and dry peeling patches on my arms"
                                class="sample-btn rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800 transition">
                            Skin rash
                        </button>
                        <button type="button" data-sample="Persistent knee joint stiffness and lower back ache"
                                class="sample-btn rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800 transition">
                            Joint pain
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="submit" id="analyzeBtn"
                                class="inline-flex items-center gap-2 rounded-xl bg-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition hover:bg-teal-800 disabled:opacity-60">
                            <span id="analyzeBtnText">✨ Analyze &amp; Suggest Specialty</span>
                        </button>
                    </div>
                </form>

                {{-- Error message box --}}
                <div id="aiErrorBox" class="hidden mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs font-semibold text-rose-700"></div>
            </div>

            {{-- Results Panel --}}
            <div class="space-y-6 lg:col-span-2">
                <div id="resultPlaceholder" class="rounded-3xl border border-dashed border-slate-300 bg-white/70 p-8 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-2xl text-teal-700">
                        🩺
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">Waiting for Symptoms</h3>
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Submit your symptoms on the left to see the recommended specialist department and visit preparation guide.
                    </p>
                </div>

                <div id="triageResultCard" class="hidden rounded-3xl border border-teal-200 bg-white p-6 shadow-sm space-y-5 animate-fade-in">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Recommended Specialty</span>
                        <span id="resultSource" class="rounded-full bg-teal-50 px-2.5 py-1 text-[10px] font-bold text-teal-800 border border-teal-200"></span>
                    </div>

                    <div>
                        <h3 id="resultSpecialty" class="text-2xl font-black text-slate-900"></h3>
                        <p id="resultReason" class="mt-2 text-xs leading-6 text-slate-600"></p>
                    </div>

                    <div class="pt-2 space-y-2.5">
                        <a id="bookWithSpecialtyLink" href="{{ route('appointments.create') }}"
                           class="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3 text-xs font-bold text-white shadow-md hover:bg-teal-800 transition">
                            📅 Book Appointment in This Department &rarr;
                        </a>

                        <button type="button" id="generatePrepBtn"
                                class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                            📋 Generate Visit Prep Checklist
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Visit Prep Sheet Output --}}
        <div id="visitPrepCard" class="hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 space-y-6 animate-slide-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Pre-Consultation Preparation Sheet</h2>
                    <p id="prepSummary" class="mt-1 text-xs text-slate-500"></p>
                </div>
                <span id="prepSourceBadge" class="w-fit rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold text-slate-600"></span>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-teal-800">Checklist Before Video Call</h3>
                    <ul id="prepChecklist" class="mt-3 space-y-2 text-xs text-slate-700 list-disc list-inside"></ul>
                </div>

                <div class="rounded-2xl bg-teal-50/60 p-5 border border-teal-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-teal-800">Suggested Questions for Doctor</h3>
                    <ul id="prepQuestions" class="mt-3 space-y-2 text-xs text-slate-700 list-disc list-inside"></ul>
                </div>
            </div>

            <p id="prepDisclaimer" class="text-[11px] text-slate-400 italic"></p>
        </div>

        <p class="text-center text-xs text-slate-400">
            Disclaimer: ShebaDoc AI provides preliminary specialty routing only and does not replace professional medical diagnosis or emergency care.
        </p>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('triageForm');
            const symptomsInput = document.getElementById('aiSymptoms');
            const analyzeBtn = document.getElementById('analyzeBtn');
            const analyzeBtnText = document.getElementById('analyzeBtnText');
            const errorBox = document.getElementById('aiErrorBox');

            const placeholder = document.getElementById('resultPlaceholder');
            const resultCard = document.getElementById('triageResultCard');
            const resultSpecialty = document.getElementById('resultSpecialty');
            const resultReason = document.getElementById('resultReason');
            const resultSource = document.getElementById('resultSource');
            const bookLink = document.getElementById('bookWithSpecialtyLink');
            const generatePrepBtn = document.getElementById('generatePrepBtn');

            const visitPrepCard = document.getElementById('visitPrepCard');
            const prepSummary = document.getElementById('prepSummary');
            const prepChecklist = document.getElementById('prepChecklist');
            const prepQuestions = document.getElementById('prepQuestions');
            const prepDisclaimer = document.getElementById('prepDisclaimer');
            const prepSourceBadge = document.getElementById('prepSourceBadge');

            let currentSpecialty = '';

            document.querySelectorAll('.sample-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    symptomsInput.value = btn.getAttribute('data-sample');
                    symptomsInput.focus();
                });
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                errorBox.classList.add('hidden');
                const symptoms = symptomsInput.value.trim();
                if (symptoms.length < 3) return;

                analyzeBtn.disabled = true;
                analyzeBtnText.textContent = 'Analyzing Symptoms...';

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

                    if (!res.ok || !data.success) {
                        throw new Error(data.message || 'Unable to analyze symptoms.');
                    }

                    currentSpecialty = data.specialty;
                    resultSpecialty.textContent = data.specialty;
                    resultReason.textContent = data.reason;
                    resultSource.textContent = data.source;

                    const params = new URLSearchParams({
                        specialty: data.specialty,
                        symptoms: symptoms,
                        reason: data.specialty + ': ' + data.reason
                    });
                    bookLink.href = "{{ route('appointments.create') }}?" + params.toString();

                    placeholder.classList.add('hidden');
                    resultCard.classList.remove('hidden');
                    visitPrepCard.classList.add('hidden');
                } catch (err) {
                    errorBox.textContent = err.message || 'AI Assistant is temporarily busy. Please try again.';
                    errorBox.classList.remove('hidden');
                } finally {
                    analyzeBtn.disabled = false;
                    analyzeBtnText.textContent = '✨ Analyze & Suggest Specialty';
                }
            });

            generatePrepBtn.addEventListener('click', async () => {
                const symptoms = symptomsInput.value.trim();
                if (!symptoms) return;

                generatePrepBtn.disabled = true;
                generatePrepBtn.textContent = 'Generating Prep Sheet...';

                try {
                    const res = await fetch("{{ route('ai.prep') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            symptoms,
                            specialty: currentSpecialty || 'General Medicine'
                        })
                    });

                    const json = await res.json();
                    if (!res.ok || !json.success) {
                        throw new Error('Could not generate checklist.');
                    }

                    const d = json.data;
                    prepSummary.textContent = d.summary;
                    prepDisclaimer.textContent = d.disclaimer;
                    prepSourceBadge.textContent = d.source;

                    prepChecklist.innerHTML = '';
                    (d.checklist || []).forEach(item => {
                        const li = document.createElement('li');
                        li.textContent = item;
                        prepChecklist.appendChild(li);
                    });

                    prepQuestions.innerHTML = '';
                    (d.questions || []).forEach(q => {
                        const li = document.createElement('li');
                        li.textContent = q;
                        prepQuestions.appendChild(li);
                    });

                    visitPrepCard.classList.remove('hidden');
                } catch (err) {
                    errorBox.textContent = err.message;
                    errorBox.classList.remove('hidden');
                } finally {
                    generatePrepBtn.disabled = false;
                    generatePrepBtn.textContent = '📋 Generate Visit Prep Checklist';
                }
            });
        });
    </script>
</x-app-layout>
