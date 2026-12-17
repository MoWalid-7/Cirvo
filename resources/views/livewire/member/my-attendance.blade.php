<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs text-slate-500">Attendance Rate</p>
            <p class="mt-1 text-2xl font-bold text-[#2563EB]">{{ $this->summary['attendance_rate'] ?? 0 }}%</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs text-slate-500">Present / Late</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $this->summary['present'] ?? 0 }} / {{ $this->summary['late'] ?? 0 }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs text-slate-500">Absent / Excused</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $this->summary['absent'] ?? 0 }} / {{ $this->summary['excused'] ?? 0 }}
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-xs text-slate-500">Total Logged Time</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ gmdate('H:i:s', (int) ($this->summary['total_duration_seconds'] ?? 0)) }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="text-base font-semibold text-slate-900">Attendance Records</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="pb-3">Session</th>
                        <th class="pb-3">Room</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Lateness</th>
                        <th class="pb-3">Excuse Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->records as $record)
                        <tr wire:key="my-att-{{ $record->id }}">
                            <td class="py-3 font-semibold text-slate-900">{{ $record->schedule?->title }}</td>
                            <td class="py-3 text-slate-600">{{ $record->schedule?->room?->name }}</td>
                            <td class="py-3">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $record->status->label() }}
                                </span>
                            </td>
                            <td class="py-3 text-slate-600">{{ $record->lateness_minutes }}m</td>
                            <td class="py-3 text-xs text-slate-500">{{ $record->excuse_note ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-500">No attendance records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
