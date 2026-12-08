<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $courses = $user->is_admin ? Course::latest()->get() : $user->courses()->latest()->get();

        return view('courses.list', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    {
        $user = Auth::user();
        $course = $user->courses()->create($request->validated());

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-courses', $course);

        return view('courses.detail', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-courses', $course);

        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-courses', $course);
        $course->update($request->validated());

        return redirect()->route('courses.show', $course)->with('success', "Course {$course->name} edited successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-courses', $course);
        $course->delete();

        return redirect()->route('courses.index')->with('success', "Course {$course->name} deleted successfully!");
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');
        $user = Auth::user();
        $query = $user->is_admin ? Course::query() : $user->courses();

        if ($search !== '') {
            $query = $query
                ->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->latest()->get());
    }
}
