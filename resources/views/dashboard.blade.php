<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @if(auth()->user()->hasRole('admin', 'librarian'))
        {{-- ═══ ADMIN / LIBRARIAN DASHBOARD ═══ --}}
        <div class="space-y-6">
            {{-- Welcome + Quick Actions --}}
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-sm text-gray-500">Here's your library overview for today, {{ now()->format('F d, Y') }}.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('borrowing.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Borrow / Return
                    </a>
                    <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Search Books
                    </a>
                    @if($overdueBorrowings > 0)
                        <a href="{{ route('borrowing.overdue') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            View Overdue ({{ $overdueBorrowings }})
                        </a>
                    @endif
                </div>
            </div>

            {{-- Stats Cards Row 1 --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalTitles) }}</p>
                            <p class="text-sm text-gray-500">Book Titles</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($totalCopies) }}</p>
                            <p class="text-sm text-gray-500">Total Copies</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-green-700">{{ number_format($availableCopies) }}</p>
                            <p class="text-sm text-gray-500">Available</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-amber-600">{{ number_format($borrowedCopies) }}</p>
                            <p class="text-sm text-gray-500">Borrowed</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Cards Row 2 --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-blue-600">{{ number_format($activeBorrowings) }}</p>
                            <p class="text-sm text-gray-500">Active Loans</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('borrowing.overdue') }}" class="bg-white rounded-xl shadow-sm border {{ $overdueBorrowings > 0 ? 'border-red-300 ring-1 ring-red-200' : 'border-gray-200' }} p-5 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg {{ $overdueBorrowings > 0 ? 'bg-red-100' : 'bg-gray-100' }} flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 {{ $overdueBorrowings > 0 ? 'text-red-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $overdueBorrowings > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ number_format($overdueBorrowings) }}</p>
                            <p class="text-sm text-gray-500">Overdue</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('fines.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-orange-600">{{ $pendingFines > 0 ? '₱' . number_format($pendingFines, 2) : '₱0.00' }}</p>
                            <p class="text-sm text-gray-500">Pending Fines</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('reservations.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-purple-600">{{ $pendingReservations + $readyReservations }}</p>
                            <p class="text-sm text-gray-500">Reservations</p>
                            @if($readyReservations > 0)
                                <p class="text-xs text-green-600 font-medium mt-0.5">{{ $readyReservations }} ready for pickup</p>
                            @endif
                        </div>
                    </div>
                </a>

                <a href="{{ route('students.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-teal-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-teal-600">{{ number_format($totalStudents) }}</p>
                            <p class="text-sm text-gray-500">Students</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Bottom Grid: Popular Books + Recent Activity --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Popular Books This Month --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">Popular This Month</h3>
                        <a href="{{ route('reports.popular') }}" class="text-xs text-primary hover:underline">View full report</a>
                    </div>
                    @if($popularBooks->isNotEmpty())
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="text-left px-5 py-2 font-medium text-gray-500">Title</th>
                                    <th class="text-right px-5 py-2 font-medium text-gray-500">Borrows</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($popularBooks as $book)
                                    <tr>
                                        <td class="px-5 py-2.5">
                                            <p class="font-medium text-gray-800 truncate max-w-xs">{{ $book->title }}</p>
                                            <p class="text-xs text-gray-400">{{ $book->author ?? 'Unknown author' }}</p>
                                        </td>
                                        <td class="px-5 py-2.5 text-right">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-primary/10 text-primary">{{ $book->borrow_count }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-5 py-8 text-center text-gray-400 text-sm">
                            No borrowing activity this month.
                        </div>
                    @endif
                </div>

                {{-- Recent Activity --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">Recent Activity</h3>
                        <a href="{{ route('borrowing.history') }}" class="text-xs text-primary hover:underline">View all history</a>
                    </div>
                    @if($recentActivity->isNotEmpty())
                        <div class="divide-y divide-gray-50">
                            @foreach($recentActivity as $activity)
                                <div class="px-5 py-3 flex items-center gap-3">
                                    @if($activity->type === 'borrow')
                                        <div class="w-8 h-8 rounded-full {{ $activity->is_overdue ? 'bg-red-100' : 'bg-blue-100' }} flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 {{ $activity->is_overdue ? 'text-red-600' : 'text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-gray-800 truncate">
                                            <span class="font-medium">{{ $activity->borrower_name }}</span>
                                            <span class="text-gray-400">{{ $activity->type === 'borrow' ? 'borrowed' : 'returned' }}</span>
                                            <span class="font-medium">{{ $activity->book_title }}</span>
                                        </p>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            <span class="capitalize">{{ $activity->borrower_type }}</span>
                                            &middot; {{ $activity->date->format('M d, Y g:ia') }}
                                            @if($activity->is_overdue)
                                                &middot; <span class="text-red-500 font-medium">Overdue</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="px-5 py-8 text-center text-gray-400 text-sm">
                            No recent activity.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(auth()->user()->isTeacher())
        {{-- ═══ TEACHER DASHBOARD ═══ --}}
        <div class="space-y-6">
            {{-- Welcome --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Welcome, {{ Auth::user()->name }}!</h3>
                <p class="text-sm text-gray-500">{{ now()->format('F d, Y') }}</p>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-blue-600">{{ $myActiveBorrowings }}</p>
                            <p class="text-sm text-gray-500">Currently Borrowed</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border {{ $myOverdueBorrowings > 0 ? 'border-red-300 ring-1 ring-red-200' : 'border-gray-200' }} p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg {{ $myOverdueBorrowings > 0 ? 'bg-red-100' : 'bg-gray-100' }} flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 {{ $myOverdueBorrowings > 0 ? 'text-red-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $myOverdueBorrowings > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ $myOverdueBorrowings }}</p>
                            <p class="text-sm text-gray-500">Overdue</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800">{{ $myTotalBorrowings }}</p>
                            <p class="text-sm text-gray-500">Total Borrowings</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- My Current Books --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">My Current Books</h3>
                    <a href="{{ route('borrowing.my') }}" class="text-xs text-primary hover:underline">View all my borrowings</a>
                </div>
                @if($myCurrentBooks->isNotEmpty())
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left px-5 py-2 font-medium text-gray-500">Book</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-500">Accession #</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-500">Borrowed</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-500">Due Date</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($myCurrentBooks as $borrowing)
                                <tr>
                                    <td class="px-5 py-2.5">
                                        <p class="font-medium text-gray-800">{{ $borrowing->bookCopy?->book?->title ?? 'Unknown' }}</p>
                                    </td>
                                    <td class="px-5 py-2.5 text-gray-600 font-mono text-xs">{{ $borrowing->bookCopy?->accession_number }}</td>
                                    <td class="px-5 py-2.5 text-gray-600">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                                    <td class="px-5 py-2.5 text-gray-600">{{ $borrowing->due_date->format('M d, Y') }}</td>
                                    <td class="px-5 py-2.5">
                                        @if($borrowing->is_overdue)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Overdue</span>
                                        @elseif($borrowing->due_date->isToday())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Due Today</span>
                                        @elseif($borrowing->due_date->diffInDays(now()) <= 2)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Due Soon</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="px-5 py-8 text-center text-gray-400 text-sm">
                        You have no books currently borrowed.
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-app-layout>
