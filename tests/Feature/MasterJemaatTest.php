<?php

use App\Models\DataAnggota;
use App\Models\Jemaat;
use App\Models\Role;
use App\Models\User;

test('admin bisa menambah, mengubah, dan menghapus jemaat', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/master-jemaat')->assertOk()->assertSee('formJemaatBaru', false);
    $this->actingAs($admin)->postJson('/master-jemaat', ['nama' => '  Jemaat   Sion '])->assertOk();
    $jemaat = Jemaat::firstWhere('nama', 'Jemaat Sion');
    expect($jemaat)->not->toBeNull();

    $this->actingAs($admin)->postJson('/master-jemaat', ['nama' => 'Jemaat Sion'])->assertJsonValidationErrors('nama');
    $this->actingAs($admin)->putJson("/master-jemaat/{$jemaat->id}", ['nama' => 'Jemaat Sion'])->assertOk();
    $this->actingAs($admin)->putJson("/master-jemaat/{$jemaat->id}", ['nama' => 'Jemaat Zion'])->assertOk();
    $this->actingAs($admin)->getJson('/master-jemaat/data')->assertJsonPath('0.nama', 'Jemaat Zion');

    $this->actingAs($admin)->deleteJson("/master-jemaat/{$jemaat->id}")->assertOk();
    expect(Jemaat::count())->toBe(0);
});

test('jemaat yang masih punya anggota tidak bisa dihapus', function () {
    $admin = User::factory()->admin()->create();
    $jemaat = Jemaat::create(['nama' => 'Jemaat A']);
    DataAnggota::create(['jemaat_id' => $jemaat->id, 'nama' => 'Budi']);

    $this->actingAs($admin)->deleteJson("/master-jemaat/{$jemaat->id}")->assertStatus(422);
    expect(Jemaat::count())->toBe(1);
});

test('selain admin tidak bisa membuka atau menambah jemaat', function () {
    $role = Role::create(['nama' => 'Role Lain', 'is_admin' => false, 'menus' => ['data_anggota']]);
    $akun = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($akun)->get('/master-jemaat')->assertForbidden();
    $this->actingAs($akun)->postJson('/master-jemaat', ['nama' => 'Jemaat Baru'])->assertForbidden();
    expect(Jemaat::count())->toBe(0);
});
