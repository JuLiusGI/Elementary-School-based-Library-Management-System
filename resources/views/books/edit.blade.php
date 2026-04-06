<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('books.show', $book) }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Book</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Book Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
                        <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('author') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="publisher" class="block text-sm font-medium text-gray-700">Publisher</label>
                        <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('publisher') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN</label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('isbn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="publication_year" class="block text-sm font-medium text-gray-700">Publication Year</label>
                        <input type="number" name="publication_year" id="publication_year" value="{{ old('publication_year', $book->publication_year) }}" min="1900" max="{{ date('Y') + 1 }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('publication_year') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="edition" class="block text-sm font-medium text-gray-700">Edition</label>
                        <input type="text" name="edition" id="edition" value="{{ old('edition', $book->edition) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('edition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="material_type" class="block text-sm font-medium text-gray-700">Material Type <span class="text-red-500">*</span></label>
                        <select name="material_type" id="material_type" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="textbook" {{ old('material_type', $book->material_type) === 'textbook' ? 'selected' : '' }}>Textbook</option>
                            <option value="fiction" {{ old('material_type', $book->material_type) === 'fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="reference" {{ old('material_type', $book->material_type) === 'reference' ? 'selected' : '' }}>Reference</option>
                        </select>
                        @error('material_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700">Subject</label>
                        <select name="subject_id" id="subject_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="">-- Select Subject --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id', $book->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="grade_level_id" class="block text-sm font-medium text-gray-700">Grade Level</label>
                        <select name="grade_level_id" id="grade_level_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="">-- Select Grade Level --</option>
                            @foreach($gradeLevels as $level)
                                <option value="{{ $level->id }}" {{ old('grade_level_id', $book->grade_level_id) == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                            @endforeach
                        </select>
                        @error('grade_level_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">{{ old('description', $book->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Update Book
                </button>
                <a href="{{ route('books.show', $book) }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
