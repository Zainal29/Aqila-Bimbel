<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BimbelAqilaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan Role Spatie tersedia (admin, mentor, siswa)
        foreach (['admin', 'mentor', 'siswa'] as $roleName) {
            DB::table('roles')->updateOrInsert(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // 2. Akun Admin Utama
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@bimbelaqila.id'],
            [
                'name' => 'Admin Bimbel Aqila',
                'password' => Hash::make('AdminAqila2026!'),
                'role' => 'admin',
                'no_wa' => '6282225545231',
                'account_status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $adminId = DB::table('users')->where('email', 'admin@bimbelaqila.id')->value('id');
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        if ($adminId && $adminRoleId) {
            DB::table('model_has_roles')->updateOrInsert([
                'role_id' => $adminRoleId,
                'model_type' => 'App\\Models\\User',
                'model_id' => $adminId,
            ]);
        }

        // 3. Katalog Paket Belajar (paket_belajars)
        $packages = [
            [
                'nama_paket' => 'Privat Calistung & Dasar TK (8x)',
                'metode_belajar' => 'Privat',
                'mode_layanan' => 'HomeVisit',
                'jenjang' => 'TK',
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 480000.00,
                'tarif_transport_per_km' => 2500.00,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Privat Intensif SD Semua Mapel (8x)',
                'metode_belajar' => 'Privat',
                'mode_layanan' => 'HomeVisit',
                'jenjang' => 'SD',
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 560000.00,
                'tarif_transport_per_km' => 2500.00,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Privat Matematika & IPA SMP (8x)',
                'metode_belajar' => 'Privat',
                'mode_layanan' => 'HomeVisit',
                'jenjang' => 'SMP',
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 680000.00,
                'tarif_transport_per_km' => 3000.00,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Kelas Online Interaktif SD/SMP (8x)',
                'metode_belajar' => 'Privat',
                'mode_layanan' => 'Online',
                'jenjang' => 'SD',
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 440000.00,
                'tarif_transport_per_km' => 0.00,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $pkg) {
            DB::table('paket_belajars')->updateOrInsert(
                ['nama_paket' => $pkg['nama_paket']],
                array_merge($pkg, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // 4. 3 Mitra Mentor Aktif Area Semarang (users + mentors + lokasi_mentors)
        $mentorRoleId = DB::table('roles')->where('name', 'mentor')->value('id');

        $mentors = [
            [
                'name' => 'Kak Nisa Rahmawati, S.Pd',
                'email' => 'nisa.mentor@bimbelaqila.id',
                'no_wa' => '6281200000001',
                'keahlian' => ['Calistung', 'Tematik SD', 'Bahasa Inggris'],
                'jenjang' => ['TK', 'SD'],
                'mode' => ['HomeVisit', 'TempatMentor', 'Online'],
                'alamat' => 'Jl. Tlogosari Raya II, Pedurungan, Kota Semarang',
                'latitude' => -6.98225000,
                'longitude' => 110.45612000,
                'radius_km' => 12,
                'rating_avg' => 4.95,
            ],
            [
                'name' => 'Kak Dimas Prakoso, S.Si',
                'email' => 'dimas.mentor@bimbelaqila.id',
                'no_wa' => '6281200000002',
                'keahlian' => ['Matematika', 'IPA Terpadu'],
                'jenjang' => ['SD', 'SMP'],
                'mode' => ['HomeVisit', 'Online'],
                'alamat' => 'Jl. Banjarsari Selatan, Tembalang, Kota Semarang',
                'latitude' => -7.05194000,
                'longitude' => 110.43811000,
                'radius_km' => 15,
                'rating_avg' => 4.90,
            ],
            [
                'name' => 'Kak Rara Permata, S.Pd',
                'email' => 'rara.mentor@bimbelaqila.id',
                'no_wa' => '6281200000003',
                'keahlian' => ['Matematika', 'Bahasa Indonesia', 'IPA Terpadu'],
                'jenjang' => ['TK', 'SD', 'SMP'],
                'mode' => ['HomeVisit', 'TempatMentor', 'Online'],
                'alamat' => 'Jl. Prof. Dr. Hamka, Ngaliyan, Kota Semarang',
                'latitude' => -6.99852000,
                'longitude' => 110.34789000,
                'radius_km' => 12,
                'rating_avg' => 4.88,
            ],
        ];

        foreach ($mentors as $m) {
            DB::table('users')->updateOrInsert(
                ['email' => $m['email']],
                [
                    'name' => $m['name'],
                    'password' => Hash::make('MentorAqila2026!'),
                    'role' => 'mentor',
                    'no_wa' => $m['no_wa'],
                    'account_status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $userId = DB::table('users')->where('email', $m['email'])->value('id');

            if ($userId && $mentorRoleId) {
                DB::table('model_has_roles')->updateOrInsert([
                    'role_id' => $mentorRoleId,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $userId,
                ]);
            }

            DB::table('mentors')->updateOrInsert(
                ['user_id' => $userId],
                [
                    'keahlian_materi' => json_encode($m['keahlian']),
                    'jenjang_ajar' => json_encode($m['jenjang']),
                    'mode_layanan' => json_encode($m['mode']),
                    'dokumen_cv_path' => 'private/mentors/cv-sample.pdf',
                    'dokumen_ijazah_path' => 'private/mentors/ijazah-sample.pdf',
                    'verification_status' => 'active',
                    'revision_count' => 0,
                    'is_online' => true,
                    'rating_avg' => $m['rating_avg'],
                    'rating_count' => 18,
                    'verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $mentorId = DB::table('mentors')->where('user_id', $userId)->value('id');

            DB::table('lokasi_mentors')->updateOrInsert(
                ['mentor_id' => $mentorId],
                [
                    'alamat_lengkap' => $m['alamat'],
                    'latitude' => $m['latitude'],
                    'longitude' => $m['longitude'],
                    'radius_km' => $m['radius_km'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
