
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-wider text-teal-600">
                    Sheba Doc
                </p>

                <h1 class="mt-2 text-3xl font-bold text-slate-900">
                    {{ $patient ? 'Edit Patient Profile' : 'Create Patient Profile' }}
                </h1>

                <p class="mt-2 text-slate-500">
                    Enter your personal and contact information.
                </p>
            </div>

            <!-- Profile Form Card -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <!-- Success Message -->
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                        <p class="font-semibold">
                            Please correct the following errors:
                        </p>

                        <ul class="mt-2 list-inside list-disc text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Patient Profile Form -->
                <form action="{{ route('patient-profile.update') }}"
                      method="POST"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- Full Name -->
                    <div>
                        <label for="name"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Full Name *
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            maxlength="100"
                            value="{{ old('name', $patient?->name ?? auth()->user()->name) }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label for="date_of_birth"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Date of Birth
                        </label>

                        <input
                            id="date_of_birth"
                            name="date_of_birth"
                            type="date"
                            max="{{ now()->toDateString() }}"
                            value="{{ old('date_of_birth', $patient?->date_of_birth?->format('Y-m-d')) }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Gender
                        </label>

                        <select
                            id="gender"
                            name="gender"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                            <option value="">Select gender</option>

                            <option value="Male"
                                @selected(old('gender', $patient?->gender) === 'Male')>
                                Male
                            </option>

                            <option value="Female"
                                @selected(old('gender', $patient?->gender) === 'Female')>
                                Female
                            </option>

                            <option value="Other"
                                @selected(old('gender', $patient?->gender) === 'Other')>
                                Other
                            </option>
                        </select>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Phone Number *
                        </label>

                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            required
                            maxlength="20"
                            value="{{ old('phone', $patient?->phone) }}"
                            placeholder="e.g. 01XXXXXXXXX"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Address
                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            maxlength="2000"
                            placeholder="Enter your current address"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >{{ old('address', $patient?->address) }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    
<!-- Action Buttons -->
<div class="mt-8 flex flex-wrap items-center gap-4 border-t border-slate-200 pt-6">

    <button
    type="submit"
    style="background-color: #0d9488; color: #ffffff; display: inline-block; visibility: visible; opacity: 1; font-size: 16px; line-height: 24px; padding: 12px 24px; border: none; border-radius: 12px; font-weight: bold; cursor: pointer;"
>
    <span style="color: #ffffff !important; display: inline !important; visibility: visible !important;">
        Save Profile
    </span>
</button>

    <a
        href="{{ route('patient-profile.show') }}"
        class="rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50"
    >
        Cancel
    </a>

</div>
</form>
</div>
</div>
</div>

            <!-- Back to Dashboard -->
            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
