<div class="rounded-2xl border border-slate-200 bg-white p-6">
    <h2 class="text-base font-semibold text-slate-900">My Session History</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead>
                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="pb-3">Session</th>
                    <th class="pb-3">Room</th>
                    <th class="pb-3">Joined</th>
                    <th class="pb-3">Left</th>
                    <th class="pb-3">Duration</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->sessions as $session)
                    <tr wire:key="my-sess-{{ $session->id }}">
                        <td class="py-3 font-semibold text-slate-900">{{ $session->schedule?->title }}</td>
                        <td class="py-3 text-slate-600">{{ $session->schedule?->room?->name }}</td>
                        <td class="py-3 text-slate-500">{{ $session->joined_at?->format('M d, H:i:s') }}</td>
                        <td class="py-3 text-slate-500">{{ $session->left_at?->format('H:i:s') ?? 'In session' }}</td>
                        <td class="py-3 font-medium text-slate-700">{{ gmdate('H:i:s', $session->duration_seconds) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-500">No sessions attended yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
