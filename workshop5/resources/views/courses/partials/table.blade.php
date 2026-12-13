<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        @if ($course->is_active)
                            <span class="badge bg-success">
                                Active
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td class="text-end">
                        @can('manage-course', $course)
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this course?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $courses->links('pagination::bootstrap-5') }}