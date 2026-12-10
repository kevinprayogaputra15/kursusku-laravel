<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * UAS 16 - Advanced Analytics. Semua angka dihitung dari database
 * (COUNT / SUM / GROUP BY / ORDER BY), tidak ada angka manual.
 */
class DashboardAnalytics
{
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /** KPI tambahan: total enrollment, course terlaris, rata-rata enrollment/course, pemakaian kuota. */
    public function kpis(): array
    {
        $totalEnrollments = Enrollment::count();
        $totalCourses = Course::count();
        $totalQuota = (int) Course::sum('quota');

        $top = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->first();

        return [
            'total_enrollments' => $totalEnrollments,
            'top_course' => ($top && $top->enrollments_count > 0) ? $top->name : '-',
            'top_course_total' => $top?->enrollments_count ?? 0,
            'avg_per_course' => $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0,
            'quota_usage' => $totalQuota > 0 ? round($totalEnrollments / $totalQuota * 100, 1) : 0,
        ];
    }

    /** Grafik 1: jumlah enrollment per course (terbesar lebih dulu, maksimal $limit course). */
    public function enrollmentPerCourse(int $limit = 8): array
    {
        $rows = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->limit($limit)
            ->get(['id', 'name']);

        return [
            'labels' => $rows->pluck('name')->all(),
            'values' => $rows->pluck('enrollments_count')->map(fn ($v) => (int) $v)->all(),
        ];
    }

    /** Grafik 2: tren enrollment per bulan, $months bulan terakhir, urut kronologis. */
    public function enrollmentTrend(int $months = 6): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths($months - 1);

        $expr = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $counts = Enrollment::query()
            ->selectRaw("{$expr} as ym, COUNT(*) as total")
            ->where('created_at', '>=', $start)
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');

        $labels = [];
        $values = [];

        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = self::MONTHS[$month->month - 1].' '.$month->year;
            $values[] = (int) ($counts[$month->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
