<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Circulation Report</h2>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </x-slot>

    {{-- Date Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.circulation') }}" class="flex items-center gap-4">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Year (for monthly)</label>
                <select name="year" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Apply</button>
            </div>
            @if($startDate || $endDate)
                <div class="pt-4">
                    <a href="{{ route('reports.circulation', ['year' => $year]) }}" class="text-sm text-gray-500 hover:text-gray-700">Clear Dates</a>
                </div>
            @endif
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Transactions</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Returned</p>
            <p class="text-2xl font-bold text-green-700 mt-1">{{ $summary['returned'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Active Loans</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['active'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Overdue</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $summary['overdue'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Student Loans</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['studentLoans'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Teacher Loans</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['teacherLoans'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Personal Loans</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['personalLoans'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Classroom Loans</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['classroomLoans'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Monthly Borrowings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Monthly Borrowings ({{ $year }})</h3>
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
                    @php $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']; @endphp
                    @forelse($monthly as $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-800">{{ $months[$row->month] ?? $row->month }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->students }}</td>
                            <td class="px-4 py-2 text-right">{{ $row->teachers }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->total }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">No data for {{ $year }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Top Borrowers --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="font-semibold text-gray-800">Top 10 Borrowers</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">#</th>
                        <th class="text-left px-4 py-2 font-medium text-gray-600">Borrower</th>
                        <th class="text-center px-4 py-2 font-medium text-gray-600">Type</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">Total Loans</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topBorrowers as $index => $row)
                        <tr>
                            <td class="px-4 py-2 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 font-medium text-gray-800">{{ $row->borrower_name }}</td>
                            <td class="px-4 py-2 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $row->borrower_type === 'student' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} capitalize">{{ $row->borrower_type }}</span>
                            </td>
                            <td class="px-4 py-2 text-right font-medium">{{ $row->total_loans }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">No borrowing data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
