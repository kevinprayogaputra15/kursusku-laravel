<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * UAS 16 - Memberi foto sampul (SVG) pada setiap Course yang belum punya foto.
 * Warna dan ikon mengikuti topik course (Web, PHP, Laravel, MySQL, JavaScript, dst).
 * File disimpan di storage/app/public/courses dan path-nya di kolom courses.image.
 * Aman dijalankan berulang (course yang sudah punya foto dilewati).
 *
 *   php artisan db:seed --class=CourseCoverSeeder
 */
class CourseCoverSeeder extends Seeder
{
    /** kata kunci => [warna 1, warna 2, ikon] */
    private const THEMES = [
        'laravel' => ['#ff5a4d', '#7c2d12', 'Lv'],
        'php' => ['#7c83d6', '#312e81', 'PHP'],
        'mysql' => ['#38bdf8', '#0c4a6e', 'SQL'],
        'sql' => ['#38bdf8', '#0c4a6e', 'SQL'],
        'javascript' => ['#facc15', '#713f12', 'JS'],
        'jquery' => ['#60a5fa', '#1e3a8a', 'jQ'],
        'ajax' => ['#60a5fa', '#1e3a8a', 'jQ'],
        'bootstrap' => ['#a78bfa', '#4c1d95', 'B'],
        'api' => ['#34d399', '#064e3b', '{ }'],
        'python' => ['#fbbf24', '#1e40af', 'Py'],
        'web' => ['#fb923c', '#7c2d12', '</>'],
    ];

    private const DEFAULT = ['#a78bfa', '#0e7490', '</>'];

    public function run(): void
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('courses');

        Course::query()->whereNull('image')->orWhere('image', '')->each(function (Course $course) use ($disk) {
            $path = 'courses/cover-'.$course->id.'-'.Str::slug($course->code).'.svg';
            $disk->put($path, $this->svg($course));
            $course->update(['image' => $path]);
        });
    }

    private function theme(Course $course): array
    {
        $name = Str::lower($course->name.' '.$course->code);

        foreach (self::THEMES as $keyword => $theme) {
            if (str_contains($name, $keyword)) {
                return $theme;
            }
        }

        return self::DEFAULT;
    }

    private function svg(Course $course): string
    {
        [$c1, $c2, $icon] = $this->theme($course);
        $name = htmlspecialchars(Str::limit($course->name, 28, '...'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $code = htmlspecialchars($course->code, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $icon = htmlspecialchars($icon, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360" role="img" aria-label="{$name}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$c2}"/><stop offset="1" stop-color="#05060a"/>
    </linearGradient>
    <linearGradient id="ac" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$c1}"/><stop offset="1" stop-color="#22d3ee"/>
    </linearGradient>
  </defs>
  <rect width="640" height="360" fill="url(#bg)"/>
  <circle cx="560" cy="50" r="130" fill="{$c1}" opacity=".18"/>
  <circle cx="60" cy="330" r="150" fill="#22d3ee" opacity=".10"/>
  <rect x="48" y="48" width="132" height="132" rx="30" fill="none" stroke="url(#ac)" stroke-width="6"/>
  <text x="114" y="132" fill="url(#ac)" font-family="Arial, Helvetica, sans-serif" font-size="52" font-weight="700" text-anchor="middle">{$icon}</text>
  <text x="48" y="262" fill="#ffffff" font-family="Arial, Helvetica, sans-serif" font-size="40" font-weight="700">{$name}</text>
  <text x="48" y="304" fill="#cbd5e1" font-family="Arial, Helvetica, sans-serif" font-size="22">{$code} · KursusKu</text>
</svg>
SVG;
    }
}
