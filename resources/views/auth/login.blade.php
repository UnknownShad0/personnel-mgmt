<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Personnel Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col" style="background-color: #1A2B4A;">

    <div class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-sm space-y-7">

            {{-- Brand --}}
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl mb-4 bg-white/10">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Signal Regiment</h1>
                <p class="mt-1 text-sm" style="color: #6B7280;">Personnel Management System</p>
            </div>

            {{-- Card --}}
            <div class="bg-white rounded-2xl shadow-lg p-8">

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <ul class="text-sm text-red-700 space-y-0.5 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                        <input id="email" type="email" name="email"
                               value="{{ old('email') }}"
                               required autofocus autocomplete="email"
                               placeholder="you@example.com"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm text-gray-900
                                      placeholder-gray-400 shadow-sm transition
                                      focus:outline-none focus:ring-2 focus:border-transparent
                                      @error('email') border-red-400 bg-red-50 @enderror"
                               style="@error('email') @else focus:ring-color: #1A2B4A; @enderror">
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" type="password" name="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm text-gray-900
                                      placeholder-gray-400 shadow-sm transition
                                      focus:outline-none focus:ring-2 focus:border-transparent
                                      @error('password') border-red-400 bg-red-50 @enderror">
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember"
                                   class="w-4 h-4 rounded border-gray-300 cursor-pointer">
                            <span class="text-sm text-gray-600">Remember me</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full py-2.5 px-4 text-white text-sm font-semibold rounded-xl shadow-sm
                                   transition-opacity hover:opacity-90 active:opacity-80
                                   focus:outline-none focus:ring-2 focus:ring-offset-2"
                            style="background-color: #1A2B4A;">
                        Sign in
                    </button>
                </form>
            </div>

            <p class="text-center text-xs" style="color: #6B7280;">
                Philippine Army &mdash; Signal Regiment
            </p>
        </div>
    </div>
</body>
</html>
