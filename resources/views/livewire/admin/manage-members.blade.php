<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <input
            type="search"
            wire:model.live.debounce.250ms="search"
            placeholder="Search name or phone..."
            class="w-full max-w-xs rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none"
        />
        <select wire:model.live="roleFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900">
            <option value="all">All Roles</option>
            @foreach (\App\Enums\UserRole::cases() as $role)
                <option value="{{ $role->value }}">{{ $role->label() }}</option>
            @endforeach
        </select>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Member</th>
                        <th class="pb-3">Presence</th>
                        <th class="pb-3">Current Room</th>
                        <th class="pb-3">Timezone</th>
                        <th class="pb-3">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($this->members as $member)
                        <tr wire:key="adm-mem-{{ $member->id }}">
                            <td class="py-3">
                                <p class="font-semibold text-slate-900">{{ $member->name }}</p>
                                <p class="text-xs text-slate-500">{{ $member->phone ?: 'No phone number' }}</p>
                            </td>
                            <td class="py-3">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $member->presence_status->label() }}
                                </span>
                            </td>
                            <td class="py-3 text-slate-600">{{ $member->currentRoom?->name ?? '—' }}</td>
                            <td class="py-3 text-slate-500">{{ $member->timezone }}</td>
                            <td class="py-3">
                                <select
                                    wire:change="updateRole({{ $member->id }}, $event.target.value)"
                                    @disabled($member->id === auth()->id())
                                    class="rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700"
                                >
                                    @foreach (\App\Enums\UserRole::cases() as $role)
                                        <option value="{{ $role->value }}" @selected($member->role === $role)>{{ $role->label() }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
