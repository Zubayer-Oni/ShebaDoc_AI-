
<x-guest-layout>
    <main class="min-h-screen grid lg:grid-cols-2 bg-white">

        <!-- Left: Branding -->
        <section class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-teal-950 to-teal-800 p-12 xl:p-16 text-white">

            <div class="absolute -top-24 -right-20 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="absolute -top-10 -right-6 h-52 w-52 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-teal-400/10 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3 w-fit">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-400 text-slate-950">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold tracking-tight">Sheba Doc</div>
                    <div class="text-xs tracking-widest text-teal-200">SMARTER HEALTHCARE</div>
                </div>
            </a>

            <div class="relative z-10 my-12 max-w-xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-teal-300/20 bg-white/10 px-4 py-2 text-sm text-teal-100">
                    <span class="h-2 w-2 rounded-full bg-teal-300"></span>
                    Your healthcare journey starts here
                </div>

                <h1 class="text-4xl font-extrabold leading-tight xl:text-5xl">
                    Better care begins with
                    <span class="text-teal-300">one simple step.</span>
                </h1>

                <p class="mt-6 max-w-md text-base leading-8 text-slate-300">
                    Create your Sheba Doc account to get started with a more convenient digital healthcare experience.
                </p>

                <div class="mt-10 space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-400/15 text-teal-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-semibold">One personal account</h2>
                            <p class="mt-1 text-sm leading-6 text-slate-300">Keep your account details in one convenient place.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-400/15 text-teal-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-semibold">Designed with care</h2>
                            <p class="mt-1 text-sm leading-6 text-slate-300">A simple interface for your digital healthcare journey.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between gap-4 text-xs text-slate-400">
                <span>© {{ date('Y') }} Sheba Doc</span>
                <span>Care • Technology • Trust</span>
            </div>
        </section>

        <!-- Right: Registration Form -->
        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10 lg:px-12">

            <div class="w-full max-w-md">

                <!-- Mobile logo -->
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-700 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold tracking-tight text-slate-900">Sheba Doc</div>
                        <div class="text-xs tracking-widest text-teal-700">SMARTER HEALTHCARE</div>
                    </div>
                </a>

                <div class="mb-7">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 ring-1 ring-teal-100">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v6M16 11h6" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Create account
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Join Sheba Doc and get started with your digital healthcare account.
                    </p>
                </div>

                <!-- Validation errors -->
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-semibold">Please check the following information:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <x-input-label for="name" value="Full name" class="mb-2 !text-sm !font-semibold !text-slate-700"/>

                        <x-text-input
                            id="name"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Enter your full name"
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2"/>
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" value="Email address" class="mb-2 !text-sm !font-semibold !text-slate-700"/>

                        <x-text-input
                            id="email"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autocomplete="username"
                            placeholder="you@example.com"
                        />

                        <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                    </div>

                    <!-- Password -->
                    <div x-data="{ showPassword: false }">
                        <x-input-label for="password" value="Password" class="mb-2 !text-sm !font-semibold !text-slate-700"/>

                        <div class="relative">
                            <x-text-input
                                id="password"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-4 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create a strong password"
                            />

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-teal-700 hover:text-teal-900"
                                x-text="showPassword ? 'Hide' : 'Show'"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            ></button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2"/>
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ showPassword: false }">
                        <x-input-label for="password_confirmation" value="Confirm password" class="mb-2 !text-sm !font-semibold !text-slate-700"/>

                        <div class="relative">
                            <x-text-input
                                id="password_confirmation"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-4 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Enter your password again"
                            />

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-teal-700 hover:text-teal-900"
                                x-text="showPassword ? 'Hide' : 'Show'"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            ></button>
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
                    </div>

                    <!-- Create account -->
                    <button
                        type="submit"
                        class="group mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition duration-200 hover:-translate-y-0.5 hover:bg-teal-800 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-teal-600/20 active:translate-y-0"
                    >
                        Create my account

                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <!-- Login link -->
                <p class="mt-6 text-center text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-bold text-teal-700 transition hover:text-teal-900 hover:underline">
                        Sign in
                    </a>
                </p>

                <div class="mt-7 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <svg class="h-4 w-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Your information is handled through secure account authentication.
                </div>

                <p class="mt-7 text-center text-xs text-slate-400 lg:hidden">
                    © {{ date('Y') }} Sheba Doc · Care • Technology • Trust
                </p>
            </div>
        </section>
    </main>
</x-guest-layout>
