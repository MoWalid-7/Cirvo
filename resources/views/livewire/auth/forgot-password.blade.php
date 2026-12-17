<div>
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reset your password</h1>
        <p class="mt-1.5 text-sm text-slate-500">Enter your phone number and we'll send a 4-digit verification code to reset your password.</p>
    </div>

    <form wire:submit="sendResetCode" class="mt-7 space-y-5">
        <div>
            <x-phone-input
                id="phone"
                label="Phone number"
                phone-model="phone"
                country-model="countryCode"
                :autofocus="true"
            />
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="sendResetCode">Send reset code</span>
            <span wire:loading wire:target="sendResetCode">Sending code...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-slate-500">
        Remembered your password?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-blue-600 hover:text-blue-700">
            Back to Sign in
        </a>
    </p>
</div>
