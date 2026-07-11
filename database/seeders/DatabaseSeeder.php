<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin PSB',
            'email' => 'admin@smkjaya.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Panitia Verifikator',
            'email' => 'panitia@smkjaya.sch.id',
            'password' => Hash::make('password'),
            'role' => 'panitia',
        ]);

        foreach ([
            ['kode_jurusan' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak', 'kuota' => 72],
            ['kode_jurusan' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer & Jaringan', 'kuota' => 72],
            ['kode_jurusan' => 'AKL', 'nama_jurusan' => 'Akuntansi & Keuangan Lembaga', 'kuota' => 36],
            ['kode_jurusan' => 'MP', 'nama_jurusan' => 'Manajemen Perkantoran', 'kuota' => 36],
        ] as $j) {
            Jurusan::create($j + ['is_aktif' => true]);
        }
    }
}
