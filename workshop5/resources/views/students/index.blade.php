@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Students</h2>

    <a href="{{ route('students.create') }}"
       class="btn btn-primary">
        + Add Student
    </a>
</div>

<div class="mb-3">
    <input type="search"
           id="student-search"
           class="form-control"
           maxlength="255"
           placeholder="Search students by name, email or phone...">
</div>

<div id="search-loading" class="text-muted mb-3" hidden>
    Loading students...
</div>

<div id="search-error" class="alert alert-danger" hidden></div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results"></tbody>
    </table>
</div>

<div id="pagination" class="d-flex gap-2 flex-wrap"></div>

<script>
    const endpoint = @json(route('students.data'));
    const baseUrl = @json(url('/students'));
    const csrfToken = @json(csrf_token());

    const searchInput = document.getElementById('student-search');
    const results = document.getElementById('student-results');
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

    async function loadStudents(page = 1) {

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
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            if (currentId !== requestId) return;

            results.innerHTML = '';

            if (data.students.length === 0) {
                results.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                const dob = student.date_of_birth
                    ? new Date(
                        student.date_of_birth
                    ).toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric',
                        timeZone: 'UTC'
                    })
                    : '';

                results.innerHTML += `
                    <tr>
                        <td>${Number(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${escapeHtml(dob)}</td>

                        <td>
                            <a href="${baseUrl}/${Number(student.id)}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="${baseUrl}/${Number(student.id)}/edit"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="${baseUrl}/${Number(student.id)}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this student?')">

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
                loadStudents(page);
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
            loadStudents(1);
        }, 300);
    });

    loadStudents(1);
</script>

@endsection