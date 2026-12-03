<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->appends('partial', null);

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    // Tambah kursus hanya untuk Admin
    public function create()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        Course::create($request->validated());

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Edit bisa dilakukan Admin dan Operator
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Update bisa dilakukan Admin dan Operator
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Hapus kursus hanya untuk Admin
    public function destroy(Course $course)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $course->delete();

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}