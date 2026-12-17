<div>
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sign in</h1>
        <p class="mt-1.5 text-sm text-slate-500">Enter your credentials to access your Cirvo workspace.</p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="authenticate" class="mt-7 space-y-5">
        <x-phone-input
            id="phone"
            label="Phone number"
            phone-model="phone"
            country-model="countryCode"
            :autofocus="true"
        />

        <div x-data="{ show: false }">
            <label for="password" class="block text-xs font-medium text-slate-700">Password</label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    :type="show ? 'text' : 'password'"
                    wire:model="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="block w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                />
                <button
                    type="button"
                    @click="show = !show"
                    aria-label="Toggle password visibility"
                    :aria-pressed="show"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                >
                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-show="show" style="display: none;" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600" />
                Remember me
            </label>

            <a
                href="{{ route('password.request') }}"
                wire:navigate
                class="text-xs font-medium text-blue-600 hover:text-blue-700"
            >
                Forgot password?
            </a>
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="authenticate">Sign in</span>
            <span wire:loading wire:target="authenticate">Signing in...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-slate-500">
        Don't have a workspace?
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-blue-600 hover:text-blue-700">
            Register your company
        </a>
    </p>
</div>
