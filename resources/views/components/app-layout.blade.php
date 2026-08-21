<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Personnel Management System' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-gray-900 antialiased">
<div class="min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- ── Sidebar overlay (mobile) ── --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        x-cloak
        class="fixed inset-0 z-20 bg-gray-900/60 backdrop-blur-sm lg:hidden">
    </div>

    {{-- ── Sidebar ── --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col
               transition-transform duration-200 ease-in-out
               lg:translate-x-0"
        style="background-color: #1A2B4A;">

        {{-- Branding --}}
        <div class="h-16 flex items-center gap-3 px-5 shrink-0" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
            <div class="w-8 h-8 rounded flex items-center justify-center shrink-0 bg-white/10">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold leading-tight text-white truncate">Signal Regiment</p>
                <p class="text-[10px] leading-tight truncate" style="color: #6B7280;">Philippine Army</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            <p class="px-3 pt-1 pb-2 text-[10px] font-semibold uppercase tracking-widest" style="color: #6B7280;">Navigation</p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                      {{ request()->routeIs('dashboard')
                            ? 'bg-white/20 text-white'
                            : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('employees.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                      {{ request()->routeIs('employees.*')
                            ? 'bg-white/20 text-white'
                            : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-2a4 4 0 10-4-4"/>
                </svg>
                Personnel
            </a>
        </nav>

        {{-- User info at bottom --}}
        @auth
        <div class="px-3 py-4 shrink-0" style="border-top: 1px solid rgba(255,255,255,0.08);">
            <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-white/5">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 bg-white/20 text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] truncate" style="color: #6B7280;">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
        @endauth
    </aside>

    {{-- ── Main area ── --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">

        {{-- ── Topbar ── --}}
        <header class="sticky top-0 z-10 h-16 bg-white border-b border-gray-200 flex items-center gap-4 px-4 sm:px-6">
            {{-- Mobile menu toggle --}}
            <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden -ml-1 p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page title --}}
            <div class="flex-1 min-w-0">
                <h1 class="text-base font-semibold truncate" style="color: #1A2B4A;">{{ $header ?? 'Personnel Management System' }}</h1>
            </div>

            {{-- Right actions --}}
            @auth
            <div class="flex items-center gap-3">
                <span class="hidden sm:block text-sm" style="color: #6B7280;">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium
                                   text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="hidden sm:inline">Log out</span>
                    </button>
                </form>
            </div>
            @endauth
        </header>

        {{-- ── Flash messages ── --}}
        @if (session('success') || session('error'))
        <div class="px-4 sm:px-6 pt-4 space-y-2">
            @if (session('success'))
                <div class="flex items-start gap-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
        @endif

        {{-- ── Page content ── --}}
        <main class="flex-1 px-4 sm:px-6 pb-10">
            {{ $slot }}
        </main>
    </div>
</div>

<script defer src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.14.1/cdn.min.js"></script>

{{-- ── AI Chat Widget ── --}}
@auth
<div
    x-data="{
        open: false,
        message: '',
        messages: [],
        loading: false,

        defaultMessage: { role: 'assistant', text: 'Hello! I\'m your Signal Regiment assistant. Ask me about personnel data, statuses, ranks, or how to use this system.' },

        init() {
            const saved = localStorage.getItem('chat_messages');
            this.messages = saved ? JSON.parse(saved) : [this.defaultMessage];
            this.$nextTick(() => this.scrollToBottom());
        },

        save() {
            // Keep only the last 50 messages to avoid bloating localStorage
            if (this.messages.length > 50) {
                this.messages = [this.defaultMessage, ...this.messages.slice(-49)];
            }
            localStorage.setItem('chat_messages', JSON.stringify(this.messages));
        },

        clearHistory() {
            this.messages = [this.defaultMessage];
            localStorage.removeItem('chat_messages');
        },

        async send() {
            const text = this.message.trim();
            if (!text || this.loading) return;

            this.messages.push({ role: 'user', text });
            this.message = '';
            this.loading = true;
            this.save();

            await this.$nextTick();
            this.scrollToBottom();

            try {
                const res = await fetch('{{ route('chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message: text }),
                });

                const data = await res.json();
                this.messages.push({ role: 'assistant', text: data.reply ?? 'Sorry, something went wrong.' });
            } catch (e) {
                this.messages.push({ role: 'assistant', text: 'Unable to reach the assistant. Please try again.' });
            }

            this.loading = false;
            this.save();
            await this.$nextTick();
            this.scrollToBottom();
        },

        scrollToBottom() {
            const el = this.$refs.messages;
            if (el) el.scrollTop = el.scrollHeight;
        }
    }"
    class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">

    {{-- Chat window --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        x-cloak
        class="w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden"
        style="height: 480px;">

        {{-- Header --}}
        <div class="flex items-center gap-3 px-4 py-3 shrink-0" style="background-color: #1A2B4A;">
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3-3-3z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white">Regiment Assistant</p>
                <p class="text-[10px]" style="color: rgba(255,255,255,0.55);">Powered by Groq · Llama 3</p>
            </div>
            <button @click="clearHistory()" title="Clear chat history" class="text-white/60 hover:text-white transition-colors p-1 rounded">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
            <button @click="open = false" class="text-white/60 hover:text-white transition-colors p-1 rounded">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Messages --}}
        <div x-ref="messages" class="flex-1 overflow-y-auto px-4 py-3 space-y-3 text-sm">
            <template x-for="(msg, i) in messages" :key="i">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        :class="msg.role === 'user'
                            ? 'bg-[#1A2B4A] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 max-w-[80%]'
                            : 'bg-gray-100 text-gray-800 rounded-2xl rounded-tl-sm px-3.5 py-2.5 max-w-[80%]'"
                        x-text="msg.text">
                    </div>
                </div>
            </template>

            {{-- Loading indicator --}}
            <div x-show="loading" class="flex justify-start">
                <div class="bg-gray-100 text-gray-500 rounded-2xl rounded-tl-sm px-3.5 py-2.5">
                    <span class="inline-flex gap-1 items-center">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </span>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="px-3 py-3 border-t border-gray-100 shrink-0">
            <form @submit.prevent="send()" class="flex items-center gap-2">
                <input
                    x-model="message"
                    type="text"
                    placeholder="Ask anything..."
                    :disabled="loading"
                    @keydown.enter.prevent="send()"
                    class="flex-1 text-sm bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2
                           focus:outline-none focus:ring-2 focus:border-transparent disabled:opacity-50"
                    style="--tw-ring-color: #1A2B4A;"
                />
                <button
                    type="submit"
                    :disabled="loading || !message.trim()"
                    class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                           text-white transition-opacity disabled:opacity-40"
                    style="background-color: #1A2B4A;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Toggle button --}}
    <button
        @click="open = !open"
        class="w-14 h-14 rounded-full shadow-lg flex items-center justify-center
               text-white transition-transform hover:scale-105 active:scale-95"
        style="background-color: #1A2B4A;"
        :title="open ? 'Close assistant' : 'Open assistant'">
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3-3-3z"/>
        </svg>
        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
@endauth

</body>
</html>
