<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    <div class="form-group" style="margin-top: 12px;">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name...">
    </div>
    <p id="course-search-error" role="alert" hidden></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (In Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2) }}</td>
                <td>{{ ucfirst($course->difficulty) }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', $course)" />
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const searchError = document.querySelector('#course-search-error');
        const courseSearchUrl = @json(route('courses.search'));
        let courseSearchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            courseController?.abort();
            const controller = new AbortController();
            courseController = controller;
            const params = new URLSearchParams({ search });
            searchError.hidden = true;
            searchError.textContent = '';

            try {
                const response = await fetch(`${courseSearchUrl}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Course search failed (${response.status}).`);
                }

                const courses = await response.json();

                if (courseController !== controller) {
                    return;
                }

                courseResults.innerHTML = courses.length > 0
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="6">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                if (courseController === controller) {
                    searchError.textContent = 'Unable to search courses. Please try again.';
                    searchError.hidden = false;
                }
            }
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(courseSearchTimeout);
            courseController?.abort();
            courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty.charAt(0).toUpperCase() + course.difficulty.slice(1))}</td>
                    <td>
                        <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                        <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>
                        <form action="/courses/${encodeURIComponent(course.id)}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>