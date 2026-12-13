<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        {{ $student->date_of_birth->format('d M Y') }}
                    </td>

                    <td class="text-end">

                        <a href="{{ route('students.show', $student) }}"
                           class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Delete this student?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No students found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $students->links('pagination::bootstrap-5') }}