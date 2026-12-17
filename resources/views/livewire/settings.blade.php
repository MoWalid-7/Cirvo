<div class="max-w-2xl space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900">Profile &amp; Timezone</h2>
        <p class="mt-1 text-sm text-slate-500">Attendance timestamps display relative to your configured timezone.</p>

        <form wire:submit="save" class="mt-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Full Name</label>
                <input type="text" wire:model="name" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none" />
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Phone Number</label>
                <input type="tel" inputmode="tel" autocomplete="tel" wire:model="phone" placeholder="+201000000000" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none" />
                @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700">Timezone</label>
                <select wire:model="timezone" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none">
                    @foreach ($this->timezones as $tz)
                        <option value="{{ $tz }}">{{ $tz }}</option>
                    @endforeach
                </select>
                @error('timezone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                    Save Changes
                </button>
                @if ($saved)
                    <span class="text-xs font-medium text-emerald-600">Saved.</span>
                @endif
            </div>
        </form>
    </div>

    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6">
        <div>
            <h3 class="text-sm font-semibold text-slate-900">Security, Password &amp; Passkeys</h3>
            <p class="mt-1 text-xs text-slate-500">Manage two-factor authentication and passkeys.</p>
        </div>
        <a href="{{ route('security.edit') }}" wire:navigate class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            Open Security
        </a>
    </div>
</div>
