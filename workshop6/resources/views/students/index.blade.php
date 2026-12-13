@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center
            sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Students
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Manage registered students.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white
              px-4 py-2 rounded-lg text-sm font-medium
              text-center transition">
        + Add Student
    </a>

</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm">

    <div class="p-4 border-b border-gray-200">

        <input type="search"
               id="student-search"
               maxlength="255"
               placeholder="Search students by name, email or phone..."
               class="w-full sm:max-w-md rounded-lg
                      border border-gray-300 px-4 py-2.5
                      text-sm focus:outline-none
                      focus:ring-2 focus:ring-blue-200
                      focus:border-blue-500">

    </div>

    <div id="search-loading"
         class="p-4 text-sm text-gray-500"
         hidden>
        Loading students...
    </div>

    <div id="search-error"
         class="m-4 rounded-lg border border-red-200
                bg-red-50 p-3 text-sm text-red-700"
         hidden>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-50 text-gray-600
                          border-b border-gray-200">

                <tr>
                    <th class="px-4 py-3 font-semibold">#</th>

                    <th class="px-4 py-3 font-semibold">Name</th>

                    <th class="px-4 py-3 font-semibold">Email</th>

                    <th class="px-4 py-3 font-semibold">Phone</th>

                    <th class="px-4 py-3 font-semibold whitespace-nowrap">
                        Date of Birth
                    </th>

                    <th class="px-4 py-3 font-semibold">
                        Actions
                    </th>
                </tr>

            </thead>

            <tbody id="student-results"
                   class="divide-y divide-gray-200">
            </tbody>

        </table>

    </div>

    <div id="pagination"
         class="flex flex-wrap items-center justify-end
                gap-2 p-4 border-t border-gray-200">
    </div>

</div>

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
                        <td colspan="6"
                            class="px-4 py-10 text-center text-gray-500">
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
                    <tr class="hover:bg-gray-50 transition-colors">

                        <td class="px-4 py-4 text-gray-500">
                            ${Number(student.id)}
                        </td>

                        <td class="px-4 py-4 font-medium text-gray-900">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-4 py-4 text-gray-600">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-4 py-4 text-gray-600 whitespace-nowrap">
                            ${escapeHtml(dob)}
                        </td>

                        <td class="px-4 py-4">

                            <div class="flex items-center gap-2">

                                <a href="${baseUrl}/${Number(student.id)}"
                                   class="rounded-md bg-blue-100
                                          text-blue-700 hover:bg-blue-200
                                          px-3 py-1.5 text-xs font-medium
                                          transition">
                                    View
                                </a>

                                <a href="${baseUrl}/${Number(student.id)}/edit"
                                   class="rounded-md bg-amber-100
                                          text-amber-700 hover:bg-amber-200
                                          px-3 py-1.5 text-xs font-medium
                                          transition">
                                    Edit
                                </a>

                                <form action="${baseUrl}/${Number(student.id)}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this student?')">

                                    <input type="hidden"
                                           name="_token"
                                           value="${csrfToken}">

                                    <input type="hidden"
                                           name="_method"
                                           value="DELETE">

                                    <button type="submit"
                                            class="rounded-md bg-red-100
                                                   text-red-700 hover:bg-red-200
                                                   px-3 py-1.5 text-xs font-medium
                                                   cursor-pointer transition">
                                        Delete
                                    </button>

                                </form>

                            </div>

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

            button.className = page === Number(currentPage)
                ? 'rounded-md bg-blue-600 text-white px-4 py-2 text-sm font-medium cursor-pointer'
                : 'rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 px-4 py-2 text-sm cursor-pointer';

            button.textContent = page;

            if (page === Number(currentPage)) {
                button.setAttribute('aria-current', 'page');
            }

            button.addEventListener('click', function () {
                clearTimeout(debounceTimer);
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