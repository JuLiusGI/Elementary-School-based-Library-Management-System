<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $book->title }}</h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Are you sure you want to delete this book?')">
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
        {{-- Book Details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Book Details</h3>

                <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Title</dt>
                        <dd class="font-medium text-gray-800">{{ $book->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Author</dt>
                        <dd class="font-medium text-gray-800">{{ $book->author ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Publisher</dt>
                        <dd class="font-medium text-gray-800">{{ $book->publisher ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">ISBN</dt>
                        <dd class="font-medium text-gray-800">{{ $book->isbn ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Publication Year</dt>
                        <dd class="font-medium text-gray-800">{{ $book->publication_year ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Edition</dt>
                        <dd class="font-medium text-gray-800">{{ $book->edition ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Material Type</dt>
                        <dd>
                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full
                                {{ $book->material_type === 'textbook' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $book->material_type === 'fiction' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $book->material_type === 'reference' ? 'bg-amber-100 text-amber-700' : '' }}">
                                {{ ucfirst($book->material_type) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Subject</dt>
                        <dd class="font-medium text-gray-800">{{ $book->subject?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Grade Level</dt>
                        <dd class="font-medium text-gray-800">{{ $book->gradeLevel?->name ?? '-' }}</dd>
                    </div>
                </dl>

                @if($book->description)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <dt class="text-sm text-gray-500 mb-1">Description</dt>
                        <dd class="text-sm text-gray-700">{{ $book->description }}</dd>
                    </div>
                @endif
            </div>

            {{-- Copies Table --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Copies ({{ $book->copies->count() }})</h3>
                    <button onclick="document.getElementById('add-copy-form').classList.toggle('hidden')"
                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-lg hover:bg-primary-light transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Copies
                    </button>
                </div>

                {{-- Add Copy Form (hidden by default) --}}
                <div id="add-copy-form" class="hidden px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <form method="POST" action="{{ route('books.copies.store', $book) }}" class="grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Copies</label>
                            <input type="number" name="copies" value="1" min="1" max="50" required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Condition</label>
                            <select name="condition" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                                <option value="new">New</option>
                                <option value="good" selected>Good</option>
                                <option value="fair">Fair</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Acquisition</label>
                            <select name="acquisition_type" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                                <option value="purchased">Purchased</option>
                                <option value="donated">Donated</option>
                                <option value="deped_issued">DepEd</option>
                                <option value="transferred">Transferred</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Date</label>
                            <input type="date" name="acquisition_date" value="{{ date('Y-m-d') }}"
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <button type="submit" class="w-full px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                                Add
                            </button>
                        </div>
                    </form>
                </div>

                @if($book->copies->isEmpty())
                    <div class="p-8 text-center text-sm text-gray-500">No copies registered yet.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Copy #</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Accession No.</th>
                                <th class="text-center px-4 py-2.5 font-medium text-gray-600">Condition</th>
                                <th class="text-center px-4 py-2.5 font-medium text-gray-600">Status</th>
                                <th class="text-left px-4 py-2.5 font-medium text-gray-600">Location</th>
                                <th class="text-right px-4 py-2.5 font-medium text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($book->copies as $copy)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2.5">Copy {{ $copy->copy_number }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs">{{ $copy->accession_number }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="inline-block px-2 py-0.5 text-xs rounded-full
                                            {{ $copy->condition === 'new' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $copy->condition === 'good' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $copy->condition === 'fair' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                            {{ $copy->condition === 'poor' ? 'bg-orange-100 text-orange-700' : '' }}
                                            {{ $copy->condition === 'damaged' ? 'bg-red-100 text-red-700' : '' }}">
                                            {{ ucfirst($copy->condition) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full
                                            {{ $copy->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $copy->status === 'borrowed' ? 'bg-blue-100 text-blue-700' : '' }}
                                            {{ $copy->status === 'reserved' ? 'bg-purple-100 text-purple-700' : '' }}
                                            {{ $copy->status === 'lost' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $copy->status === 'damaged' ? 'bg-orange-100 text-orange-700' : '' }}
                                            {{ $copy->status === 'withdrawn' ? 'bg-gray-100 text-gray-700' : '' }}">
                                            {{ ucfirst($copy->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $copy->shelf_location ?? '-' }}</td>
                                    <td class="px-4 py-2.5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('copies.edit', $copy) }}" class="text-gray-400 hover:text-primary p-1" title="Edit copy">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            @if($copy->status === 'available')
                                                <form method="POST" action="{{ route('copies.status', $copy) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="lost">
                                                    <button type="submit" class="text-gray-400 hover:text-red-500 p-1" title="Mark as Lost" onclick="return confirm('Mark this copy as lost?')">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                            @if(in_array($copy->status, ['lost', 'damaged', 'withdrawn']))
                                                <form method="POST" action="{{ route('copies.status', $copy) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="available">
                                                    <button type="submit" class="text-gray-400 hover:text-green-600 p-1" title="Restore to Available">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        {{-- Sidebar Stats --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Copy Statistics</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Total Copies</dt>
                        <dd class="font-semibold text-gray-800">{{ $book->total_copies }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Available</dt>
                        <dd class="font-semibold text-green-600">{{ $book->available_copies }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Borrowed</dt>
                        <dd class="font-semibold text-blue-600">{{ $book->copies->where('status', 'borrowed')->count() }}</dd>
                    </div>
                    @if($book->copies->where('status', 'lost')->count() > 0)
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Lost</dt>
                            <dd class="font-semibold text-red-500">{{ $book->copies->where('status', 'lost')->count() }}</dd>
                        </div>
                    @endif
                    @if($book->copies->where('status', 'damaged')->count() > 0)
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Damaged</dt>
                            <dd class="font-semibold text-orange-500">{{ $book->copies->where('status', 'damaged')->count() }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Record Info</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-gray-500">Added</dt>
                        <dd class="text-gray-800">{{ $book->created_at->format('F d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Last Updated</dt>
                        <dd class="text-gray-800">{{ $book->updated_at->format('F d, Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
