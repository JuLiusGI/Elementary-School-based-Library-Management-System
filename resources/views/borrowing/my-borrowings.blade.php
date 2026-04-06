<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Borrowings</h2>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($borrowings->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="mt-3 text-gray-500 text-sm">You have no borrowing records yet.</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Book</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Accession No.</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Loan Type</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Borrowed</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Due</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Returned</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($borrowings as $borrowing)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $borrowing->bookCopy?->accession_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $borrowing->loan_type === 'classroom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($borrowing->loan_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $borrowing->returned_at?->format('M d, Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($borrowing->returned_at)
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Returned</span>
                                @elseif($borrowing->due_date->isPast())
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-red-100 text-red-700">Overdue</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">Borrowed</span>
                                @endif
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
