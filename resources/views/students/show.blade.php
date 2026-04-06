<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $student->full_name }}</h2>
                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $student->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Are you sure you want to delete this student?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 border border-red-300 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Student Details & Borrowing History --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Details</h3>

                <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">LRN</dt>
                        <dd class="font-mono font-medium text-gray-800">{{ $student->lrn }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Full Name</dt>
                        <dd class="font-medium text-gray-800">{{ $student->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Grade Level</dt>
                        <dd class="font-medium text-gray-800">{{ $student->grade_level_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Section</dt>
                        <dd class="font-medium text-gray-800">{{ $student->section ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">School Year</dt>
                        <dd class="font-medium text-gray-800">{{ $student->schoolYear?->name ?? '-' }}</dd>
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
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Guardian Info</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-gray-500">Guardian Name</dt>
                        <dd class="text-gray-800">{{ $student->guardian_name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Contact</dt>
                        <dd class="text-gray-800">{{ $student->guardian_contact ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Address</dt>
                        <dd class="text-gray-800">{{ $student->address ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Borrowing Summary</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Total Borrowed</dt>
                        <dd class="font-semibold text-gray-800">{{ $student->borrowings()->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Currently Borrowed</dt>
                        <dd class="font-semibold text-blue-600">{{ $student->borrowings()->whereNull('returned_at')->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Overdue</dt>
                        <dd class="font-semibold text-red-500">{{ $student->borrowings()->whereNull('returned_at')->where('due_at', '<', now())->count() }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Record Info</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-gray-500">Added</dt>
                        <dd class="text-gray-800">{{ $student->created_at->format('F d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Last Updated</dt>
                        <dd class="text-gray-800">{{ $student->updated_at->format('F d, Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
