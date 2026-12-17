<div class="grid gap-6 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-4">
        <h2 class="text-base font-semibold text-slate-900">Schedule Session</h2>
        <form wire:submit="createSchedule" class="mt-4 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Title</label>
                <input type="text" wire:model="title" placeholder="Morning Standup" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900" />
                @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Room</label>
                <select wire:model="roomId" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900">
                    @foreach ($this->rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Host</label>
                <select wire:model="hostId" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900">
                    @foreach ($this->hosts as $host)
                        <option value="{{ $host->id }}">{{ $host->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Starts At</label>
                    <input type="datetime-local" wire:model="startsAt" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Ends At</label>
                    <input type="datetime-local" wire:model="endsAt" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Grace Period (minutes)</label>
                <input type="number" wire:model="gracePeriodMinutes" min="0" max="60" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900" />
            </div>
            <button type="submit" class="w-full rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                Create Schedule
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-8">
        <h2 class="text-base font-semibold text-slate-900">Schedules</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Session</th>
                        <th class="pb-3">Room</th>
                        <th class="pb-3">Window</th>
                        <th class="pb-3">Grace</th>
                        <th class="pb-3">Attendees</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($this->schedules as $schedule)
                        <tr wire:key="adm-sched-{{ $schedule->id }}">
                            <td class="py-3">
                                <p class="font-semibold text-slate-900">{{ $schedule->title }}</p>
                                <p class="text-xs text-slate-500">Host: {{ $schedule->host?->name }}</p>
                            </td>
                            <td class="py-3 text-slate-600">{{ $schedule->room?->name }}</td>
                            <td class="py-3 text-xs text-slate-500">
                                {{ $schedule->starts_at->format('M d, H:i') }} – {{ $schedule->ends_at->format('H:i') }}
                            </td>
                            <td class="py-3 text-slate-600">{{ $schedule->grace_period_minutes }}m</td>
                            <td class="py-3 text-slate-600">{{ $schedule->attendances_count }}</td>
                            <td class="py-3 text-right">
                                <button type="button" wire:click="deleteSchedule({{ $schedule->id }})" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
