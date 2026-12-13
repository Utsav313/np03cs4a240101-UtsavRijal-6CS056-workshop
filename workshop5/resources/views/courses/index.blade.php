@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Courses</h2>

    <a href="{{ route('courses.create') }}"
       class="btn btn-primary">
        + Add Course
    </a>
</div>

<div class="mb-3">
    <input type="search"
           id="course-search"
           class="form-control"
           maxlength="255"
           placeholder="Search courses by name...">
</div>

<div id="search-loading" class="text-muted mb-3" hidden>
    Loading courses...
</div>

<div id="search-error" class="alert alert-danger" hidden></div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results"></tbody>
    </table>
</div>

<div id="pagination" class="d-flex gap-2 flex-wrap"></div>

<script>
    const endpoint = @json(route('courses.data'));
    const baseUrl = @json(url('/courses'));
    const csrfToken = @json(csrf_token());

    const searchInput = document.getElementById('course-search');
    const results = document.getElementById('course-results');
    const pagination = document.getElementById('pagination');
    const loading = document.getElementById('search-loading');
    const errorBox = document.getElementById('search-error');

    let debounceTimer;
    let controller;
    let requestId = 0;

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function loadCourses(page = 1) {

        const currentId = ++requestId;

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        loading.hidden = false;
        errorBox.hidden = true;

        try {
            const url = new URL(endpoint);

            url.searchParams.set('page', page);

            if (searchInput.value.trim()) {
                url.searchParams.set(
                    'search',
                    searchInput.value.trim()
                );
            }

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal
            });

            if (!response.ok || response.redirected) {
                throw new Error('Unable to load courses.');
            }

            const data = await response.json();

            if (currentId !== requestId) return;

            results.innerHTML = '';

            if (data.courses.length === 0) {
                results.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center">
                            No courses found.
                        </td>
                    </tr>
                `;
            }

            data.courses.forEach(course => {

                const active = course.is_active === true ||
                    Number(course.is_active) === 1;

                results.innerHTML += `
                    <tr>
                        <td>${Number(course.id)}</td>

                        <td>${escapeHtml(course.name)}</td>

                        <td>${escapeHtml(course.duration)} weeks</td>

                        <td>
                            NPR ${Number(course.fee).toLocaleString()}
                        </td>

                        <td>${escapeHtml(course.difficulty)}</td>

                        <td>
                            <span class="badge ${active
                                ? 'bg-success'
                                : 'bg-secondary'}">

                                ${active ? 'Active' : 'Inactive'}
                            </span>
                        </td>

                        <td>
                            <a href="${baseUrl}/${Number(course.id)}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="${baseUrl}/${Number(course.id)}/edit"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="${baseUrl}/${Number(course.id)}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this course?')">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            renderPagination(
                data.current_page,
                data.last_page
            );

        } catch (error) {

            if (error.name !== 'AbortError' &&
                currentId === requestId) {

                errorBox.textContent = error.message;
                errorBox.hidden = false;
            }

        } finally {

            if (currentId === requestId) {
                loading.hidden = true;
            }
        }
    }

    function renderPagination(currentPage, lastPage) {

        pagination.innerHTML = '';

        for (let page = 1; page <= lastPage; page++) {

            const button = document.createElement('button');

            button.type = 'button';

            button.className = page === currentPage
                ? 'btn btn-primary btn-sm'
                : 'btn btn-outline-primary btn-sm';

            button.textContent = page;

            button.addEventListener('click', function () {
                loadCourses(page);
            });

            pagination.appendChild(button);
        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        requestId++;

        if (controller) controller.abort();

        loading.hidden = true;

        debounceTimer = setTimeout(function () {
            loadCourses(1);
        }, 300);
    });

    loadCourses(1);
</script>

@endsection