<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group" style="margin-top: 12px;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students...">
    </div>
    <p id="student-search-error" role="alert" hidden></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 12px;">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn" disabled>Next</button>
    </div>

    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchError = document.querySelector('#student-search-error');
        const studentDataUrl = @json(route('students.data'));
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            const controller = new AbortController();
            studentController = controller;

            const params = new URLSearchParams({
                search: studentSearch.value,
                page: String(page),
            });
            studentSearchError.hidden = true;
            studentSearchError.textContent = '';

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed (${response.status}).`);
                }

                const data = await response.json();

                if (studentController !== controller) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                if (studentController === controller) {
                    studentSearchError.textContent = 'Unable to load students. Please try again.';
                    studentSearchError.hidden = false;
                }
            }
        }

        function renderStudents(data) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (data.students.length === 0) {
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map((student) => `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">View</a>
                        <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                        <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        document.querySelector('#student-next').addEventListener('click', function() {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function() {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', function() {
            clearTimeout(studentSearchTimeout);
            studentController?.abort();
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });
    </script>
</x-layouts.app>