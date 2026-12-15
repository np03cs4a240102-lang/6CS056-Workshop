<x-layouts.app title="Students">
    <div class="rounded-lg border border-gray-200 bg-white p-4 sm:p-6 shadow-sm">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Search and manage students.</p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer">
                Create Student
            </a>
        </div>

        <div class="mb-6 max-w-md">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] border-collapse text-left">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 text-sm text-gray-700">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <button type="button"
                    id="student-previous"
                    disabled
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <button type="button"
                    id="student-next"
                    disabled
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                Next
            </button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                return;
            }

            const rows = data.students.map(student => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                    <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${student.name}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${student.email}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${student.phone ?? ''}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="/students/${student.id}"
                               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                                View
                            </a>
                            <a href="/students/${student.id}/edit"
                               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700 cursor-pointer">
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
            `).join('');

            studentTableBody.innerHTML = rows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            currentStudentPage = currentPage;
            lastStudentPage = lastPage;

            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const search = studentSearchInput ? studentSearchInput.value.trim() : '';
            const params = new URLSearchParams({
                page: String(page),
                search: search,
            });

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderStudents(data);
                updateStudentPagination(data.current_page, data.last_page);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Error loading students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        nextButton?.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        previousButton?.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput?.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
