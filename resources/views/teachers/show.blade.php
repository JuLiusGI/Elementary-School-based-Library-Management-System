<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('teachers.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $teacher->name }}</h2>
            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $teacher->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $teacher->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Teacher Details & Borrowing History --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Teacher Details</h3>

                <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Name</dt>
                        <dd class="font-medium text-gray-800">{{ $teacher->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Employee ID</dt>
                        <dd class="font-mono font-medium text-gray-800">{{ $teacher->employee_id ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-800">{{ $teacher->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Grade Level</dt>
                        <dd class="font-medium text-gray-800">{{ $teacher->grade_level_label ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Borrowing History --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Borrowing History</h3>
                </div>

                @if($borrowings->isEmpty())
                    <div class="p-8 text-center text-sm text-gray-500">No borrowing history yet.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Book</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Accession No.</th>
                                <th class="text-center px-4 py-2.5 font-medium text-gray-600">Loan Type</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Borrowed</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Due</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Returned</th>
                                <th class="text-center px-4 py-2.5 font-medium text-gray-600">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($borrowings as $borrowing)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2.5">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs">{{ $borrowing->bookCopy?->accession_number ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full
                                            {{ $borrowing->loan_type === 'classroom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                            {{ ucfirst($borrowing->loan_type ?? 'personal') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $borrowing->borrowed_at?->format('M d, Y') }}</td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $borrowing->due_at?->format('M d, Y') }}</td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $borrowing->returned_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        @if($borrowing->returned_at)
                                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-700">Returned</span>
                                        @elseif($borrowing->due_at && $borrowing->due_at->isPast())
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
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Borrowing Summary</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Total Borrowed</dt>
                        <dd class="font-semibold text-gray-800">{{ $teacher->borrowings()->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Currently Borrowed</dt>
                        <dd class="font-semibold text-blue-600">{{ $teacher->borrowings()->whereNull('returned_at')->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Overdue</dt>
                        <dd class="font-semibold text-red-500">{{ $teacher->borrowings()->whereNull('returned_at')->where('due_at', '<', now())->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Personal Loans</dt>
                        <dd class="font-semibold text-gray-800">{{ $teacher->borrowings()->where('loan_type', 'personal')->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Classroom Loans</dt>
                        <dd class="font-semibold text-purple-600">{{ $teacher->borrowings()->where('loan_type', 'classroom')->count() }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Account Info</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-gray-500">Role</dt>
                        <dd class="text-gray-800 capitalize">{{ $teacher->role }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Joined</dt>
                        <dd class="text-gray-800">{{ $teacher->created_at->format('F d, Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
