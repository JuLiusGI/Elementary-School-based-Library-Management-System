<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User — {{ $user->name }}</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl space-y-6">
        {{-- User Details --}}
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">User Information</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                            <select name="role" id="role" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="librarian" {{ old('role', $user->role) === 'librarian' ? 'selected' : '' }}>Librarian</option>
                                <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Teacher</option>
                            </select>
                            @error('role') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                            <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $user->employee_id) }}" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('employee_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="grade_level" class="block text-sm font-medium text-gray-700 mb-1">Grade Level <span class="text-xs text-gray-400">(for teachers)</span></label>
                        <select name="grade_level" id="grade_level" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            <option value="">None</option>
                            <option value="kinder" {{ old('grade_level', $user->grade_level) === 'kinder' ? 'selected' : '' }}>Kindergarten</option>
                            <option value="grade_1" {{ old('grade_level', $user->grade_level) === 'grade_1' ? 'selected' : '' }}>Grade 1</option>
                            <option value="grade_2" {{ old('grade_level', $user->grade_level) === 'grade_2' ? 'selected' : '' }}>Grade 2</option>
                            <option value="grade_3" {{ old('grade_level', $user->grade_level) === 'grade_3' ? 'selected' : '' }}>Grade 3</option>
                            <option value="grade_4" {{ old('grade_level', $user->grade_level) === 'grade_4' ? 'selected' : '' }}>Grade 4</option>
                            <option value="grade_5" {{ old('grade_level', $user->grade_level) === 'grade_5' ? 'selected' : '' }}>Grade 5</option>
                            <option value="grade_6" {{ old('grade_level', $user->grade_level) === 'grade_6' ? 'selected' : '' }}>Grade 6</option>
                        </select>
                        @error('grade_level') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition">Save Changes</button>
                <a href="{{ route('users.index') }}" class="px-4 py-2.5 text-gray-600 text-sm hover:text-gray-800">Cancel</a>
            </div>
        </form>

        {{-- Reset Password --}}
        <form method="POST" action="{{ route('users.reset-password', $user) }}">
            @csrf
            @method('PATCH')

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Reset Password</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Set a new password for this user.</p>
                </div>
                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="reset_password" class="block text-sm font-medium text-gray-700 mb-1">New Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="reset_password" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                            @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="reset_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" id="reset_password_confirmation" required class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="px-6 py-2.5 bg-amber-600 text-white text-sm font-medium rounded-lg hover:bg-amber-700 transition" onclick="return confirm('Reset password for {{ $user->name }}?')">Reset Password</button>
            </div>
        </form>

        {{-- Account Status --}}
        @if($user->id !== auth()->id())
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-800">Account Status</h3>
                </div>
                <div class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-700">This account is currently
                            <span class="font-medium {{ $user->is_active ? 'text-green-700' : 'text-red-600' }}">{{ $user->is_active ? 'active' : 'inactive' }}</span>.
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $user->is_active ? 'Deactivating will prevent the user from logging in.' : 'Activating will allow the user to log in again.' }}</p>
                    </div>
                    <form method="POST" action="{{ route('users.toggle-active', $user) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2 text-sm font-medium rounded-lg transition {{ $user->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}" onclick="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?')">
                            {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
