<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-10 animate-slide-up">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                    &larr; Back to Admin Dashboard
                </a>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Physician Management & Directory
                </h1>
                <p class="text-xs text-slate-500">
                    Onboard, update, and manage doctor accounts across all 9 hospital specialties
                </p>
            </div>

            <a href="{{ route('admin.doctors.create') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-teal-700 hover:bg-teal-800 px-4 py-2.5 text-xs font-bold text-white transition shadow-sm">
                + Onboard New Doctor
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4 text-sm font-semibold text-teal-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Search & Specialty Filter Bar --}}
        <form method="GET" action="{{ route('admin.doctors.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search doctor name, qualification, or phone..."
                   class="flex-1 rounded-xl border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">

            <select name="specialty" class="rounded-xl border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-800 focus:border-teal-600 focus:ring-teal-600">
                <option value="">All Departments</option>
                @foreach ($specialties as $spec)
                    <option value="{{ $spec }}" @selected(request('specialty') === $spec)>{{ $spec }}</option>
                @endforeach
            </select>

            <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition">
                Filter
            </button>
            <a href="{{ route('admin.doctors.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 transition text-center">
                Reset
            </a>
        </form>

        {{-- Doctor Table --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="p-4">Physician</th>
                            <th class="p-4">Specialty & Qualification</th>
                            <th class="p-4">Consultation Fee</th>
                            <th class="p-4">Experience</th>
                            <th class="p-4">Login Account</th>
                            <th class="p-4">Availability</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($doctors as $doc)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 font-bold text-slate-900">
                                    {{ $doc->name }}
                                </td>
                                <td class="p-4">
                                    <span class="rounded bg-teal-50 px-2 py-0.5 font-bold text-teal-800 text-[10px]">
                                        {{ $doc->specialty }}
                                    </span>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $doc->qualification }}</p>
                                </td>
                                <td class="p-4 font-bold text-slate-900">
                                    ৳{{ number_format($doc->consultation_fee, 0) }}
                                </td>
                                <td class="p-4">
                                    {{ $doc->experience_years }} years
                                </td>
                                <td class="p-4">
                                    {{ $doc->user ? $doc->user->email : 'Not Linked' }}
                                </td>
                                <td class="p-4">
                                    <form action="{{ route('admin.doctors.toggle', $doc->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-full px-2.5 py-0.5 text-[10px] font-bold border transition {{ $doc->is_available ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' }}">
                                            {{ $doc->is_available ? '● Available' : '○ Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-4 text-right space-x-2">
                                    <a href="{{ route('admin.doctors.edit', $doc->id) }}"
                                       class="font-semibold text-teal-700 hover:text-teal-900">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.doctors.destroy', $doc->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Permanently remove this doctor profile?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-rose-600 hover:text-rose-800 ml-1">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-400">
                                    No doctors found matching the query.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $doctors->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
