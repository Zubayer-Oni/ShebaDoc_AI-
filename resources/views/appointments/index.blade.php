
<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                        &larr; Back to Dashboard
                    </a>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                        My Appointments
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        View and track your appointment requests.
                    </p>
                </div>

                <a href="{{ route('appointments.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-teal-800">
                    + Book Appointment
                </a>
            </div>

            @if (session('success'))
                <div role="status"
                     class="mt-6 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm font-medium text-teal-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                     class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                @if ($appointments->isEmpty())
                    <div class="px-6 py-16 text-center sm:px-10">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                            <svg class="h-8 w-8" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 10h18"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <h2 class="mt-5 text-xl font-bold text-slate-900">
                            No appointments yet
                        </h2>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                            You haven't submitted an appointment request.
                            Book your first appointment to see it here.
                        </p>

                        <a href="{{ route('appointments.create') }}"
                           class="mt-6 inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">
                            Book your first appointment
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($appointments as $appointment)
                            <article class="p-5 transition hover:bg-slate-50/70 sm:p-6">

                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                            Appointment #{{ $appointment->id }}
                                        </p>

                                        <h2 class="mt-2 text-lg font-bold text-slate-900">
                                            {{ $appointment->specialty }}
                                        </h2>

                                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-600">
                                            <span>
                                                <strong class="font-semibold text-slate-700">
                                                    Date:
                                                </strong>
                                                {{ $appointment->appointment_date->format('d M Y') }}
                                            </span>

                                            <span>
                                                <strong class="font-semibold text-slate-700">
                                                    Time:
                                                </strong>
                                                {{ $appointment->appointment_time }}
                                            </span>
                                        </div>

                                        @if ($appointment->symptoms)
                                            <div class="mt-4 max-w-2xl">
                                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                                    Reason provided
                                                </p>

                                                <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-600">{{ $appointment->symptoms }}</p>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex shrink-0 flex-col items-start gap-3 sm:items-end">

                                        @php
                                            $statusClasses = match ($appointment->status) {
                                                'confirmed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                                'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                                'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
                                                default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            };
                                        @endphp

                                        <span class="inline-flex w-fit items-center rounded-full px-3 py-1.5 text-xs font-bold capitalize ring-1 ring-inset {{ $statusClasses }}">
                                            {{ $appointment->status }}
                                        </span>

                                        @if ($appointment->status === 'pending')
                                            <form
                                                action="{{ route('appointments.cancel', $appointment->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to cancel this appointment?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                                >
                                                    Cancel Appointment
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($appointments->hasPages())
                        <div class="border-t border-slate-100 p-5">
                            {{ $appointments->links() }}
                        </div>
                    @endif
                @endif
            </div>

            <p class="mt-5 text-xs leading-5 text-slate-400">
                Appointment requests remain pending until confirmed.
                Only pending appointments can currently be cancelled.
            </p>

        </div>
    </div>
</x-app-layout>
