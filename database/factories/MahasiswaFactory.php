<?php

namespace Database\Factories;

use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition(): array
    {
        $angkatan = fake()->numberBetween(2019, 2024);

        $prodiId = Prodi::inRandomOrder()->value('id');

        return [
            'prodi_id'  => $prodiId,
            'nim'       => $angkatan . fake()->unique()->numerify('######'),
            'nama'      => fake()->name(),
            'email'     => fake()->unique()->safeEmail(),
            'angkatan'  => $angkatan,
            'status'    => fake()->randomElement([
                'aktif', 'aktif', 'aktif', 'cuti', 'lulus'
            ]),
            'no_hp'     => '08' . fake()->numerify('##########'),
            'alamat'    => fake()->address(),
            'foto'      => null,
        ];
    }
}
