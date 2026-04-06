<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('donations.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Record New Donation</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('donations.store') }}" class="space-y-6">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Donation Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="donor_id" class="block text-sm font-medium text-gray-700">Donor <span class="text-red-500">*</span></label>
                        <div class="flex gap-2">
                            <select name="donor_id" id="donor_id" required
                                class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                                <option value="">-- Select Donor --</option>
                                @foreach($donors as $donor)
                                    <option value="{{ $donor->id }}" {{ old('donor_id') == $donor->id ? 'selected' : '' }}>
                                        {{ $donor->name }} ({{ ucfirst($donor->type === 'deped' ? 'DepEd' : $donor->type) }})
                                    </option>
                                @endforeach
                            </select>
                            <a href="{{ route('donors.create') }}" class="mt-1 inline-flex items-center px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 whitespace-nowrap" title="Add new donor">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </a>
                        </div>
                        @error('donor_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="donation_date" class="block text-sm font-medium text-gray-700">Donation Date <span class="text-red-500">*</span></label>
                        <input type="date" name="donation_date" id="donation_date" value="{{ old('donation_date', now()->format('Y-m-d')) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('donation_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="total_books" class="block text-sm font-medium text-gray-700">Total Books Donated <span class="text-red-500">*</span></label>
                        <input type="number" name="total_books" id="total_books" value="{{ old('total_books', 0) }}" min="0" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('total_books') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description / Notes</label>
                        <textarea name="description" id="description" rows="3" placeholder="Describe the donated materials..."
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <p class="text-sm text-gray-500">
                After recording, you can link individual book copies to this donation when adding or editing copies.
            </p>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Record Donation
                </button>
                <a href="{{ route('donations.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
