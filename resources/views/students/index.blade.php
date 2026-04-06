<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Students</h2>
            <a href="{{ route('students.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Student
            </a>
        </div>
    </x-slot>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('students.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or LRN..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
            </div>
            <div>
                <select name="grade_level" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Grade Levels</option>
                    <option value="kinder" {{ request('grade_level') === 'kinder' ? 'selected' : '' }}>Kindergarten</option>
                    <option value="grade_1" {{ request('grade_level') === 'grade_1' ? 'selected' : '' }}>Grade 1</option>
                    <option value="grade_2" {{ request('grade_level') === 'grade_2' ? 'selected' : '' }}>Grade 2</option>
                    <option value="grade_3" {{ request('grade_level') === 'grade_3' ? 'selected' : '' }}>Grade 3</option>
                    <option value="grade_4" {{ request('grade_level') === 'grade_4' ? 'selected' : '' }}>Grade 4</option>
                    <option value="grade_5" {{ request('grade_level') === 'grade_5' ? 'selected' : '' }}>Grade 5</option>
                    <option value="grade_6" {{ request('grade_level') === 'grade_6' ? 'selected' : '' }}>Grade 6</option>
                </select>
            </div>
            <div>
                <select name="section" class="w-full rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Sections</option>
                    @foreach($sections as $section)
                        <option value="{{ $section }}" {{ request('section') === $section ? 'selected' : '' }}>{{ $section }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <select name="status" class="flex-1 rounded-lg border-gray-300 text-sm focus:border-primary focus:ring-primary">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-light transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'grade_level', 'section', 'status']))
                    <a href="{{ route('students.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($students->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No students found.</p>
                <a href="{{ route('students.create') }}" class="mt-3 inline-block text-sm text-primary hover:underline">Add your first student</a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">
                            <a href="{{ route('students.index', array_merge(request()->query(), ['sort' => 'lrn', 'dir' => request('sort') === 'lrn' && request('dir') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary">
                                LRN
                                @if(request('sort') === 'lrn')
                                    <span class="text-primary">{{ request('dir') === 'desc' ? '&#9660;' : '&#9650;' }}</span>
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">
                            <a href="{{ route('students.index', array_merge(request()->query(), ['sort' => 'last_name', 'dir' => request('sort', 'last_name') === 'last_name' && request('dir', 'asc') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary">
                                Name
                                @if(request('sort', 'last_name') === 'last_name')
                                    <span class="text-primary">{{ request('dir', 'asc') === 'desc' ? '&#9660;' : '&#9650;' }}</span>
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">
                            <a href="{{ route('students.index', array_merge(request()->query(), ['sort' => 'grade_level', 'dir' => request('sort') === 'grade_level' && request('dir') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-primary">
                                Grade Level
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Section</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Guardian</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs">{{ $student->lrn }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('students.show', $student) }}" class="font-medium text-primary hover:underline">{{ $student->last_name }}, {{ $student->first_name }}{{ $student->suffix ? ' '.$student->suffix : '' }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $student->grade_level_label }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $student->section ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $student->guardian_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $student->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('students.edit', $student) }}" class="text-gray-400 hover:text-primary" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-gray-200">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
