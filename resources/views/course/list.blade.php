<x-layouts.app title="Courses">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-gray-500 mt-1">Manage and search your courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer inline-block text-center">
            Create Course
        </a>
    </div>

    <!-- Course Search -->
    <div class="mb-6">
        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full max-w-md border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <!-- Course Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="text-blue-600 hover:underline">View</a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="text-blue-600 hover:underline ml-2">Edit</a>

                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {

        // Cancel the previous request
        if (courseController) {
            courseController.abort();
        }

        // Create a new AbortController
        courseController = new AbortController();

        // Build URL with search parameter
        const params = new URLSearchParams({
            search: search
        });

        const url = `{{ route('courses.search') }}?${params.toString()}`;

        try {
            // Send Fetch request
            const response = await fetch(url, {
                signal: courseController.signal
            });

            // Check response status
            if (!response.ok) {
                throw new Error('Failed to search courses.');
            }

            // Convert response to JSON
            const courses = await response.json();

            // Display matching courses
            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses
                .map(course => buildTableRow(course))
                .join('');

        } catch (error) {

            // Ignore cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">Unable to load courses. Please try again.</td>
                </tr>
            `;
        }
    }

    // Debounced search input
    searchInput.addEventListener('input', function () {

        // Clear previous timeout
        clearTimeout(searchTimeout);

        // Wait 500ms before searching
        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 500);
    });

    // Build course table row
    function buildTableRow(course) {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

        return `
    <tr class="hover:bg-gray-50">
        <td class="px-4 py-3">${course.id}</td>
        <td class="px-4 py-3">${course.name}</td>
        <td class="px-4 py-3">${course.duration} weeks</td>
        <td class="px-4 py-3">${Number(course.fee).toFixed(2)}</td>
        <td class="px-4 py-3">${course.difficulty}</td>
        <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

        <td class="px-4 py-3 whitespace-nowrap">
            <a href="/courses/${course.id}"
               class="text-blue-600 hover:underline">View</a>

            <a href="/courses/${course.id}/edit"
               class="text-blue-600 hover:underline ml-2">Edit</a>

            <form action="/courses/${course.id}"
                  method="POST"
                  class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="DELETE">

                <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 cursor-pointer">
                    Delete
                </button>
            </form>
        </td>
    </tr>
`;
    }
</script>
</x-layouts.app>

