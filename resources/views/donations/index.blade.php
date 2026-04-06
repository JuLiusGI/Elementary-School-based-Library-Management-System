<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Donations</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Manage Donors
                </a>
                <a href="{{ route('donations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Record Donation
                </a>
            </div>
        </div>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Donations</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $totalDonations }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Books Received</p>
            <p class="text-2xl font-bold text-green-700 mt-1">{{ $totalBooksReceived }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('donations.index') }}" class="flex items-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by donor name..."
                class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            <select name="donor_id" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Donors</option>
                @foreach($donors as $donor)
                    <option value="{{ $donor->id }}" {{ request('donor_id') == $donor->id ? 'selected' : '' }}>{{ $donor->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Filter</button>
            @if(request()->hasAny(['search', 'donor_id']))
                <a href="{{ route('donations.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Donations Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($donations->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No donations recorded yet.</p>
                <a href="{{ route('donations.create') }}" class="mt-3 inline-block text-sm text-primary hover:underline">Record your first donation</a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Donor</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Date</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Books</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Linked Copies</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Received By</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Acknowledged</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($donations as $donation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $donation->donor->name }}</p>
                                @if($donation->description)
                                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ $donation->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">
                                {{ $donation->donation_date->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-center font-medium">
                                {{ $donation->total_books }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $donation->book_copies_count > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $donation->book_copies_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $donation->receivedByUser->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($donation->acknowledgment_sent)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Sent</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('donations.show', $donation) }}" class="text-gray-400 hover:text-primary" title="View Details">
                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($donations->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $donations->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
