<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Books</h2>
            <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Book
            </a>
        </div>
    </x-slot>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('books.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, author, or ISBN..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
            </div>
            <div>
                <select name="subject_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="grade_level_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Grade Levels</option>
                    @foreach($gradeLevels as $level)
                        <option value="{{ $level->id }}" {{ request('grade_level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <select name="material_type" class="flex-1 rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Types</option>
                    <option value="textbook" {{ request('material_type') === 'textbook' ? 'selected' : '' }}>Textbook</option>
                    <option value="fiction" {{ request('material_type') === 'fiction' ? 'selected' : '' }}>Fiction</option>
                    <option value="reference" {{ request('material_type') === 'reference' ? 'selected' : '' }}>Reference</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-light transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'subject_id', 'grade_level_id', 'material_type', 'status']))
                    <a href="{{ route('books.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Books Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($books->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No books found.</p>
                <a href="{{ route('books.create') }}" class="mt-3 inline-block text-sm text-primary hover:underline">Add your first book</a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">
                            <a href="{{ route('books.index', array_merge(request()->query(), ['sort' => 'title', 'dir' => request('sort') === 'title' && request('dir') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary">
                                Title
                                @if(request('sort') === 'title')
                                    <span class="text-primary">{{ request('dir') === 'desc' ? '&#9660;' : '&#9650;' }}</span>
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">
                            <a href="{{ route('books.index', array_merge(request()->query(), ['sort' => 'author', 'dir' => request('sort') === 'author' && request('dir') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary">
                                Author
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Subject</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Grade Level</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Copies</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Available</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a href="{{ route('books.show', $book) }}" class="font-medium text-primary hover:underline">{{ $book->title }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $book->author ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $book->subject?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $book->gradeLevel?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full
                                    {{ $book->material_type === 'textbook' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $book->material_type === 'fiction' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $book->material_type === 'reference' ? 'bg-amber-100 text-amber-700' : '' }}">
                                    {{ ucfirst($book->material_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $book->total_copies }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="{{ $book->available_copies > 0 ? 'text-green-600' : 'text-red-500' }} font-medium">
                                    {{ $book->available_copies }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('books.edit', $book) }}" class="text-gray-400 hover:text-primary" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-gray-200">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
