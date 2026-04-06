<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Overdue & Fines Report</h2>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Currently Overdue</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $summary['currentOverdue'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Overdue (All Time)</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['totalOverdueHistory'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Fines Charged</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">₱{{ number_format($summary['totalFinesCharged'], 2) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Fines Collected</p>
            <p class="text-2xl font-bold text-green-700 mt-1">₱{{ number_format($summary['totalFinesCollected'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Fines Waived</p>
            <p class="text-2xl font-bold text-gray-500 mt-1">₱{{ number_format($summary['totalFinesWaived'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Fines Pending</p>
            <p class="text-2xl font-bold text-red-600 mt-1">₱{{ number_format($summary['totalFinesPending'], 2) }}</p>
        </div>
    </div>

    {{-- Frequent Overdue Borrowers --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
            <h3 class="font-semibold text-gray-800">Frequent Overdue Borrowers (Top 10)</h3>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">#</th>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">Borrower</th>
                    <th class="text-center px-4 py-2 font-medium text-gray-600">Type</th>
                    <th class="text-right px-4 py-2 font-medium text-gray-600">Overdue Count</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($frequentOffenders as $index => $row)
                    <tr class="{{ $index < 3 ? 'bg-red-50/50' : '' }}">
                        <td class="px-4 py-2 text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 font-medium text-gray-800">{{ $row->borrower_name }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $row->borrower_type === 'student' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} capitalize">{{ $row->borrower_type }}</span>
                        </td>
                        <td class="px-4 py-2 text-right font-medium text-red-600">{{ $row->overdue_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">No overdue records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
