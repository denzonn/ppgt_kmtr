<?php

namespace Database\Factories;

use App\Models\Bidang;
use App\Models\DataAnggota;
use App\Models\Jabatan;
use App\Models\Jemaat;
use App\Models\Pengurus;
use App\Models\Periode;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'password_view' => 'password',
            'role_id' => fn () => Role::where('nama', 'Pengurus Klasis')->value('id'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role_id' => Role::where('is_admin', true)->value('id')]);
    }

    /** $lengkap: isi bidang, jabatan, dan pengurus periode supaya menu lain tidak terkunci (User::LANGKAH_AWAL). */
    public function untukPeriode(Periode $periode, bool $lengkap = true): static
    {
        return $this->state(fn () => ['periode_id' => $periode->id])
            ->afterCreating(function () use ($periode, $lengkap) {
                if (! $lengkap || Pengurus::where('periode_id', $periode->id)->exists()) {
                    return;
                }

                $bidang = Bidang::firstOrCreate(['periode_id' => $periode->id, 'nama' => 'Bidang Awal']);
                $jabatan = Jabatan::firstOrCreate(['periode_id' => $periode->id, 'nama' => 'Jabatan Awal']);
                $anggota = DataAnggota::create(['jemaat_id' => Jemaat::firstOrCreate(['nama' => 'Jemaat Awal'])->id, 'nama' => 'Pengurus Awal']);
                Pengurus::create(['periode_id' => $periode->id, 'jabatan_id' => $jabatan->id, 'bidang_id' => $bidang->id, 'data_anggota_id' => $anggota->id]);
            });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
