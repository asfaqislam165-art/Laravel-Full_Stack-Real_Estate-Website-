<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="font-serif font-bold text-2xl text-[#173F35]">Forgot Password</h2>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Recover Your LuxeEstate Account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-xs text-green-600 text-center" :status="session('status')" />

    <div class="mb-4 text-xs text-gray-600 leading-relaxed">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full border-gray-300 rounded-md shadow-sm focus:border-[#173F35] focus:ring-[#173F35] text-sm py-2.5 px-3">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-xs" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-[#173F35] text-[#C5A46D] font-semibold py-3 rounded-md hover:bg-[#102b24] transition uppercase tracking-wider text-xs shadow-sm">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>

        <!-- Back to Login Link -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4">
            <p class="text-xs text-gray-600">
                Remembered your password? 
                <a href="{{ route('login') }}" class="text-[#173F35] font-bold hover:underline">Sign In here</a>
            </p>
        </div>
    </form>
</x-guest-layout>