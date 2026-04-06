<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Donors</h2>
            <a href="{{ route('donors.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Donor
            </a>
        </div>
    </x-slot>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('donors.index') }}" class="flex items-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, contact person, or email..."
                class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            <select name="type" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Types</option>
                <option value="individual" {{ request('type') === 'individual' ? 'selected' : '' }}>Individual</option>
                <option value="organization" {{ request('type') === 'organization' ? 'selected' : '' }}>Organization</option>
                <option value="government" {{ request('type') === 'government' ? 'selected' : '' }}>Government</option>
                <option value="deped" {{ request('type') === 'deped' ? 'selected' : '' }}>DepEd</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Filter</button>
            @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('donors.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Donors Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($donors->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No donors found.</p>
                <a href="{{ route('donors.create') }}" class="mt-3 inline-block text-sm text-primary hover:underline">Add your first donor</a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Contact Person</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Contact</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Donations</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($donors as $donor)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $donor->name }}</p>
                                @if($donor->email)
                                    <p class="text-xs text-gray-500">{{ $donor->email }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $donor->type === 'deped' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $donor->type === 'government' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $donor->type === 'organization' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $donor->type === 'individual' ? 'bg-gray-100 text-gray-700' : '' }}
                                ">
                                    {{ ucfirst($donor->type === 'deped' ? 'DepEd' : $donor->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $donor->contact_person ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $donor->contact_number ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    {{ $donor->donations_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('donors.edit', $donor) }}" class="text-gray-400 hover:text-primary" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    @if($donor->donations_count === 0)
                                        <form method="POST" action="{{ route('donors.destroy', $donor) }}" onsubmit="return confirm('Delete donor {{ $donor->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-500" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($donors->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $donors->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
