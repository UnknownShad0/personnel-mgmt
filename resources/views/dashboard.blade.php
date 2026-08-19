<x-app-layout :header="'Dashboard'">
<div class="py-6 space-y-6">

    {{-- ── Stat cards ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(26,43,74,0.08);">
                <svg class="w-6 h-6" style="color: #1A2B4A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-2a4 4 0 10-4-4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide" style="color: #6B7280;">Total Personnel</p>
                <p class="mt-0.5 text-3xl font-bold text-gray-900">{{ $totalPersonnel }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide" style="color: #6B7280;">Active</p>
                <p class="mt-0.5 text-3xl font-bold text-emerald-600">{{ $activePersonnel }}</p>
            </div>
        </div>
    </div>

    {{-- ── Two-column tables ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Personnel per unit --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Personnel per Unit</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold uppercase tracking-wide" style="color: #6B7280;">
                            <th class="px-5 py-3 text-left">Unit</th>
                            <th class="px-5 py-3 text-right">Count</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($perUnit as $row)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3 text-gray-700">{{ $row->unit }}</td>
                                <td class="px-5 py-3 text-right">
                                    <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5
                                                rounded-full text-xs font-semibold"
                                          style="background-color: rgba(26,43,74,0.08); color: #1A2B4A;">
                                        {{ $row->total }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-5 py-8 text-center text-sm text-gray-400">No data yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Status breakdown --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-sm font-semibold text-gray-900">Status Breakdown</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-semibold uppercase tracking-wide" style="color: #6B7280;">
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Count</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($statusBreakdown as $row)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3">
                                    @php
                                        $badgeMap = [
                                            'Active'     => 'bg-emerald-50 text-emerald-700',
                                            'AWOL'       => 'bg-red-50 text-red-700',
                                            'Retired'    => 'bg-gray-100 text-gray-600',
                                            'Discharged' => 'bg-yellow-50 text-yellow-700',
                                            'KIA'        => 'bg-slate-100 text-slate-600',
                                        ];
                                        $cls = $badgeMap[$row->status] ?? 'bg-gray-100 text-gray-600';
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $cls }}">
                                        {{ $row->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-gray-800">{{ $row->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-5 py-8 text-center text-sm text-gray-400">No data yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Unit breakdown matrix ── --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Unit Breakdown Report</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-xs font-semibold uppercase tracking-wide" style="color: #6B7280;">
                        <th class="px-5 py-3 text-left">Unit</th>
                        <th class="px-5 py-3 text-right">Active</th>
                        <th class="px-5 py-3 text-right">AWOL</th>
                        <th class="px-5 py-3 text-right">Retired</th>
                        <th class="px-5 py-3 text-right">Discharged</th>
                        <th class="px-5 py-3 text-right">KIA</th>
                        <th class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($unitStatusMatrix as $unit => $rows)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $unit }}</td>
                            <td class="px-5 py-3 text-right text-emerald-600 font-medium">
                                {{ $rows->firstWhere('status', 'Active')->total ?? 0 }}
                            </td>
                            <td class="px-5 py-3 text-right text-red-600 font-medium">
                                {{ $rows->firstWhere('status', 'AWOL')->total ?? 0 }}
                            </td>
                            <td class="px-5 py-3 text-right font-medium" style="color: #6B7280;">
                                {{ $rows->firstWhere('status', 'Retired')->total ?? 0 }}
                            </td>
                            <td class="px-5 py-3 text-right text-yellow-600 font-medium">
                                {{ $rows->firstWhere('status', 'Discharged')->total ?? 0 }}
                            </td>
                            <td class="px-5 py-3 text-right text-slate-500 font-medium">
                                {{ $rows->firstWhere('status', 'KIA')->total ?? 0 }}
                            </td>
                            <td class="px-5 py-3 text-right font-bold text-gray-900">{{ $rows->sum('total') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-sm text-gray-400">No data yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- CTA --}}
    <div>
        <a href="{{ route('employees.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 text-white text-sm font-semibold
                  rounded-xl shadow-sm transition-opacity hover:opacity-90"
           style="background-color: #1A2B4A;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-2a4 4 0 10-4-4"/>
            </svg>
            Manage Personnel
        </a>
    </div>

</div>
</x-app-layout>
