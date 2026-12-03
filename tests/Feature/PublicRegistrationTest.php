<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * UAS 15 - bagian 2: Registrasi Visitor ke Course (11 skenario pengujian).
 * Jalankan: php artisan test --filter=PublicRegistrationTest
 */
class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function course(array $o = []): Course
    {
        return Course::create(array_merge([
            'code' => 'WEB-101', 'name' => 'Web Dasar', 'description' => 'Uji',
            'fee' => 300000, 'quota' => 10, 'start_date' => '2026-12-31', 'status' => 'open',
        ], $o));
    }

    private function payload(Course $course, array $o = []): array
    {
        return array_merge([
            'course_id' => $course->id,
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
        ], $o);
    }

    // 1
    public function test_visitor_membuka_form_pendaftaran_tanpa_login(): void
    {
        $this->course();
        $this->get(route('registration.create'))->assertOk()->assertSee('Pendaftaran Course')->assertSee('Web Dasar');
        $this->assertGuest();
    }

    // 2
    public function test_visitor_mendaftar_course_open_berhasil(): void
    {
        $course = $this->course();

        $this->post(route('registration.store'), $this->payload($course))
            ->assertRedirect(route('registration.create'))->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', ['course_id' => $course->id, 'status' => 'registered']);
    }

    // 3
    public function test_visitor_mencoba_course_closed_ditolak(): void
    {
        $course = $this->course(['status' => 'closed']);

        $this->post(route('registration.store'), $this->payload($course))->assertSessionHasErrors('course_id');
        $this->assertDatabaseCount('enrollments', 0);
        $this->assertDatabaseCount('participants', 0);
    }

    public function test_course_draft_juga_ditolak(): void
    {
        $course = $this->course(['status' => 'draft']);
        $this->post(route('registration.store'), $this->payload($course))->assertSessionHasErrors('course_id');
    }

    // 4
    public function test_email_baru_membuat_participant_baru(): void
    {
        $course = $this->course();
        $this->post(route('registration.store'), $this->payload($course));

        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseHas('participants', ['email' => 'budi@example.test', 'name' => 'Budi Santoso']);
    }

    // 5
    public function test_email_lama_memakai_participant_lama(): void
    {
        $lama = Participant::create(['name' => 'Budi Lama', 'email' => 'budi@example.test', 'phone' => '081111111111']);
        $course = $this->course();

        // Email ditulis dengan huruf besar/spasi: tetap dikenali sebagai email yang sama.
        $this->post(route('registration.store'), $this->payload($course, ['email' => '  BUDI@example.test ']));

        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseHas('enrollments', ['participant_id' => $lama->id, 'course_id' => $course->id]);
        $this->assertSame('Budi Lama', $lama->fresh()->name);
    }

    // 6
    public function test_participant_tidak_boleh_mendaftar_course_yang_sama_dua_kali(): void
    {
        $course = $this->course();

        $this->post(route('registration.store'), $this->payload($course))->assertSessionHas('success');
        $this->post(route('registration.store'), $this->payload($course))->assertSessionHasErrors('email');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_participant_boleh_mendaftar_course_lain(): void
    {
        $a = $this->course();
        $b = $this->course(['code' => 'PHP-101', 'name' => 'PHP Dasar']);

        $this->post(route('registration.store'), $this->payload($a));
        $this->post(route('registration.store'), $this->payload($b))->assertSessionHas('success');

        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseCount('enrollments', 2);
    }

    // 7
    public function test_upload_jpg_png_webp_berhasil(): void
    {
        foreach (['jpg' => 'foto.jpg', 'png' => 'foto.png', 'webp' => 'foto.webp'] as $ext => $name) {
            $course = $this->course(['code' => 'C-'.$ext]);

            $this->post(route('registration.store'), $this->payload($course, [
                'email' => $ext.'@example.test',
                'photo' => UploadedFile::fake()->image($name, 200, 200),
            ]))->assertSessionHasNoErrors();

            $photo = Participant::where('email', $ext.'@example.test')->firstOrFail()->photo;
            $this->assertNotNull($photo);
            Storage::disk('public')->assertExists($photo);
        }
    }

    // 8
    public function test_upload_file_bukan_gambar_ditolak(): void
    {
        $course = $this->course();

        $this->post(route('registration.store'), $this->payload($course, [
            'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('photo');

        $this->post(route('registration.store'), $this->payload($course, [
            'photo' => UploadedFile::fake()->create('skrip.php', 10, 'text/x-php'),
        ]))->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('participants', 0);
    }

    public function test_validasi_server_field_wajib(): void
    {
        $this->post(route('registration.store'), [])
            ->assertSessionHasErrors(['course_id', 'name', 'email', 'phone']);

        $this->post(route('registration.store'), $this->payload($this->course(), ['email' => 'bukan-email']))
            ->assertSessionHasErrors('email');
    }

    // 9
    public function test_foto_participant_diganti_foto_baru_tampil(): void
    {
        $course = $this->course();
        $this->post(route('registration.store'), $this->payload($course, [
            'photo' => UploadedFile::fake()->image('lama.jpg'),
        ]));
        $participant = Participant::firstOrFail();
        $fotoLama = $participant->photo;

        $operator = User::factory()->create(['role' => 'operator']);
        $this->actingAs($operator)->put(route('participants.update', $participant), [
            'name' => $participant->name,
            'email' => $participant->email,
            'phone' => '081234567890',
            'photo' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('participants.show', $participant));

        $fotoBaru = $participant->fresh()->photo;
        $this->assertNotSame($fotoLama, $fotoBaru);
        Storage::disk('public')->assertExists($fotoBaru);
        Storage::disk('public')->assertMissing($fotoLama);
        $this->get(route('participants.show', $participant))->assertOk()->assertSee('storage/'.$fotoBaru, false);
    }

    // 10
    public function test_participant_tanpa_foto_menampilkan_default_avatar(): void
    {
        Participant::create(['name' => 'Tanpa Foto', 'email' => 'nofoto@example.test', 'phone' => '081234567890']);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('participants.index'))
            ->assertOk()
            ->assertSee('images/default-avatar.svg', false);
    }

    // 11
    public function test_admin_membuka_data_participant_foto_tampil(): void
    {
        $course = $this->course();
        $this->post(route('registration.store'), $this->payload($course, [
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]));
        $photo = Participant::firstOrFail()->photo;

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('participants.index'))
            ->assertOk()
            ->assertSee('storage/'.$photo, false);
    }

    public function test_kuota_penuh_menolak_pendaftaran(): void
    {
        $course = $this->course(['quota' => 1]);

        $this->post(route('registration.store'), $this->payload($course))->assertSessionHas('success');
        $this->post(route('registration.store'), $this->payload($course, ['email' => 'lain@example.test']))
            ->assertSessionHasErrors('course_id');

        $this->assertDatabaseCount('enrollments', 1);
    }
}
