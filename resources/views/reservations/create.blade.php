<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">New Reservation</h2>
            <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                Back to Reservations
            </a>
        </div>
    </x-slot>

    <div class="max-w-xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('reservations.store') }}" class="space-y-4" id="reservation-form">
                @csrf

                {{-- Book Search --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Book (search unavailable books)</label>
                    <div class="relative">
                        <input type="text" id="book-search" placeholder="Search by title or author..." autocomplete="off"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary"
                            {{ $selectedBook ? 'disabled' : '' }}>
                        <div id="book-results" class="absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 hidden max-h-60 overflow-y-auto"></div>
                    </div>
                    <input type="hidden" name="book_id" id="book-id" value="{{ $selectedBook?->id }}">
                    <div id="book-selected" class="{{ $selectedBook ? '' : 'hidden' }} mt-2 p-3 bg-green-50 border border-green-200 rounded-lg text-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800" id="selected-book-title">{{ $selectedBook?->title }}</p>
                                <p class="text-gray-500 text-xs">{{ $selectedBook?->author }}</p>
                            </div>
                            <button type="button" onclick="clearBookSelection()" class="text-gray-400 hover:text-red-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    @error('book_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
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

                <button type="submit" class="w-full px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Create Reservation
                </button>
            </form>
        </div>
    </div>

    <script>
        let bookSearchTimeout, borrowerSearchTimeout;

        // Book search (only unavailable books)
        document.getElementById('book-search').addEventListener('input', function() {
            clearTimeout(bookSearchTimeout);
            const val = this.value.trim();
            if (val.length < 2) { document.getElementById('book-results').classList.add('hidden'); return; }
            bookSearchTimeout = setTimeout(() => {
                fetch(`{{ route('reservations.search-book') }}?q=${encodeURIComponent(val)}`)
                    .then(r => r.json())
                    .then(data => {
                        const el = document.getElementById('book-results');
                        if (data.length === 0) {
                            el.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No unavailable books found.</div>';
                        } else {
                            el.innerHTML = data.map(b => `
                                <div class="px-4 py-2 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 ${b.has_reservation ? 'opacity-50' : ''}"
                                     onclick="${b.has_reservation ? '' : `selectBook(${b.id}, '${b.title.replace(/'/g, "\\'")}', '${b.author.replace(/'/g, "\\'")}')`}">
                                    <p class="text-sm font-medium text-gray-800">${b.title}</p>
                                    <p class="text-xs text-gray-500">${b.author} &middot; ${b.total_copies} copies total</p>
                                    ${b.has_reservation ? '<p class="text-xs text-red-500 font-medium">Already has a reservation</p>' : ''}
                                </div>
                            `).join('');
                        }
                        el.classList.remove('hidden');
                    });
            }, 300);
        });

        function selectBook(id, title, author) {
            document.getElementById('book-id').value = id;
            document.getElementById('selected-book-title').innerHTML = `<span>${title}</span><br><span class="text-xs text-gray-500 font-normal">${author}</span>`;
            document.getElementById('book-selected').classList.remove('hidden');
            document.getElementById('book-search').value = '';
            document.getElementById('book-results').classList.add('hidden');
        }

        function clearBookSelection() {
            document.getElementById('book-id').value = '';
            document.getElementById('book-selected').classList.add('hidden');
            document.getElementById('book-search').disabled = false;
        }

        // Borrower type change
        function changeBorrowerType() {
            const type = document.querySelector('input[name="borrower_type"]:checked').value;
            document.getElementById('borrower-id-label').textContent = type === 'student' ? 'LRN' : 'Employee ID';
            document.getElementById('borrower-search').placeholder = type === 'student' ? 'Type name or LRN...' : 'Type name or Employee ID...';
            clearBorrowerSelection();
        }

        // Borrower search (reuses borrowing search endpoint)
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

        // Close dropdowns on outside click
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#book-search') && !e.target.closest('#book-results')) {
                document.getElementById('book-results').classList.add('hidden');
            }
            if (!e.target.closest('#borrower-search') && !e.target.closest('#borrower-results')) {
                document.getElementById('borrower-results').classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
