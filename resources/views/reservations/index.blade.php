<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Reservations</h2>
            <a href="{{ route('reservations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Reservation
            </a>
        </div>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Pending Reservations</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Ready for Pickup</p>
            <p class="text-2xl font-bold text-green-700 mt-1">{{ $readyCount }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('reservations.index') }}" class="flex items-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by book title or author..." class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="fulfilled" {{ request('status') === 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('reservations.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Reservations Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Book</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Borrower</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Reserved</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Expires</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reservations as $reservation)
                    <tr class="{{ $reservation->status === 'ready' ? 'bg-green-50/50' : ($reservation->status === 'pending' ? 'bg-amber-50/50' : '') }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $reservation->book->title }}</p>
                            <p class="text-xs text-gray-500">{{ $reservation->book->author }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-900">{{ $reservation->borrower_name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ $reservation->borrower_type }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($reservation->status === 'pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Pending</span>
                            @elseif($reservation->status === 'ready')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Ready</span>
                            @elseif($reservation->status === 'fulfilled')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Fulfilled</span>
                            @elseif($reservation->status === 'cancelled')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Cancelled</span>
                            @elseif($reservation->status === 'expired')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Expired</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-gray-500">
                            {{ $reservation->reserved_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-gray-500">
                            @if($reservation->expires_at)
                                <span class="{{ $reservation->expires_at->isPast() ? 'text-red-600 font-medium' : '' }}">
                                    {{ $reservation->expires_at->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-gray-400">--</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($reservation->status === 'ready')
                                <div class="flex items-center justify-center gap-2">
                                    <form method="POST" action="{{ route('reservations.fulfill', $reservation) }}" onsubmit="return confirm('Mark this reservation as fulfilled?')">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Fulfill</button>
                                    </form>
                                    <form method="POST" action="{{ route('reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?')">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">Cancel</button>
                                    </form>
                                </div>
                            @elseif($reservation->status === 'pending')
                                <form method="POST" action="{{ route('reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?')">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">Cancel</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">--</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">No reservations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reservations->hasPages())
        <div class="mt-4">{{ $reservations->links() }}</div>
    @endif
</x-app-layout>
