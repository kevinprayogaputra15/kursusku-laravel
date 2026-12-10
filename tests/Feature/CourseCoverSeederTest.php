<?php

namespace Tests\Feature;

use App\Models\Course;
use Database\Seeders\CourseCoverSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseCoverSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_memberi_foto_hanya_pada_course_tanpa_foto(): void
    {
        Storage::fake('public');
        $base = ['description' => 'x', 'fee' => 1, 'quota' => 5, 'start_date' => '2026-12-20', 'status' => 'open'];
        $a = Course::create($base + ['code' => 'LRV-1', 'name' => 'Laravel <Dasar> & "Co"']);
        $b = Course::create($base + ['code' => 'ZZZ-1', 'name' => 'Lainnya', 'image' => 'courses/lama.jpg']);

        $this->seed(CourseCoverSeeder::class);

        $a->refresh();
        $this->assertStringEndsWith('.svg', $a->image);
        Storage::disk('public')->assertExists($a->image);
        $this->assertNotFalse(simplexml_load_string(Storage::disk('public')->get($a->image)));
        $this->assertSame('courses/lama.jpg', $b->fresh()->image);
    }
}
