<x-layouts.app title="Students">
    
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-gray-500 mt-1">Manage and search your students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer inline-block text-center">
            Create Student
        </a>
    </div>

    <!-- Student Search -->
    <div class="mb-6">
        <label for="student-search"
               class="block text-sm font-medium text-gray-700 mb-1">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students by name..."
            class="block w-full max-w-md border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <!-- Student Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>

    <!-- Student Pagination -->
    <div id="student-pagination"
         class="flex flex-wrap items-center justify-center gap-4 mt-6">

        <button type="button"
                id="student-previous"
                disabled
                class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button type="button"
                id="student-next"
                disabled
                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>
    </div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;

    async function loadStudents(page = 1) {
        const search = document.querySelector('#student-search').value;

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        const url = `{{ route('students.data') }}?${params.toString()}`;

        try {
            const response = await fetch(url, {
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Failed to load students.');
            }

            const data = await response.json();

            document.querySelector('#student-table-body').innerHTML =
                renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            document.querySelector('#student-table-body').innerHTML =
                '<tr><td colspan="5">Error loading students.</td></tr>';
        }
    }

    
function renderStudents(data) {
    let studentTableRows = '';

    if (data.students.length === 0) {
        return `
            <tr>
                <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                    No students found.
                </td>
            </tr>
        `;
    }

    data.students.forEach(student => {
        studentTableRows += `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">${student.id}</td>
                <td class="px-4 py-3">${student.name}</td>
                <td class="px-4 py-3">${student.email}</td>
                <td class="px-4 py-3">${student.phone ?? ''}</td>

                <td class="px-4 py-3 whitespace-nowrap">
                    <a href="/students/${student.id}"
                       class="text-blue-600 hover:underline">
                        View
                    </a>

                    <a href="/students/${student.id}/edit"
                       class="text-blue-600 hover:underline ml-2">
                        Edit
                    </a>
                </td>
            </tr>
        `;
    });

    return studentTableRows;
}


    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled = currentStudentPage === lastStudentPage;

        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {

    // Load the first page when the page opens
    loadStudents(1);

    // Next button
    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous button
    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Search with debounce
    let studentSearchTimeout;

    document.querySelector('#student-search').addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 500);

    });

});
</script>
</x-layouts.app>