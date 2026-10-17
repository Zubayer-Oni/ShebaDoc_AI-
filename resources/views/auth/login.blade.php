
<x-guest-layout>
    <main class="min-h-screen grid lg:grid-cols-2 bg-white">

        <!-- Left: Branding Section -->
        <section class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-teal-950 to-teal-800 p-12 xl:p-16 text-white">

            <!-- Decorative background -->
            <div class="absolute -top-24 -right-20 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="absolute -top-10 -right-6 h-52 w-52 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-teal-400/10 blur-3xl"></div>

            <!-- Logo -->
            <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3 w-fit">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-400 text-slate-950 shadow-lg shadow-teal-950/30">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold tracking-tight">Sheba Doc</div>
                    <div class="text-xs tracking-widest text-teal-200">SMARTER HEALTHCARE</div>
                </div>
            </a>

            <!-- Main Message -->
            <div class="relative z-10 my-12 max-w-xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-teal-300/20 bg-white/10 px-4 py-2 text-sm text-teal-100">
                    <span class="h-2 w-2 rounded-full bg-teal-300"></span>
                    AI-Assisted Telemedicine
                </div>

                <h1 class="text-4xl font-extrabold leading-tight xl:text-5xl">
                    Your health deserves
                    <span class="text-teal-300">better care.</span>
                </h1>

                <p class="mt-6 max-w-md text-base leading-8 text-slate-300">
                    Access healthcare services through one simple platform.
                    Connect with doctors and take the next step toward better health.
                </p>

                <!-- Healthcare feature card -->
                <div class="mt-10 rounded-3xl border border-white/10 bg-white/[0.07] p-6 shadow-2xl backdrop-blur-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-400/15 text-teal-300">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-white">Healthcare, made simpler</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-300">
                                A convenient digital healthcare experience designed around your needs.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between gap-4 text-xs text-slate-400">
                <span>© {{ date('Y') }} Sheba Doc</span>
                <span>Care • Technology • Trust</span>
            </div>
        </section>

        <!-- Right: Login Section -->
        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10 lg:px-12">

            <div class="w-full max-w-md">

                <!-- Mobile logo -->
                <a href="{{ route('home') }}" class="mb-10 flex items-center justify-center gap-3 lg:hidden">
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

                <div class="mb-8">
                    <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 ring-1 ring-teal-100">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-linecap="round"/>
                            <path d="M12 14v3" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Welcome back
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Sign in to your Sheba Doc account and continue your healthcare journey.
                    </p>
                </div>

                <!-- Session status -->
                <x-auth-session-status class="mb-5" :status="session('status')" />

                <!-- Validation errors -->
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-semibold">We couldn't sign you in.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" value="Email address" class="mb-2 !text-sm !font-semibold !text-slate-700" />

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m4 7 8 6 8-6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="email"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                                type="email"
                                name="email"
                                :value="old('email')"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="you@example.com"
                            />
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div x-data="{ showPassword: false }">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <x-input-label for="password" value="Password" class="!text-sm !font-semibold !text-slate-700" />

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-semibold text-teal-700 transition hover:text-teal-900 hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke-linecap="round"/>
                                </svg>
                            </div>

                            <x-text-input
                                id="password"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3.5 pl-12 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:bg-white focus:ring-4 focus:ring-teal-600/10"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                            />

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-xs font-semibold text-teal-700 hover:text-teal-900"
                                x-text="showPassword ? 'Hide' : 'Show'"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            ></button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600"
                        >

                        <label for="remember_me" class="ml-2.5 text-sm text-slate-600">
                            Remember me
                        </label>
                    </div>

                    <!-- Login button -->
                    <button
                        type="submit"
                        class="group flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition duration-200 hover:-translate-y-0.5 hover:bg-teal-800 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-teal-600/20 active:translate-y-0"
                    >
                        Sign in to your account

                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </form>

                <!-- Register -->
                @if (Route::has('register'))
                    <p class="mt-7 text-center text-sm text-slate-500">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="font-bold text-teal-700 transition hover:text-teal-900 hover:underline">
                            Create an account
                        </a>
                    </p>
                @endif

                <div class="mt-8 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <svg class="h-4 w-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Your account is protected by secure authentication.
                </div>

                <p class="mt-8 text-center text-xs text-slate-400 lg:hidden">
                    © {{ date('Y') }} Sheba Doc · Care • Technology • Trust
                </p>
            </div>
        </section>
    </main>
</x-guest-layout>
