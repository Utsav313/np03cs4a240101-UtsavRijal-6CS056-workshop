@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<h1 class="h3 mb-4">Edit Student</h1>

<form action="{{ route('students.update', $student) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $student->name) }}" required>
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email"
               class="form-control"
               value="{{ old('email', $student->email) }}" required>
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone"
               class="form-control"
               value="{{ old('phone', $student->phone) }}" required>
        @error('phone')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address"
                  class="form-control"
                  required>{{ old('address', $student->address) }}</textarea>
        @error('address')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth"
               class="form-control"
               value="{{ old('date_of_birth', $student->date_of_birth->format('Y-m-d')) }}"
               required>
        @error('date_of_birth')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Update Student
    </button>

    <a href="{{ route('students.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection