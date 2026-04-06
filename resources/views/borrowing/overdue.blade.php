<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Overdue Books</h2>
            <span class="text-sm text-gray-500">{{ $borrowings->total() }} overdue item(s)</span>
        </div>
    </x-slot>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('borrowing.overdue') }}" class="flex items-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by book title or accession..." class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            <select name="borrower_type" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Borrowers</option>
                <option value="student" {{ request('borrower_type') === 'student' ? 'selected' : '' }}>Students</option>
                <option value="teacher" {{ request('borrower_type') === 'teacher' ? 'selected' : '' }}>Teachers</option>
            </select>
            <select name="sort" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="days_desc" {{ request('sort', 'days_desc') === 'days_desc' ? 'selected' : '' }}>Most Overdue First</option>
                <option value="days_asc" {{ request('sort') === 'days_asc' ? 'selected' : '' }}>Least Overdue First</option>
                <option value="due_date" {{ request('sort') === 'due_date' ? 'selected' : '' }}>Due Date</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Filter</button>
            @if(request()->hasAny(['search', 'borrower_type', 'sort']))
                <a href="{{ route('borrowing.overdue') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Overdue Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Book</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Accession #</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Borrower</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Due Date</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Days Overdue</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">Est. Fine</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($borrowings as $borrowing)
                    @php
                        $daysOverdue = (int) $borrowing->due_date->diffInDays(now()->startOfDay());
                        $estFine = $fineEnabled ? $daysOverdue * $finePerDay : 0;
                        $severityClass = $daysOverdue > 14 ? 'bg-red-100' : ($daysOverdue > 7 ? 'bg-red-50' : 'bg-amber-50/50');
                    @endphp
                    <tr class="{{ $severityClass }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $borrowing->bookCopy->book->title }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600 font-mono text-xs">{{ $borrowing->bookCopy->accession_number }}</td>
                        <td class="px-4 py-3">
                            <p class="text-gray-900">{{ $borrowing->borrower_name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ $borrowing->borrower_type }}</p>
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $daysOverdue > 14 ? 'bg-red-600 text-white' : ($daysOverdue > 7 ? 'bg-red-500 text-white' : 'bg-amber-500 text-white') }}">
                                {{ $daysOverdue }} day(s)
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-red-600">
                            @if($fineEnabled)
                                ₱{{ number_format($estFine, 2) }}
                            @else
                                --
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form method="POST" action="{{ route('borrowing.return', $borrowing) }}" onsubmit="return confirm('Return this book?')">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Return</button>
                                </form>
                                @if($borrowing->borrower_type === 'student')
                                    <a href="{{ route('borrowing.overdue-notice', $borrowing) }}" target="_blank" class="px-2 py-1 bg-accent text-white text-xs rounded hover:bg-red-600">Notice</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No overdue books. Great job!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($borrowings->hasPages())
        <div class="mt-4">{{ $borrowings->links() }}</div>
    @endif
</x-app-layout>
