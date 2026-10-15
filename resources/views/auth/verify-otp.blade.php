<x-guest-layout>
    <div class="w-full max-w-md p-8 space-y-6 bg-white shadow-xl rounded-2xl border border-gray-100">
        {{-- Header / Logo --}}
        <div class="text-center">
            <img src="{{ $logoUrl }}" 
                 alt="Logo PT" 
                 class="w-20 h-20 mx-auto mb-3 rounded-full object-cover ring-4 ring-indigo-500/10 ring-offset-2" 
                 onerror="this.onerror=null;this.src='https://placehold.co/80x80/e0e0e0/333?text=Logo';">

            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Verifikasi Kode OTP
            </h1>
            <p class="mt-1 text-xs text-gray-500">
                {{ $companyName }}
            </p>
        </div>

        <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 p-4 text-xs text-indigo-800 flex items-start gap-3">
            <div class="flex-shrink-0 mt-0.5 p-1 bg-indigo-600 text-white rounded-md">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <p class="leading-relaxed">
                Kami telah mengirimkan 6 digit kode OTP ke email <strong class="text-indigo-950">{{ $email ?? 'Anda' }}</strong>. Masukkan kode tersebut di bawah ini untuk melanjutkan.
            </p>
        </div>

        @if (session('status'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2.5">
                <svg class="w-4 h-4 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.verify.otp') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">

            <div>
                <label for="otp" class="block text-xs font-medium text-gray-700 mb-1.5">Kode OTP (6 Digit)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                    </div>
                    <x-text-input 
                        id="otp" 
                        class="block w-full pl-10 text-center tracking-widest font-mono text-lg font-bold" 
                        type="text" 
                        name="otp" 
                        maxlength="6"
                        required 
                        autofocus 
                        placeholder="••••••"
                        inputmode="numeric" />
                </div>
                <x-input-error :messages="$errors->get('otp')" class="mt-2 text-xs" />
            </div>

            <div>
                <x-primary-button class="flex w-full justify-center items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 ease-in-out transform hover:scale-[1.01] cursor-pointer">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ __('Verifikasi Kode') }}
                </x-primary-button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Halaman Login</span>
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>