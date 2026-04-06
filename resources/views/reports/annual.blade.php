<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Annual Library Report</h2>
            </div>
            <div class="flex items-center gap-2 print:hidden">
                <form method="GET" action="{{ route('reports.annual') }}" class="flex items-center gap-2">
                    <select name="year" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="px-3 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Go</button>
                </form>
                <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Report Title (visible on print) --}}
        <div class="hidden print:block text-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">Annual Library Report — {{ $year }}</h1>
            <p class="text-sm text-gray-500">{{ \App\Models\Setting::get('school_name', 'My Elementary School') }}@if(\App\Models\Setting::get('school_id')) (ID: {{ \App\Models\Setting::get('school_id') }})@endif</p>
        </div>

        {{-- Section 1: Inventory Overview --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b border-gray-200 pb-2">1. Collection Overview</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Total Titles</p>
                    <p class="text-xl font-bold text-primary mt-1">{{ $data['inventory']['total_titles'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Total Copies</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $data['inventory']['total_copies'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Available</p>
                    <p class="text-xl font-bold text-green-700 mt-1">{{ $data['inventory']['available'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Lost/Damaged</p>
                    <p class="text-xl font-bold text-red-600 mt-1">{{ $data['inventory']['lost'] + $data['inventory']['damaged'] }}</p>
                </div>
            </div>
        </div>

        {{-- Section 2: Circulation --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b border-gray-200 pb-2">2. Circulation Summary ({{ $year }})</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Total Transactions</p>
                    <p class="text-xl font-bold text-primary mt-1">{{ $data['circulation']['total'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Student Loans</p>
                    <p class="text-xl font-bold text-blue-600 mt-1">{{ $data['circulation']['studentLoans'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Teacher Loans</p>
                    <p class="text-xl font-bold text-green-700 mt-1">{{ $data['circulation']['teacherLoans'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Classroom Loans</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $data['circulation']['classroomLoans'] }}</p>
                </div>
            </div>

            {{-- Monthly Table --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                    <h4 class="font-medium text-gray-700">Monthly Borrowing Activity</h4>
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr>
                            <th class="text-left px-4 py-2 font-medium text-gray-600">Month</th>
                            <th class="text-right px-4 py-2 font-medium text-gray-600">Students</th>
                            <th class="text-right px-4 py-2 font-medium text-gray-600">Teachers</th>
                            <th class="text-right px-4 py-2 font-medium text-gray-600">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']; @endphp
                        @forelse($data['monthly'] as $row)
                            <tr>
                                <td class="px-4 py-2">{{ $months[$row->month] ?? $row->month }}</td>
                                <td class="px-4 py-2 text-right">{{ $row->students }}</td>
                                <td class="px-4 py-2 text-right">{{ $row->teachers }}</td>
                                <td class="px-4 py-2 text-right font-medium">{{ $row->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">No borrowing data for {{ $year }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section 3: Overdue & Fines --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b border-gray-200 pb-2">3. Overdue & Fines</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Currently Overdue</p>
                    <p class="text-xl font-bold text-red-600 mt-1">{{ $data['overdue']['currentOverdue'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Total Fines Charged</p>
                    <p class="text-xl font-bold text-amber-600 mt-1">₱{{ number_format($data['overdue']['totalFinesCharged'], 2) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Fines Collected</p>
                    <p class="text-xl font-bold text-green-700 mt-1">₱{{ number_format($data['overdue']['totalFinesCollected'], 2) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Fines Pending</p>
                    <p class="text-xl font-bold text-red-600 mt-1">₱{{ number_format($data['overdue']['totalFinesPending'], 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Section 4: Donations --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b border-gray-200 pb-2">4. Donations Received ({{ $year }})</h3>
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Total Donations</p>
                    <p class="text-xl font-bold text-primary mt-1">{{ $data['donations']['totalDonations'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Books Received</p>
                    <p class="text-xl font-bold text-green-700 mt-1">{{ $data['donations']['totalBooks'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <p class="text-xs text-gray-500">Acknowledged</p>
                    <p class="text-xl font-bold text-blue-600 mt-1">{{ $data['donations']['acknowledged'] }}</p>
                </div>
            </div>
        </div>

        {{-- Section 5: Popular Books --}}
        @if($data['popular']->isNotEmpty())
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b border-gray-200 pb-2">5. Most Borrowed Books ({{ $year }})</h3>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left px-4 py-2 font-medium text-gray-600">#</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-600">Title</th>
                                <th class="text-left px-4 py-2 font-medium text-gray-600">Author</th>
                                <th class="text-right px-4 py-2 font-medium text-gray-600">Times Borrowed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($data['popular'] as $index => $book)
                                <tr>
                                    <td class="px-4 py-2 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-800">{{ $book->title }}</td>
                                    <td class="px-4 py-2 text-gray-600">{{ $book->author ?? '-' }}</td>
                                    <td class="px-4 py-2 text-right font-bold text-primary">{{ $book->borrow_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Print Footer --}}
        <div class="hidden print:block text-center text-xs text-gray-400 mt-8 pt-4 border-t border-gray-200">
            <p>Generated on {{ now()->format('F d, Y') }} | {{ \App\Models\Setting::get('school_name', 'My Elementary School') }} Library Management System</p>
        </div>
    </div>
</x-app-layout>
