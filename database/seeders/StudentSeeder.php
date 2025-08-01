<?php

namespace Database\Seeders;

use App\Models\student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        student::insert([
                ['nis' => '123001', 'nama' => 'Andi Saputra',     'kelas' => 'XII IPA 1', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123002', 'nama' => 'Rina Marlina',     'kelas' => 'XII IPS 2', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123003', 'nama' => 'Budi Hartono',     'kelas' => 'XII IPA 2', 'jenis_kelamin' => 'Laki-laki',   'status' => 'tidak_aktif'],
            ['nis' => '123004', 'nama' => 'Siti Rohmah',      'kelas' => 'XII IPS 1', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123005', 'nama' => 'Deni Prasetyo',    'kelas' => 'XII IPA 1', 'jenis_kelamin' => 'Laki-laki',   'status' => 'tidak_aktif'],
            ['nis' => '123006', 'nama' => 'Linda Kusuma',     'kelas' => 'XII IPA 2', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123007', 'nama' => 'Rizky Maulana',    'kelas' => 'XII IPS 3', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123008', 'nama' => 'Tika Sari',        'kelas' => 'XII IPA 3', 'jenis_kelamin' => 'Perempuan',   'status' => 'tidak_aktif'],
            ['nis' => '123009', 'nama' => 'Agus Hermawan',    'kelas' => 'XII IPA 1', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123010', 'nama' => 'Maya Rahayu',      'kelas' => 'XII IPS 1', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123011', 'nama' => 'Dian Permana',     'kelas' => 'XII IPA 3', 'jenis_kelamin' => 'Laki-laki',   'status' => 'tidak_aktif'],
            ['nis' => '123012', 'nama' => 'Eka Novita',       'kelas' => 'XII IPS 2', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123013', 'nama' => 'Galang Putra',     'kelas' => 'XII IPA 2', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123014', 'nama' => 'Nina Kartika',     'kelas' => 'XII IPS 3', 'jenis_kelamin' => 'Perempuan',   'status' => 'tidak_aktif'],
            ['nis' => '123015', 'nama' => 'Hendra Wijaya',    'kelas' => 'XII IPA 1', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123016', 'nama' => 'Rani Oktaviani',   'kelas' => 'XII IPS 2', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123017', 'nama' => 'Ilham Saputra',    'kelas' => 'XII IPA 2', 'jenis_kelamin' => 'Laki-laki',   'status' => 'tidak_aktif'],
            ['nis' => '123018', 'nama' => 'Dewi Anggraini',   'kelas' => 'XII IPA 3', 'jenis_kelamin' => 'Perempuan',   'status' => 'aktif'],
            ['nis' => '123019', 'nama' => 'Zaki Nurhuda',     'kelas' => 'XII IPS 1', 'jenis_kelamin' => 'Laki-laki',   'status' => 'aktif'],
            ['nis' => '123020', 'nama' => 'Fitri Lestari',    'kelas' => 'XII IPS 2', 'jenis_kelamin' => 'Perempuan',   'status' => 'tidak_aktif']
            ]);
        }       
}
