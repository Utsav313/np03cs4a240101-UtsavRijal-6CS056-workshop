@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<h1 class="h3 mb-4">Student Details</h1>

<div class="card">
    <div class="card-body">

        <dl class="row">

            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $student->id }}</dd>

            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $student->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $student->email }}</dd>

            <dt class="col-sm-3">Phone</dt>
            <dd class="col-sm-9">{{ $student->phone }}</dd>

            <dt class="col-sm-3">Address</dt>
            <dd class="col-sm-9">{{ $student->address }}</dd>

            <dt class="col-sm-3">Date of Birth</dt>
            <dd class="col-sm-9">
                {{ $student->date_of_birth->format('d M Y') }}
            </dd>

        </dl>

        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">
            Back
        </a>

        <a href="{{ route('students.edit', $student) }}"
           class="btn btn-warning">
            Edit
        </a>

        <form action="{{ route('students.destroy', $student) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('Delete this student?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                Delete
            </button>

        </form>

    </div>
</div>

@endsection