<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\DashboardAnalytics;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Halaman "Profil Saya / Dashboard" setelah berhasil login. */
    public function index(Request $request, DashboardAnalytics $analytics)
    {
        $stats = [
            'courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments' => Enrollment::count(),
        ];

        $recentEnrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->limit(5)
            ->get();

        $view = $request->user()->isAdmin() ? 'dashboard.admin' : 'dashboard.operator';

        return view($view, [
            'user' => $request->user(),
            'stats' => $stats,
            'recentEnrollments' => $recentEnrollments,
            'kpis' => $analytics->kpis(),
            'chartPerCourse' => $analytics->enrollmentPerCourse(),
            'chartTrend' => $analytics->enrollmentTrend(),
        ]);
    }
}
