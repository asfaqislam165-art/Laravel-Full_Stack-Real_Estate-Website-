<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="font-serif font-bold text-2xl text-[#173F35]">Set New Password</h2>
        <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">LuxeEstate Living Security</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="w-full border-gray-300 rounded-md shadow-sm focus:border-[#173F35] focus:ring-[#173F35] text-sm py-2.5 px-3">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">New Password</label>
            <input type="password" id="password" name="password" required autocomplete="new-password" class="w-full border-gray-300 rounded-md shadow-sm focus:border-[#173F35] focus:ring-[#173F35] text-sm py-2.5 px-3">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="w-full border-gray-300 rounded-md shadow-sm focus:border-[#173F35] focus:ring-[#173F35] text-sm py-2.5 px-3">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 text-xs" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full bg-[#173F35] text-[#C5A46D] font-semibold py-3 rounded-md hover:bg-[#102b24] transition uppercase tracking-wider text-xs shadow-sm">
                {{ __('Reset Password') }}
            </button>
        </div>
    </form>
</x-guest-layout>