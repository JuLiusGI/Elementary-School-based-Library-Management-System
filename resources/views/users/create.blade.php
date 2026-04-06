<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New User</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">User Information</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                            <select name="role" id="role" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                                <option value="">Select role...</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="librarian" {{ old('role') === 'librarian' ? 'selected' : '' }}>Librarian</option>
                                <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                            </select>
                            @error('role') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                            <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id') }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('employee_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="grade_level" class="block text-sm font-medium text-gray-700 mb-1">Grade Level <span class="text-xs text-gray-400">(for teachers)</span></label>
                        <select name="grade_level" id="grade_level" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            <option value="">None</option>
                            <option value="kinder" {{ old('grade_level') === 'kinder' ? 'selected' : '' }}>Kindergarten</option>
                            <option value="grade_1" {{ old('grade_level') === 'grade_1' ? 'selected' : '' }}>Grade 1</option>
                            <option value="grade_2" {{ old('grade_level') === 'grade_2' ? 'selected' : '' }}>Grade 2</option>
                            <option value="grade_3" {{ old('grade_level') === 'grade_3' ? 'selected' : '' }}>Grade 3</option>
                            <option value="grade_4" {{ old('grade_level') === 'grade_4' ? 'selected' : '' }}>Grade 4</option>
                            <option value="grade_5" {{ old('grade_level') === 'grade_5' ? 'selected' : '' }}>Grade 5</option>
                            <option value="grade_6" {{ old('grade_level') === 'grade_6' ? 'selected' : '' }}>Grade 6</option>
                        </select>
                        @error('grade_level') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">Create User</button>
                <a href="{{ route('users.index') }}" class="px-4 py-2.5 text-gray-600 text-sm hover:text-gray-800">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
