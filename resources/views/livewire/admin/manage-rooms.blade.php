<div class="grid gap-6 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-4">
        <h2 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Edit Room' : 'Create Virtual Room' }}</h2>
        <form wire:submit="save" class="mt-4 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Room Name</label>
                <input type="text" wire:model="name" placeholder="Engineering Floor" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none" />
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Type</label>
                <select wire:model="type" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none">
                    @foreach (\App\Enums\RoomType::cases() as $roomType)
                        <option value="{{ $roomType->value }}">{{ $roomType->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Capacity</label>
                <input type="number" wire:model="capacity" min="1" max="500" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none" />
            </div>
            <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                <input type="checkbox" wire:model="isActive" class="rounded border-slate-300 text-[#2563EB]" />
                Active room
            </label>
            <button type="submit" class="w-full rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                {{ $editingId ? 'Update Room' : 'Create Room' }}
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-8">
        <h2 class="text-base font-semibold text-slate-900">Rooms ({{ $this->rooms->count() }})</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Type</th>
                        <th class="pb-3">Occupants</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($this->rooms as $room)
                        <tr wire:key="adm-room-{{ $room->id }}">
                            <td class="py-3 font-semibold text-slate-900">{{ $room->name }}</td>
                            <td class="py-3 text-slate-600">{{ $room->type->label() }}</td>
                            <td class="py-3 text-slate-600">{{ $room->occupants_count }} / {{ $room->capacity }}</td>
                            <td class="py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $room->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $room->is_active ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="py-3 text-right space-x-2">
                                <button type="button" wire:click="edit({{ $room->id }})" class="text-xs font-semibold text-[#2563EB] hover:underline">Edit</button>
                                <button type="button" wire:click="toggleActive({{ $room->id }})" class="text-xs font-semibold text-slate-600 hover:underline">Toggle</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
