<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswas')->insert(
            [
                'nama' => 'Jojo',
                'nim' => 1232422626,
                'prodi' => 'Management',
                'email' => 'jo23@gmail.com',
                'nohp' => '09836383097',
                'foto' => 'path/to/foto1.jpg',
            ]
        );

        Mahasiswa::create([
            'nama' => 'Jojo',
            'nim' => 12324226216,
            'prodi' => 'Managemen',
            'email' => 'jo123@gmail.com',
            'nohp' => '0983633383097',
            'foto' => 'path/to/foto.jpg'
        ]);
    }
}
