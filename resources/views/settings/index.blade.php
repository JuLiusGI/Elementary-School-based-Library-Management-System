<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">System Settings</h2>
    </x-slot>

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- School Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">School Information</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Basic school details used in reports and letters.</p>
                </div>
                <div class="p-5 grid grid-cols-2 gap-4">
                    <div>
                        <label for="school_name" class="block text-sm font-medium text-gray-700 mb-1">School Name</label>
                        <input type="text" name="school_name" id="school_name" value="{{ old('school_name', $settings['school_name']->value ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('school_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School ID</label>
                        <input type="text" name="school_id" id="school_id" value="{{ old('school_id', $settings['school_id']->value ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('school_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="col-span-2">
                        <label for="school_address" class="block text-sm font-medium text-gray-700 mb-1">School Address</label>
                        <input type="text" name="school_address" id="school_address" value="{{ old('school_address', $settings['school_address']->value ?? '') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary" placeholder="e.g. Barangay, Municipality, Province">
                        @error('school_address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Loan Periods --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Loan Periods</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Number of days each borrower type can keep a book.</p>
                </div>
                <div class="p-5 grid grid-cols-3 gap-4">
                    <div>
                        <label for="student_loan_days" class="block text-sm font-medium text-gray-700 mb-1">Student Loan Days</label>
                        <input type="number" name="student_loan_days" id="student_loan_days" min="1" max="30" value="{{ old('student_loan_days', $settings['student_loan_days']->value ?? 3) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('student_loan_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="teacher_loan_days" class="block text-sm font-medium text-gray-700 mb-1">Teacher Loan Days</label>
                        <input type="number" name="teacher_loan_days" id="teacher_loan_days" min="1" max="60" value="{{ old('teacher_loan_days', $settings['teacher_loan_days']->value ?? 7) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('teacher_loan_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="classroom_loan_days" class="block text-sm font-medium text-gray-700 mb-1">Classroom Loan Days</label>
                        <input type="number" name="classroom_loan_days" id="classroom_loan_days" min="1" max="365" value="{{ old('classroom_loan_days', $settings['classroom_loan_days']->value ?? 30) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('classroom_loan_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Borrowing Limits & Renewals --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Borrowing Limits & Renewals</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Maximum books and renewal allowances per borrower type.</p>
                </div>
                <div class="p-5 grid grid-cols-3 gap-4">
                    <div>
                        <label for="student_max_books" class="block text-sm font-medium text-gray-700 mb-1">Student Max Books</label>
                        <input type="number" name="student_max_books" id="student_max_books" min="1" max="10" value="{{ old('student_max_books', $settings['student_max_books']->value ?? 1) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('student_max_books') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="teacher_max_books" class="block text-sm font-medium text-gray-700 mb-1">Teacher Max Books</label>
                        <input type="number" name="teacher_max_books" id="teacher_max_books" min="1" max="20" value="{{ old('teacher_max_books', $settings['teacher_max_books']->value ?? 3) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('teacher_max_books') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="classroom_max_books" class="block text-sm font-medium text-gray-700 mb-1">Classroom Max Books</label>
                        <input type="number" name="classroom_max_books" id="classroom_max_books" min="1" max="50" value="{{ old('classroom_max_books', $settings['classroom_max_books']->value ?? 10) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('classroom_max_books') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="student_renewal_limit" class="block text-sm font-medium text-gray-700 mb-1">Student Renewal Limit</label>
                        <input type="number" name="student_renewal_limit" id="student_renewal_limit" min="0" max="5" value="{{ old('student_renewal_limit', $settings['student_renewal_limit']->value ?? 1) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('student_renewal_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="teacher_renewal_limit" class="block text-sm font-medium text-gray-700 mb-1">Teacher Renewal Limit</label>
                        <input type="number" name="teacher_renewal_limit" id="teacher_renewal_limit" min="0" max="5" value="{{ old('teacher_renewal_limit', $settings['teacher_renewal_limit']->value ?? 2) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('teacher_renewal_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Fines & Overdue --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Fines & Overdue</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Configure fine calculation and overdue behavior.</p>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="fine_per_day" class="block text-sm font-medium text-gray-700 mb-1">Fine Per Day (₱)</label>
                            <input type="number" name="fine_per_day" id="fine_per_day" min="0" max="100" step="0.50" value="{{ old('fine_per_day', $settings['fine_per_day']->value ?? 5) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('fine_per_day') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="fine_enabled" value="1" {{ old('fine_enabled', ($settings['fine_enabled']->value ?? 'true') === 'true' ? true : false) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="text-sm text-gray-700">Enable fine calculation</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="block_on_overdue" value="1" {{ old('block_on_overdue', ($settings['block_on_overdue']->value ?? 'true') === 'true' ? true : false) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="text-sm text-gray-700">Block borrowing when borrower has overdue books</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Reservations --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Reservations</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Configure book reservation behavior.</p>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="reservation_hold_days" class="block text-sm font-medium text-gray-700 mb-1">Hold Days After Available</label>
                            <input type="number" name="reservation_hold_days" id="reservation_hold_days" min="1" max="14" value="{{ old('reservation_hold_days', $settings['reservation_hold_days']->value ?? 2) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('reservation_hold_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="reservation_enabled" value="1" {{ old('reservation_enabled', ($settings['reservation_enabled']->value ?? 'true') === 'true' ? true : false) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary">
                        <span class="text-sm text-gray-700">Enable book reservations</span>
                    </label>
                </div>
            </div>

            {{-- Accession Numbers --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Accession Numbers</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Controls the auto-generated accession number format (prefix-sequential).</p>
                </div>
                <div class="p-5 grid grid-cols-3 gap-4">
                    <div>
                        <label for="accession_prefix" class="block text-sm font-medium text-gray-700 mb-1">Accession Prefix</label>
                        <input type="text" name="accession_prefix" id="accession_prefix" value="{{ old('accession_prefix', $settings['accession_prefix']->value ?? now()->year) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('accession_prefix') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Number Used</label>
                        <input type="text" value="{{ $settings['accession_last_number']->value ?? 0 }}" class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm text-gray-500" disabled>
                        <p class="text-xs text-gray-400 mt-1">Auto-incremented. Cannot be manually changed.</p>
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</x-app-layout>
