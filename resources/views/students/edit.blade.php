<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('students.show', $student) }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Student</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Student Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="lrn" class="block text-sm font-medium text-gray-700">LRN (Learner Reference Number) <span class="text-red-500">*</span></label>
                        <input type="text" name="lrn" id="lrn" value="{{ old('lrn', $student->lrn) }}" required maxlength="12"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary font-mono">
                        @error('lrn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $student->first_name) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="middle_name" class="block text-sm font-medium text-gray-700">Middle Name</label>
                        <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name', $student->middle_name) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('middle_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $student->last_name) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="suffix" class="block text-sm font-medium text-gray-700">Suffix</label>
                        <input type="text" name="suffix" id="suffix" value="{{ old('suffix', $student->suffix) }}" placeholder="Jr., III, etc."
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('suffix') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="grade_level" class="block text-sm font-medium text-gray-700">Grade Level <span class="text-red-500">*</span></label>
                        <select name="grade_level" id="grade_level" required
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="kinder" {{ old('grade_level', $student->grade_level) === 'kinder' ? 'selected' : '' }}>Kindergarten</option>
                            <option value="grade_1" {{ old('grade_level', $student->grade_level) === 'grade_1' ? 'selected' : '' }}>Grade 1</option>
                            <option value="grade_2" {{ old('grade_level', $student->grade_level) === 'grade_2' ? 'selected' : '' }}>Grade 2</option>
                            <option value="grade_3" {{ old('grade_level', $student->grade_level) === 'grade_3' ? 'selected' : '' }}>Grade 3</option>
                            <option value="grade_4" {{ old('grade_level', $student->grade_level) === 'grade_4' ? 'selected' : '' }}>Grade 4</option>
                            <option value="grade_5" {{ old('grade_level', $student->grade_level) === 'grade_5' ? 'selected' : '' }}>Grade 5</option>
                            <option value="grade_6" {{ old('grade_level', $student->grade_level) === 'grade_6' ? 'selected' : '' }}>Grade 6</option>
                        </select>
                        @error('grade_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
                        <input type="text" name="section" id="section" value="{{ old('section', $student->section) }}" placeholder="e.g., Narra"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('section') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="school_year_id" class="block text-sm font-medium text-gray-700">School Year</label>
                        <select name="school_year_id" id="school_year_id"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                            <option value="">-- Select School Year --</option>
                            @foreach($schoolYears as $sy)
                                <option value="{{ $sy->id }}" {{ old('school_year_id', $student->school_year_id) == $sy->id ? 'selected' : '' }}>
                                    {{ $sy->name }}{{ $sy->is_current ? ' (Current)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('school_year_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="flex items-center gap-2 mt-6">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $student->is_active) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="text-sm font-medium text-gray-700">Active Student</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Guardian Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Guardian Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="guardian_name" class="block text-sm font-medium text-gray-700">Guardian Name</label>
                        <input type="text" name="guardian_name" id="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('guardian_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="guardian_contact" class="block text-sm font-medium text-gray-700">Guardian Contact</label>
                        <input type="text" name="guardian_contact" id="guardian_contact" value="{{ old('guardian_contact', $student->guardian_contact) }}" placeholder="e.g., 09171234567"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                        @error('guardian_contact') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea name="address" id="address" rows="2"
                            class="mt-1 block w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">{{ old('address', $student->address) }}</textarea>
                        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                    Update Student
                </button>
                <a href="{{ route('students.show', $student) }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
