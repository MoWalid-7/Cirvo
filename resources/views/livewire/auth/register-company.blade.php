<div>
    <div>
        <a href="{{ route('login') }}" wire:navigate class="mb-6 inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-700">
            <span aria-hidden="true">←</span>
            Back to sign in
        </a>
        <h1 class="text-[28px] font-bold tracking-tight text-slate-900">Register your company</h1>
        <p class="mt-2 max-w-md text-sm leading-relaxed text-slate-600">Send a request. Once an admin approves it, you can sign in and create accounts for your students.</p>
    </div>

    <form wire:submit="register" class="mt-7 space-y-4">
        <div>
            <label for="name" class="block text-xs font-medium text-slate-700">Full Name</label>
            <input
                id="name"
                type="text"
                wire:model="name"
                required
                autofocus
                autocomplete="name"
                placeholder="Layla Hassan"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            />
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="companyName" class="block text-xs font-medium text-slate-700">Company name</label>
            <input
                id="companyName"
                type="text"
                wire:model="companyName"
                required
                placeholder="Acme Engineering"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            />
            @error('companyName')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <x-phone-input
            id="phone"
            label="Phone number"
            phone-model="phone"
            country-model="countryCode"
        />

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="block text-xs font-medium text-slate-700">Password</label>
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
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-700">Confirm Password</label>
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
        </div>

        <div>
            <label class="inline-flex items-start gap-2.5 text-xs text-slate-600">
                <input type="checkbox" wire:model="terms" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600" />
                <span>I agree to the <a href="#" class="font-medium text-blue-600 hover:underline">Terms of Service</a> and <a href="#" class="font-medium text-blue-600 hover:underline">Privacy Policy</a>.</span>
            </label>
            @error('terms')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="studentCount" class="block text-xs font-medium text-slate-700">Number of students</label>
            <input
                id="studentCount"
                type="text"
                wire:model="studentCount"
                required
                placeholder="21–50"
                class="mt-1.5 block w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            />
            @error('studentCount')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="register">Send request</span>
            <span wire:loading wire:target="register">Sending request...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-blue-600 hover:text-blue-700">
            Sign in
        </a>
    </p>
</div>
