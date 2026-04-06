<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Donations Report</h2>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </x-slot>

    {{-- Date Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.donations') }}" class="flex items-center gap-4">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Apply</button>
            </div>
            @if($startDate || $endDate)
                <div class="pt-4">
                    <a href="{{ route('reports.donations') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
                </div>
            @endif
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Donations</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $summary['totalDonations'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Books Received</p>
            <p class="text-2xl font-bold text-green-700 mt-1">{{ $summary['totalBooks'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Acknowledged</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['acknowledged'] }}</p>
        </div>
    </div>

    {{-- Donations by Donor --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
            <h3 class="font-semibold text-gray-800">Donations by Donor</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">Donor</th>
                    <th class="text-center px-4 py-2 font-medium text-gray-600">Type</th>
                    <th class="text-right px-4 py-2 font-medium text-gray-600">Donations</th>
                    <th class="text-right px-4 py-2 font-medium text-gray-600">Total Books</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($byDonor as $row)
                    <tr>
                        <td class="px-4 py-2 font-medium text-gray-800">{{ $row->donor_name }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $row->donor_type === 'deped' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $row->donor_type === 'government' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $row->donor_type === 'organization' ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $row->donor_type === 'individual' ? 'bg-gray-100 text-gray-700' : '' }}
                            ">
                                {{ $row->donor_type === 'deped' ? 'DepEd' : ucfirst($row->donor_type) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-right">{{ $row->donation_count }}</td>
                        <td class="px-4 py-2 text-right font-bold text-primary">{{ $row->total_books }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">No donations found for the selected period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
