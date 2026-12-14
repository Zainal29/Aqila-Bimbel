<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Services\EnrollmentActivationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentVerificationController extends Controller
{
    public function __construct(
        private readonly EnrollmentActivationService $activationService
    ) {}

    public function index(): View
    {
        $pembayarans = DB::table('pembayarans')
            ->join('pendaftarans', 'pendaftarans.id', '=', 'pembayarans.pendaftaran_id')
            ->select('pembayarans.*', 'pendaftarans.kode_pendaftaran', 'pendaftarans.nama_siswa', 'pendaftarans.status as pendaftaran_status')
            ->orderByDesc('pembayarans.created_at')
            ->limit(25)
            ->get();

        $disputes = DB::table('session_disputes')
            ->join('jadwals', 'jadwals.id', '=', 'session_disputes.jadwal_id')
            ->select('session_disputes.*', 'jadwals.materi')
            ->orderByDesc('session_disputes.created_at')
            ->limit(15)
            ->get();

        $flaggedGps = DB::table('tracking_sesis')
            ->where('is_flagged', true)
            ->orderByDesc('recorded_at')
            ->limit(15)
            ->get();

        return view('staf.admin', [
            'pembayarans' => $pembayarans,
            'disputes' => $disputes,
            'flaggedGps' => $flaggedGps,
        ]);
    }

    /**
     * Admin mengonfirmasi pembayaran manual / tunai di panel /staf.
     */
    public function confirmManual(Request $request, int $pembayaranId): JsonResponse
    {
        $user = $request->user();
        if (! $user || ($user->role !== UserRole::Admin && ! $user->hasRole(UserRole::Admin->value))) {
            abort(403, 'Akses khusus Administrator.');
        }

        $validated = $request->validate([
            'first_session_start' => ['required', 'date', 'after:+2 hours'],
        ]);

        $pembayaran = DB::table('pembayarans')->where('id', $pembayaranId)->first();
        if (! $pembayaran) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan.'], 404);
        }

        $result = $this->activationService->activatePaidEnrollment(
            (int) $pembayaran->pendaftaran_id,
            $pembayaranId,
            Carbon::parse($validated['first_session_start'])
        );

        return response()->json([
            'message' => 'Pembayaran lunas dikonfirmasi. Akun siswa dan jadwal SLA 30 menit telah dibuat.',
            'data' => $result,
        ]);
    }
}
