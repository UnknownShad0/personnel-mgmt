@php $employee = $employee ?? null; @endphp

{{-- Section: Service Identity --}}
<div>
    <h3 class="text-xs font-semibold uppercase tracking-widest mb-4 text-secondary">Service Identity</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        {{-- Serial Number --}}
        <div class="space-y-1.5">
            <label for="serial_number" class="block text-sm font-medium text-gray-700">
                Serial Number <span class="text-red-500">*</span>
            </label>
            <input type="text" id="serial_number" name="serial_number"
                   value="{{ old('serial_number', $employee->serial_number ?? '') }}"
                   placeholder="e.g. 0-123456" required
                   class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                          placeholder-gray-400 shadow-sm transition
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                          {{ $errors->has('serial_number') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('serial_number')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Rank --}}
        <div class="space-y-1.5">
            <label for="rank" class="block text-sm font-medium text-gray-700">
                Rank <span class="text-red-500">*</span>
            </label>
            <select id="rank" name="rank" required
                    class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                           shadow-sm transition appearance-none
                           focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                           bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/%3E%3C/svg%3E')]
                           bg-no-repeat bg-[right_0.75rem_center] bg-[length:1.25em_1.25em] pr-10
                           {{ $errors->has('rank') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                <option value="" disabled @selected(old('rank', $employee->rank ?? '') === '')>Select rank…</option>
                <optgroup label="── Enlisted ──">
                    @foreach (['PVT', 'PFC', 'CPL', 'SGT', 'SSGT', 'TSGT', 'MSGT', 'FSGT'] as $r)
                        <option value="{{ $r }}" @selected(old('rank', $employee->rank ?? '') === $r)>
                            {{ $ranks[$r] }}
                        </option>
                    @endforeach
                </optgroup>
                <optgroup label="── Officers ──">
                    @foreach (['2LT', '1LT', 'CPT', 'MAJ', 'LTCOL', 'COL'] as $r)
                        <option value="{{ $r }}" @selected(old('rank', $employee->rank ?? '') === $r)>
                            {{ $ranks[$r] }}
                        </option>
                    @endforeach
                </optgroup>
            </select>
            @error('rank')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Status --}}
        <div class="space-y-1.5">
            <label for="status" class="block text-sm font-medium text-gray-700">
                Status <span class="text-red-500">*</span>
            </label>
            <select id="status" name="status" required
                    class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                           shadow-sm transition appearance-none
                           focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                           bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/%3E%3C/svg%3E')]
                           bg-no-repeat bg-[right_0.75rem_center] bg-[length:1.25em_1.25em] pr-10
                           {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected(old('status', $employee->status ?? 'Active') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
</div>

{{-- Section: Personal Information --}}
<div>
    <h3 class="text-xs font-semibold uppercase tracking-widest mb-4 text-secondary">Personal Information</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        {{-- First Name --}}
        <div class="space-y-1.5">
            <label for="first_name" class="block text-sm font-medium text-gray-700">
                First Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="first_name" name="first_name"
                   value="{{ old('first_name', $employee->first_name ?? '') }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                          placeholder-gray-400 shadow-sm transition
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                          {{ $errors->has('first_name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('first_name')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Middle Name --}}
        <div class="space-y-1.5">
            <label for="middle_name" class="block text-sm font-medium text-gray-700">
                Middle Name <span class="text-xs text-gray-400">(optional)</span>
            </label>
            <input type="text" id="middle_name" name="middle_name"
                   value="{{ old('middle_name', $employee->middle_name ?? '') }}"
                   class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                          placeholder-gray-400 shadow-sm transition
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                          {{ $errors->has('middle_name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('middle_name')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Last Name --}}
        <div class="space-y-1.5">
            <label for="last_name" class="block text-sm font-medium text-gray-700">
                Last Name <span class="text-red-500">*</span>
            </label>
            <input type="text" id="last_name" name="last_name"
                   value="{{ old('last_name', $employee->last_name ?? '') }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                          placeholder-gray-400 shadow-sm transition
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                          {{ $errors->has('last_name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('last_name')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Date of Birth --}}
        <div class="space-y-1.5">
            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">
                Date of Birth <span class="text-xs text-gray-400">(optional)</span>
            </label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                   value="{{ old('date_of_birth', isset($employee) && $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}"
                   class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                          shadow-sm transition
                          focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                          {{ $errors->has('date_of_birth') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('date_of_birth')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
</div>

{{-- Section: Assignment --}}
<div>
    <h3 class="text-xs font-semibold uppercase tracking-widest mb-4 text-secondary">Assignment</h3>
    <div class="grid grid-cols-1 gap-4">

        {{-- Unit --}}
        <div class="space-y-1.5">
            <label for="unit" class="block text-sm font-medium text-gray-700">
                Unit <span class="text-red-500">*</span>
            </label>
            <select id="unit" name="unit" required
                    class="w-full px-3.5 py-2.5 rounded-xl border bg-white text-sm text-gray-900
                           shadow-sm transition appearance-none
                           focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent
                           bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22%3E%3Cpath stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22M6 8l4 4 4-4%22/%3E%3C/svg%3E')]
                           bg-no-repeat bg-[right_0.75rem_center] bg-[length:1.25em_1.25em] pr-10
                           {{ $errors->has('unit') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                <option value="" disabled @selected(old('unit', $employee->unit ?? '') === '')>Select unit…</option>
                @foreach ($units as $u)
                    <option value="{{ $u }}" @selected(old('unit', $employee->unit ?? '') === $u)>{{ $u }}</option>
                @endforeach
            </select>
            @error('unit')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>
</div>
