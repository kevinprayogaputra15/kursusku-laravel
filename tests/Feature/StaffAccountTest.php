<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffAccountTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { return User::factory()->create(['role' => 'admin']); }

    private function payload(array $o = []): array
    {
        return array_merge([
            'name' => 'Staf Baru', 'username' => 'stafbaru', 'email' => 'staf@kursusku.test',
            'role' => 'operator', 'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123',
        ], $o);
    }

    public function test_menu_dan_halaman_akun_staf_hanya_untuk_admin(): void
    {
        $this->get(route('staff.index'))->assertRedirect(route('login'));
        $op = User::factory()->create(['role' => 'operator']);
        $this->actingAs($op)->get(route('staff.index'))->assertForbidden();
        $this->actingAs($op)->get(route('dashboard'))->assertDontSee('Akun Staf');
        $this->actingAs($this->admin())->get(route('dashboard'))->assertSee('Akun Staf');
        $this->actingAs($this->admin())->get(route('staff.index'))->assertOk();
    }

    public function test_admin_tambah_edit_hapus_akun_dan_tercatat_di_audit_log(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('staff.store'), $this->payload())->assertRedirect(route('staff.index'));
        $u = User::firstWhere('username', 'stafbaru');
        $this->assertSame('operator', $u->role);
        $this->assertTrue(\Hash::check('Rahasia123', $u->password));

        $this->put(route('staff.update', $u), $this->payload(['name' => 'Nama Ubah', 'password' => '', 'password_confirmation' => '']))
            ->assertRedirect();
        $this->assertSame('Nama Ubah', $u->fresh()->name);
        $this->assertTrue(\Hash::check('Rahasia123', $u->fresh()->password));

        $this->delete(route('staff.destroy', $u))->assertRedirect();
        $this->assertModelMissing($u);

        foreach (['CREATE', 'UPDATE', 'DELETE'] as $a) {
            $this->assertDatabaseHas('activity_logs', ['action' => $a, 'module' => 'Akun Staf']);
        }
    }

    public function test_validasi_dan_proteksi_akun_sendiri(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('staff.store'), $this->payload(['email' => $admin->email, 'password' => '123']))
            ->assertSessionHasErrors(['email', 'password']);

        $this->delete(route('staff.destroy', $admin))->assertSessionHas('error');
        $this->assertModelExists($admin);

        $this->put(route('staff.update', $admin), $this->payload(['role' => 'operator', 'username' => $admin->username, 'email' => $admin->email, 'password' => '', 'password_confirmation' => '']));
        $this->assertSame('admin', $admin->fresh()->role);
    }
}
