<?php

namespace App\Http\Controllers;

use App\Services\HaversineMatcherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicEnrollmentController extends Controller
{
    public function __construct(
        private readonly HaversineMatcherService $matcher
    ) {}

    /**
     * API Preview Mentor Terdekat & Estimasi Biaya Transport.
     */
    public function matchMentors(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'subject' => ['required', 'string', 'max:60'],
            'mode' => ['required', 'in:HomeVisit,TempatMentor,Online'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $package = DB::table('packages')->where('id', $validated['package_id'])->first();

        $mentors = $this->matcher->findNearestMentors(
            $package->level,
            $validated['subject'],
            $validated['mode'],
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null,
            (int) $package->transport_rate_per_km
        );

        return response()->json([
            'package' => $package,
            'mentors' => $mentors->map(fn ($m) => [
                'mentor_id' => $m->mentor_id,
                'name' => $m->name,
                'rating_avg' => $m->rating_avg,
                'total_sessions' => $m->total_sessions,
                'distance_km' => $m->distance_km,
                'transport_per_sesi' => $m->transport_fee,
                'total_transport' => $m->transport_fee * $package->total_sessions,
                'grand_total' => $package->price_per_package + ($m->transport_fee * $package->total_sessions),
            ]),
        ]);
    }

    /**
     * Simpan Pendaftaran (Konsultasi Dulu / Waiting List / Order Langsung).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'enrollment_type' => ['required', 'in:paket,konsultasi'],
            'package_id' => ['required_if:enrollment_type,paket', 'nullable', 'integer', 'exists:packages,id'],
            'preferred_mentor_id' => ['nullable', 'integer', 'exists:users,id'],
            'student_name' => ['required', 'string', 'max:100'],
            'parent_name' => ['required', 'string', 'max:100'],
            'parent_whatsapp' => ['required', 'string', 'max:25'],
            'mode' => ['required', 'in:HomeVisit,TempatMentor,Online'],
            'subject' => ['required', 'string', 'max:60'],
            'district_name' => ['nullable', 'string', 'max:100'],
            'address_detail' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'payment_method' => ['required_if:enrollment_type,paket', 'nullable', 'in:manual,xendit'],
        ]);

        $bookingCode = 'AQL-'.now()->format('ymd').'-'.Str::upper(Str::random(5));

        if ($validated['enrollment_type'] === 'konsultasi') {
            $id = DB::table('pendaftaran')->insertGetId([
                'booking_code' => $bookingCode,
                'student_name' => $validated['student_name'],
                'parent_name' => $validated['parent_name'],
                'parent_whatsapp' => $validated['parent_whatsapp'],
                'mode' => $validated['mode'],
                'subject' => $validated['subject'],
                'district_name' => $validated['district_name'] ?? null,
                'address_detail' => $validated['address_detail'] ?? null,
                'status' => 'konsultasi',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => 'konsultasi',
                'booking_code' => $bookingCode,
                'id' => $id,
                'message' => 'Permintaan konsultasi tercatat. Admin Bimbel Aqila akan menghubungi WhatsApp Anda.',
            ], 201);
        }

        $package = DB::table('packages')->where('id', $validated['package_id'])->first();
        $distanceKm = 0.0;
        $transportTotal = 0;

        if ($validated['mode'] !== 'Online' && ! empty($validated['preferred_mentor_id']) && isset($validated['latitude'], $validated['longitude'])) {
            $mentorProfile = DB::table('mentor_profiles')->where('user_id', $validated['preferred_mentor_id'])->first();
            if ($mentorProfile) {
                $distanceKm = round($this->matcher->calculateDistanceKm(
                    (float) $mentorProfile->latitude,
                    (float) $mentorProfile->longitude,
                    (float) $validated['latitude'],
                    (float) $validated['longitude']
                ), 2);
                $perSession = (int) (ceil(($distanceKm * $package->transport_rate_per_km) / 500) * 500);
                $transportTotal = $perSession * $package->total_sessions;
            }
        }

        $isWaitingList = empty($validated['preferred_mentor_id']);
        $grandTotal = $package->price_per_package + $transportTotal;

        $pendaftaranId = DB::transaction(function () use ($validated, $bookingCode, $package, $distanceKm, $transportTotal, $grandTotal, $isWaitingList) {
            $id = DB::table('pendaftaran')->insertGetId([
                'booking_code' => $bookingCode,
                'preferred_mentor_id' => $validated['preferred_mentor_id'] ?? null,
                'package_id' => $package->id,
                'student_name' => $validated['student_name'],
                'parent_name' => $validated['parent_name'],
                'parent_whatsapp' => $validated['parent_whatsapp'],
                'mode' => $validated['mode'],
                'subject' => $validated['subject'],
                'district_name' => $validated['district_name'] ?? null,
                'address_detail' => $validated['address_detail'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'distance_km' => $distanceKm,
                'class_amount' => $package->price_per_package,
                'transport_amount' => $transportTotal,
                'total_amount' => $grandTotal,
                'kuota_total' => $package->total_sessions,
                'kuota_sisa' => $package->total_sessions,
                'status' => $isWaitingList ? 'waiting_list' : 'menunggu_bayar',
                'slot_locked_until' => $isWaitingList ? null : now()->addMinutes(60),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! $isWaitingList) {
                DB::table('pembayaran')->insert([
                    'pendaftaran_id' => $id,
                    'gateway' => $validated['payment_method'] ?? 'manual',
                    'payment_channel' => ($validated['payment_method'] ?? 'manual') === 'manual' ? 'TRANSFER_MANUAL' : 'XENDIT_INVOICE',
                    'external_id' => 'INV-'.$bookingCode,
                    'amount' => $grandTotal,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $id;
        });

        return response()->json([
            'status' => $isWaitingList ? 'waiting_list' : 'menunggu_bayar',
            'booking_code' => $bookingCode,
            'pendaftaran_id' => $pendaftaranId,
            'total_amount' => $grandTotal,
        ], 201);
    }
}
