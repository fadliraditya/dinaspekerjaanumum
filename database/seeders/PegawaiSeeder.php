<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pegawai = [
            [
                'nik' => '3201234567890123',
                'nama' => 'Dr. Ahmad Wijaya, S.T., M.T.',
                'jabatan' => 'Kepala Dinas',
                'divisi' => 'Sekretariat',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'telepon' => '021-1234567',
                'email' => 'ahmad.wijaya@pu.go.id',
                'tanggal_lahir' => '1975-03-15',
                'jenis_kelamin' => 'L'
            ],
            [
                'nik' => '3201234567890124',
                'nama' => 'Ir. Siti Nurhaliza, M.Eng.',
                'jabatan' => 'Sekretaris Dinas',
                'divisi' => 'Sekretariat',
                'alamat' => 'Jl. Sudirman No. 456, Jakarta Selatan',
                'telepon' => '021-2345678',
                'email' => 'siti.nurhaliza@pu.go.id',
                'tanggal_lahir' => '1980-07-22',
                'jenis_kelamin' => 'P'
            ],
            [
                'nik' => '3201234567890125',
                'nama' => 'Budi Santoso, S.T.',
                'jabatan' => 'Kepala Bidang Jalan',
                'divisi' => 'Bidang Jalan',
                'alamat' => 'Jl. Gatot Subroto No. 789, Jakarta Selatan',
                'telepon' => '021-3456789',
                'email' => 'budi.santoso@pu.go.id',
                'tanggal_lahir' => '1982-11-08',
                'jenis_kelamin' => 'L'
            ],
            [
                'nik' => '3201234567890126',
                'nama' => 'Maya Sari, S.T., M.Sc.',
                'jabatan' => 'Kepala Bidang Jembatan',
                'divisi' => 'Bidang Jembatan',
                'alamat' => 'Jl. Thamrin No. 321, Jakarta Pusat',
                'telepon' => '021-4567890',
                'email' => 'maya.sari@pu.go.id',
                'tanggal_lahir' => '1985-05-12',
                'jenis_kelamin' => 'P'
            ],
            [
                'nik' => '3201234567890127',
                'nama' => 'Rizki Pratama, S.T.',
                'jabatan' => 'Kepala Bidang Air Minum',
                'divisi' => 'Bidang Air Minum',
                'alamat' => 'Jl. Kebon Jeruk No. 654, Jakarta Barat',
                'telepon' => '021-5678901',
                'email' => 'rizki.pratama@pu.go.id',
                'tanggal_lahir' => '1988-09-30',
                'jenis_kelamin' => 'L'
            ]
        ];

        foreach ($pegawai as $data) {
            Pegawai::create($data);
        }
    }
}
