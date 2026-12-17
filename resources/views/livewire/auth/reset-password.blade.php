<div>
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reset your password</h1>
        <p class="mt-1.5 text-sm text-slate-500">
            {{ $token !== '' ? 'Choose a new password for your account.' : 'Enter the 4-digit verification code sent to your phone and set a new password.' }}
        </p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs font-medium text-blue-700">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="resetPassword" class="mt-7 space-y-5">
        <div>
            <x-phone-input
                id="phone"
                label="Phone number"
                phone-model="phone"
                country-model="countryCode"
            />
        </div>

        @if ($token === '')
            <div
                x-data="{
                    focusNext(index, event) {
                        const val = event.target.value.replace(/\D/g, '').slice(0, 1);
                        event.target.value = val;
                        if (val && index < 4) {
                            this.$refs['otp' + (index + 1)].focus();
                        }
                    },
                    focusPrev(index, event) {
                        if (event.key === 'Backspace' && !event.target.value && index > 1) {
                            this.$refs['otp' + (index - 1)].focus();
                        }
                    },
                    handlePaste(event) {
                        const digits = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 4);
                        if (!digits) return;
                        event.preventDefault();
                        for (let i = 1; i <= 4; i++) {
                            const char = digits[i - 1] || '';
                            $wire.set('otp' + i, char);
                            if (this.$refs['otp' + i]) this.$refs['otp' + i].value = char;
                        }
                        const target = Math.min(digits.length, 4) || 1;
                        this.$refs['otp' + target].focus();
                    }
                }"
            >
                <label class="block text-xs font-medium text-slate-700">4-Digit Verification Code</label>
                <div class="mt-1.5 grid grid-cols-4 gap-3" @paste="handlePaste($event)">
                    @foreach ([1, 2, 3, 4] as $digitIndex)
                        <input
                            x-ref="otp{{ $digitIndex }}"
                            type="text"
                            inputmode="numeric"
                            maxlength="1"
                            wire:model="otp{{ $digitIndex }}"
                            @input="focusNext({{ $digitIndex }}, $event)"
                            @keydown="focusPrev({{ $digitIndex }}, $event)"
                            class="h-12 w-full rounded-lg border border-slate-200 bg-white text-center text-lg font-bold text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                        />
                    @endforeach
                </div>
                @error('otp1')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div>
            <label for="password" class="block text-xs font-medium text-slate-700">New Password</label>
            <input
                id="password"
                type="password"
                wire:model="password"
                required
                autocomplete="new-password"
                placeholder="••••••••"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            />
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-medium text-slate-700">Confirm New Password</label>
            <input
                id="password_confirmation"
                type="password"
                wire:model="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="••••••••"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            />
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="resetPassword">Reset Password</span>
            <span wire:loading wire:target="resetPassword">Updating password...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-slate-500">
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-blue-600 hover:text-blue-700">
            Back to Sign in
        </a>
    </p>
</div>
