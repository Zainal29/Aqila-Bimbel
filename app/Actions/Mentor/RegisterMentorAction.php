<?php

namespace App\Actions\Mentor;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\LokasiMentor;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterMentorAction
{
    /**
     * Register a new mentor account, private onboarding documents, and service location.
     *
     * @param  array{
     *     name: string,
     *     email: string,
     *     password: string,
     *     no_wa: string,
     *     keahlian_materi: array<int, string>,
     *     jenjang_ajar: array<int, string>,
     *     mode_layanan: array<int, string>,
     *     alamat_lengkap: string,
     *     latitude: float|string,
     *     longitude: float|string,
     *     radius_km: int
     * }  $data
     */
    public function execute(array $data, UploadedFile $cvFile, UploadedFile $ijazahFile): Mentor
    {
        return DB::transaction(function () use ($data, $cvFile, $ijazahFile): Mentor {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => UserRole::Mentor,
                'no_wa' => $data['no_wa'],
                'account_status' => 'active',
                'email_verified_at' => now(),
            ]);

            $user->assignRole(UserRole::Mentor->value);

            $mentor = Mentor::create([
                'user_id' => $user->id,
                'keahlian_materi' => $data['keahlian_materi'],
                'jenjang_ajar' => $data['jenjang_ajar'],
                'mode_layanan' => $data['mode_layanan'],
                'dokumen_cv_path' => '',
                'dokumen_ijazah_path' => '',
                'verification_status' => VerificationStatus::Pending,
                'revision_count' => 0,
                'is_online' => false,
                'rating_avg' => 0,
                'rating_count' => 0,
            ]);

            $disk = (string) config('bimbel.private_disk', 'private');
            $directory = "mentors/{$mentor->id}";

            $cvPath = $cvFile->store($directory, $disk);
            $ijazahPath = $ijazahFile->store($directory, $disk);

            $mentor->update([
                'dokumen_cv_path' => is_string($cvPath) ? $cvPath : '',
                'dokumen_ijazah_path' => is_string($ijazahPath) ? $ijazahPath : '',
            ]);

            LokasiMentor::create([
                'mentor_id' => $mentor->id,
                'alamat_lengkap' => $data['alamat_lengkap'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'radius_km' => $data['radius_km'],
            ]);

            return $mentor->load(['user', 'lokasi']);
        });
    }
}
