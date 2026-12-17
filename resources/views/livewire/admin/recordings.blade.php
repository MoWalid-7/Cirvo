<div class="grid gap-6 lg:grid-cols-12">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-4">
        <h2 class="text-base font-semibold text-slate-900">Sync Google Drive Recording</h2>
        <form wire:submit="syncRecording" class="mt-4 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Schedule</label>
                <select wire:model="scheduleId" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900">
                    @foreach ($this->schedules as $schedule)
                        <option value="{{ $schedule->id }}">{{ $schedule->title }} ({{ $schedule->room?->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Title (optional)</label>
                <input type="text" wire:model="title" placeholder="Session Recording" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Google Drive File ID</label>
                <input type="text" wire:model="driveFileId" placeholder="1aBcD9xYzDriveFile01" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900" />
                @error('driveFileId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Duration (minutes)</label>
                <input type="number" wire:model="durationMinutes" min="1" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900" />
            </div>
            <button type="submit" class="w-full rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                Attach &amp; Sync Recording
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-8">
        <h2 class="text-base font-semibold text-slate-900">Recordings Library</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Title</th>
                        <th class="pb-3">Room</th>
                        <th class="pb-3">Duration</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Drive</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->recordings as $rec)
                        <tr wire:key="adm-rec-{{ $rec->id }}">
                            <td class="py-3 font-semibold text-slate-900">{{ $rec->title }}</td>
                            <td class="py-3 text-slate-600">{{ $rec->room?->name }}</td>
                            <td class="py-3 text-slate-600">{{ gmdate('H:i:s', $rec->duration_seconds) }}</td>
                            <td class="py-3">
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                    {{ $rec->status->label() }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                @if ($rec->drive_url)
                                    <a href="{{ $rec->drive_url }}" target="_blank" class="text-xs font-semibold text-[#2563EB] hover:underline">Open Drive</a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-500">No recordings synced yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
