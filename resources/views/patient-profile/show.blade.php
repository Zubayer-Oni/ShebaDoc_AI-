<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-teal-600">
                        Sheba Doc
                    </p>
                    <h1 class="mt-2 text-3xl font-bold text-slate-900">
                        Patient Profile
                    </h1>
                    <p class="mt-2 text-slate-500">
                        Manage your personal and contact information.
                    </p>
                </div>

                <a href="{{ route('patient-profile.edit') }}"
                   class="rounded-xl bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700">
                    {{ $patient ? 'Edit Profile' : 'Create Profile' }}
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-slate-900 p-6 text-white">
                    <h2 class="text-xl font-semibold">Personal Information</h2>
                    <p class="mt-1 text-sm text-slate-300">
                        Your health profile details
                    </p>
                </div>

                <div class="grid gap-6 p-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-slate-500">Full Name</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $patient?->name ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Email Address</p>
                        <p class="mt-1 break-words font-semibold text-slate-900">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Date of Birth</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $patient?->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Age</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $patient?->age !== null ? $patient->age . ' years' : 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Gender</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $patient?->gender ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Phone Number</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $patient?->phone ?? 'Not provided' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-sm text-slate-500">Address</p>
                        <p class="mt-1 whitespace-pre-line font-semibold text-slate-900">
                            {{ $patient?->address ?? 'Not provided' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-teal-100 bg-teal-50 p-5">
                <h3 class="font-semibold text-teal-900">Keep your profile updated</h3>
                <p class="mt-2 text-sm leading-6 text-teal-800">
                    Accurate contact and personal information helps us manage your appointments.
                </p>
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
