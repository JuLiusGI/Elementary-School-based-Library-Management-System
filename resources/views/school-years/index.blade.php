<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">School Years</h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Create New School Year --}}
        <div>
            <form method="POST" action="{{ route('school-years.store') }}">
                @csrf
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-semibold text-gray-800">Add School Year</h3>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g. 2026-2027" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('start_date') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('end_date') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full px-4 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">Create School Year</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- School Years List --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">All School Years</h3>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Period</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Students</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Borrowings</th>
                            <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                            <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($schoolYears as $sy)
                            <tr class="{{ $sy->is_archived ? 'bg-gray-50 opacity-60' : '' }}">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $sy->name }}</td>
                                <td class="px-4 py-3 text-gray-600 text-xs">
                                    {{ $sy->start_date->format('M d, Y') }} — {{ $sy->end_date->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">{{ number_format($sy->students_count) }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">{{ number_format($sy->borrowings_count) }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($sy->is_current)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Current</span>
                                    @elseif($sy->is_archived)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-200 text-gray-600">Archived</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Active</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if(!$sy->is_current && !$sy->is_archived)
                                            <form method="POST" action="{{ route('school-years.set-current', $sy) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2 py-1 text-xs font-medium text-green-700 bg-green-50 rounded hover:bg-green-100 transition" onclick="return confirm('Set {{ $sy->name }} as the current school year?')">Set Current</button>
                                            </form>
                                        @endif
                                        @if(!$sy->is_current && !$sy->is_archived)
                                            <form method="POST" action="{{ route('school-years.archive', $sy) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 transition" onclick="return confirm('Archive {{ $sy->name }}? This cannot be undone.')">Archive</button>
                                            </form>
                                        @endif
                                        @if($sy->is_current)
                                            <span class="text-xs text-gray-400">Current year</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">No school years found. Create one to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
