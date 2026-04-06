<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Inventory Report --}}
        <a href="{{ route('reports.inventory') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Inventory Report</h3>
                    <p class="text-xs text-gray-500">Complete book collection overview</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Books by subject, grade level, condition, material type, and lost/damaged list.</p>
        </a>

        {{-- Circulation Report --}}
        <a href="{{ route('reports.circulation') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Circulation Report</h3>
                    <p class="text-xs text-gray-500">Borrowing activity statistics</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Monthly borrowing trends, top borrowers, student vs teacher breakdown.</p>
        </a>

        {{-- Popular Books --}}
        <a href="{{ route('reports.popular') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Popular Books</h3>
                    <p class="text-xs text-gray-500">Most borrowed titles</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Top 10/20 most borrowed books with date range filtering.</p>
        </a>

        {{-- Overdue Report --}}
        <a href="{{ route('reports.overdue') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Overdue & Fines</h3>
                    <p class="text-xs text-gray-500">Overdue history and fines summary</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Overdue statistics, fines collected/pending/waived, frequent overdue borrowers.</p>
        </a>

        {{-- Donations Report --}}
        <a href="{{ route('reports.donations') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Donations Report</h3>
                    <p class="text-xs text-gray-500">Donation tracking summary</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Donations received by donor, total books donated, acknowledgment status.</p>
        </a>

        {{-- Annual Report --}}
        <a href="{{ route('reports.annual') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-primary/30 transition group">
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary transition">Annual Report</h3>
                    <p class="text-xs text-gray-500">Complete yearly library summary</p>
                </div>
            </div>
            <p class="text-sm text-gray-600">Comprehensive annual report combining inventory, circulation, overdue, and donations.</p>
        </a>
    </div>
</x-app-layout>
