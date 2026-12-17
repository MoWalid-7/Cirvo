<div class="space-y-6">
    <!-- Filter & Live KPIs -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center gap-3">
            <h2 class="text-base font-semibold text-slate-900">Today's Live Attendance</h2>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Reverb Live
            </span>
        </div>
        <input type="date" wire:model.live="selectedDate" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm text-slate-900" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Total Logs</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $this->todayReport['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Present</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $this->todayReport['present'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Late</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $this->todayReport['late'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Absent</p>
            <p class="mt-1 text-2xl font-bold text-rose-600">{{ $this->todayReport['absent'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">On-Time Rate</p>
            <p class="mt-1 text-2xl font-bold text-[#2563EB]">{{ $this->todayReport['on_time_rate'] }}%</p>
        </div>
    </div>

    <!-- Today's Attendance Table -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-sm font-semibold text-slate-900">Session Attendance Log ({{ $this->todayReport['date'] }})</h3>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">User</th>
                        <th class="pb-3">Session &amp; Room</th>
                        <th class="pb-3">Joined / Left</th>
                        <th class="pb-3">Duration</th>
                        <th class="pb-3">Lateness</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Excuse</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->todayReport['records'] as $att)
                        <tr wire:key="rep-att-{{ $att->id }}">
                            <td class="py-3 font-semibold text-slate-900">{{ $att->user?->name }}</td>
                            <td class="py-3 text-slate-600">{{ $att->schedule?->title }} ({{ $att->schedule?->room?->name }})</td>
                            <td class="py-3 text-xs text-slate-500">
                                {{ $att->joined_at?->format('H:i:s') ?? '—' }} / {{ $att->left_at?->format('H:i:s') ?? 'Active' }}
                            </td>
                            <td class="py-3 text-slate-600">{{ gmdate('H:i:s', $att->duration_seconds) }}</td>
                            <td class="py-3 text-slate-600">{{ $att->lateness_minutes }}m</td>
                            <td class="py-3">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $att->status->label() }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <button type="button" wire:click="startExcuse({{ $att->id }})" class="text-xs font-semibold text-[#2563EB] hover:underline">
                                    {{ $att->excuse_note ? 'Edit Note' : 'Excuse' }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-slate-500">No attendance records for {{ $this->todayReport['date'] }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($excusingAttendanceId !== null)
            <form wire:submit="markExcused" class="mt-4 flex flex-wrap items-center gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4">
                <input type="text" wire:model="excuseDraft" placeholder="Enter excuse note..." class="flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900" />
                <button type="submit" class="rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white">Save Excused</button>
                <button type="button" wire:click="$set('excusingAttendanceId', null)" class="text-xs font-semibold text-slate-600">Cancel</button>
            </form>
        @endif
    </div>

    <!-- Student / Member Cumulative Table -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-sm font-semibold text-slate-900">Member &amp; Student Summary</h3>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Sessions</th>
                        <th class="pb-3">Present</th>
                        <th class="pb-3">Late</th>
                        <th class="pb-3">Absent</th>
                        <th class="pb-3">Avg Late</th>
                        <th class="pb-3">Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($this->studentSummaries as $row)
                        <tr wire:key="rep-stu-{{ $row['user']->id }}">
                            <td class="py-3 font-semibold text-slate-900">{{ $row['user']->name }}</td>
                            <td class="py-3 text-slate-600">{{ $row['total_sessions'] }}</td>
                            <td class="py-3 text-emerald-600 font-medium">{{ $row['present'] }}</td>
                            <td class="py-3 text-amber-600 font-medium">{{ $row['late'] }}</td>
                            <td class="py-3 text-rose-600 font-medium">{{ $row['absent'] }}</td>
                            <td class="py-3 text-slate-600">{{ $row['avg_lateness_minutes'] }}m</td>
                            <td class="py-3 font-semibold text-[#2563EB]">{{ $row['attendance_rate'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
