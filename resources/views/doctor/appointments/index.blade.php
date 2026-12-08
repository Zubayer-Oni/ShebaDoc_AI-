<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('doctor.dashboard') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Doctor Dashboard
                </a>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Patient Consultation Queue
                </h1>
                <p class="text-xs text-slate-500">
                    All scheduled and completed consultations for {{ $doctor->name }} ({{ $doctor->specialty }})
                </p>
            </div>

            {{-- Filter by Status --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('doctor.appointments.index') }}"
                   class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ !request('status') ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    All
                </a>
                <a href="{{ route('doctor.appointments.index', ['status' => 'pending']) }}"
                   class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ request('status') === 'pending' ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    Pending
                </a>
                <a href="{{ route('doctor.appointments.index', ['status' => 'confirmed']) }}"
                   class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ request('status') === 'confirmed' ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    Confirmed
                </a>
                <a href="{{ route('doctor.appointments.index', ['status' => 'completed']) }}"
                   class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ request('status') === 'completed' ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    Completed
                </a>
                <a href="{{ route('doctor.appointments.index', ['status' => 'rejected']) }}"
                   class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ request('status') === 'rejected' ? 'bg-teal-700 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    Rejected
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 text-sm font-semibold text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            @if ($appointments->isEmpty())
                <div class="p-12 text-center text-slate-400">
                    <p class="text-sm font-semibold text-slate-600">No appointments found matching this filter.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($appointments as $apt)
                        <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50/60 transition">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-400">#{{ $apt->id }}</span>
                                    <h3 class="font-bold text-slate-900 text-base">{{ $apt->user->name }}</h3>
                                    @php
                                        $badgeColor = match ($apt->status) {
                                            'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                                        };
                                    @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold border uppercase {{ $badgeColor }}">
                                        {{ $apt->status }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-600">
                                    <strong>Date:</strong> {{ $apt->appointment_date->format('d M Y') }} &bull;
                                    <strong>Time:</strong> {{ $apt->appointment_time }} &bull;
                                    <strong>Patient Contact:</strong> {{ $apt->user->patient->phone ?? $apt->user->email }}
                                </p>

                                @if ($apt->symptoms)
                                    <p class="text-xs text-slate-500 line-clamp-1">
                                        <strong>Symptoms:</strong> {{ $apt->symptoms }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                @if ($apt->status !== 'confirmed' && $apt->status !== 'completed')
                                    <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" title="Confirm this appointment"
                                                class="rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2.5 py-1 text-[11px] font-bold transition">
                                            ✓ Confirm
                                        </button>
                                    </form>
                                @endif

                                @if ($apt->status === 'confirmed')
                                    <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" title="Mark consultation as completed"
                                                class="rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-2.5 py-1 text-[11px] font-bold transition">
                                            ★ Complete
                                        </button>
                                    </form>
                                @endif

                                @if ($apt->status !== 'rejected' && $apt->status !== 'completed')
                                    <form action="{{ route('doctor.appointments.status', $apt->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Reject this appointment request?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" title="Reject appointment request"
                                                class="rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-2.5 py-1 text-[11px] font-bold transition">
                                            ✕ Reject
                                        </button>
                                    </form>
                                @endif

                                @if (!empty($apt->meeting_link) && $apt->status === 'confirmed')
                                    <a href="{{ $apt->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                       class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 text-[11px] font-bold transition">
                                        📹 Room
                                    </a>
                                @endif

                                <a href="{{ route('doctor.appointments.show', $apt->id) }}"
                                   class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 hover:bg-slate-50 transition">
                                    Notes &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $appointments->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
