<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UAS 15 - bagian 1: Role Admin dan Operator.
 * Jalankan: php artisan test --filter=RoleAuthorizationTest
 */
class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function operator(): User
    {
        return User::factory()->create(['role' => 'operator']);
    }

    private function course(array $o = []): Course
    {
        return Course::create(array_merge([
            'code' => 'WEB-101', 'name' => 'Web Dasar', 'description' => 'Uji',
            'fee' => 300000, 'quota' => 10, 'start_date' => '2026-12-31', 'status' => 'open',
        ], $o));
    }

    public function test_tamu_diarahkan_ke_login_untuk_halaman_staf(): void
    {
        foreach (['dashboard', 'courses.index', 'participants.index', 'enrollments.index'] as $name) {
            $this->get(route($name))->assertRedirect(route('login'));
        }
    }

    public function test_dashboard_admin_dan_operator_berbeda(): void
    {
        $this->actingAs($this->admin())->get(route('dashboard'))
            ->assertOk()->assertSee('Tampilan', false)->assertSee('Menu Admin')->assertDontSee('Menu Operator');

        $this->actingAs($this->operator())->get(route('dashboard'))
            ->assertOk()->assertSee('Menu Operator')->assertDontSee('Menu Admin');
    }

    public function test_admin_dapat_crud_course(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('courses.create'))->assertOk();
        $this->post(route('courses.store'), [
            'code' => 'NEW-1', 'name' => 'Kursus Baru', 'fee' => 1000, 'quota' => 5,
            'start_date' => '2026-12-31', 'status' => 'open',
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('code', 'NEW-1')->firstOrFail();
        $this->put(route('courses.update', $course), [
            'code' => 'NEW-1', 'name' => 'Kursus Diubah', 'fee' => 1000, 'quota' => 5,
            'start_date' => '2026-12-31', 'status' => 'open',
        ])->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', ['name' => 'Kursus Diubah']);

        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['code' => 'NEW-1']);
    }

    public function test_operator_dapat_melihat_course_tetapi_tidak_bisa_mengubahnya(): void
    {
        $course = $this->course();
        $this->actingAs($this->operator());

        $this->get(route('courses.index'))->assertOk()->assertDontSee('+ Tambah Kursus');
        $this->get(route('courses.show', $course))->assertOk();

        $this->get(route('courses.create'))->assertForbidden();
        $this->post(route('courses.store'), [])->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), [])->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_operator_dapat_input_enrollment(): void
    {
        $course = $this->course();
        $participant = Participant::create(['name' => 'Alya', 'email' => 'alya@example.test']);

        $this->actingAs($this->operator())
            ->post(route('enrollments.store'), ['participant_id' => $participant->id, 'course_id' => $course->id])
            ->assertRedirect(route('enrollments.index'));

        $this->assertDatabaseHas('enrollments', ['participant_id' => $participant->id, 'course_id' => $course->id]);
    }

    public function test_hanya_admin_dapat_menghapus_enrollment_dan_participant(): void
    {
        $course = $this->course();
        $participant = Participant::create(['name' => 'Alya', 'email' => 'alya@example.test']);
        $enrollment = Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id, 'status' => 'registered']);

        $this->actingAs($this->operator());
        $this->delete(route('enrollments.destroy', $enrollment))->assertForbidden();
        $this->delete(route('participants.destroy', $participant))->assertForbidden();
        $this->assertDatabaseHas('enrollments', ['id' => $enrollment->id]);
        $this->assertDatabaseHas('participants', ['id' => $participant->id]);

        $this->actingAs($this->admin());
        $this->delete(route('enrollments.destroy', $enrollment))->assertRedirect(route('enrollments.index'));
        $this->delete(route('participants.destroy', $participant))->assertRedirect(route('participants.index'));
        $this->assertDatabaseMissing('participants', ['id' => $participant->id]);
    }

    public function test_operator_dan_admin_dapat_membuka_data_participant(): void
    {
        Participant::create(['name' => 'Alya Rahma', 'email' => 'alya@example.test']);

        foreach ([$this->admin(), $this->operator()] as $user) {
            $this->actingAs($user)->get(route('participants.index'))->assertOk()->assertSee('Alya Rahma');
        }
    }
}
