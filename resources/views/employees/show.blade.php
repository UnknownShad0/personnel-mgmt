<x-app-layout :header="'Personnel Record'">
<div class="py-6">
    <div class="max-w-3xl space-y-5">

        {{-- ── Header card ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl font-bold text-white shrink-0"
                         style="background-color: #1A2B4A;">
                        {{ strtoupper(substr($employee->last_name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 leading-tight">
                            {{ $employee->rank }} {{ $employee->last_name }}, {{ $employee->first_name }}
                            @if ($employee->middle_name)
                                {{ $employee->middle_name }}
                            @endif
                        </h2>
                        <p class="text-sm mt-0.5" style="color: #6B7280;">{{ $employee->unit }}</p>
                        <p class="text-xs font-mono mt-1" style="color: #6B7280;">SN: {{ $employee->serial_number }}</p>
                    </div>
                </div>
                <div class="sm:shrink-0">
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
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold ring-1 {{ $badge }}">
                        {{ $employee->status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ── Details ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-xs font-semibold uppercase tracking-widest mb-4" style="color: #6B7280;">Service Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Serial Number</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5 font-mono">{{ $employee->serial_number }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Rank</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $employee->rank }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Full Name</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">
                            {{ $employee->last_name }}, {{ $employee->first_name }}
                            @if ($employee->middle_name)
                                {{ $employee->middle_name }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Date of Birth</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">
                            {{ $employee->date_of_birth ? $employee->date_of_birth->format('F d, Y') : '—' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Unit</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $employee->unit }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 w-8 h-8 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Status</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $employee->status }}</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Actions ── --}}
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('employees.edit', $employee) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 text-white text-sm font-semibold
                      rounded-xl shadow-sm transition-opacity hover:opacity-90"
               style="background-color: #1A2B4A;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Record
            </a>
            <a href="{{ route('employees.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-gray-50
                      text-gray-600 text-sm font-medium rounded-xl border border-gray-300 shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Personnel
            </a>
        </div>
    </div>
</div>
</x-app-layout>
