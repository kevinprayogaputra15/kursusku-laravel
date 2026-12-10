<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course = Course::create($data);

        ActivityLogger::log('CREATE', 'Course', $course->id,
            "Menambahkan Course {$course->code} - {$course->name}.");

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
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $course->image;
        $newImage = $oldImage;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('courses', 'public');
        } elseif ($request->boolean('remove_image')) {
            $newImage = null;
        }

        $course->update($data + ['image' => $newImage]);

        // Foto lama dihapus SETELAH foto baru berhasil disimpan.
        if ($oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        ActivityLogger::log('UPDATE', 'Course', $course->id,
            "Memperbarui Course {$course->code} - {$course->name}.");

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Hapus kursus hanya untuk Admin
    public function destroy(Course $course)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $label = "{$course->code} - {$course->name}";
        $id = $course->id;
        $image = $course->image;

        $course->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        ActivityLogger::log('DELETE', 'Course', $id, "Menghapus Course {$label}.");

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}