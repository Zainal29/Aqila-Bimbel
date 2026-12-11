<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Jenjang;
use App\Enums\MetodeBelajar;
use App\Enums\ModeLayanan;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\PaketBelajar;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SemarangDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPakets();
        $this->seedMentors();
        $this->seedDemoStudent();
    }

    private function seedPakets(): void
    {
        $pakets = [
            [
                'nama_paket' => 'Privat Calistung Ceria TK',
                'metode_belajar' => MetodeBelajar::Privat,
                'mode_layanan' => ModeLayanan::HomeVisit,
                'jenjang' => Jenjang::TK,
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 480000,
                'tarif_transport_per_km' => 2500,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Privat Intensif SD (Home Visit)',
                'metode_belajar' => MetodeBelajar::Privat,
                'mode_layanan' => ModeLayanan::HomeVisit,
                'jenjang' => Jenjang::SD,
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 560000,
                'tarif_transport_per_km' => 2500,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Reguler Kelompok SD (Tempat Mentor)',
                'metode_belajar' => MetodeBelajar::Reguler,
                'mode_layanan' => ModeLayanan::TempatMentor,
                'jenjang' => Jenjang::SD,
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 4,
                'harga_paket' => 360000,
                'tarif_transport_per_km' => 0,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Privat Sukses Akademik SMP (Home Visit)',
                'metode_belajar' => MetodeBelajar::Privat,
                'mode_layanan' => ModeLayanan::HomeVisit,
                'jenjang' => Jenjang::SMP,
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 680000,
                'tarif_transport_per_km' => 3000,
                'is_active' => true,
            ],
            [
                'nama_paket' => 'Privat Interaktif Online SMP (Zoom)',
                'metode_belajar' => MetodeBelajar::Privat,
                'mode_layanan' => ModeLayanan::Online,
                'jenjang' => Jenjang::SMP,
                'jumlah_pertemuan' => 8,
                'kapasitas_maksimal' => 1,
                'harga_paket' => 520000,
                'tarif_transport_per_km' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($pakets as $data) {
            PaketBelajar::updateOrCreate(
                ['nama_paket' => $data['nama_paket']],
                $data
            );
        }
    }

    private function seedMentors(): void
    {
        $mentors = [
            [
                'email' => 'mentor.tembalang@bimbel-aqila.id',
                'name' => 'Kak Nabila Putri, S.Pd.',
                'no_wa' => '6281325001101',
                'keahlian_materi' => ['Matematika', 'IPA'],
                'jenjang_ajar' => ['SD', 'SMP'],
                'mode_layanan' => ['HomeVisit', 'TempatMentor', 'Online'],
                'verification_status' => VerificationStatus::Active,
                'is_online' => true,
                'rating_avg' => 4.95,
                'rating_count' => 24,
                'alamat_lengkap' => 'Jl. Banjarsari Selatan No. 18, Tembalang, Kota Semarang',
                'latitude' => -7.05200000,
                'longitude' => 110.43900000,
                'radius_km' => 10,
            ],
            [
                'email' => 'mentor.banyumanik@bimbel-aqila.id',
                'name' => 'Kak Rizky Pratama, S.Si.',
                'no_wa' => '6281325001102',
                'keahlian_materi' => ['Calistung', 'Matematika', 'Bahasa Inggris'],
                'jenjang_ajar' => ['TK', 'SD'],
                'mode_layanan' => ['HomeVisit', 'Online'],
                'verification_status' => VerificationStatus::Active,
                'is_online' => true,
                'rating_avg' => 4.88,
                'rating_count' => 17,
                'alamat_lengkap' => 'Jl. Setiabudi No. 112, Srondol Wetan, Banyumanik, Kota Semarang',
                'latitude' => -7.07850000,
                'longitude' => 110.41500000,
                'radius_km' => 10,
            ],
            [
                'email' => 'mentor.pedurungan@bimbel-aqila.id',
                'name' => 'Kak Aulia Rahma, S.Pd.',
                'no_wa' => '6281325001103',
                'keahlian_materi' => ['Matematika', 'Bahasa Indonesia', 'IPS', 'IPA'],
                'jenjang_ajar' => ['SD', 'SMP'],
                'mode_layanan' => ['HomeVisit', 'TempatMentor', 'Online'],
                'verification_status' => VerificationStatus::Active,
                'is_online' => true,
                'rating_avg' => 4.92,
                'rating_count' => 31,
                'alamat_lengkap' => 'Jl. Tlogosari Raya II No. 45, Pedurungan, Kota Semarang',
                'latitude' => -6.98850000,
                'longitude' => 110.46500000,
                'radius_km' => 12,
            ],
            [
                'email' => 'mentor.pending@bimbel-aqila.id',
                'name' => 'Kak Dimas Saputra (Calon Mitra)',
                'no_wa' => '6281325001104',
                'keahlian_materi' => ['Matematika', 'IPA'],
                'jenjang_ajar' => ['SMP'],
                'mode_layanan' => ['HomeVisit', 'Online'],
                'verification_status' => VerificationStatus::Pending,
                'is_online' => false,
                'rating_avg' => 0.00,
                'rating_count' => 0,
                'alamat_lengkap' => 'Jl. Pandanaran No. 88, Semarang Tengah, Kota Semarang',
                'latitude' => -6.98700000,
                'longitude' => 110.41550000,
                'radius_km' => 8,
            ],
        ];

        foreach ($mentors as $item) {
            $user = User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('AqilaDemo2026!'),
                    'role' => UserRole::Mentor,
                    'no_wa' => $item['no_wa'],
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->hasRole(UserRole::Mentor->value)) {
                $user->assignRole(UserRole::Mentor->value);
            }

            $mentor = Mentor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'keahlian_materi' => $item['keahlian_materi'],
                    'jenjang_ajar' => $item['jenjang_ajar'],
                    'mode_layanan' => $item['mode_layanan'],
                    'dokumen_cv_path' => "mentors/demo/{$user->id}-cv.pdf",
                    'dokumen_ijazah_path' => "mentors/demo/{$user->id}-ijazah.pdf",
                    'verification_status' => $item['verification_status'],
                    'revision_count' => 0,
                    'is_online' => $item['is_online'],
                    'rating_avg' => $item['rating_avg'],
                    'rating_count' => $item['rating_count'],
                    'verified_at' => $item['verification_status'] === VerificationStatus::Active ? now() : null,
                ]
            );

            LokasiMentor::updateOrCreate(
                ['mentor_id' => $mentor->id],
                [
                    'alamat_lengkap' => $item['alamat_lengkap'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'radius_km' => $item['radius_km'],
                ]
            );
        }
    }

    private function seedDemoStudent(): void
    {
        $siswa = User::firstOrCreate(
            ['email' => 'ortu.demo@bimbel-aqila.id'],
            [
                'name' => 'Ibu Ratna (Ortu Naufal)',
                'password' => Hash::make('AqilaDemo2026!'),
                'role' => UserRole::Siswa,
                'no_wa' => '6281325002201',
                'account_status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        if (! $siswa->hasRole(UserRole::Siswa->value)) {
            $siswa->assignRole(UserRole::Siswa->value);
        }
    }
}
