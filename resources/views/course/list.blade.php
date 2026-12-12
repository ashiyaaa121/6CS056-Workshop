<x-layouts.app title="Courses">

    <h1>Courses</h1>

        <!-- Create Course Button -->
    <div style="margin-bottom: 25px;">
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <!-- Course Search -->
    <div class="form-group" style="margin-bottom: 25px;">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            style="display: block; width: 100%; max-width: 350px; margin-top: 8px; padding: 10px;"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.duration} weeks</td>
                <td>${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden"
                               name="_token"
                               value="${csrfToken}">

                        <input type="hidden"
                               name="_method"
                               value="DELETE">

                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
</x-layouts.app>

