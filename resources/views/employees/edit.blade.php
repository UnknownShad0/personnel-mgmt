<x-app-layout :header="'Edit Personnel'">
<div class="py-6">
    <div class="max-w-3xl space-y-5">

        {{-- Page header --}}
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('employees.show', $employee) }}"
                   class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2 class="text-xl font-bold text-gray-900">Edit Personnel Record</h2>
            </div>
            <p class="text-sm text-gray-500 ml-8">
                Updating record for
                <span class="font-medium text-gray-700">{{ $employee->rank }} {{ $employee->last_name }}, {{ $employee->first_name }}</span>.
            </p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('employees.update', $employee) }}"
              class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
            @csrf
            @method('PUT')
            @include('employees._form', ['employee' => $employee])

            <div class="flex flex-wrap gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 text-white text-sm font-semibold
                               rounded-xl shadow-sm transition-opacity hover:opacity-90"
                        style="background-color: #1A2B4A;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Record
                </button>
                <a href="{{ route('employees.show', $employee) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-gray-50
                          text-gray-600 text-sm font-medium rounded-xl border border-gray-300 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
