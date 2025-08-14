<x-guest-layout>
    <div class="w-full max-w-md p-6 space-y-6 bg-white rounded-xl shadow-md">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900">Verifikasi Kode OTP</h2>
            <x-auth-session-status class="mt-2 text-sm" :status="session('status')" />
            <p class="mt-2 text-sm text-gray-600">
                Kami telah mengirimkan kode OTP ke email <strong>{{ $email ?? 'Anda' }}</strong>.
            </p>
        </div>

        <form method="POST" action="{{ route('password.verify.otp') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">

            <div>
                <x-input-label for="otp" value="Kode OTP" />
                <x-text-input id="otp" class="block w-full mt-1" type="text" name="otp" required autofocus inputmode="numeric" />
                <x-input-error :messages="$errors->get('otp')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>{{ __('Verifikasi') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>