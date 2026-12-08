<nav x-data="{ open: false, userMenu: false }"
     class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 shadow-sm backdrop-blur">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 items-center justify-between gap-4 py-3">

            {{-- Brand --}}
            <a href="{{ route('home') }}"
               class="flex shrink-0 items-center gap-3 group"
               aria-label="Sheba Doc Home">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-700 text-2xl font-bold text-white shadow-md transition-transform group-hover:scale-105">
                    S
                </div>

                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-slate-900">
                        Sheba <span class="text-teal-600">Doc</span>
                    </span>
                    <span class="hidden text-xs text-slate-500 sm:block">
                        Your Health, Our Priority
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-5 lg:flex">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-semibold transition hover:text-teal-700">
                    Home
                </a>

                <a href="{{ route('home') }}#services"
                   class="text-sm font-medium text-slate-600 transition hover:text-teal-700">
                    Services
                </a>

                <a href="{{ route('doctors.index') }}"
                   class="{{ request()->routeIs('doctors.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                    Doctors
                </a>

                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="{{ request()->routeIs('admin.dashboard') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-semibold transition hover:text-teal-700">
                            Admin Dashboard
                        </a>
                        <a href="{{ route('admin.doctors.index') }}"
                           class="{{ request()->routeIs('admin.doctors.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            Manage Doctors
                        </a>
                        <a href="{{ route('admin.appointments.index') }}"
                           class="{{ request()->routeIs('admin.appointments.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            All Appointments
                        </a>
                    @elseif (Auth::user()->isDoctor())
                        <a href="{{ route('doctor.dashboard') }}"
                           class="{{ request()->routeIs('doctor.dashboard') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-semibold transition hover:text-teal-700">
                            Doctor Dashboard
                        </a>
                        <a href="{{ route('doctor.appointments.index') }}"
                           class="{{ request()->routeIs('doctor.appointments.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            Consultation Queue
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="{{ request()->routeIs('dashboard') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-semibold transition hover:text-teal-700">
                            Dashboard
                        </a>

                        <a href="{{ route('ai.index') }}"
                           class="{{ request()->routeIs('ai.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            ✨ AI Triage
                        </a>

                        <a href="{{ route('patient-profile.show') }}"
                           class="{{ request()->routeIs('patient-profile.*') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            Patient Profile
                        </a>

                        <a href="{{ route('appointments.create') }}"
                           class="{{ request()->routeIs('appointments.create') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            Book Appointment
                        </a>

                        <a href="{{ route('appointments.index') }}"
                           class="{{ request()->routeIs('appointments.index') ? 'text-teal-700 font-bold' : 'text-slate-600' }} text-sm font-medium transition hover:text-teal-700">
                            My Appointments
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Guest Actions --}}
            @guest
                <div class="hidden items-center gap-3 md:flex">
                    <a href="{{ route('login') }}"
                       class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                        Log In
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700 shadow-sm">
                        Get Started
                    </a>
                </div>
            @endguest

            {{-- Authenticated User Dropdown --}}
            @auth
                <div class="relative hidden shrink-0 md:block"
                     @click.outside="userMenu = false">

                    <button type="button"
                            @click="userMenu = !userMenu"
                            :aria-expanded="userMenu.toString()"
                            class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-3 py-2 transition hover:border-teal-300 hover:bg-teal-50">

                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-800">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <span class="max-w-28 truncate text-sm font-semibold text-slate-800">
                            {{ Auth::user()->name }}
                        </span>

                        <svg class="h-4 w-4 text-slate-500 transition"
                             :class="{ 'rotate-180': userMenu }"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 20 20"
                             fill="currentColor"
                             aria-hidden="true">
                            <path fill-rule="evenodd"
                                  d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div x-cloak
                         x-show="userMenu"
                         x-transition
                         class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-xl">

                        <div class="border-b border-slate-100 bg-slate-50 px-5 py-4">
                            <div class="flex items-center justify-between">
                                <p class="truncate font-semibold text-slate-900">
                                    {{ Auth::user()->name }}
                                </p>
                                <span class="uppercase text-[9px] font-black px-2 py-0.5 rounded {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800' : (Auth::user()->isDoctor() ? 'bg-teal-100 text-teal-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ Auth::user()->role ?? 'patient' }}
                                </span>
                            </div>
                            <p class="mt-1 break-all text-xs text-slate-500">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="p-2">
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#128202;</span>
                                    Admin Dashboard
                                </a>
                                <a href="{{ route('admin.doctors.index') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#9877;</span>
                                    Manage Doctors
                                </a>
                                <a href="{{ route('admin.appointments.index') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#128221;</span>
                                    All Appointments
                                </a>
                            @elseif (Auth::user()->isDoctor())
                                <a href="{{ route('doctor.dashboard') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#129658;</span>
                                    Doctor Practice Portal
                                </a>
                                <a href="{{ route('doctor.appointments.index') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#128197;</span>
                                    Consultation Queue
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#128202;</span>
                                    Health Dashboard
                                </a>
                                <a href="{{ route('patient-profile.show') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#9786;</span>
                                    Patient Profile
                                </a>
                                <a href="{{ route('appointments.index') }}"
                                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                    <span aria-hidden="true">&#128197;</span>
                                    My Appointments
                                </a>
                            @endif

                            <div class="my-1 border-t border-slate-100"></div>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">
                                <span aria-hidden="true">&#9881;</span>
                                Account Settings
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">
                                    <span aria-hidden="true">&#10140;</span>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            {{-- Mobile Menu Button --}}
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Toggle navigation menu"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-3 text-slate-700 transition hover:bg-teal-50 lg:hidden">

                <svg x-show="!open"
                     xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     aria-hidden="true">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-cloak x-show="open"
                     xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     aria-hidden="true">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div x-cloak
         x-show="open"
         x-transition
         class="border-t border-slate-100 bg-white lg:hidden">

        <div class="space-y-1 px-4 py-4">
            <a href="{{ route('home') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800">
                Home
            </a>

            <a href="{{ route('home') }}#services"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800">
                Services
            </a>

            <a href="{{ route('doctors.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-teal-50 hover:text-teal-800">
                Doctors
            </a>

            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-50">
                        Admin Dashboard
                    </a>
                    <a href="{{ route('admin.doctors.index') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        Manage Doctors
                    </a>
                    <a href="{{ route('admin.appointments.index') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        All Appointments
                    </a>
                @elseif (Auth::user()->isDoctor())
                    <a href="{{ route('doctor.dashboard') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-50">
                        Doctor Practice Portal
                    </a>
                    <a href="{{ route('doctor.appointments.index') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        Consultation Queue
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-50">
                        Health Dashboard
                    </a>
                    <a href="{{ route('ai.index') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-50">
                        ✨ AI Triage
                    </a>
                    <a href="{{ route('patient-profile.show') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        Patient Profile
                    </a>
                    <a href="{{ route('appointments.create') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        Book Appointment
                    </a>
                    <a href="{{ route('appointments.index') }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                        My Appointments
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                   class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-teal-50">
                    Account Settings
                </a>

                <div class="mt-3 border-t border-slate-100 px-4 py-3">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                        <span class="uppercase text-[9px] font-black px-2 py-0.5 rounded {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800' : (Auth::user()->isDoctor() ? 'bg-teal-100 text-teal-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ Auth::user()->role ?? 'patient' }}
                        </span>
                    </div>
                    <p class="mt-1 break-all text-sm text-slate-500">{{ Auth::user()->email }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-xl bg-red-50 px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-100">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-teal-50">
                    Log In
                </a>

                <a href="{{ route('register') }}"
                   class="mt-2 block rounded-xl bg-teal-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-teal-700">
                    Get Started
                </a>
            @endguest
        </div>
    </div>
</nav>
