<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Popular Books</h2>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </x-slot>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 print:hidden">
        <form method="GET" action="{{ route('reports.popular') }}" class="flex items-center gap-4">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Show Top</label>
                <select name="limit" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                    <option value="10" {{ $limit == 10 ? 'selected' : '' }}>Top 10</option>
                    <option value="20" {{ $limit == 20 ? 'selected' : '' }}>Top 20</option>
                    <option value="50" {{ $limit == 50 ? 'selected' : '' }}>Top 50</option>
                </select>
            </div>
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
                    <a href="{{ route('reports.popular', ['limit' => $limit]) }}" class="text-sm text-gray-500 hover:text-gray-700">Clear Dates</a>
                </div>
            @endif
        </form>
    </div>

    {{-- Popular Books Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
            <h3 class="font-semibold text-gray-800">
                Top {{ $limit }} Most Borrowed Books
                @if($startDate && $endDate)
                    <span class="text-sm font-normal text-gray-500">({{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }})</span>
                @endif
            </h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">Rank</th>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">Title</th>
                    <th class="text-left px-4 py-2 font-medium text-gray-600">Author</th>
                    <th class="text-right px-4 py-2 font-medium text-gray-600">Times Borrowed</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($books as $index => $book)
                    <tr class="{{ $index < 3 ? 'bg-amber-50/50' : '' }}">
                        <td class="px-4 py-2">
                            @if($index < 3)
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold
                                    {{ $index === 0 ? 'bg-amber-400 text-white' : '' }}
                                    {{ $index === 1 ? 'bg-gray-300 text-gray-700' : '' }}
                                    {{ $index === 2 ? 'bg-amber-600 text-white' : '' }}
                                ">{{ $index + 1 }}</span>
                            @else
                                <span class="text-gray-500 pl-1.5">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 font-medium text-gray-800">{{ $book->title }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $book->author ?? '-' }}</td>
                        <td class="px-4 py-2 text-right font-bold text-primary">{{ $book->borrow_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">No borrowing data found for the selected period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
