<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Book</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('books.store') }}" class="space-y-6">
            @csrf

            {{-- Book Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Book Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700">Author</label>
                        <input type="text" name="author" id="author" value="{{ old('author') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('author') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="publisher" class="block text-sm font-medium text-gray-700">Publisher</label>
                        <input type="text" name="publisher" id="publisher" value="{{ old('publisher') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('publisher') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN</label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('isbn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="publication_year" class="block text-sm font-medium text-gray-700">Publication Year</label>
                        <input type="number" name="publication_year" id="publication_year" value="{{ old('publication_year') }}" min="1900" max="{{ date('Y') + 1 }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('publication_year') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="edition" class="block text-sm font-medium text-gray-700">Edition</label>
                        <input type="text" name="edition" id="edition" value="{{ old('edition') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('edition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="material_type" class="block text-sm font-medium text-gray-700">Material Type <span class="text-red-500">*</span></label>
                        <select name="material_type" id="material_type" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="textbook" {{ old('material_type') === 'textbook' ? 'selected' : '' }}>Textbook</option>
                            <option value="fiction" {{ old('material_type') === 'fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="reference" {{ old('material_type') === 'reference' ? 'selected' : '' }}>Reference</option>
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
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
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
                                <option value="{{ $level->id }}" {{ old('grade_level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                            @endforeach
                        </select>
                        @error('grade_level_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Initial Copies --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Initial Copies</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="initial_copies" class="block text-sm font-medium text-gray-700">Number of Copies <span class="text-red-500">*</span></label>
                        <input type="number" name="initial_copies" id="initial_copies" value="{{ old('initial_copies', 1) }}" min="1" max="50" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('initial_copies') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700">Condition <span class="text-red-500">*</span></label>
                        <select name="condition" id="condition" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="new" {{ old('condition') === 'new' ? 'selected' : '' }}>New</option>
                            <option value="good" {{ old('condition', 'good') === 'good' ? 'selected' : '' }}>Good</option>
                            <option value="fair" {{ old('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                            <option value="poor" {{ old('condition') === 'poor' ? 'selected' : '' }}>Poor</option>
                            <option value="damaged" {{ old('condition') === 'damaged' ? 'selected' : '' }}>Damaged</option>
                        </select>
                        @error('condition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="acquisition_type" class="block text-sm font-medium text-gray-700">Acquisition Type <span class="text-red-500">*</span></label>
                        <select name="acquisition_type" id="acquisition_type" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="purchased" {{ old('acquisition_type') === 'purchased' ? 'selected' : '' }}>Purchased</option>
                            <option value="donated" {{ old('acquisition_type') === 'donated' ? 'selected' : '' }}>Donated</option>
                            <option value="deped_issued" {{ old('acquisition_type', 'deped_issued') === 'deped_issued' ? 'selected' : '' }}>DepEd Issued</option>
                            <option value="transferred" {{ old('acquisition_type') === 'transferred' ? 'selected' : '' }}>Transferred</option>
                        </select>
                        @error('acquisition_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="acquisition_date" class="block text-sm font-medium text-gray-700">Acquisition Date</label>
                        <input type="date" name="acquisition_date" id="acquisition_date" value="{{ old('acquisition_date', date('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('acquisition_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="shelf_location" class="block text-sm font-medium text-gray-700">Shelf Location</label>
                        <input type="text" name="shelf_location" id="shelf_location" value="{{ old('shelf_location') }}" placeholder="e.g., Shelf A-3"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('shelf_location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Save Book
                </button>
                <a href="{{ route('books.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
