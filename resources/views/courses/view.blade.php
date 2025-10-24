<x-app-layout>
<div class="container mx-auto px-4 py-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Course List</h1>
        <a href="{{ route('courses.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Add New Course</a>
    </div>
    
    <div class="bg-white shadow-md rounded my-6">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <!-- <th class="py-3 px-6 text-left">ID</th> -->
                    <th class="py-3 px-6 text-left">Course Code</th>
                    <th class="py-3 px-6 text-left">Course Description</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @forelse($courses as $course)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <!-- <td class="py-3 px-6 text-left whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="font-medium">{{ $course->id }}</span>
                            </div>
                        </td> -->
                        <td class="py-3 px-6 text-left">
                            <div class="flex items-center">
                                <span class="font-medium">{{ $course->course_code }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-6 text-left">
                            <span class="line-clamp-2">{{ $course->course_description }}</span>
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex items-center justify-center space-x-3">
                                <!-- Edit Button -->
                                <a href="{{ route('courses.edit', $course->id) }}" 
                                class="text-yellow-500 hover:text-yellow-700 transition-colors duration-200"
                                title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete Form -->
                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-500 hover:text-red-700 transition-colors duration-200"
                                            onclick="return confirm('Are you sure you want to delete this course?')"
                                            title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Pagination Links -->
        <div class="px-6 py-4">
            {{ $courses->links('pagination::tailwind') }}
        </div>
    </div>

</div>

<style>
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }
    .pagination > * {
        margin: 0 0.2rem;
        padding: 0.4rem 0.8rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        background-color: #f1f5f9 !important;
        color: #4b5563;
        text-decoration: none;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }
    .pagination .active {
        background-color: #e2e8f0 !important;
        color: #1f2937;
        border-color: #cbd5e1;
        font-weight: 500;
    }
    .pagination a:hover {
        background-color: #e2e8f0 !important;
        color: #1f2937;
    }
    .pagination .disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

</x-app-layout>
