<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('borrowing.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Active Loans</h2>
            </div>
            <a href="{{ route('borrowing.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                New Checkout
            </a>
        </div>
    </x-slot>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('borrowing.active') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or accession no...."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
            </div>
            <div>
                <select name="borrower_type" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Borrowers</option>
                    <option value="student" {{ request('borrower_type') === 'student' ? 'selected' : '' }}>Students</option>
                    <option value="teacher" {{ request('borrower_type') === 'teacher' ? 'selected' : '' }}>Teachers</option>
                </select>
            </div>
            <div>
                <select name="filter" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Active</option>
                    <option value="overdue" {{ request('filter') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="due_today" {{ request('filter') === 'due_today' ? 'selected' : '' }}>Due Today</option>
                    <option value="due_soon" {{ request('filter') === 'due_soon' ? 'selected' : '' }}>Due Soon (2 days)</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-light transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'borrower_type', 'filter']))
                    <a href="{{ route('borrowing.active') }}" class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Active Loans Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($borrowings->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No active loans found.</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Book</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Accession No.</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Borrower</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Borrowed</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Due Date</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($borrowings as $borrowing)
                        @php
                            $isOverdue = $borrowing->due_date->isPast();
                            $isDueToday = $borrowing->due_date->isToday();
                            $isDueSoon = !$isOverdue && !$isDueToday && $borrowing->due_date->diffInDays(now()) <= 2;
                        @endphp
                        <tr class="hover:bg-gray-50 {{ $isOverdue ? 'bg-red-50/50' : '' }}">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $borrowing->bookCopy?->accession_number ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div>
                                    <p class="text-gray-800">{{ $borrowing->borrower_name }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ $borrowing->borrower_type }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $borrowing->loan_type === 'classroom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($borrowing->loan_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 {{ $isOverdue ? 'text-red-600 font-medium' : 'text-gray-600' }}">
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($isOverdue)
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                        Overdue ({{ $borrowing->due_date->diffInDays(now()) }}d)
                                    </span>
                                @elseif($isDueToday)
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-amber-100 text-amber-700">Due Today</span>
                                @elseif($isDueSoon)
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">Due Soon</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">On Time</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('borrowing.return', $borrowing) }}" class="inline" onsubmit="return confirm('Process return for this book?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-lg hover:bg-primary-light transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                        Return
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-gray-200">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
