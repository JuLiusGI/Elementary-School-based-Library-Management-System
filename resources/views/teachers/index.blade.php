<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Teachers</h2>
    </x-slot>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('teachers.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="lg:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or employee ID..."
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
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary-light transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'grade_level', 'status']))
                    <a href="{{ route('teachers.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Teachers Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($teachers->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <p class="mt-3 text-gray-500 text-sm">No teachers found.</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Employee ID</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Name</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Email</th>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">Grade Level</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($teachers as $teacher)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs">{{ $teacher->employee_id ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('teachers.show', $teacher) }}" class="font-medium text-primary hover:underline">{{ $teacher->name }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $teacher->email }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $teacher->grade_level_label ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $teacher->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('teachers.show', $teacher) }}" class="text-gray-400 hover:text-primary" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 border-t border-gray-200">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
