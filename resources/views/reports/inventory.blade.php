<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Report</h2>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Titles</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $summary['total_titles'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Copies</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['total_copies'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Available</p>
            <p class="text-2xl font-bold text-green-700 mt-1">{{ $summary['available'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Borrowed</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['borrowed'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Reserved</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['reserved'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Lost</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $summary['lost'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Damaged</p>
            <p class="text-2xl font-bold text-red-500 mt-1">{{ $summary['damaged'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Withdrawn</p>
            <p class="text-2xl font-bold text-gray-500 mt-1">{{ $summary['withdrawn'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- By Subject --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Books by Subject</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Subject</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bySubject as $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-800">{{ $row->subject ?? 'Uncategorized' }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- By Grade Level --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Books by Grade Level</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Grade Level</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($byGradeLevel as $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-800">{{ $row->grade_level ?? 'Uncategorized' }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- By Condition --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Copies by Condition</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Condition</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($byCondition as $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-800 capitalize">{{ $row->condition }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- By Material Type --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Books by Material Type</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Type</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($byMaterialType as $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-800 capitalize">{{ $row->material_type }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Lost/Damaged Books --}}
    @if($lostDamaged->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Lost / Damaged / Withdrawn Books</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Accession No.</th>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Title</th>
                        <th class="text-center px-4 py-2 font-medium text-gray-600">Status</th>
                        <th class="text-center px-4 py-2 font-medium text-gray-600">Date</th>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($lostDamaged as $copy)
                        <tr>
                            <td class="px-4 py-2 font-mono text-xs">{{ $copy->accession_number }}</td>
                            <td class="px-4 py-2">{{ $copy->book->title }}</td>
                            <td class="px-4 py-2 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700 capitalize">{{ $copy->status }}</span>
                            </td>
                            <td class="px-4 py-2 text-center text-xs text-gray-500">
                                {{ $copy->status_changed_at?->format('M d, Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $copy->status_notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
