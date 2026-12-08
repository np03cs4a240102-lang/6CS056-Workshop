<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        $query = ($user && $user->role === 'admin')
            ? Course::query()
            : $user->courses()->getQuery();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());
        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} updated successfully!");
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $name = $course->name;
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$name} deleted successfully!");
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}