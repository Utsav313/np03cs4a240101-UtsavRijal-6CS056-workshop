<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    private function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1|max:104',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {

            $courses = Course::latest()->paginate(10);

        } else {

            $courses = $user->courses()
                ->latest()
                ->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    public function data(Request $request)
    {
        $user = $request->user();

        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        $courses = $query->latest()
            ->orderByDesc('id')
            ->paginate(5);

        return response()->json([
            'courses' => $courses->items(),
            'current_page' => $courses->currentPage(),
            'last_page' => $courses->lastPage(),
            'total' => $courses->total(),
        ]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course added successfully.');
    }

    public function show(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->checkOwnership($course);

        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $this->checkOwnership($course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function checkOwnership(Course $course)
    {
        Gate::authorize('manage-course', $course);
    }
}