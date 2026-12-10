<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicRegistrationRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\ActivityLogger;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    /** Halaman pendaftaran publik (tanpa login). */
    public function create(Request $request)
    {
        $courses = Course::where('status', 'open')
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        return view('registration.create', [
            'courses' => $courses,
            'selectedCourse' => $request->query('course'),
        ]);
    }

    public function store(PublicRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);

        // Email lama -> pakai Participant lama. Email baru -> dibuat baru.
        $participant = Participant::where('email', $data['email'])->first();

        // Aturan: tidak boleh mendaftar course yang sama dua kali.
        if ($participant && Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)->exists()) {
            return $this->failed('email', 'Email ini sudah terdaftar pada course tersebut.');
        }

        // Kuota course.
        if ($course->enrollments()->count() >= $course->quota) {
            return $this->failed('course_id', 'Kuota course ini sudah penuh.');
        }

        $storedPhoto = null;

        try {
            DB::transaction(function () use ($request, $data, $course, &$participant, &$storedPhoto) {
                if (! $participant) {
                    $participant = Participant::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'],
                    ]);
                }

                // Foto hanya diisi bila Participant belum punya foto. Participant lama yang
                // sudah berfoto tidak bisa diubah oleh visitor (foto diganti lewat staff).
                if ($request->hasFile('photo') && ! $participant->hasPhoto()) {
                    $storedPhoto = $request->file('photo')->store('participants', 'public');
                    $participant->update(['photo' => $storedPhoto]);
                }

                $enrollment = Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);

                // Pendaftaran publik: user_id kosong (visitor tanpa login).
                ActivityLogger::log('CREATE', 'Enrollment', $enrollment->id,
                    "Pendaftaran publik: {$participant->name} ke Course {$course->name}.");
            });
        } catch (UniqueConstraintViolationException) {
            // Pengaman terakhir (klik ganda / dua request bersamaan).
            if ($storedPhoto) {
                Storage::disk('public')->delete($storedPhoto);
            }

            return $this->failed('email', 'Email ini sudah terdaftar pada course tersebut.');
        }

        return redirect()
            ->route('registration.create')
            ->with('success', "Pendaftaran berhasil! {$participant->name} terdaftar pada course {$course->name}.");
    }

    private function failed(string $field, string $message): RedirectResponse
    {
        return back()->withInput()->withErrors([$field => $message]);
    }
}
