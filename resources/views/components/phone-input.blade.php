@props([
    'id' => 'phone',
    'label' => 'Phone number',
    'phoneModel' => 'phone',
    'countryModel' => 'countryCode',
    'placeholder' => '111 222 3334',
    'autofocus' => false,
])

<div>
    <label for="{{ $id }}" class="block text-xs font-medium text-slate-700">{{ $label }}</label>
    <div class="mt-1.5 flex gap-2">
        <div class="relative w-[112px] shrink-0">
            <select
                wire:model="{{ $countryModel }}"
                aria-label="Country code"
                class="h-[43px] w-full appearance-none rounded-lg border border-slate-200 bg-white pl-3 pr-8 text-sm font-semibold text-slate-800 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
            >
                <option value="+20">🇪🇬 +20</option>
                <option value="+966">🇸🇦 +966</option>
                <option value="+971">🇦🇪 +971</option>
                <option value="+962">🇯🇴 +962</option>
                <option value="+974">🇶🇦 +974</option>
                <option value="+965">🇰🇼 +965</option>
                <option value="+973">🇧🇭 +973</option>
                <option value="+968">🇴🇲 +968</option>
                <option value="+961">🇱🇧 +961</option>
                <option value="+970">🇵🇸 +970</option>
            </select>
            <svg class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <input
            id="{{ $id }}"
            type="tel"
            inputmode="tel"
            wire:model="{{ $phoneModel }}"
            @if ($autofocus) autofocus @endif
            required
            autocomplete="tel"
            placeholder="{{ $placeholder }}"
            class="h-[43px] block w-full rounded-lg border border-slate-200 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
        />
    </div>
    @error($phoneModel)
        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>
