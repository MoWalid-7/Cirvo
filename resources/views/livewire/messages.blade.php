<div class="grid h-[38rem] overflow-hidden rounded-2xl border border-slate-200 bg-white lg:grid-cols-12">
    <!-- Directory -->
    <div class="overflow-y-auto border-r border-slate-200 lg:col-span-4">
        <div class="border-b border-slate-200 p-4">
            <h2 class="text-sm font-semibold text-slate-900">Direct Messages</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($this->peers as $peer)
                <button
                    type="button"
                    wire:key="peer-{{ $peer->id }}"
                    wire:click="selectPeer({{ $peer->id }})"
                    class="flex w-full items-center gap-3 px-4 py-3 text-left transition {{ $selectedPeerId === $peer->id ? 'bg-blue-50' : 'hover:bg-slate-50' }}"
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-xs font-bold text-white">
                        {{ $peer->initials() }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $peer->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $peer->role->label() }} • {{ $peer->presence_status->label() }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Active Thread -->
    <div class="flex flex-col lg:col-span-8">
        <div class="border-b border-slate-200 px-6 py-4">
            <p class="text-sm font-semibold text-slate-900">{{ $this->selectedPeer?->name ?? 'Select a teammate' }}</p>
        </div>

        <div class="flex-1 space-y-3 overflow-y-auto bg-slate-50 p-6">
            @forelse ($this->thread as $msg)
                @php($mine = $msg->sender_id === $userId)
                <div wire:key="dm-{{ $msg->id }}" class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-md rounded-2xl px-4 py-2.5 text-sm {{ $mine ? 'bg-[#2563EB] text-white' : 'border border-slate-200 bg-white text-slate-800' }}">
                        <p>{{ $msg->body }}</p>
                        <p class="mt-1 text-[10px] {{ $mine ? 'text-blue-100' : 'text-slate-400' }}">
                            {{ $msg->created_at?->format('H:i') }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-center text-xs text-slate-400">No messages in this conversation yet.</p>
            @endforelse
        </div>

        <form wire:submit="send" class="flex items-center gap-2 border-t border-slate-200 bg-white p-4">
            <input
                type="text"
                wire:model="body"
                placeholder="Write a direct message..."
                class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-900 focus:border-[#2563EB] focus:bg-white focus:outline-none"
            />
            <button type="submit" class="rounded-xl bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                Send
            </button>
        </form>
    </div>
</div>
