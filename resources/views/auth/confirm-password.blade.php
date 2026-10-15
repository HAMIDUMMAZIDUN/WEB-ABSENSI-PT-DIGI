<x-guest-layout>
    <div class="w-full max-w-md p-8 space-y-6 bg-white shadow-xl rounded-2xl border border-gray-100">
        {{-- Header / Logo --}}
        <div class="text-center">
            <img src="{{ $logoUrl }}" 
                 alt="Logo PT" 
                 class="w-20 h-20 mx-auto mb-3 rounded-full object-cover ring-4 ring-indigo-500/10 ring-offset-2" 
                 onerror="this.onerror=null;this.src='https://placehold.co/80x80/e0e0e0/333?text=Logo';">

            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Konfirmasi Kata Sandi
            </h1>
            <p class="mt-1 text-xs text-gray-500">
                {{ $companyName }}
            </p>
        </div>

        <div class="rounded-xl border border-amber-100 bg-amber-50/70 p-4 text-xs text-amber-800 flex items-start gap-3">
            <div class="flex-shrink-0 mt-0.5 p-1 bg-amber-600 text-white rounded-md">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <p class="leading-relaxed">
                Ini adalah area aman aplikasi. Harap konfirmasikan kata sandi Anda sebelum melanjutkan.
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-medium text-gray-700 mb-1.5">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <x-text-input id="password" class="block w-full pl-10 text-sm"
                                    type="password"
                                    name="password"
                                    required placeholder="Masukkan kata sandi Anda" autocomplete="current-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
            </div>

            <div>
                <x-primary-button class="flex w-full justify-center items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all duration-300 ease-in-out transform hover:scale-[1.01] cursor-pointer">
                    {{ __('Konfirmasi') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
