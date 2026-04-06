<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Fine Management</h2>
    </x-slot>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Pending Fines</p>
            <p class="text-2xl font-bold text-red-600 mt-1">₱{{ number_format($pendingTotal - $pendingPaid, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Collected</p>
            <p class="text-2xl font-bold text-green-700 mt-1">₱{{ number_format($collectedTotal, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total Waived</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">₱{{ number_format($waivedTotal, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Partial Payments</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">₱{{ number_format($pendingPaid, 2) }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('fines.index') }}" class="flex items-center gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by book title or accession..." class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Partial</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="waived" {{ request('status') === 'waived' ? 'selected' : '' }}>Waived</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-dark">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('fines.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Fines Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Book</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Borrower</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Reason</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">Amount</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">Paid</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">Balance</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Date</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($fines as $fine)
                    <tr class="{{ in_array($fine->status, ['pending', 'partial']) ? 'bg-red-50/50' : '' }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $fine->borrowing->bookCopy->book->title ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $fine->borrowing->bookCopy->accession_number ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-900">{{ $fine->borrower_name }}</p>
                            <p class="text-xs text-gray-500 capitalize">{{ $fine->borrowing->borrower_type }}</p>
                        </td>
                        <td class="px-4 py-3 capitalize">{{ $fine->reason }}</td>
                        <td class="px-4 py-3 text-right font-medium">₱{{ number_format($fine->amount, 2) }}</td>
                        <td class="px-4 py-3 text-right">₱{{ number_format($fine->amount_paid, 2) }}</td>
                        <td class="px-4 py-3 text-right font-medium {{ (float)$fine->amount - (float)$fine->amount_paid > 0 ? 'text-red-600' : 'text-green-600' }}">
                            ₱{{ number_format((float)$fine->amount - (float)$fine->amount_paid, 2) }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($fine->status === 'pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Pending</span>
                            @elseif($fine->status === 'partial')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Partial</span>
                            @elseif($fine->status === 'paid')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Paid</span>
                            @elseif($fine->status === 'waived')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Waived</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-gray-500">
                            {{ $fine->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(in_array($fine->status, ['pending', 'partial']))
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Pay Button --}}
                                    <button onclick="openPayModal({{ $fine->id }}, {{ (float)$fine->amount - (float)$fine->amount_paid }})" class="px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Pay</button>

                                    {{-- Waive Button (admin only) --}}
                                    @if(auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('fines.waive', $fine) }}" onsubmit="return confirm('Waive this fine of ₱{{ number_format($fine->amount, 2) }}?')">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-600">Waive</button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-gray-400">--</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">No fines found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($fines->hasPages())
        <div class="mt-4">{{ $fines->links() }}</div>
    @endif

    {{-- Payment Modal --}}
    <div id="payModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-sm">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Record Payment</h3>
            <form id="payForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₱)</label>
                    <input type="number" name="amount" id="payAmount" step="0.01" min="0.01" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                    <p class="text-xs text-gray-500 mt-1">Remaining balance: ₱<span id="payBalance">0.00</span></p>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closePayModal()" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">Record Payment</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPayModal(fineId, balance) {
            const modal = document.getElementById('payModal');
            const form = document.getElementById('payForm');
            const amountInput = document.getElementById('payAmount');
            const balanceSpan = document.getElementById('payBalance');

            form.action = '{{ url("fines") }}/' + fineId + '/pay';
            amountInput.max = balance.toFixed(2);
            amountInput.value = balance.toFixed(2);
            balanceSpan.textContent = balance.toFixed(2);

            modal.classList.remove('hidden');
        }

        function closePayModal() {
            document.getElementById('payModal').classList.add('hidden');
        }

        document.getElementById('payModal').addEventListener('click', function(e) {
            if (e.target === this) closePayModal();
        });
    </script>
</x-app-layout>
