<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Borrowing</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('borrowing.active') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Active Loans
                </a>
                <a href="{{ route('borrowing.history') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    History
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Checkout Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Checkout Book</h3>

            <form method="POST" action="{{ route('borrowing.checkout') }}" class="space-y-4" id="checkout-form">
                @csrf

                {{-- Book Search --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Book (search by accession no. or title)</label>
                    <div class="relative">
                        <input type="text" id="book-search" placeholder="Type accession number or title..." autocomplete="off"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        <div id="book-results" class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto"></div>
                    </div>
                    <input type="hidden" name="book_copy_id" id="book-copy-id">
                    <div id="book-selected" class="hidden mt-2 p-3 bg-green-50 border border-green-200 rounded-lg text-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800" id="selected-book-title"></p>
                                <p class="text-gray-500 text-xs">Accession: <span id="selected-book-accession" class="font-mono"></span></p>
                            </div>
                            <button type="button" onclick="clearBookSelection()" class="text-gray-400 hover:text-red-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    @error('book_copy_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Borrower Type --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Borrower Type</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="borrower_type" value="student" checked onchange="changeBorrowerType()"
                                class="text-primary focus:ring-primary">
                            <span class="text-sm">Student</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="borrower_type" value="teacher" onchange="changeBorrowerType()"
                                class="text-primary focus:ring-primary">
                            <span class="text-sm">Teacher</span>
                        </label>
                    </div>
                </div>

                {{-- Borrower Search --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Borrower (search by name or <span id="borrower-id-label">LRN</span>)</label>
                    <div class="relative">
                        <input type="text" id="borrower-search" placeholder="Type name or LRN..." autocomplete="off"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        <div id="borrower-results" class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto"></div>
                    </div>
                    <input type="hidden" name="borrower_id" id="borrower-id">
                    <div id="borrower-selected" class="hidden mt-2 p-3 bg-green-50 border border-green-200 rounded-lg text-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800" id="selected-borrower-name"></p>
                                <p class="text-gray-500 text-xs"><span id="selected-borrower-detail"></span></p>
                            </div>
                            <button type="button" onclick="clearBorrowerSelection()" class="text-gray-400 hover:text-red-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    @error('borrower_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Loan Type (teachers only) --}}
                <div id="loan-type-section" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Loan Type</label>
                    <select name="loan_type" id="loan-type" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        <option value="personal">Personal</option>
                        <option value="classroom">Classroom</option>
                    </select>
                </div>
                <input type="hidden" name="loan_type" value="personal" id="loan-type-hidden">

                <button type="submit" class="w-full px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Process Checkout
                </button>
            </form>
        </div>

        {{-- Quick Return --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Return Book</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search active loan (by accession no., title, or borrower)</label>
                <div class="relative">
                    <input type="text" id="return-search" placeholder="Type to search active loans..." autocomplete="off"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                </div>
            </div>

            <div id="return-results-list" class="mt-4 space-y-2">
                <p class="text-sm text-gray-500 text-center py-4">Search for a book or borrower to process a return.</p>
            </div>
        </div>
    </div>

    <script>
        let bookSearchTimeout, borrowerSearchTimeout, returnSearchTimeout;

        // Book search
        document.getElementById('book-search').addEventListener('input', function() {
            clearTimeout(bookSearchTimeout);
            const val = this.value.trim();
            if (val.length < 2) { document.getElementById('book-results').classList.add('hidden'); return; }
            bookSearchTimeout = setTimeout(() => {
                fetch(`{{ route('borrowing.search-book') }}?q=${encodeURIComponent(val)}`)
                    .then(r => r.json())
                    .then(data => {
                        const el = document.getElementById('book-results');
                        if (data.length === 0) {
                            el.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No available books found.</div>';
                        } else {
                            el.innerHTML = data.map(b => `
                                <div class="px-4 py-2 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0"
                                     onclick="selectBook(${b.id}, '${b.title.replace(/'/g, "\\'")}', '${b.accession_number}', ${b.copy_number})">
                                    <p class="text-sm font-medium text-gray-800">${b.title}</p>
                                    <p class="text-xs text-gray-500">Accession: <span class="font-mono">${b.accession_number}</span> &middot; Copy ${b.copy_number} &middot; ${b.condition}</p>
                                </div>
                            `).join('');
                        }
                        el.classList.remove('hidden');
                    });
            }, 300);
        });

        function selectBook(id, title, accession, copyNum) {
            document.getElementById('book-copy-id').value = id;
            document.getElementById('selected-book-title').textContent = title + ' (Copy ' + copyNum + ')';
            document.getElementById('selected-book-accession').textContent = accession;
            document.getElementById('book-selected').classList.remove('hidden');
            document.getElementById('book-search').value = '';
            document.getElementById('book-results').classList.add('hidden');
        }

        function clearBookSelection() {
            document.getElementById('book-copy-id').value = '';
            document.getElementById('book-selected').classList.add('hidden');
        }

        // Borrower type change
        function changeBorrowerType() {
            const type = document.querySelector('input[name="borrower_type"]:checked').value;
            document.getElementById('borrower-id-label').textContent = type === 'student' ? 'LRN' : 'Employee ID';
            document.getElementById('borrower-search').placeholder = type === 'student' ? 'Type name or LRN...' : 'Type name or Employee ID...';
            clearBorrowerSelection();

            if (type === 'teacher') {
                document.getElementById('loan-type-section').classList.remove('hidden');
                document.getElementById('loan-type-hidden').disabled = true;
            } else {
                document.getElementById('loan-type-section').classList.add('hidden');
                document.getElementById('loan-type-hidden').disabled = false;
            }
        }

        // Borrower search
        document.getElementById('borrower-search').addEventListener('input', function() {
            clearTimeout(borrowerSearchTimeout);
            const val = this.value.trim();
            if (val.length < 2) { document.getElementById('borrower-results').classList.add('hidden'); return; }
            const type = document.querySelector('input[name="borrower_type"]:checked').value;
            borrowerSearchTimeout = setTimeout(() => {
                fetch(`{{ route('borrowing.search-borrower') }}?q=${encodeURIComponent(val)}&type=${type}`)
                    .then(r => r.json())
                    .then(data => {
                        const el = document.getElementById('borrower-results');
                        if (data.length === 0) {
                            el.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No borrowers found.</div>';
                        } else {
                            el.innerHTML = data.map(b => `
                                <div class="px-4 py-2 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0"
                                     onclick="selectBorrower(${b.id}, '${b.name.replace(/'/g, "\\'")}', '${b.identifier || ''}', '${b.grade_level || ''}', '${b.section || ''}')">
                                    <p class="text-sm font-medium text-gray-800">${b.name}</p>
                                    <p class="text-xs text-gray-500">${b.identifier || ''} ${b.grade_level ? '&middot; ' + b.grade_level : ''} ${b.section ? '&middot; ' + b.section : ''}</p>
                                </div>
                            `).join('');
                        }
                        el.classList.remove('hidden');
                    });
            }, 300);
        });

        function selectBorrower(id, name, identifier, gradeLevel, section) {
            document.getElementById('borrower-id').value = id;
            document.getElementById('selected-borrower-name').textContent = name;
            let detail = identifier;
            if (gradeLevel) detail += ' \u00B7 ' + gradeLevel;
            if (section) detail += ' \u00B7 ' + section;
            document.getElementById('selected-borrower-detail').textContent = detail;
            document.getElementById('borrower-selected').classList.remove('hidden');
            document.getElementById('borrower-search').value = '';
            document.getElementById('borrower-results').classList.add('hidden');
        }

        function clearBorrowerSelection() {
            document.getElementById('borrower-id').value = '';
            document.getElementById('borrower-selected').classList.add('hidden');
        }

        // Return search
        document.getElementById('return-search').addEventListener('input', function() {
            clearTimeout(returnSearchTimeout);
            const val = this.value.trim();
            const el = document.getElementById('return-results-list');
            if (val.length < 2) {
                el.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">Search for a book or borrower to process a return.</p>';
                return;
            }
            returnSearchTimeout = setTimeout(() => {
                fetch(`{{ route('borrowing.active') }}?search=${encodeURIComponent(val)}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.text())
                .then(html => {
                    // Fallback: redirect to active page with search
                    window.location.href = `{{ route('borrowing.active') }}?search=${encodeURIComponent(val)}`;
                });
            }, 500);
        });

        // Close dropdowns on outside click
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#book-search') && !e.target.closest('#book-results')) {
                document.getElementById('book-results').classList.add('hidden');
            }
            if (!e.target.closest('#borrower-search') && !e.target.closest('#borrower-results')) {
                document.getElementById('borrower-results').classList.add('hidden');
            }
        });

        // Handle loan_type for form submission
        document.getElementById('checkout-form').addEventListener('submit', function() {
            const type = document.querySelector('input[name="borrower_type"]:checked').value;
            if (type === 'student') {
                document.getElementById('loan-type-hidden').disabled = false;
                document.getElementById('loan-type').disabled = true;
            } else {
                document.getElementById('loan-type-hidden').disabled = true;
                document.getElementById('loan-type').disabled = false;
            }
        });
    </script>
</x-app-layout>
