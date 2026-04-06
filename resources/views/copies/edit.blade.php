<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('books.show', $copy->book) }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Copy &mdash; {{ $copy->book->title }} (Copy {{ $copy->copy_number }})
            </h2>
        </div>
    </x-slot>

    <div class="max-w-xl">
        <form method="POST" action="{{ route('copies.update', $copy) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="mb-4 text-sm text-gray-500">
                    Accession Number: <span class="font-mono font-medium text-gray-800">{{ $copy->accession_number }}</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700">Condition</label>
                        <select name="condition" id="condition" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            @foreach(['new', 'good', 'fair', 'poor', 'damaged'] as $cond)
                                <option value="{{ $cond }}" {{ old('condition', $copy->condition) === $cond ? 'selected' : '' }}>{{ ucfirst($cond) }}</option>
                            @endforeach
                        </select>
                        @error('condition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="shelf_location" class="block text-sm font-medium text-gray-700">Shelf Location</label>
                        <input type="text" name="shelf_location" id="shelf_location" value="{{ old('shelf_location', $copy->shelf_location) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('shelf_location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">{{ old('notes', $copy->notes) }}</textarea>
                        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Update Copy
                </button>
                <a href="{{ route('books.show', $copy->book) }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
