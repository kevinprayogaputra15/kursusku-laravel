<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * UAS Project Akhir 16: Audit Log, Upload Foto Course, Advanced Analytics.
 * Jalankan: php artisan test --filter=Uas16Test
 */
class Uas16Test extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'name' => 'Admin Uji']);
    }

    private function operator(): User
    {
        return User::factory()->create(['role' => 'operator', 'name' => 'Operator Uji']);
    }

    private function courseData(array $o = []): array
    {
        return array_merge([
            'code' => 'UAS-16',
            'name' => 'Kursus Uji',
            'description' => 'Deskripsi',
            'fee' => 100000,
            'quota' => 10,
            'start_date' => '2026-12-20',
            'status' => 'open',
        ], $o);
    }

    private function makeCourse(string $code = 'C-1', int $quota = 10, string $status = 'open'): Course
    {
        return Course::create($this->courseData(['code' => $code, 'name' => "Course $code", 'quota' => $quota, 'status' => $status]));
    }

    private function makeParticipant(string $n = 'Budi'): Participant
    {
        return Participant::create(['name' => $n, 'email' => strtolower($n).'@mail.test', 'phone' => '081234567890']);
    }

    // ---------------- Audit Log ----------------

    public function test_create_course_mencatat_log_create(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('courses.store'), $this->courseData())->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id, 'action' => 'CREATE', 'module' => 'Course',
        ]);
    }

    public function test_update_course_mencatat_log_update_dan_delete_mencatat_log_delete(): void
    {
        $admin = $this->admin();
        $course = $this->makeCourse();

        $this->actingAs($admin)->put(route('courses.update', $course), $this->courseData(['code' => 'C-1', 'name' => 'Nama Baru']))
            ->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['action' => 'UPDATE', 'module' => 'Course', 'record_id' => $course->id]);

        $this->actingAs($admin)->delete(route('courses.destroy', $course))->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['action' => 'DELETE', 'module' => 'Course', 'record_id' => $course->id]);
    }

    public function test_log_participant_dan_enrollment_dan_nama_operator_tercatat(): void
    {
        $op = $this->operator();
        $course = $this->makeCourse();
        $p = $this->makeParticipant();

        $this->actingAs($op)->post(route('enrollments.store'), ['participant_id' => $p->id, 'course_id' => $course->id])
            ->assertRedirect();
        $this->actingAs($op)->put(route('participants.update', $p), [
            'name' => 'Budi Baru', 'email' => 'budi@mail.test', 'phone' => '081234567890',
        ])->assertRedirect();

        $this->assertDatabaseHas('activity_logs', ['user_id' => $op->id, 'action' => 'CREATE', 'module' => 'Enrollment']);
        $this->assertDatabaseHas('activity_logs', ['user_id' => $op->id, 'action' => 'UPDATE', 'module' => 'Participant']);

        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('participants.destroy', $p))->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['user_id' => $admin->id, 'action' => 'DELETE', 'module' => 'Participant']);

        $this->actingAs($admin)->get(route('admin.activity-logs.index'))
            ->assertOk()->assertSee('Operator Uji')->assertSee('Admin Uji');
    }

    public function test_aksi_gagal_tidak_dicatat(): void
    {
        $this->actingAs($this->admin())->post(route('courses.store'), $this->courseData(['name' => '']))
            ->assertSessionHasErrors('name');

        $this->assertSame(0, ActivityLog::count());
    }

    public function test_hapus_enrollment_dicatat(): void
    {
        $course = $this->makeCourse();
        $p = $this->makeParticipant();
        $e = Enrollment::create(['participant_id' => $p->id, 'course_id' => $course->id, 'status' => 'registered']);

        $this->actingAs($this->admin())->delete(route('enrollments.destroy', $e))->assertRedirect();
        $this->assertDatabaseHas('activity_logs', ['action' => 'DELETE', 'module' => 'Enrollment', 'record_id' => $e->id]);
    }

    public function test_filter_audit_log(): void
    {
        $admin = $this->admin();
        $op = $this->operator();
        ActivityLog::create(['user_id' => $admin->id, 'action' => 'CREATE', 'module' => 'Course', 'record_id' => 1, 'description' => 'LOG-ADMIN-CREATE', 'ip_address' => '127.0.0.1']);
        ActivityLog::create(['user_id' => $op->id, 'action' => 'DELETE', 'module' => 'Participant', 'record_id' => 2, 'description' => 'LOG-OP-DELETE', 'ip_address' => '127.0.0.1']);

        $this->actingAs($admin);

        $this->get(route('admin.activity-logs.index', ['action' => 'DELETE']))
            ->assertSee('LOG-OP-DELETE')->assertDontSee('LOG-ADMIN-CREATE');
        $this->get(route('admin.activity-logs.index', ['module' => 'Course']))
            ->assertSee('LOG-ADMIN-CREATE')->assertDontSee('LOG-OP-DELETE');
        $this->get(route('admin.activity-logs.index', ['user_id' => $op->id]))
            ->assertSee('LOG-OP-DELETE')->assertDontSee('LOG-ADMIN-CREATE');
        $this->get(route('admin.activity-logs.index', ['date' => now()->toDateString()]))
            ->assertSee('LOG-OP-DELETE');
        $this->get(route('admin.activity-logs.index', ['date' => '2000-01-01']))
            ->assertDontSee('LOG-OP-DELETE');
    }

    public function test_audit_log_hanya_untuk_admin(): void
    {
        $this->get(route('admin.activity-logs.index'))->assertRedirect(route('login'));
        $this->actingAs($this->operator())->get(route('admin.activity-logs.index'))->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.activity-logs.index'))->assertOk();
    }

    public function test_menu_audit_log_hanya_tampil_untuk_admin(): void
    {
        $this->actingAs($this->admin())->get(route('dashboard'))->assertSee('Audit Log');
        $this->actingAs($this->operator())->get(route('dashboard'))->assertDontSee('Audit Log');
    }

    // ---------------- Upload foto Course ----------------

    public function test_tambah_course_dengan_foto_tersimpan(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->image('foto.jpg', 800, 600),
        ]))->assertRedirect();

        $course = Course::firstWhere('code', 'UAS-16');
        $this->assertNotNull($course->image);
        Storage::disk('public')->assertExists($course->image);
    }

    public function test_ganti_foto_menghapus_foto_lama_dan_tanpa_foto_baru_foto_lama_tetap(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->image('a.png'),
        ]));
        $course = Course::firstWhere('code', 'UAS-16');
        $old = $course->image;

        // Edit tanpa memilih foto -> foto lama tetap.
        $this->actingAs($admin)->put(route('courses.update', $course), $this->courseData(['name' => 'Ubah Nama']))->assertRedirect();
        $this->assertSame($old, $course->fresh()->image);
        Storage::disk('public')->assertExists($old);

        // Ganti foto -> foto lama dihapus.
        $this->actingAs($admin)->put(route('courses.update', $course), $this->courseData([
            'image' => UploadedFile::fake()->image('b.webp'),
        ]))->assertRedirect();
        $new = $course->fresh()->image;
        $this->assertNotSame($old, $new);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
    }

    public function test_hapus_course_menghapus_file_foto(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->image('a.jpg'),
        ]));
        $course = Course::firstWhere('code', 'UAS-16');
        $path = $course->image;

        $this->actingAs($admin)->delete(route('courses.destroy', $course));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_validasi_foto_menolak_bukan_gambar_dan_terlalu_besar(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('image');

        $this->actingAs($admin)->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->image('besar.jpg')->size(3000),
        ]))->assertSessionHasErrors('image');

        $this->assertSame(0, Course::count());
    }

    public function test_katalog_dan_detail_menampilkan_foto_atau_gambar_pengganti(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('courses.store'), $this->courseData([
            'image' => UploadedFile::fake()->image('a.jpg'),
        ]));
        $withImage = Course::firstWhere('code', 'UAS-16');
        $noImage = $this->makeCourse('NOIMG');

        $this->get(route('courses.show', $withImage))->assertOk()->assertSee('storage/'.$withImage->image, false);
        $this->get(route('courses.show', $noImage))->assertOk()->assertSee('images/default-course.svg', false);
        $this->get(route('courses.index'))->assertOk()->assertSee('storage/'.$withImage->image, false);
        $this->get(route('home'))->assertOk()->assertSee('storage/'.$withImage->image, false);
    }

    // ---------------- Analytics ----------------

    public function test_dashboard_kpi_dan_grafik_sesuai_database_dan_ikut_berubah(): void
    {
        $this->actingAs($this->admin());

        $a = $this->makeCourse('A', 10);
        $b = $this->makeCourse('B', 10);
        $this->makeCourse('C', 20);

        foreach (['p1', 'p2', 'p3'] as $n) {
            Enrollment::create(['participant_id' => $this->makeParticipant($n)->id, 'course_id' => $a->id, 'status' => 'registered']);
        }
        Enrollment::create(['participant_id' => Participant::firstWhere('name', 'p1')->id, 'course_id' => $b->id, 'status' => 'registered']);

        $response = $this->get(route('dashboard'))->assertOk();
        $response->assertViewHas('kpis', fn ($k) => $k['total_enrollments'] === 4
            && $k['top_course'] === 'Course A'
            && $k['avg_per_course'] == 1.3
            && $k['quota_usage'] == 10.0);   // 4 dari kuota 40
        $response->assertViewHas('chartPerCourse', fn ($c) => $c['labels'][0] === 'Course A'
            && $c['values'] === [3, 1, 0]);

        // Tambah enrollment baru -> dashboard ikut berubah.
        Enrollment::create(['participant_id' => Participant::firstWhere('name', 'p2')->id, 'course_id' => $b->id, 'status' => 'registered']);
        $this->get(route('dashboard'))->assertViewHas('kpis', fn ($k) => $k['total_enrollments'] === 5);
    }

    public function test_trend_enrollment_urut_kronologis_enam_bulan(): void
    {
        $this->actingAs($this->admin());
        $course = $this->makeCourse('T', 50);

        foreach ([0, 0, 1, 4] as $i => $monthsAgo) {
            $e = Enrollment::create(['participant_id' => $this->makeParticipant("t$i")->id, 'course_id' => $course->id, 'status' => 'registered']);
            $e->forceFill(['created_at' => now()->startOfMonth()->subMonths($monthsAgo)->addDays(3)])->save();
        }

        $this->get(route('dashboard'))->assertViewHas('chartTrend', function ($t) {
            return count($t['labels']) === 6
                && $t['values'] === [0, 1, 0, 0, 1, 2]   // bulan terlama -> terbaru
                && $t['labels'][5] === ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][now()->month - 1].' '.now()->year;
        });
    }

    public function test_dashboard_operator_juga_menampilkan_analytics(): void
    {
        $this->actingAs($this->operator())->get(route('dashboard'))
            ->assertOk()->assertSee('Enrollment per Course')->assertSee('Trend Enrollment 6 Bulan');
    }
}
