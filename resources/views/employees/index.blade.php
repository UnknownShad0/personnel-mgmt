<x-app-layout :header="'Personnel'">
<div class="py-6 space-y-5">

    {{-- ── Page header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Personnel Records</h2>
            <p class="text-sm mt-0.5" style="color: #6B7280;">{{ $employees->total() }} total record(s)</p>
        </div>
        <a href="{{ route('employees.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 text-white
                  text-sm font-semibold rounded-xl shadow-sm transition-opacity hover:opacity-90 self-start sm:self-auto"
           style="background-color: #1A2B4A;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Personnel
        </a>
    </div>

    {{-- ── Filters ── --}}
    <form method="GET" action="{{ route('employees.index') }}"
          class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2 space-y-1">
                <label class="block text-xs font-medium text-gray-600">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Name, serial number, or rank…"
                           class="w-full pl-9 pr-3.5 py-2 rounded-lg border border-gray-300 bg-white text-sm
                                  focus:outline-none focus:ring-2 focus:border-transparent"
                           style="--tw-ring-color: #1A2B4A;">
                </div>
            </div>
            <div class="space-y-1">
                <label class="block text-xs font-medium text-gray-600">Unit</label>
                <select name="unit"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white text-sm
                               focus:outline-none focus:ring-2 focus:border-transparent appearance-none
                               bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/%3E%3C/svg%3E')]
                               bg-no-repeat bg-[right_0.5rem_center] bg-[length:1.25em_1.25em] pr-8">
                    <option value="">All Units</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit }}" @selected(($filters['unit'] ?? '') === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-xs font-medium text-gray-600">Status</label>
                <select name="status"
                        class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white text-sm
                               focus:outline-none focus:ring-2 focus:border-transparent appearance-none
                               bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/%3E%3C/svg%3E')]
                               bg-no-repeat bg-[right_0.5rem_center] bg-[length:1.25em_1.25em] pr-8">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2 mt-3">
            <button type="submit"
                    class="px-4 py-2 text-white text-sm font-medium rounded-lg transition-opacity hover:opacity-90"
                    style="background-color: #1A2B4A;">
                Apply Filters
            </button>
            <a href="{{ route('employees.index') }}"
               class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-lg
                      border border-gray-300 transition-colors">
                Reset
            </a>
        </div>
    </form>

    {{-- ── Desktop table ── --}}
    <div class="hidden md:block bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wide" style="color: #6B7280;">
                        <th class="px-5 py-3.5 text-left">Serial No.</th>
                        <th class="px-5 py-3.5 text-left">Rank &amp; Name</th>
                        <th class="px-5 py-3.5 text-left">Unit</th>
                        <th class="px-5 py-3.5 text-left">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($employees as $employee)
                        @php
                            $badgeMap = [
                                'Active'     => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'AWOL'       => 'bg-red-50 text-red-700 ring-red-200',
                                'Retired'    => 'bg-gray-100 text-gray-600 ring-gray-200',
                                'Discharged' => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
                                'KIA'        => 'bg-slate-100 text-slate-600 ring-slate-200',
                            ];
                            $badge = $badgeMap[$employee->status] ?? 'bg-gray-100 text-gray-600 ring-gray-200';
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500">
                                {{ $employee->serial_number }}
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('employees.show', $employee) }}"
                                   class="font-semibold hover:underline"
                                   style="color: #1A2B4A;">
                                    {{ $employee->rank }} {{ $employee->last_name }}, {{ $employee->first_name }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $employee->unit }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 {{ $badge }}">
                                    {{ $employee->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('employees.edit', $employee) }}"
                                       class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200
                                              rounded-lg transition-colors">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                                          onsubmit="return confirm('Delete record for {{ addslashes($employee->rank . ' ' . $employee->last_name) }}? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100
                                                       rounded-lg transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-2a4 4 0 10-4-4"/>
                                    </svg>
                                    <p class="text-sm">No personnel records found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

    {{-- ── Mobile card list ── --}}
    <div class="md:hidden space-y-3">
        @forelse ($employees as $employee)
            @php
                $badgeMap = [
                    'Active'     => 'bg-emerald-50 text-emerald-700',
                    'AWOL'       => 'bg-red-50 text-red-700',
                    'Retired'    => 'bg-gray-100 text-gray-600',
                    'Discharged' => 'bg-yellow-50 text-yellow-700',
                    'KIA'        => 'bg-slate-100 text-slate-600',
                ];
                $badge = $badgeMap[$employee->status] ?? 'bg-gray-100 text-gray-600';
            @endphp
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="min-w-0">
                        <a href="{{ route('employees.show', $employee) }}"
                           class="font-semibold hover:underline leading-snug block"
                           style="color: #1A2B4A;">
                            {{ $employee->rank }} {{ $employee->last_name }}, {{ $employee->first_name }}
                        </a>
                        <p class="text-xs font-mono mt-0.5" style="color: #6B7280;">{{ $employee->serial_number }}</p>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                        {{ $employee->status }}
                    </span>
                </div>
                <div class="text-sm text-gray-600 mb-4">
                    <span class="text-xs block" style="color: #6B7280;">Unit</span>
                    {{ $employee->unit }}
                </div>
                <div class="flex gap-2 pt-3 border-t border-gray-100">
                    <a href="{{ route('employees.edit', $employee) }}"
                       class="flex-1 text-center py-2 text-xs font-medium text-gray-700 bg-gray-100
                              hover:bg-gray-200 rounded-lg transition-colors">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="flex-1"
                          onsubmit="return confirm('Delete record for {{ addslashes($employee->rank . ' ' . $employee->last_name) }}? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2 text-xs font-medium text-red-700 bg-red-50
                                       hover:bg-red-100 rounded-lg transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm px-5 py-16 text-center">
                <p class="text-sm text-gray-400">No personnel records found.</p>
            </div>
        @endforelse

        @if ($employees->hasPages())
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm px-5 py-3.5">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

</div>
</x-app-layout>
