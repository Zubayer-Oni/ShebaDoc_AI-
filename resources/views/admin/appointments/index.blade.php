<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Admin Dashboard
                </a>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Platform Telemedicine Appointments
                </h1>
                <p class="text-xs text-slate-500">
                    Centralized audit of all consultations booked across the ShebaDoc ecosystem
                </p>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="flex flex-col sm:flex-row gap-3">
            <select name="status" class="rounded-xl border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">
                <option value="">All Statuses</option>
                <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>

            <select name="specialty" class="rounded-xl border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">
                <option value="">All Specialties</option>
                @foreach ($specialties as $spec)
                    <option value="{{ $spec }}" @selected(request('specialty') === $spec)>{{ $spec }}</option>
                @endforeach
            </select>

            <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition">
                Filter Audit
            </button>
            <a href="{{ route('admin.appointments.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition text-center">
                Reset
            </a>
        </form>

        {{-- Appointments Table --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Patient</th>
                            <th class="p-4">Doctor & Department</th>
                            <th class="p-4">Date & Time</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Virtual Room Link</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($appointments as $apt)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 font-bold text-slate-400">#{{ $apt->id }}</td>
                                <td class="p-4">
                                    <span class="font-bold text-slate-900 block">{{ $apt->user->name }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $apt->user->email }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold text-teal-800 block">{{ $apt->doctor_name ?? ($apt->doctor->name ?? 'Specialist') }}</span>
                                    <span class="rounded bg-teal-50 px-2 py-0.5 text-[10px] font-bold text-teal-700">
                                        {{ $apt->specialty }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="font-semibold text-slate-800 block">{{ $apt->appointment_date->format('d M Y') }}</span>
                                    <span class="text-[11px] text-slate-500">{{ $apt->appointment_time }}</span>
                                </td>
                                <td class="p-4">
                                    @php
                                        $color = match ($apt->status) {
                                            'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                                        };
                                    @endphp
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold border uppercase {{ $color }}">
                                        {{ $apt->status }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if (!empty($apt->meeting_link))
                                        <a href="{{ $apt->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-800 px-2.5 py-1 text-[11px] font-bold border border-teal-200 transition">
                                            📹 Join Room
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[11px]">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">
                                    No consultations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $appointments->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
