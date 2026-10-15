<?php

use App\Models\User;
use App\Models\MasterKaryawan;

test('admin user cannot be deleted via profile destroy', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($admin)->delete('/profile', [
        'password' => 'password',
    ]);

    $response->assertSessionHas('error');
    $this->assertNotNull($admin->fresh());
});

test('admin email cannot be modified by user', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@example.com',
    ]);

    $response = $this->actingAs($admin)->patch('/profile', [
        'name' => 'Admin Hacked',
        'email' => 'hacked@example.com',
    ]);

    $response->assertSessionHas('error');
    $this->assertSame('admin@example.com', $admin->fresh()->email);
});

test('admin employee record cannot be deleted via karyawan destroy', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@example.com',
    ]);

    $karyawanAdmin = MasterKaryawan::create([
        'id' => $admin->id,
        'nama_karyawan' => 'Admin Utama',
        'email' => 'admin@example.com',
        'nik' => '1234567890123456',
        'kontak' => '081234567890',
        'alamat' => 'Kantor Pusat',
        'bagian' => 'IT',
        'role' => 'admin',
        'tanggal_bergabung' => '2020-01-01',
        'status' => 'aktif',
        'nomor_kartu' => 'ADMIN001',
        'dept_colour' => '#6B7280',
    ]);

    $response = $this->actingAs($admin)->delete(route('karyawan.destroy', $karyawanAdmin->id));

    $response->assertSessionHas('error');
    $this->assertDatabaseHas('master_karyawan', ['id' => $karyawanAdmin->id]);
});

test('non admin users are forbidden from creating or modifying karyawan', function () {
    $karyawan = User::factory()->create([
        'role' => 'karyawan',
        'email' => 'staff@example.com',
    ]);

    // Create page should redirect with error
    $response = $this->actingAs($karyawan)->get(route('karyawan.create'));
    $response->assertRedirect(route('dashboard'));

    // Store request should redirect with error
    $postResponse = $this->actingAs($karyawan)->post(route('karyawan.store'), [
        'nama_karyawan' => 'New Guy',
    ]);
    $postResponse->assertRedirect(route('dashboard'));
});

test('non admin users cannot access settings', function () {
    $karyawan = User::factory()->create([
        'role' => 'karyawan',
        'email' => 'staff@example.com',
    ]);

    $response = $this->actingAs($karyawan)->get(route('settings.index'));
    $response->assertRedirect(route('dashboard'));
});
