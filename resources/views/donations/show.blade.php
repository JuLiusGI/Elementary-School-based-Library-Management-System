<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('donations.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Donation Details</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        {{-- Donation Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-start justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Donation from {{ $donation->donor->name }}</h3>
                <div class="flex items-center gap-2">
                    @if(!$donation->acknowledgment_sent)
                        <form method="POST" action="{{ route('donations.acknowledge', $donation) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700" onclick="return confirm('Mark this donation as acknowledged?')">
                                Mark Acknowledged
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                            Acknowledged {{ $donation->acknowledgment_date?->format('M d, Y') }}
                        </span>
                    @endif
                    <a href="{{ route('donations.acknowledgment', $donation) }}" target="_blank"
                        class="px-3 py-1.5 border border-gray-300 text-gray-600 text-xs rounded-lg hover:bg-gray-50">
                        Print Letter
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Donor</p>
                    <p class="font-medium text-gray-900">{{ $donation->donor->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ $donation->donor->type === 'deped' ? 'DepEd' : ucfirst($donation->donor->type) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Date</p>
                    <p class="font-medium text-gray-900">{{ $donation->donation_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Books</p>
                    <p class="font-medium text-gray-900">{{ $donation->total_books }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Received By</p>
                    <p class="font-medium text-gray-900">{{ $donation->receivedByUser->name ?? '-' }}</p>
                </div>
            </div>

            @if($donation->description)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 mb-1">Description</p>
                    <p class="text-sm text-gray-700">{{ $donation->description }}</p>
                </div>
            @endif
        </div>

        {{-- Linked Book Copies --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Linked Book Copies ({{ $donation->bookCopies->count() }})</h3>
                <p class="text-xs text-gray-500 mt-1">Book copies linked to this donation via the donation_id field when adding or editing copies.</p>
            </div>

            @if($donation->bookCopies->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-gray-500 text-sm">No book copies linked to this donation yet.</p>
                    <p class="text-xs text-gray-400 mt-1">Link copies by selecting this donation when adding or editing book copies.</p>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Accession No.</th>
                            <th class="text-left px-4 py-3 font-medium text-gray-600">Book Title</th>
                            <th class="text-center px-4 py-3 font-medium text-gray-600">Condition</th>
                            <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($donation->bookCopies as $copy)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs">{{ $copy->accession_number }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $copy->book->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $copy->book->author }}</p>
                                </td>
                                <td class="px-4 py-3 text-center capitalize text-gray-600">{{ $copy->condition }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ $copy->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $copy->status === 'borrowed' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ in_array($copy->status, ['lost', 'damaged', 'withdrawn']) ? 'bg-red-100 text-red-700' : '' }}
                                        {{ $copy->status === 'reserved' ? 'bg-amber-100 text-amber-700' : '' }}
                                    ">
                                        {{ ucfirst($copy->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-app-layout>
